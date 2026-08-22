<x-layout.public :pageTitle="$pageTitle ?? null">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16" x-data="publicTemplatesPage()">
        <header class="max-w-2xl">
            <p class="text-sm font-semibold tracking-wider text-brand-500 uppercase" x-text="$t('templates.eyebrow')"></p>
            <h1 class="mt-2 text-title-sm font-bold text-heading sm:text-title-md" x-text="$t('templates.publicTitle')"></h1>
            <p class="mt-3 text-muted" x-text="$t('templates.publicSubtitle')"></p>
        </header>

        <div class="mt-8 max-w-md">
            <div class="relative">
                <span class="pointer-events-none absolute top-1/2 left-3 -translate-y-1/2 text-muted">
                    <x-icon name="search" :size="16" />
                </span>
                <input x-model="term" data-i18n-ph="templates.searchPlaceholder" :placeholder="$t('templates.searchPlaceholder')"
                    class="focus-ring surface-card w-full rounded-xl border py-2.5 pr-3 pl-9 text-sm text-body" />
            </div>
        </div>

        <template x-if="filtered.length === 0">
            <div>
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
            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <template x-for="template in filtered" :key="template.id">
                    <div :id="template.slug">
                        <x-sv.template-card template="template" actionLabel="$t('templates.preview')" action="preview = template" />
                    </div>
                </template>
            </div>
        </template>

        <section class="mt-14 overflow-hidden rounded-3xl border border-themed bg-brand-500 px-6 py-10 text-center sm:px-10">
            <h2 class="text-title-sm font-bold text-white" x-text="$t('templates.ctaTitle')"></h2>
            <p class="mx-auto mt-3 max-w-xl text-sm text-white/80" x-text="$t('templates.ctaDesc')"></p>
            <a href="{{ route('register') }}"
                class="mt-6 inline-flex h-12 items-center gap-2 rounded-xl bg-white px-6 text-sm font-medium text-brand-600 transition hover:bg-brand-50">
                <x-icon name="plus" :size="18" />
                <span x-text="$t('templates.ctaButton')"></span>
            </a>
        </section>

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
                <a href="{{ route('register') }}"
                    class="flex h-10 items-center rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600"
                    x-text="$t('templates.useTemplate')"></a>
            </x-slot:footer>
        </x-ui.modal>
    </div>

    @push('scripts')
        <script>
            function publicTemplatesPage() {
                return {
                    term: '',
                    preview: null,
                    init() {
                        // Vindo da home com #slug, o modelo já abre em prévia.
                        const slug = window.location.hash.replace('#', '');
                        if (!slug) return;
                        const found = $store.survey.templates.find((t) => t.slug === slug);
                        if (found) this.preview = found;
                    },
                    get filtered() {
                        const needle = this.term.trim().toLowerCase();
                        return $store.survey.templates.filter((tpl) =>
                            `${tpl.name} ${tpl.objective}`.toLowerCase().includes(needle)
                        );
                    },
                };
            }
        </script>
    @endpush
</x-layout.public>
