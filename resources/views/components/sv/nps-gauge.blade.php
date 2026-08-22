@props([
    'nps' => 'summary.nps',
    'size' => 'md',
])
{{-- Medidor de promotores, neutros e detratores — o NPS é calculado, nunca gravado.
     Espelha survey/react sv/NpsGauge.tsx (SVG próprio). --}}
<div class="flex flex-col items-center" x-data="{
        radius: 70,
        get circumference() { return Math.PI * this.radius; },
        get data() { return {{ $nps }}; },
        get tone() { return this.data.score >= 50 ? '#12b76a' : this.data.score >= 0 ? '#f79009' : '#f04438'; },
        get arc() {
            const clamped = Math.max(-100, Math.min(100, this.data.score));
            return ((clamped + 100) / 200) * this.circumference;
        },
        pct(n) { return this.data.total ? Math.round((n / this.data.total) * 1000) / 10 : 0; },
    }">
    <svg viewBox="0 0 180 104" class="{{ $size === 'sm' ? 'w-40' : 'w-56' }}" role="img" :aria-label="$t('results.nps')">
        <path d="M20 92 A70 70 0 0 1 160 92" fill="none" stroke-width="14" stroke-linecap="round"
            class="stroke-gray-200 dark:stroke-gray-700" />
        <path d="M20 92 A70 70 0 0 1 160 92" fill="none" stroke-width="14" stroke-linecap="round"
            :stroke="tone" :stroke-dasharray="`${arc} ${circumference}`" />
        <text x="90" y="80" text-anchor="middle" class="fill-current text-heading" font-size="30" font-weight="700"
            x-text="data.score"></text>
        <text x="90" y="98" text-anchor="middle" class="fill-current text-muted" font-size="11"
            x-text="$t('results.npsScore')"></text>
    </svg>

    <div class="mt-3 grid w-full grid-cols-3 gap-2 text-center">
        <div class="rounded-lg bg-success-50 px-2 py-2 dark:bg-success-500/10">
            <p class="text-sm font-bold text-success-600" x-text="pct(data.promoters) + '%'"></p>
            <p class="text-[11px] text-muted" x-text="$t('results.promoters')"></p>
        </div>
        <div class="rounded-lg bg-warning-50 px-2 py-2 dark:bg-warning-500/10">
            <p class="text-sm font-bold text-warning-600" x-text="pct(data.passives) + '%'"></p>
            <p class="text-[11px] text-muted" x-text="$t('results.passives')"></p>
        </div>
        <div class="rounded-lg bg-error-50 px-2 py-2 dark:bg-error-500/10">
            <p class="text-sm font-bold text-error-600" x-text="pct(data.detractors) + '%'"></p>
            <p class="text-[11px] text-muted" x-text="$t('results.detractors')"></p>
        </div>
    </div>

    <p class="mt-3 text-center text-xs text-muted"
        x-text="$t('results.npsFormula', { promoters: pct(data.promoters), detractors: pct(data.detractors) })"></p>
</div>
