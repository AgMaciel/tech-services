<article class="metric-card">
    <div class="metric-card__top">
        <p class="metric-card__label">{{ $metric['label'] }}</p>
        <span class="metric-card__icon metric-card__icon--{{ $metric['tone'] }}" aria-hidden="true">
            @switch($metric['icon'])
                @case('ticket')
                    <svg viewBox="0 0 24 24" fill="none"><path d="M4 8.5A2.5 2.5 0 0 0 6.5 6h11A2.5 2.5 0 0 0 20 8.5v1a2.5 2.5 0 0 0 0 5v1a2.5 2.5 0 0 0-2.5 2.5h-11A2.5 2.5 0 0 0 4 15.5v-1a2.5 2.5 0 0 0 0-5v-1Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M12 8.5v1m0 2v1m0 2v1" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                    @break
                @case('clock')
                    <svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="8.5" stroke="currentColor" stroke-width="1.7"/><path d="M12 7v5l3.2 2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    @break
                @case('wrench')
                    <svg viewBox="0 0 24 24" fill="none"><path d="M14.2 6.1a5 5 0 0 0-6.3 6.3l-4.1 4.1a2 2 0 0 0 2.8 2.8l4.1-4.1a5 5 0 0 0 6.3-6.3l-3.1 3.1-2.8-2.8 3.1-3.1Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    @break
                @case('wallet')
                    <svg viewBox="0 0 24 24" fill="none"><rect x="3.5" y="6" width="17" height="13.5" rx="2.5" stroke="currentColor" stroke-width="1.7"/><path d="M3.5 9h17M16 14h1.5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/><path d="M6 6V4.5h11" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                    @break
            @endswitch
        </span>
    </div>
    <p class="metric-card__value">{{ $metric['value'] }}</p>
    <div class="metric-card__footer">
        <span class="metric-card__trend metric-card__trend--{{ $metric['tone'] }}">{{ $metric['trend'] }}</span>
        <span>{{ $metric['context'] }}</span>
    </div>
</article>
