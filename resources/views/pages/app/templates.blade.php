<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="templatesLibraryPage()">
        <x-app.page-header title="templates.libraryTitle" subtitle="templates.librarySubtitle" />

        <div class="mb-6 max-w-md">
            <div class="relative">
                <span class="pointer-events-none absolute top-1/2 left-3 -translate-y-1/2 text-muted">
                    <x-icon name="search" :size="16" />
                </span>
                <input x-model="term" data-i18n-ph="templates.searchPlaceholder" :placeholder="$t('templates.searchPlaceholder')"
                    class="focus-ring surface-card w-full rounded-xl border py-2.5 pr-3 pl-9 text-sm text-body" />
            </div>
        </div>

        <template x-if="filtered.length === 0">
            <div class="surface-card rounded-2xl border">
                <x-ui.empty-state icon="layers" titleKey="templates.emptyTitle" descKey="templates.emptyDesc">
                    <x-slot:action>
                        <button type="button" @click="term = ''"
                            class="inline-flex h-10 items-center rounded-lg border border-themed px-4 text-sm font-medium text-body"
                            x-text="$t('common.clearFilters')"></button>
                    </x-slot:action>
                </x-ui.empty-state>
            </div>
        </template>

        <template x-if="filtered.length > 0">
            <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
                <template x-for="template in filtered" :key="template.id">
                    <div class="flex flex-col gap-2">
                        <x-sv.template-card template="template" actionLabel="$t('templates.use')" action="use(template)" />
                        <button type="button" @click="preview = template"
                            class="inline-flex h-9 items-center justify-center gap-1.5 rounded-lg border border-themed text-xs font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                            <x-icon name="eye" :size="14" />
                            <span x-text="$t('templates.preview')"></span>
                        </button>
                    </div>
                </template>
            </div>
        </template>

        <x-ui.modal open="preview !== null" close="preview = null" title="preview ? preview.name : ''"
            subtitle="preview ? preview.objective : ''" size="xl">
            <template x-if="preview">
                <div class="flex flex-col gap-8">
                    <template x-for="(question, index) in window.SV.ordered(preview.questions)" :key="question.id">
                        <div class="min-w-0 border-b border-themed pb-6 last:border-0 last:pb-0">
                            <p class="mb-2 text-xs text-muted"
                                x-text="$t('results.questionNumber', { index: index + 1 }) + ' · ' + $t('questionTypes.' + question.type)"></p>
                            <x-sv.question-renderer question="question" value="undefined" set="" color="preview.color" preview="true" />
                        </div>
                    </template>
                </div>
            </template>
            <x-slot:footer>
                <button type="button" @click="preview = null"
                    class="h-10 rounded-lg border border-themed px-4 text-sm font-medium text-body" x-text="$t('common.close')"></button>
                <button type="button" @click="if (preview) use(preview); preview = null"
                    class="h-10 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600"
                    x-text="$t('templates.use')"></button>
            </x-slot:footer>
        </x-ui.modal>
    </div>

    @push('scripts')
        <script>
            function templatesLibraryPage() {
                return {
                    term: '',
                    preview: null,
                    get filtered() {
                        const needle = this.term.trim().toLowerCase();
                        return $store.survey.templates.filter((tpl) =>
                            `${tpl.name} ${tpl.objective}`.toLowerCase().includes(needle)
                        );
                    },
                    use(template) {
                        const created = $store.survey.createFromTemplate(template.id);
                        if (created) {
                            $store.ui.notifySuccess($t('templates.created', { name: template.name }));
                            window.location.href = `{{ url('/app/formularios') }}/${created.id}`;
                        }
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
