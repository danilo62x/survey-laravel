@props([
    'summary' => 'summary',
    'index' => 'index',
    'color' => "'#465fff'",
])
{{-- Um gráfico por tipo de pergunta — espelha survey/react sv/QuestionSummaryCard.tsx.
     Os getters usam nomes prefixados (sum/idx/tint) para não colidirem com as
     variáveis do x-for de quem chama. --}}
<section class="surface-card rounded-2xl border p-5 shadow-theme-sm md:p-6"
    x-data="{ get sum() { return {{ $summary }}; }, get idx() { return {{ $index }}; }, get tint() { return {{ $color }}; } }">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div class="flex min-w-0 items-start gap-3">
            <span class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-white"
                :style="`background-color: ${tint}`">
                <x-sv.type-icon type="sum.question.type" :size="18" />
            </span>
            <div class="min-w-0">
                <p class="text-xs text-muted"
                    x-text="$t('results.questionNumber', { index: idx + 1 }) + ' · ' + $t('questionTypes.' + sum.question.type)"></p>
                <h3 class="mt-0.5 text-base font-semibold break-words text-heading"
                    x-text="sum.question.title || $t('builder.untitledQuestion')"></h3>
            </div>
        </div>
        <div class="shrink-0 text-right">
            <p class="text-sm font-semibold text-heading" x-text="sum.answered"></p>
            <p class="text-xs text-muted"
                x-text="sum.skipped === 0 ? $t('results.noSkips') : $t('results.skippedCount', { count: sum.skipped })"></p>
        </div>
    </div>

    <div class="mt-6">
        <template x-if="sum.kind === 'escolha' || sum.kind === 'data'">
            <div><x-sv.choice-chart slices="sum.slices" color="tint" /></div>
        </template>
        <template x-if="sum.kind === 'multipla'">
            <div><x-sv.choice-chart slices="sum.slices" variant="'stacked'" color="tint" /></div>
        </template>
        <template x-if="sum.kind === 'escala' && sum.scale">
            <div><x-sv.scale-distribution scale="sum.scale" color="tint" /></div>
        </template>
        <template x-if="sum.kind === 'numero' && sum.scale">
            <div><x-sv.scale-distribution scale="sum.scale" color="tint" averageLabel="$t('results.averageValue')" /></div>
        </template>
        <template x-if="sum.kind === 'nps' && sum.nps">
            <div><x-sv.nps-gauge nps="sum.nps" /></div>
        </template>
        <template x-if="sum.kind === 'matriz' && sum.matrix">
            <div><x-sv.matrix-heat matrix="sum.matrix" color="tint" /></div>
        </template>
        <template x-if="sum.kind === 'texto'">
            <div><x-sv.term-cloud terms="sum.terms" samples="sum.samples" /></div>
        </template>
    </div>
</section>
