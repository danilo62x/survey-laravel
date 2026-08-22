@props([
    'slices' => 'summary.slices',
    'variant' => "'bar'",
    'color' => "'#465fff'",
])
{{-- Barra para escolha única; barra empilhada para múltipla escolha.
     Espelha survey/react sv/ChoiceChart.tsx (SVG/CSS próprios, sem biblioteca). --}}
<div x-data="{
        palette: ['#465fff', '#12b76a', '#f79009', '#f04438', '#0ba5ec', '#7592ff', '#039855', '#dc6803'],
        get rows() { return {{ $slices }} || []; },
        get total() { return this.rows.reduce((sum, s) => sum + s.value, 0); },
        get positive() { return this.rows.filter((s) => s.value > 0); },
        get max() { return Math.max(...this.rows.map((s) => s.value), 1); },
        tone(i) { return this.palette[i % this.palette.length]; },
    }">
    <template x-if="total === 0">
        <p class="text-sm text-muted" x-text="$t('results.noAnswers')"></p>
    </template>

    <template x-if="total > 0 && ({{ $variant }}) === 'stacked'">
        <div>
            <div class="flex h-4 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800">
                <template x-for="(slice, i) in positive" :key="slice.label">
                    <span :title="`${slice.label}: ${slice.value}`"
                        :style="`width: ${(slice.value / total) * 100}%; background-color: ${tone(rows.indexOf(slice))}`"></span>
                </template>
            </div>
            <ul class="mt-4 grid gap-2 sm:grid-cols-2">
                <template x-for="(slice, i) in rows" :key="slice.label">
                    <li class="flex min-w-0 items-center gap-2 text-sm">
                        <span class="h-2.5 w-2.5 shrink-0 rounded-full" :style="`background-color: ${tone(i)}`"></span>
                        <span class="min-w-0 flex-1 truncate text-body" :title="slice.label" x-text="slice.label"></span>
                        <span class="shrink-0 tabular-nums text-muted" x-text="`${slice.value} · ${slice.percent}%`"></span>
                    </li>
                </template>
            </ul>
        </div>
    </template>

    <template x-if="total > 0 && ({{ $variant }}) !== 'stacked'">
        <ul class="flex flex-col gap-3">
            <template x-for="slice in rows" :key="slice.label">
                <li class="min-w-0">
                    <div class="flex items-baseline justify-between gap-3 text-sm">
                        <span class="min-w-0 truncate text-body" :title="slice.label" x-text="slice.label"></span>
                        <span class="shrink-0 tabular-nums text-muted" x-text="`${slice.value} · ${slice.percent}%`"></span>
                    </div>
                    <div class="mt-1.5 h-2.5 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800">
                        <div class="h-full rounded-full"
                            :style="`width: ${(slice.value / max) * 100}%; background-color: ${{{ $color }}}`"></div>
                    </div>
                </li>
            </template>
        </ul>
    </template>
</div>
