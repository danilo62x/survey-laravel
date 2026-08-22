@php($sources = ['link', 'email', 'qr', 'incorporado'])

<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="resultsPage({{ $surveyId }})">
        <template x-if="!survey">
            <div class="surface-card rounded-2xl border">
                <x-ui.empty-state icon="chart" titleKey="builder.notFoundTitle" descKey="builder.notFoundDesc">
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
                <x-app.page-header title="results.title" subtitleText="survey.title"
                    :crumbs="[
                        ['labelKey' => 'appNav.forms', 'href' => route('app.forms'), 'icon' => 'clipboard-list'],
                        ['labelExpr' => 'survey.title'],
                        ['labelKey' => 'results.title'],
                    ]">
                    <x-slot:action>
                        <div class="flex flex-wrap items-center gap-2">
                            <a :href="`{{ url('/app/formularios') }}/${survey.id}`"
                                class="inline-flex h-10 items-center gap-2 rounded-lg border border-themed px-4 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                                <x-icon name="edit" :size="16" />
                                <span x-text="$t('forms.edit')"></span>
                            </a>
                            <button type="button" @click="exportCsv()" :disabled="filtered.length === 0"
                                class="inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600 disabled:opacity-50">
                                <x-icon name="download" :size="16" />
                                <span x-text="$t('results.export')"></span>
                            </button>
                        </div>
                    </x-slot:action>
                </x-app.page-header>

                <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <x-sv.kpi-card titleKey="results.kpi.total" value="responses.length" icon="inbox" accent="brand"
                        hint="$t('results.kpi.totalHint', { views: survey.views })" />
                    <x-sv.kpi-card titleKey="results.kpi.completion" value="Math.round(rate * 100) + '%'" icon="check-circle"
                        accent="success" hint="$t('results.kpi.completionHint', { count: completedCount })" />
                    <x-sv.kpi-card titleKey="results.kpi.time" value="responses.length ? seconds(avg) : '—'" icon="clock"
                        accent="warning" hint="$t('results.kpi.timeHint')" />
                    <x-sv.kpi-card titleKey="results.kpi.nps" value="nps ? nps.score : '—'" icon="gauge" accent="info"
                        hint="nps ? $t('results.kpi.npsHint', { count: nps.total }) : $t('results.kpi.npsNone')" />
                </div>

                <div class="mt-6">
                    <x-ui.tabs model="tab" :tabs="[
                        ['labelKey' => 'results.tabs.summary', 'icon' => 'pie-chart'],
                        ['labelKey' => 'results.tabs.individual', 'icon' => 'list'],
                    ]" />

                    <div class="pt-5 text-sm text-body">
                        {{-- Resumo --}}
                        <div x-show="tab === 0" x-cloak>
                            <template x-if="responses.length === 0">
                                <div class="surface-card rounded-2xl border">
                                    <x-ui.empty-state icon="inbox" titleKey="results.emptyTitle" descKey="results.emptyDesc" />
                                </div>
                            </template>
                            <template x-if="responses.length > 0">
                                <div class="flex flex-col gap-5">
                                    <template x-for="(summary, index) in summaries" :key="summary.question.id">
                                        <div><x-sv.question-summary-card summary="summary" index="index" color="survey.color" /></div>
                                    </template>
                                </div>
                            </template>
                        </div>

                        {{-- Individuais --}}
                        <div x-show="tab === 1" x-cloak>
                            <x-ui.filter-bar search="term" searchPlaceholderKey="results.searchPlaceholder">
                                <label class="flex items-center gap-2 text-sm text-muted">
                                    <span class="whitespace-nowrap" x-text="$t('results.source')"></span>
                                    <select x-model="source" @change="page = 1"
                                        class="focus-ring rounded-lg border border-themed bg-transparent px-3 py-2 text-sm text-body">
                                        <option value="all" x-text="$t('common.all')"></option>
                                        @foreach ($sources as $s)
                                            <option value="{{ $s }}" x-text="$t('sources.{{ $s }}')"></option>
                                        @endforeach
                                    </select>
                                </label>
                                <label class="flex items-center gap-2 text-sm text-muted">
                                    <span class="whitespace-nowrap" x-text="$t('results.status')"></span>
                                    <select x-model="onlyCompleted" @change="page = 1"
                                        class="focus-ring rounded-lg border border-themed bg-transparent px-3 py-2 text-sm text-body">
                                        <option value="all" x-text="$t('common.all')"></option>
                                        <option value="yes" x-text="$t('results.completed')"></option>
                                        <option value="no" x-text="$t('results.partial')"></option>
                                    </select>
                                </label>
                            </x-ui.filter-bar>

                            <template x-if="filtered.length === 0">
                                <div class="surface-card rounded-2xl border">
                                    <x-ui.empty-state icon="inbox" titleKey="results.emptyFilterTitle" descKey="results.emptyFilterDesc">
                                        <x-slot:action>
                                            <button type="button" @click="term = ''; source = 'all'; onlyCompleted = 'all'"
                                                class="inline-flex h-10 items-center rounded-lg border border-themed px-4 text-sm font-medium text-body"
                                                x-text="$t('common.clearFilters')"></button>
                                        </x-slot:action>
                                    </x-ui.empty-state>
                                </div>
                            </template>

                            <template x-if="filtered.length > 0">
                                <div>
                                    <div class="surface-card overflow-hidden rounded-2xl border">
                                        <div class="overflow-x-auto">
                                            <table class="w-full min-w-[48rem] text-left text-sm">
                                                <thead>
                                                    <tr class="border-b border-themed">
                                                        <th class="px-5 py-3 font-medium text-muted">#</th>
                                                        <th class="px-5 py-3 font-medium text-muted" x-text="$t('results.respondent')"></th>
                                                        <th class="px-5 py-3 font-medium text-muted" x-text="$t('results.date')"></th>
                                                        <th class="px-5 py-3 font-medium text-muted" x-text="$t('results.source')"></th>
                                                        <th class="px-5 py-3 text-right font-medium text-muted" x-text="$t('results.duration')"></th>
                                                        <th class="px-5 py-3 font-medium text-muted" x-text="$t('results.status')"></th>
                                                        <th class="px-5 py-3 text-right font-medium text-muted" x-text="$t('common.actions')"></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <template x-for="response in pageRows" :key="response.id">
                                                        <tr class="border-b border-themed last:border-0 hover:bg-gray-50 dark:hover:bg-white/5">
                                                            <td class="px-5 py-3 tabular-nums text-muted" x-text="response.id"></td>
                                                            <td class="max-w-[16rem] px-5 py-3">
                                                                <div class="flex min-w-0 items-center gap-2.5">
                                                                    <template x-if="contactOf(response)">
                                                                        <span class="flex min-w-0 items-center gap-2.5">
                                                                            <x-ui.avatar src="contactOf(response).avatar" name="contactOf(response).name" size="xs" />
                                                                            <span class="min-w-0">
                                                                                <span class="block truncate text-sm text-heading" x-text="contactOf(response).name"></span>
                                                                                <span class="block truncate text-xs text-muted" x-text="contactOf(response).email"></span>
                                                                            </span>
                                                                        </span>
                                                                    </template>
                                                                    <template x-if="!contactOf(response)">
                                                                        <span class="text-muted" x-text="$t('results.anonymous')"></span>
                                                                    </template>
                                                                </div>
                                                            </td>
                                                            <td class="px-5 py-3 text-muted" x-text="$datetime(response.at)"></td>
                                                            <td class="px-5 py-3"><x-sv.source-badge source="response.source" /></td>
                                                            <td class="px-5 py-3 text-right tabular-nums text-body" x-text="seconds(response.durationSec)"></td>
                                                            <td class="px-5 py-3">
                                                                <template x-if="response.completed">
                                                                    <x-ui.badge color="success" :dot="true"><span x-text="$t('results.completed')"></span></x-ui.badge>
                                                                </template>
                                                                <template x-if="!response.completed">
                                                                    <x-ui.badge color="warning" :dot="true"><span x-text="$t('results.partial')"></span></x-ui.badge>
                                                                </template>
                                                            </td>
                                                            <td class="px-5 py-3 text-right">
                                                                <button type="button" @click="selected = response"
                                                                    class="inline-flex h-9 items-center gap-1.5 rounded-lg border border-themed px-3 text-xs font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                                                                    <x-icon name="eye" :size="14" />
                                                                    <span x-text="$t('results.view')"></span>
                                                                </button>
                                                            </td>
                                                        </tr>
                                                    </template>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <div class="mt-5">
                                        <x-ui.pagination page="page" totalPages="totalPages" change="page = n" />
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <x-sv.response-drawer open="selected !== null" close="selected = null" survey="survey" response="selected" />
            </div>
        </template>
    </div>

    @push('scripts')
        <script>
            function resultsPage(surveyId) {
                return {
                    surveyId,
                    tab: 0,
                    page: 1,
                    pageSize: 10,
                    source: 'all',
                    onlyCompleted: 'all',
                    term: '',
                    selected: null,

                    get survey() {
                        return $store.survey.surveyById(this.surveyId);
                    },
                    get responses() {
                        return this.survey ? window.SV.responsesOf($store.survey.responses, this.survey.id) : [];
                    },
                    get summaries() {
                        return this.survey ? window.SV.summarizeSurvey(this.survey, this.responses) : [];
                    },
                    get nps() {
                        return this.survey ? window.SV.surveyNps(this.survey, this.responses) : null;
                    },
                    get rate() {
                        return window.SV.completionRate(this.responses);
                    },
                    get avg() {
                        return window.SV.averageSeconds(this.responses);
                    },
                    get completedCount() {
                        return this.responses.filter((r) => r.completed).length;
                    },
                    get filtered() {
                        const needle = this.term.trim().toLowerCase();
                        return this.responses
                            .filter((r) => (this.source === 'all' ? true : r.source === this.source))
                            .filter((r) =>
                                this.onlyCompleted === 'all' ? true : this.onlyCompleted === 'yes' ? r.completed : !r.completed
                            )
                            .filter((r) => {
                                if (!needle) return true;
                                const contact = $store.survey.contactById(r.contactId);
                                const haystack = [
                                    contact ? contact.name : '',
                                    contact ? contact.email : '',
                                    ...r.answers.map((a) => window.SV.answerToText(a.value)),
                                ]
                                    .join(' ')
                                    .toLowerCase();
                                return haystack.includes(needle);
                            })
                            .sort((a, b) => b.at.localeCompare(a.at));
                    },
                    get totalPages() {
                        return Math.max(1, Math.ceil(this.filtered.length / this.pageSize));
                    },
                    get pageRows() {
                        return this.filtered.slice((this.page - 1) * this.pageSize, this.page * this.pageSize);
                    },
                    contactOf(response) {
                        return $store.survey.contactById(response.contactId);
                    },
                    seconds(v) {
                        return window.SV.formatSeconds(v);
                    },
                    exportCsv() {
                        const csv = window.SV.buildCsv(
                            this.survey,
                            this.filtered,
                            $store.survey.contacts,
                            {
                                id: $t('results.csv.id'),
                                at: $t('results.csv.at'),
                                duration: $t('results.csv.duration'),
                                completed: $t('results.csv.completed'),
                                source: $t('results.csv.source'),
                                contact: $t('results.csv.contact'),
                            },
                            $t('common.yes'),
                            $t('common.no')
                        );
                        window.SV.downloadCsv(`${this.survey.slug}-respostas.csv`, csv);
                        $store.ui.notifySuccess($t('results.exported', { count: this.filtered.length }));
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
