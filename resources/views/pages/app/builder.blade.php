@php($questionTypes = [
    'texto-curto' => ['icon' => 'type', 'color' => '#465fff'],
    'texto-longo' => ['icon' => 'align-left', 'color' => '#7592ff'],
    'escolha-unica' => ['icon' => 'circle-dot', 'color' => '#12b76a'],
    'multipla-escolha' => ['icon' => 'check-square', 'color' => '#039855'],
    'escala' => ['icon' => 'sliders', 'color' => '#f79009'],
    'nps' => ['icon' => 'gauge', 'color' => '#f04438'],
    'data' => ['icon' => 'calendar', 'color' => '#0ba5ec'],
    'email' => ['icon' => 'mail', 'color' => '#026aa2'],
    'numero' => ['icon' => 'hash', 'color' => '#dc6803'],
    'matriz' => ['icon' => 'table', 'color' => '#2a31d8'],
])
@php($colors = ['#465fff', '#12b76a', '#f79009', '#f04438', '#0ba5ec', '#7592ff', '#2a31d8', '#039855'])
@php($covers = ['atendimento', 'mercado', 'evento', 'time', 'conceito', 'workshop'])
@php($actions = ['pular-para', 'mostrar', 'esconder'])

<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="builderPage({{ $surveyId }})">
        <template x-if="!survey">
            <div class="surface-card rounded-2xl border">
                <x-ui.empty-state icon="clipboard-list" titleKey="builder.notFoundTitle" descKey="builder.notFoundDesc">
                    <x-slot:action>
                        <a href="{{ route('app.forms') }}"
                            class="inline-flex h-10 items-center rounded-lg bg-brand-500 px-4 text-sm font-medium text-white"
                            x-text="$t('builder.backToForms')"></a>
                    </x-slot:action>
                </x-ui.empty-state>
            </div>
        </template>

        <template x-if="survey">
            <div>
                <x-app.page-header titleText="survey.title" subtitle="builder.subtitle"
                    :crumbs="[
                        ['labelKey' => 'appNav.forms', 'href' => route('app.forms'), 'icon' => 'clipboard-list'],
                        ['labelExpr' => 'survey.title'],
                    ]">
                    <x-slot:action>
                        <div class="flex flex-wrap items-center gap-2">
                            <x-sv.status-pill status="survey.status" />
                            <a :href="`{{ url('/f') }}/${survey.slug}`"
                                class="inline-flex h-10 items-center gap-2 rounded-lg border border-themed px-4 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                                <x-icon name="eye" :size="16" />
                                <span x-text="$t('builder.openPublic')"></span>
                            </a>
                            <a :href="`{{ url('/app/formularios') }}/${survey.id}/respostas`"
                                class="inline-flex h-10 items-center gap-2 rounded-lg border border-themed px-4 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                                <x-icon name="chart" :size="16" />
                                <span x-text="$t('forms.results')"></span>
                            </a>
                            <template x-if="survey.status === 'publicado'">
                                <button type="button" @click="$store.survey.closeSurvey(survey.id); $store.ui.notifySuccess($t('forms.closed'))"
                                    class="inline-flex h-10 items-center gap-2 rounded-lg border border-themed px-4 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                                    <x-icon name="lock" :size="16" />
                                    <span x-text="$t('forms.close')"></span>
                                </button>
                            </template>
                            <template x-if="survey.status !== 'publicado'">
                                <button type="button" @click="$store.survey.publishSurvey(survey.id); $store.ui.notifySuccess($t('forms.published'))"
                                    class="inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                                    <x-icon name="rocket" :size="16" />
                                    <span x-text="$t('forms.publish')"></span>
                                </button>
                            </template>
                        </div>
                    </x-slot:action>
                </x-app.page-header>

                <p class="mb-5 flex items-center gap-2 text-xs text-muted">
                    <x-icon name="check-circle" :size="14" class="text-success-500" />
                    <span x-text="$t('builder.autosave')"></span>
                </p>

                <x-ui.tabs model="tab" :tabs="[
                    ['labelKey' => 'builder.tabs.questions', 'icon' => 'list'],
                    ['labelKey' => 'builder.tabs.logic', 'icon' => 'git-branch'],
                    ['labelKey' => 'builder.tabs.appearance', 'icon' => 'palette'],
                    ['labelKey' => 'builder.tabs.share', 'icon' => 'share'],
                ]" />

                <div class="pt-5 text-sm text-body">
                    {{-- Aba Perguntas --}}
                    <div x-show="tab === 0" x-cloak class="grid gap-6 xl:grid-cols-12">
                        <div class="min-w-0 xl:col-span-5">
                            <div class="flex items-center justify-between gap-3">
                                <h2 class="text-base font-semibold text-heading"
                                    x-text="$t('builder.questionsCount', { count: questions.length })"></h2>
                                <button type="button" @click="adding = !adding"
                                    class="inline-flex h-9 items-center gap-1.5 rounded-lg bg-brand-500 px-3.5 text-xs font-medium text-white transition hover:bg-brand-600">
                                    <template x-if="adding"><x-icon name="x" :size="14" /></template>
                                    <template x-if="!adding"><x-icon name="plus" :size="14" /></template>
                                    <span x-text="$t(adding ? 'common.close' : 'builder.addQuestion')"></span>
                                </button>
                            </div>

                            <div x-show="adding" x-cloak class="surface-card mt-4 grid gap-2 rounded-2xl border p-4 sm:grid-cols-2">
                                @foreach ($questionTypes as $type => $meta)
                                    <button type="button" @click="addOfType('{{ $type }}')"
                                        class="flex min-w-0 items-center gap-2.5 rounded-xl border border-themed px-3 py-2.5 text-left transition hover:border-brand-300">
                                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-white"
                                            style="background-color: {{ $meta['color'] }}">
                                            <x-icon name="{{ $meta['icon'] }}" :size="15" />
                                        </span>
                                        <span class="min-w-0">
                                            <span class="block truncate text-sm font-medium text-heading" x-text="$t('questionTypes.{{ $type }}')"></span>
                                            <span class="block truncate text-[11px] text-muted" x-text="$t('questionTypeHints.{{ $type }}')"></span>
                                        </span>
                                    </button>
                                @endforeach
                            </div>

                            <p class="mt-4 flex items-start gap-2 text-xs text-muted">
                                <x-icon name="grip" :size="14" class="mt-0.5 shrink-0" />
                                <span x-text="$t('builder.dragHint')"></span>
                            </p>

                            <div class="mt-3">
                                <template x-if="questions.length === 0">
                                    <div class="surface-card rounded-2xl border">
                                        <x-ui.empty-state icon="clipboard-list" titleKey="builder.emptyTitle" descKey="builder.emptyDesc">
                                            <x-slot:action>
                                                <button type="button" @click="adding = true"
                                                    class="inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white">
                                                    <x-icon name="plus" :size="16" />
                                                    <span x-text="$t('builder.addQuestion')"></span>
                                                </button>
                                            </x-slot:action>
                                        </x-ui.empty-state>
                                    </div>
                                </template>
                                <template x-if="questions.length > 0">
                                    <x-sv.question-list questions="questions" selectedId="selectedId" conditional="conditional"
                                        select="selectedId = id" move="moveQuestion(from, to)"
                                        remove="removeQuestion(id)" duplicate="duplicateQuestion(id)" />
                                </template>
                            </div>
                        </div>

                        <div class="min-w-0 xl:col-span-7">
                            <template x-if="selected">
                                <div class="grid gap-6 lg:grid-cols-2 xl:grid-cols-1 2xl:grid-cols-2">
                                    <div class="surface-card min-w-0 rounded-2xl border p-5 md:p-6">
                                        <h2 class="mb-5 text-base font-semibold text-heading" x-text="$t('builder.editorTitle')"></h2>
                                        <x-sv.question-editor question="selected" change="updateSelected(patch)"
                                            remove="removeQuestion(selected.id)" />
                                    </div>

                                    <div class="min-w-0">
                                        <div class="surface-card min-w-0 rounded-2xl border p-5 md:p-6">
                                            <div class="mb-5 flex items-center justify-between gap-3">
                                                <h2 class="text-base font-semibold text-heading" x-text="$t('builder.previewTitle')"></h2>
                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-success-50 px-2.5 py-1 text-[11px] font-medium text-success-700 dark:bg-success-500/15 dark:text-success-500">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-success-500"></span>
                                                    <span x-text="$t('builder.previewLive')"></span>
                                                </span>
                                            </div>

                                            <div class="mb-6">
                                                <x-sv.progress-bar current="previewIndex + 1" total="questions.length"
                                                    percent="previewPercent" color="survey.color" />
                                            </div>

                                            <x-sv.question-renderer question="selected" value="previewValue"
                                                set="previewValue = v" color="survey.color" />

                                            <p class="mt-6 border-t border-themed pt-4 text-xs text-muted" x-text="$t('builder.previewHint')"></p>
                                        </div>
                                    </div>
                                </div>
                            </template>
                            <template x-if="!selected">
                                <div class="surface-card rounded-2xl border">
                                    <x-ui.empty-state icon="edit" titleKey="builder.selectTitle" descKey="builder.selectDesc" />
                                </div>
                            </template>
                        </div>
                    </div>

                    {{-- Aba Lógica --}}
                    <div x-show="tab === 1" x-cloak>
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div class="max-w-2xl">
                                <h2 class="text-base font-semibold text-heading" x-text="$t('logic.title')"></h2>
                                <p class="mt-1 text-sm text-muted" x-text="$t('logic.subtitle')"></p>
                            </div>
                            <button type="button" @click="$store.survey.addRule(survey.id)" :disabled="questions.length < 2"
                                class="inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600 disabled:opacity-50">
                                <x-icon name="plus" :size="16" />
                                <span x-text="$t('logic.addRule')"></span>
                            </button>
                        </div>

                        <div class="mt-5 grid gap-3 sm:grid-cols-3">
                            @foreach ($actions as $action)
                                <div class="rounded-xl border border-dashed border-themed p-4">
                                    <p class="text-sm font-medium text-heading" x-text="$t('logic.actions.{{ $action }}')"></p>
                                    <p class="mt-1 text-xs text-muted" x-text="$t('logic.actionHints.{{ $action }}')"></p>
                                </div>
                            @endforeach
                        </div>

                        <template x-if="survey.logic.length === 0">
                            <div class="surface-card mt-6 rounded-2xl border">
                                <x-ui.empty-state icon="git-branch" titleKey="logic.emptyTitle" descKey="logic.emptyDesc" />
                            </div>
                        </template>
                        <template x-if="survey.logic.length > 0">
                            <ul class="mt-6 flex flex-col gap-3">
                                <template x-for="rule in survey.logic" :key="rule.id">
                                    <x-sv.logic-rule-row rule="rule" questions="questions"
                                        change="$store.survey.updateRule(survey.id, rule.id, patch)"
                                        remove="$store.survey.removeRule(survey.id, rule.id); $store.ui.notifySuccess($t('logic.ruleRemoved'))" />
                                </template>
                            </ul>
                        </template>
                    </div>

                    {{-- Aba Aparência --}}
                    <div x-show="tab === 2" x-cloak class="grid gap-6 lg:grid-cols-3">
                        <div class="surface-card min-w-0 rounded-2xl border p-5 md:p-6 lg:col-span-2">
                            <h2 class="text-base font-semibold text-heading" x-text="$t('appearance.title')"></h2>
                            <p class="mt-1 text-sm text-muted" x-text="$t('appearance.subtitle')"></p>

                            <div class="mt-6 flex flex-col gap-5">
                                <div>
                                    <label class="mb-1.5 block text-sm font-medium text-heading" for="s-title" x-text="$t('appearance.formTitle')"></label>
                                    <input id="s-title" :value="survey.title" @input="patchSurvey({ title: $event.target.value })"
                                        class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                                </div>

                                <div>
                                    <label class="mb-1.5 block text-sm font-medium text-heading" for="s-desc" x-text="$t('appearance.description')"></label>
                                    <textarea id="s-desc" rows="3" :value="survey.description" @input="patchSurvey({ description: $event.target.value })"
                                        class="focus-ring w-full resize-y rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body"></textarea>
                                </div>

                                <div>
                                    <p class="mb-2 block text-sm font-medium text-heading" x-text="$t('appearance.color')"></p>
                                    <div class="flex flex-wrap items-center gap-2">
                                        @foreach ($colors as $color)
                                            <button type="button" aria-label="{{ $color }}" @click="patchSurvey({ color: '{{ $color }}' })"
                                                class="h-9 w-9 rounded-full border-2 transition"
                                                style="background-color: {{ $color }}"
                                                :class="survey.color === '{{ $color }}' ? 'border-heading scale-110' : 'border-transparent'"></button>
                                        @endforeach
                                        <input type="color" :value="survey.color" @input="patchSurvey({ color: $event.target.value })"
                                            :aria-label="$t('appearance.customColor')" class="h-9 w-12" />
                                    </div>
                                </div>

                                <div>
                                    <p class="mb-2 block text-sm font-medium text-heading" x-text="$t('appearance.cover')"></p>
                                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                                        @foreach ($covers as $seed)
                                            <button type="button" @click="patchSurvey({ coverSeed: '{{ $seed }}' })"
                                                class="relative overflow-hidden rounded-xl border-2 transition"
                                                :class="survey.coverSeed === '{{ $seed }}' ? 'border-brand-500' : 'border-transparent hover:border-brand-200'">
                                                <img src="{{ \App\Support\SvData::image($seed, 320, 160) }}" alt="" loading="lazy" class="h-20 w-full object-cover" />
                                                <template x-if="survey.coverSeed === '{{ $seed }}'">
                                                    <span class="absolute top-1.5 right-1.5 flex h-6 w-6 items-center justify-center rounded-full bg-brand-500 text-white">
                                                        <x-icon name="check" :size="13" :strokeWidth="3" />
                                                    </span>
                                                </template>
                                            </button>
                                        @endforeach
                                    </div>
                                </div>

                                <div>
                                    <label class="mb-1.5 block text-sm font-medium text-heading" for="s-thanks" x-text="$t('appearance.thankYou')"></label>
                                    <textarea id="s-thanks" rows="3" :value="survey.thankYou" @input="patchSurvey({ thankYou: $event.target.value })"
                                        class="focus-ring w-full resize-y rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body"></textarea>
                                    <p class="mt-1.5 text-xs text-muted" x-text="$t('appearance.thankYouHint')"></p>
                                </div>
                            </div>
                        </div>

                        <div class="surface-card min-w-0 rounded-2xl border p-5 md:p-6">
                            <h2 class="text-base font-semibold text-heading" x-text="$t('appearance.previewTitle')"></h2>
                            <div class="mt-4 overflow-hidden rounded-2xl border border-themed">
                                <img :src="$img(survey.coverSeed, 640, 280)" alt="" class="h-28 w-full object-cover" />
                                <div class="p-4">
                                    <p class="text-sm font-semibold break-words text-heading" x-text="survey.title"></p>
                                    <p class="mt-1 line-clamp-3 text-xs text-muted" x-text="survey.description"></p>
                                    <span class="mt-4 flex h-10 items-center justify-center rounded-lg text-xs font-medium text-white"
                                        :style="`background-color: ${survey.color}`" x-text="$t('fill.start')"></span>
                                </div>
                            </div>
                            <p class="mt-4 text-xs text-muted" x-text="$t('appearance.previewHint')"></p>
                        </div>
                    </div>

                    {{-- Aba Compartilhar --}}
                    <div x-show="tab === 3" x-cloak>
                        <x-sv.share-box survey="survey" />
                    </div>
                </div>
            </div>
        </template>
    </div>

    @push('scripts')
        <script>
            function builderPage(surveyId) {
                return {
                    surveyId,
                    tab: 0,
                    selectedId: null,
                    adding: false,
                    previewValue: undefined,

                    init() {
                        this.syncSelection();
                        this.$watch('questions', () => this.syncSelection());
                        this.$watch('selectedId', () => {
                            this.previewValue = undefined;
                        });
                    },

                    get survey() {
                        return $store.survey.surveyById(this.surveyId);
                    },
                    get questions() {
                        return this.survey ? window.SV.ordered(this.survey.questions) : [];
                    },
                    get selected() {
                        return this.questions.find((q) => q.id === this.selectedId) || null;
                    },
                    get conditional() {
                        return this.survey ? [...window.SV.conditionalIds(this.survey.logic)] : [];
                    },
                    get previewIndex() {
                        return Math.max(0, this.questions.findIndex((q) => q.id === this.selectedId));
                    },
                    get previewPercent() {
                        const at = this.questions.findIndex((q) => q.id === this.selectedId);
                        return Math.round((Math.max(0, at) / Math.max(1, this.questions.length)) * 100);
                    },

                    syncSelection() {
                        if (!this.survey) return;
                        if (!this.selectedId || !this.questions.some((q) => q.id === this.selectedId)) {
                            this.selectedId = this.questions.length ? this.questions[0].id : null;
                        }
                    },

                    addOfType(type) {
                        const created = $store.survey.addQuestion(this.survey.id, type);
                        this.adding = false;
                        if (created) {
                            this.selectedId = created.id;
                            $store.ui.notifySuccess($t('builder.questionAdded'));
                        }
                    },
                    updateSelected(patch) {
                        $store.survey.updateQuestion(this.survey.id, this.selectedId, patch);
                    },
                    moveQuestion(from, to) {
                        $store.survey.moveQuestion(this.survey.id, from, to);
                    },
                    removeQuestion(id) {
                        $store.survey.removeQuestion(this.survey.id, id);
                        this.syncSelection();
                        $store.ui.notifySuccess($t('builder.questionRemoved'));
                    },
                    duplicateQuestion(id) {
                        $store.survey.duplicateQuestion(this.survey.id, id);
                        $store.ui.notifySuccess($t('builder.questionDuplicated'));
                    },
                    patchSurvey(patch) {
                        $store.survey.updateSurvey(this.survey.id, patch);
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
