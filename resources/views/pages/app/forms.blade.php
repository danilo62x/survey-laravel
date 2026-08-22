@php($statuses = ['rascunho', 'publicado', 'encerrado'])

<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="formsPage()">
        <x-app.page-header title="forms.title" subtitle="forms.subtitle">
            <x-slot:action>
                <button type="button" @click="creating = true"
                    class="inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="plus" :size="16" />
                    <span x-text="$t('forms.new')">Novo formulário</span>
                </button>
            </x-slot:action>
        </x-app.page-header>

        <x-ui.filter-bar search="term" searchPlaceholderKey="forms.searchPlaceholder">
            <label class="flex items-center gap-2 text-sm text-muted">
                <span class="whitespace-nowrap" x-text="$t('common.status')"></span>
                <select x-model="status"
                    class="focus-ring rounded-lg border border-themed bg-transparent px-3 py-2 text-sm text-body">
                    <option value="all" x-text="$t('common.all')"></option>
                    @foreach ($statuses as $s)
                        <option value="{{ $s }}" x-text="$t('statuses.{{ $s }}')"></option>
                    @endforeach
                </select>
            </label>
            <x-slot:action>
                <div class="flex items-center gap-1 rounded-lg border border-themed p-1">
                    <button type="button" @click="view = 'table'" :title="$t('forms.viewTable')" :aria-label="$t('forms.viewTable')"
                        class="flex h-8 w-8 items-center justify-center rounded-md transition"
                        :class="view === 'table' ? 'bg-brand-500 text-white' : 'text-muted hover:text-heading'">
                        <x-icon name="list" :size="16" />
                    </button>
                    <button type="button" @click="view = 'cards'" :title="$t('forms.viewCards')" :aria-label="$t('forms.viewCards')"
                        class="flex h-8 w-8 items-center justify-center rounded-md transition"
                        :class="view === 'cards' ? 'bg-brand-500 text-white' : 'text-muted hover:text-heading'">
                        <x-icon name="grid" :size="16" />
                    </button>
                </div>
            </x-slot:action>
        </x-ui.filter-bar>

        <template x-if="filtered.length === 0">
            <div class="surface-card rounded-2xl border">
                <x-ui.empty-state icon="clipboard-list" titleKey="forms.emptyTitle" descKey="forms.emptyDesc">
                    <x-slot:action>
                        <button type="button" @click="term = ''; status = 'all'"
                            class="inline-flex h-10 items-center rounded-lg border border-themed px-4 text-sm font-medium text-body"
                            x-text="$t('common.clearFilters')"></button>
                    </x-slot:action>
                </x-ui.empty-state>
            </div>
        </template>

        <template x-if="filtered.length > 0 && view === 'cards'">
            <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
                <template x-for="row in filtered" :key="row.survey.id">
                    <div><x-sv.survey-card stats="row" /></div>
                </template>
            </div>
        </template>

        <template x-if="filtered.length > 0 && view === 'table'">
            <div class="surface-card overflow-hidden rounded-2xl border">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[56rem] text-left text-sm">
                        <thead>
                            <tr class="border-b border-themed">
                                <th class="px-5 py-3 font-medium text-muted" x-text="$t('forms.form')"></th>
                                <th class="px-5 py-3 font-medium text-muted" x-text="$t('common.status')"></th>
                                <th class="px-5 py-3 text-right font-medium text-muted" x-text="$t('forms.responses')"></th>
                                <th class="px-5 py-3 text-right font-medium text-muted" x-text="$t('forms.completion')"></th>
                                <th class="px-5 py-3 text-right font-medium text-muted" x-text="$t('forms.avgTime')"></th>
                                <th class="px-5 py-3 text-right font-medium text-muted" x-text="$t('forms.nps')"></th>
                                <th class="px-5 py-3 font-medium text-muted" x-text="$t('forms.lastResponse')"></th>
                                <th class="px-5 py-3 text-right font-medium text-muted" x-text="$t('common.actions')"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="row in filtered" :key="row.survey.id">
                                <tr class="border-b border-themed last:border-0 hover:bg-gray-50 dark:hover:bg-white/5">
                                    <td class="max-w-xs px-5 py-3">
                                        <a :href="`{{ url('/app/formularios') }}/${row.survey.id}`"
                                            class="block truncate font-medium text-heading hover:text-brand-600" x-text="row.survey.title"></a>
                                        <span class="block truncate text-xs text-muted" x-text="'/f/' + row.survey.slug"></span>
                                    </td>
                                    <td class="px-5 py-3"><x-sv.status-pill status="row.survey.status" /></td>
                                    <td class="px-5 py-3 text-right tabular-nums text-body" x-text="row.responses"></td>
                                    <td class="px-5 py-3 text-right tabular-nums text-body" x-text="Math.round(row.completionRate * 100) + '%'"></td>
                                    <td class="px-5 py-3 text-right tabular-nums text-body"
                                        x-text="row.responses ? seconds(row.averageSeconds) : '—'"></td>
                                    <td class="px-5 py-3 text-right tabular-nums text-body" x-text="row.nps === null ? '—' : row.nps"></td>
                                    <td class="px-5 py-3 text-muted" x-text="row.lastAt ? $date(row.lastAt) : '—'"></td>
                                    <td class="px-5 py-3">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <a :href="`{{ url('/app/formularios') }}/${row.survey.id}/respostas`"
                                                :title="$t('forms.results')" :aria-label="$t('forms.results')"
                                                class="flex h-9 w-9 items-center justify-center rounded-lg border border-themed text-muted transition hover:text-heading">
                                                <x-icon name="chart" :size="15" />
                                            </a>
                                            <button type="button" @click="copyLink(row.survey.slug)"
                                                :title="$t('forms.copyLink')" :aria-label="$t('forms.copyLink')"
                                                class="flex h-9 w-9 items-center justify-center rounded-lg border border-themed text-muted transition hover:text-heading">
                                                <x-icon name="link" :size="15" />
                                            </button>
                                            <button type="button" @click="$store.survey.duplicateSurvey(row.survey.id); $store.ui.notifySuccess($t('forms.duplicated'))"
                                                :title="$t('forms.duplicate')" :aria-label="$t('forms.duplicate')"
                                                class="flex h-9 w-9 items-center justify-center rounded-lg border border-themed text-muted transition hover:text-heading">
                                                <x-icon name="copy" :size="15" />
                                            </button>
                                            <template x-if="row.survey.status === 'publicado'">
                                                <button type="button" @click="$store.survey.closeSurvey(row.survey.id); $store.ui.notifySuccess($t('forms.closed'))"
                                                    :title="$t('forms.close')" :aria-label="$t('forms.close')"
                                                    class="flex h-9 w-9 items-center justify-center rounded-lg border border-themed text-muted transition hover:text-heading">
                                                    <x-icon name="lock" :size="15" />
                                                </button>
                                            </template>
                                            <template x-if="row.survey.status !== 'publicado'">
                                                <button type="button" @click="$store.survey.publishSurvey(row.survey.id); $store.ui.notifySuccess($t('forms.published'))"
                                                    :title="$t('forms.publish')" :aria-label="$t('forms.publish')"
                                                    class="flex h-9 w-9 items-center justify-center rounded-lg border border-themed text-muted transition hover:text-heading">
                                                    <x-icon name="rocket" :size="15" />
                                                </button>
                                            </template>
                                            <button type="button" @click="removing = row.survey.id"
                                                :title="$t('common.remove')" :aria-label="$t('common.remove')"
                                                class="flex h-9 w-9 items-center justify-center rounded-lg border border-themed text-muted transition hover:text-error-500">
                                                <x-icon name="trash" :size="15" />
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </template>

        {{-- Novo formulário --}}
        <x-ui.modal open="creating" close="creating = false" title="$t('forms.newTitle')" subtitle="$t('forms.newSubtitle')">
            <div class="flex flex-col gap-4">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" for="new-title" x-text="$t('forms.formTitle')"></label>
                    <input id="new-title" x-model="title" :placeholder="$t('forms.formTitlePlaceholder')"
                        class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body placeholder:text-muted" />
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" for="new-template" x-text="$t('forms.startFrom')"></label>
                    <select id="new-template" x-model="templateId"
                        class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body">
                        <option value="" x-text="$t('forms.blank')"></option>
                        <template x-for="template in $store.survey.templates" :key="template.id">
                            <option :value="template.id" x-text="template.name"></option>
                        </template>
                    </select>
                    <p class="mt-1.5 text-xs text-muted" x-text="$t('forms.startFromHint')"></p>
                </div>
            </div>
            <x-slot:footer>
                <button type="button" @click="creating = false"
                    class="h-10 rounded-lg border border-themed px-4 text-sm font-medium text-body" x-text="$t('common.cancel')"></button>
                <button type="button" @click="create()" :disabled="!title.trim() && !templateId"
                    class="h-10 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600 disabled:opacity-50"
                    x-text="$t('common.create')"></button>
            </x-slot:footer>
        </x-ui.modal>

        {{-- Confirmar exclusão --}}
        <x-ui.modal open="removing !== null" close="removing = null" title="$t('forms.removeTitle')" size="sm">
            <p class="text-sm text-muted" x-text="$t('forms.removeDesc')"></p>
            <x-slot:footer>
                <button type="button" @click="removing = null"
                    class="h-10 rounded-lg border border-themed px-4 text-sm font-medium text-body" x-text="$t('common.cancel')"></button>
                <button type="button" @click="confirmRemove()"
                    class="h-10 rounded-lg bg-error-500 px-4 text-sm font-medium text-white transition hover:bg-error-600"
                    x-text="$t('common.remove')"></button>
            </x-slot:footer>
        </x-ui.modal>
    </div>

    @push('scripts')
        <script>
            function formsPage() {
                return {
                    term: '',
                    status: 'all',
                    view: 'table',
                    creating: false,
                    removing: null,
                    title: '',
                    templateId: '',

                    init() {
                        // ?novo=1 abre a caixa de criação (mesmo atalho do React).
                        const params = new URLSearchParams(window.location.search);
                        if (params.get('novo') === '1') {
                            this.creating = true;
                            params.delete('novo');
                            const qs = params.toString();
                            window.history.replaceState({}, '', window.location.pathname + (qs ? `?${qs}` : ''));
                        }
                    },

                    get stats() {
                        return window.SV.surveyStats($store.survey.surveys, $store.survey.responses);
                    },
                    get filtered() {
                        const needle = this.term.trim().toLowerCase();
                        return this.stats.filter((row) => {
                            const matchesTerm = `${row.survey.title} ${row.survey.description}`.toLowerCase().includes(needle);
                            const matchesStatus = this.status === 'all' || row.survey.status === this.status;
                            return matchesTerm && matchesStatus;
                        });
                    },
                    seconds(v) {
                        return window.SV.formatSeconds(v);
                    },
                    async copyLink(slug) {
                        await window.SV.copyText(`${window.location.origin}/f/${slug}`);
                        $store.ui.notifySuccess($t('forms.linkCopied'));
                    },
                    create() {
                        const name = this.title.trim();
                        if (!name && !this.templateId) return;
                        const created = this.templateId
                            ? $store.survey.createFromTemplate(Number(this.templateId), name)
                            : $store.survey.addSurvey(name, $t('forms.newDescription'));
                        this.creating = false;
                        this.title = '';
                        this.templateId = '';
                        if (created) {
                            $store.ui.notifySuccess($t('forms.created'));
                            window.location.href = `{{ url('/app/formularios') }}/${created.id}`;
                        }
                    },
                    confirmRemove() {
                        if (this.removing !== null) $store.survey.removeSurvey(this.removing);
                        this.removing = null;
                        $store.ui.notifySuccess($t('forms.removed'));
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
