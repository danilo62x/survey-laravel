@props([
    'stats' => 'row',
])
{{-- Cartão de formulário com os números já calculados.
     Espelha survey/react sv/SurveyCard.tsx. --}}
<article class="surface-card flex flex-col overflow-hidden rounded-2xl border shadow-theme-sm transition hover:shadow-theme-md"
    x-data="{ get scRow() { return {{ $stats }}; }, get scSurvey() { return ({{ $stats }}).survey; } }">
    <a :href="`{{ url('/app/formularios') }}/${scSurvey.id}`" class="relative block h-32 overflow-hidden">
        <img :src="$img(scSurvey.coverSeed, 640, 320)" alt="" loading="lazy"
            class="h-full w-full object-cover transition duration-300 hover:scale-105" />
        <span class="absolute top-3 left-3">
            <x-sv.status-pill status="scSurvey.status" />
        </span>
    </a>

    <div class="flex min-w-0 flex-1 flex-col p-5">
        <h3 class="text-base font-semibold break-words text-heading" x-text="scSurvey.title"></h3>
        <p class="mt-1.5 line-clamp-2 text-sm text-muted" x-text="scSurvey.description"></p>

        <dl class="mt-4 grid grid-cols-3 gap-2 text-center">
            <div class="min-w-0 rounded-lg bg-gray-50 px-2 py-2 dark:bg-gray-800/60">
                <dt class="truncate text-[11px] text-muted" x-text="$t('forms.responses')"></dt>
                <dd class="text-sm font-semibold text-heading" x-text="scRow.responses"></dd>
            </div>
            <div class="min-w-0 rounded-lg bg-gray-50 px-2 py-2 dark:bg-gray-800/60">
                <dt class="truncate text-[11px] text-muted" x-text="$t('forms.completion')"></dt>
                <dd class="text-sm font-semibold text-heading" x-text="Math.round(scRow.completionRate * 100) + '%'"></dd>
            </div>
            <div class="min-w-0 rounded-lg bg-gray-50 px-2 py-2 dark:bg-gray-800/60">
                <dt class="truncate text-[11px] text-muted" x-text="$t('forms.nps')"></dt>
                <dd class="text-sm font-semibold text-heading" x-text="scRow.nps === null ? '—' : scRow.nps"></dd>
            </div>
        </dl>

        <div class="mt-5 flex flex-wrap items-center gap-2">
            <a :href="`{{ url('/app/formularios') }}/${scSurvey.id}`"
                class="inline-flex h-9 items-center gap-1.5 rounded-lg border border-themed px-3 text-xs font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                <x-icon name="edit" :size="14" />
                <span x-text="$t('forms.edit')"></span>
            </a>
            <a :href="`{{ url('/app/formularios') }}/${scSurvey.id}/respostas`"
                class="inline-flex h-9 items-center gap-1.5 rounded-lg border border-themed px-3 text-xs font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                <x-icon name="chart" :size="14" />
                <span x-text="$t('forms.results')"></span>
            </a>
            <template x-if="scSurvey.status === 'publicado'">
                <a :href="`{{ url('/f') }}/${scSurvey.slug}`"
                    class="inline-flex h-9 items-center gap-1.5 rounded-lg px-3 text-xs font-medium text-brand-600 transition hover:bg-brand-50 dark:text-brand-400 dark:hover:bg-brand-500/10">
                    <x-icon name="external-link" :size="14" />
                    <span x-text="$t('forms.open')"></span>
                </a>
            </template>
        </div>
    </div>
</article>
