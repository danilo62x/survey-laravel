@props([
    'terms' => 'summary.terms',
    'samples' => 'summary.samples',
])
{{-- Termos frequentes + amostras — o "gráfico" das perguntas de texto livre.
     Espelha survey/react sv/TermCloud.tsx. --}}
<div x-data="{
        get terms() { return {{ $terms }} || []; },
        get samples() { return {{ $samples }} || []; },
        get max() { return Math.max(...this.terms.map((t) => t.count), 1); },
    }">
    <template x-if="terms.length === 0 && samples.length === 0">
        <p class="text-sm text-muted" x-text="$t('results.noAnswers')"></p>
    </template>

    <template x-if="terms.length > 0">
        <div>
            <p class="text-xs font-medium tracking-wide text-muted uppercase" x-text="$t('results.topTerms')"></p>
            <div class="mt-3 flex flex-wrap gap-2">
                <template x-for="term in terms" :key="term.term">
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-themed px-3 py-1"
                        :style="`font-size: ${12 + Math.round((term.count / max) * 5)}px; background-color: rgba(70, 95, 255, ${0.06 + (term.count / max) * 0.16})`">
                        <span class="text-body" x-text="term.term"></span>
                        <span class="text-xs tabular-nums text-muted" x-text="term.count"></span>
                    </span>
                </template>
            </div>
        </div>
    </template>

    <template x-if="samples.length > 0">
        <div>
            <p class="mt-6 text-xs font-medium tracking-wide text-muted uppercase" x-text="$t('results.samples')"></p>
            <ul class="mt-3 flex flex-col gap-2">
                <template x-for="(sample, i) in samples" :key="i">
                    <li class="rounded-xl border border-themed px-4 py-3 text-sm break-words text-body"
                        x-text="`“${sample}”`"></li>
                </template>
            </ul>
        </div>
    </template>
</div>
