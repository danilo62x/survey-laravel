@props([
    'scale' => 'summary.scale',
    'color' => "'#465fff'",
    'averageLabel' => null,
])
{{-- Média em destaque + distribuição em colunas — escala e número.
     Espelha survey/react sv/ScaleDistribution.tsx. --}}
<div x-data="{
        get data() { return {{ $scale }}; },
        get max() { return Math.max(...this.data.distribution.map((d) => d.value), 1); },
    }">
    <template x-if="data.total === 0">
        <p class="text-sm text-muted" x-text="$t('results.noAnswers')"></p>
    </template>

    <template x-if="data.total > 0">
        <div>
            <div class="flex flex-wrap items-end gap-x-8 gap-y-3">
                <div>
                    <p class="text-xs text-muted" x-text="{{ $averageLabel ?? "\$t('results.average')" }}"></p>
                    <p class="text-title-sm font-bold text-heading" x-text="data.average"></p>
                </div>
                <div>
                    <p class="text-xs text-muted" x-text="$t('results.range')"></p>
                    <p class="text-lg font-semibold text-heading" x-text="`${data.min} – ${data.max}`"></p>
                </div>
                <div>
                    <p class="text-xs text-muted" x-text="$t('results.answers')"></p>
                    <p class="text-lg font-semibold text-heading" x-text="data.total"></p>
                </div>
            </div>

            <div class="mt-6 flex items-end gap-1.5 sm:gap-2.5" style="height: 140px">
                <template x-for="step in data.distribution" :key="step.label">
                    <div class="flex min-w-0 flex-1 flex-col items-center justify-end gap-1.5">
                        <span class="text-[11px] tabular-nums text-muted" x-text="step.value"></span>
                        <div class="w-full rounded-t-md transition-all"
                            :style="`height: ${Math.max(3, (step.value / max) * 100)}%; background-color: ${{{ $color }}}; opacity: ${step.value === 0 ? 0.25 : 1}`"
                            :title="`${step.label}: ${step.value} (${step.percent}%)`"></div>
                        <span class="w-full truncate text-center text-[11px] text-muted" :title="step.label" x-text="step.label"></span>
                    </div>
                </template>
            </div>
        </div>
    </template>
</div>
