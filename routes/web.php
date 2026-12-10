<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Commercial\OpportunityController as CommercialOpportunityController;
use App\Http\Controllers\Operations\ServiceOrderController;
use App\Http\Controllers\Services\ServiceCatalogController;
use App\Http\Controllers\HelpDesk\TicketController;
use App\Http\Controllers\CRM\CustomerController;
use Illuminate\Support\Facades\Route;

Route::get('/', DashboardController::class)
    ->middleware('auth')
    ->name('dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])
        ->middleware('throttle:3,1')
        ->name('register.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')
    ->prefix('helpdesk')
    ->name('helpdesk.')
    ->group(function () {
        Route::get('/', [TicketController::class, 'index'])->name('index');
        Route::get('/create', [TicketController::class, 'create'])->name('create');
        Route::post('/', [TicketController::class, 'store'])->name('store');
        Route::get('/{ticket}', [TicketController::class, 'show'])
            ->whereNumber('ticket')
            ->name('show');
    });

Route::middleware('auth')
    ->prefix('crm')
    ->name('crm.')
    ->group(function () {
        Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
        Route::get('/customers/create', [CustomerController::class, 'create'])->name('customers.create');
        Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
        Route::get('/customers/{customer}', [CustomerController::class, 'show'])->name('customers.show');
        Route::post('/customers/{customer}/contacts', [CustomerController::class, 'storeContact'])->name('contacts.store');
        Route::post('/customers/{customer}/opportunities', [CustomerController::class, 'storeOpportunity'])->name('opportunities.store');
        Route::post('/customers/{customer}/interactions', [CustomerController::class, 'storeInteraction'])->name('interactions.store');
        Route::post('/customers/{customer}/social-profiles', [CustomerController::class, 'storeSocialProfile'])->name('social-profiles.store');
    });

Route::middleware('auth')
    ->prefix('commercial')
    ->name('commercial.')
    ->group(function () {
        Route::get('/', [CommercialOpportunityController::class, 'index'])->name('index');
        Route::post('/opportunities', [CommercialOpportunityController::class, 'store'])->name('opportunities.store');
        Route::patch('/opportunities/{opportunity}', [CommercialOpportunityController::class, 'update'])
            ->whereNumber('opportunity')
            ->name('opportunities.update');
    });

Route::middleware('auth')
    ->prefix('services')
    ->name('services.')
    ->group(function () {
        Route::get('/', [ServiceCatalogController::class, 'index'])->name('index');
        Route::post('/catalog', [ServiceCatalogController::class, 'store'])->name('catalog.store');
        Route::patch('/catalog/{service}', [ServiceCatalogController::class, 'update'])
            ->whereNumber('service')
            ->name('catalog.update');
        Route::post('/orders', [ServiceOrderController::class, 'store'])->name('orders.store');
    });

Route::middleware('auth')
    ->prefix('operations')
    ->name('operations.')
    ->group(function () {
        Route::get('/', [ServiceOrderController::class, 'index'])->name('index');
        Route::patch('/orders/{serviceOrder}/status', [ServiceOrderController::class, 'updateStatus'])
            ->whereNumber('serviceOrder')
            ->name('orders.status');
    });
