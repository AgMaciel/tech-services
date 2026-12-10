<?php

namespace App\Http\Controllers\CRM;

use App\Http\Controllers\Controller;
use App\Http\Requests\CRM\StoreContactRequest;
use App\Http\Requests\CRM\StoreCustomerRequest;
use App\Http\Requests\CRM\StoreInteractionRequest;
use App\Http\Requests\CRM\StoreOpportunityRequest;
use App\Http\Requests\CRM\StoreSocialProfileRequest;
use App\Jobs\HandleSocialCrisisJob;
use App\Models\CRM\Customer;
use App\Models\CRM\Contact;
use App\Models\CRM\Interaction;
use App\Models\CRM\Opportunity;
use App\Models\CRM\SocialProfile;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Customer::class);

        $filters = $request->validate([
            'stage' => ['nullable', 'string', 'in:lead,prospect,customer,churned'],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $customers = Customer::query()
            ->where('tenant_id', $request->user()->tenant_id)
            ->withCount(['contacts', 'opportunities'])
            ->when($filters['stage'] ?? null, fn ($query, $stage) => $query->where('lifecycle_stage', $stage))
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('trade_name', 'like', "%{$search}%")
                        ->orWhere('document_number', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('crm.customers.index', [
            'customers' => $customers,
            'stages' => Customer::LIFECYCLE_STAGES,
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Customer::class);

        return view('crm.customers.create', [
            'types' => Customer::TYPES,
            'stages' => Customer::LIFECYCLE_STAGES,
        ]);
    }

    public function store(StoreCustomerRequest $request): RedirectResponse
    {
        Gate::authorize('create', Customer::class);

        $tenantId = $request->user()->tenant_id;
        $nextNumber = (int) Customer::withTrashed()
            ->where('tenant_id', $tenantId)
            ->count() + 1;

        $customer = new Customer($request->validated());
        $customer->tenant_id = $tenantId;
        $customer->code = 'CLI-'.str_pad((string) $nextNumber, 6, '0', STR_PAD_LEFT);
        $customer->created_by = $request->user()->id;
        $customer->ltv_calculated = 0;
        $customer->save();

        return redirect()
            ->route('crm.customers.show', $customer)
            ->with('status', 'Cliente cadastrado com sucesso.');
    }

    public function show(Request $request, Customer $customer): View
    {
        abort_unless($customer->tenant_id === $request->user()->tenant_id, 404);
        Gate::authorize('view', $customer);

        $customer->load([
            'contacts',
            'socialProfiles',
            'opportunities.assignee',
            'interactions.contact',
            'interactions.logger',
        ]);

        $totalOpportunities = $customer->opportunities->sum('estimated_value');
        $openOpportunities = $customer->opportunities
            ->whereNotIn('pipeline_stage', ['closed_won', 'closed_lost'])
            ->sum('estimated_value');

        return view('crm.customers.show', [
            'customer' => $customer,
            'stages' => Customer::LIFECYCLE_STAGES,
            'opportunityStages' => Opportunity::STAGES,
            'channels' => Interaction::CHANNELS,
            'totalOpportunities' => $totalOpportunities,
            'openOpportunities' => $openOpportunities,
            'assignees' => $request->user()->tenant->users()->orderBy('name')->get(),
        ]);
    }

    public function storeContact(StoreContactRequest $request, Customer $customer): RedirectResponse
    {
        abort_unless($customer->tenant_id === $request->user()->tenant_id, 404);

        $contact = new Contact($request->validated());
        $contact->tenant_id = $customer->tenant_id;
        $contact->customer()->associate($customer);
        $contact->save();

        if ($request->boolean('is_primary')) {
            Contact::query()
                ->where('tenant_id', $customer->tenant_id)
                ->where('customer_id', $customer->id)
                ->whereKeyNot($contact->id)
                ->update(['is_primary' => false]);
        }

        return redirect()
            ->route('crm.customers.show', $customer)
            ->with('status', 'Contato vinculado ao cliente.');
    }

    public function storeOpportunity(StoreOpportunityRequest $request, Customer $customer): RedirectResponse
    {
        abort_unless($customer->tenant_id === $request->user()->tenant_id, 404);
        Gate::authorize('create', Opportunity::class);

        $opportunity = new Opportunity($request->validated());
        $opportunity->tenant_id = $customer->tenant_id;
        $opportunity->customer()->associate($customer);
        $opportunity->save();

        return redirect()
            ->route('crm.customers.show', $customer)
            ->with('status', 'Oportunidade criada no pipeline.');
    }

    public function storeInteraction(StoreInteractionRequest $request, Customer $customer): RedirectResponse
    {
        abort_unless($customer->tenant_id === $request->user()->tenant_id, 404);

        $validated = $request->validated();
        if (($validated['contact_id'] ?? null) !== null) {
            $contactBelongsToCustomer = Contact::query()
                ->where('tenant_id', $customer->tenant_id)
                ->where('customer_id', $customer->id)
                ->whereKey($validated['contact_id'])
                ->exists();

            abort_unless($contactBelongsToCustomer, 404);
        }

        $interaction = new Interaction($validated);
        $interaction->tenant_id = $customer->tenant_id;
        $interaction->customer()->associate($customer);
        $interaction->logged_by = $request->user()->id;
        $interaction->save();

        if (($validated['sentiment_score'] ?? null) !== null
            && (float) $validated['sentiment_score'] <= -0.70) {
            HandleSocialCrisisJob::dispatch(
                $customer->tenant_id,
                $customer->id,
                $validated['details'] ?: $validated['summary'],
                (float) $validated['sentiment_score'],
            );
        }

        return redirect()
            ->route('crm.customers.show', $customer)
            ->with('status', 'Interação registrada.');
    }

    public function storeSocialProfile(StoreSocialProfileRequest $request, Customer $customer): RedirectResponse
    {
        abort_unless($customer->tenant_id === $request->user()->tenant_id, 404);

        $validated = $request->validated();
        if (($validated['contact_id'] ?? null) !== null) {
            $contactBelongsToCustomer = Contact::query()
                ->where('tenant_id', $customer->tenant_id)
                ->where('customer_id', $customer->id)
                ->whereKey($validated['contact_id'])
                ->exists();

            abort_unless($contactBelongsToCustomer, 404);
        }

        $profile = SocialProfile::query()->firstOrNew([
            'tenant_id' => $customer->tenant_id,
            'network_name' => $validated['network_name'],
            'social_user_id' => $validated['social_user_id'],
        ]);
        $profile->customer_id = $customer->id;
        $profile->fill(array_merge($validated, ['sentiment_index' => 'neutral']));
        $profile->save();

        return redirect()
            ->route('crm.customers.show', $customer)
            ->with('status', 'Perfil social vinculado.');
    }
}
