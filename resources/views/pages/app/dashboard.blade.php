<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="dashboardPage()">
        <x-app.page-header title="dashboard.title" subtitle="dashboard.subtitle">
            <x-slot:action>
                <a href="{{ route('app.forms') }}?novo=1"
                    class="inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="plus" :size="16" />
                    <span x-text="$t('forms.new')">Novo formulário</span>
                </a>
            </x-slot:action>
        </x-app.page-header>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-sv.kpi-card titleKey="dashboard.kpi.month" value="$number(month)" icon="inbox" accent="brand"
                hint="$t('dashboard.kpi.monthHint', { total: responses.length })" />
            <x-sv.kpi-card titleKey="dashboard.kpi.completion" value="Math.round(rate * 100) + '%'" icon="check-circle"
                accent="success" hint="$t('dashboard.kpi.completionHint')" />
            <x-sv.kpi-card titleKey="dashboard.kpi.time" value="seconds(avg)" icon="clock" accent="warning"
                hint="$t('dashboard.kpi.timeHint')" />
            <x-sv.kpi-card titleKey="dashboard.kpi.nps" value="nps.total ? nps.score : '—'" icon="gauge" accent="info"
                hint="$t('dashboard.kpi.npsHint', { count: nps.total })" />
        </div>

        <div class="mt-6 grid gap-6 xl:grid-cols-3">
            <div class="surface-card min-w-0 rounded-2xl border p-5 shadow-theme-sm md:p-6 xl:col-span-2">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 class="text-base font-semibold text-heading" x-text="$t('dashboard.charts.perDay')"></h2>
                    <span class="text-xs text-muted" x-text="$t('dashboard.charts.lastDays', { count: 30 })"></span>
                </div>
                <div class="mt-4 min-w-0">
                    <div x-data="svChartBox(() => window.SV.responsesChartOptions(window.SV.responsesPerDay($store.survey.responses, 30)))"></div>
                </div>
            </div>

            <div class="surface-card min-w-0 rounded-2xl border p-5 shadow-theme-sm md:p-6">
                <h2 class="text-base font-semibold text-heading" x-text="$t('dashboard.sources')"></h2>
                <p class="mt-1 text-xs text-muted" x-text="$t('dashboard.sourcesHint')"></p>
                <ul class="mt-5 flex flex-col gap-4">
                    <template x-for="slice in sources" :key="slice.label">
                        <li class="min-w-0">
                            <div class="flex items-center justify-between gap-3 text-sm">
                                <span class="min-w-0 truncate text-body" x-text="$t('sources.' + slice.label)"></span>
                                <span class="shrink-0 tabular-nums text-muted" x-text="slice.percent + '%'"></span>
                            </div>
                            <div class="mt-1.5 h-2 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800">
                                <div class="h-full rounded-full bg-brand-500" :style="`width: ${slice.percent}%`"></div>
                            </div>
                        </li>
                    </template>
                </ul>
            </div>
        </div>

        <div class="mt-6 grid gap-6 xl:grid-cols-2">
            <div class="surface-card min-w-0 rounded-2xl border p-5 shadow-theme-sm md:p-6">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-base font-semibold text-heading" x-text="$t('dashboard.topForms')"></h2>
                    <a href="{{ route('app.forms') }}" class="text-sm font-medium text-brand-600 dark:text-brand-400"
                        x-text="$t('common.viewAll')"></a>
                </div>
                <template x-if="top.length === 0">
                    <div><x-ui.empty-state icon="clipboard-list" titleKey="dashboard.emptyTitle" descKey="dashboard.emptyDesc" /></div>
                </template>
                <template x-if="top.length > 0">
                    <ul class="mt-5 flex flex-col gap-4">
                        <template x-for="row in top" :key="row.survey.id">
                            <li class="flex min-w-0 items-center gap-3">
                                <div class="min-w-0 flex-1">
                                    <a :href="`{{ url('/app/formularios') }}/${row.survey.id}/respostas`"
                                        class="block truncate text-sm font-medium text-heading hover:text-brand-600"
                                        x-text="row.survey.title"></a>
                                    <div class="mt-1.5 h-1.5 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800">
                                        <div class="h-full rounded-full"
                                            :style="`width: ${(row.responses / Math.max(1, top[0].responses)) * 100}%; background-color: ${row.survey.color}`"></div>
                                    </div>
                                </div>
                                <span class="shrink-0 text-sm font-semibold tabular-nums text-heading" x-text="row.responses"></span>
                            </li>
                        </template>
                    </ul>
                </template>
            </div>

            <div class="surface-card min-w-0 rounded-2xl border p-5 shadow-theme-sm md:p-6">
                <h2 class="text-base font-semibold text-heading" x-text="$t('dashboard.latest')"></h2>
                <template x-if="latest.length === 0">
                    <div><x-ui.empty-state icon="inbox" titleKey="dashboard.emptyTitle" descKey="dashboard.emptyDesc" /></div>
                </template>
                <template x-if="latest.length > 0">
                    <ul class="mt-5 flex flex-col gap-4">
                        <template x-for="response in latest" :key="response.id">
                            <li class="flex min-w-0 items-start gap-3">
                                <span class="mt-1 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-gray-100 text-muted dark:bg-gray-800">
                                    <x-icon name="inbox" :size="15" />
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-medium text-heading" x-text="titleOf(response)"></p>
                                    <p class="truncate text-xs text-muted" x-text="subtitleOf(response)"></p>
                                </div>
                                <div class="hidden shrink-0 sm:block">
                                    <x-sv.source-badge source="response.source" />
                                </div>
                            </li>
                        </template>
                    </ul>
                </template>
            </div>
        </div>

        <div class="surface-card mt-6 min-w-0 rounded-2xl border p-5 shadow-theme-sm md:p-6">
            <h2 class="text-base font-semibold text-heading" x-text="$t('dashboard.statusTitle')"></h2>
            <div class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                <template x-for="survey in $store.survey.surveys" :key="survey.id">
                    <a :href="`{{ url('/app/formularios') }}/${survey.id}`"
                        class="flex min-w-0 items-center justify-between gap-3 rounded-xl border border-themed px-4 py-3 transition hover:border-brand-300">
                        <span class="min-w-0 truncate text-sm font-medium text-body" x-text="survey.title"></span>
                        <span class="shrink-0"><x-sv.status-pill status="survey.status" /></span>
                    </a>
                </template>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            // Os magics do Alpine chegam por window (ver o shim no topo de app.js).
            function dashboardPage() {
                return {
                    get responses() {
                        return $store.survey.responses;
                    },
                    get surveys() {
                        return $store.survey.surveys;
                    },
                    get month() {
                        return window.SV.responsesThisMonth(this.responses);
                    },
                    get rate() {
                        return window.SV.completionRate(this.responses);
                    },
                    get avg() {
                        return window.SV.averageSeconds(this.responses);
                    },
                    get nps() {
                        // NPS geral: junta as notas de todas as perguntas do tipo `nps`.
                        const values = [];
                        for (const survey of this.surveys) {
                            const question = window.SV.ordered(survey.questions).find((q) => q.type === 'nps');
                            if (!question) continue;
                            for (const response of this.responses) {
                                if (response.surveyId !== survey.id) continue;
                                const answer = response.answers.find((a) => a.questionId === question.id);
                                if (answer && typeof answer.value === 'number') values.push(answer.value);
                            }
                        }
                        return window.SV.npsFrom(values);
                    },
                    get top() {
                        return window.SV.topSurveys(this.surveys, this.responses, 5);
                    },
                    get latest() {
                        return window.SV.latestResponses(this.responses, 6);
                    },
                    get sources() {
                        return window.SV.sourceBreakdown(this.responses);
                    },
                    seconds(v) {
                        return window.SV.formatSeconds(v);
                    },
                    titleOf(response) {
                        const survey = $store.survey.surveyById(response.surveyId);
                        return survey ? survey.title : '—';
                    },
                    subtitleOf(response) {
                        const contact = $store.survey.contactById(response.contactId);
                        return `${contact ? contact.name : $t('results.anonymous')} · ${$datetime(response.at)}`;
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
