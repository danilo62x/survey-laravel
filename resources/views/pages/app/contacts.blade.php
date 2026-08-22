<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="contactsPage()">
        <x-app.page-header title="contacts.title" subtitleText="$t('contacts.subtitle', { count: $store.survey.contacts.length })" />

        <x-ui.filter-bar search="term" searchPlaceholderKey="contacts.searchPlaceholder">
            <label class="flex items-center gap-2 text-sm text-muted">
                <span class="whitespace-nowrap" x-text="$t('contacts.tag')"></span>
                <select x-model="tag" @change="page = 1"
                    class="focus-ring rounded-lg border border-themed bg-transparent px-3 py-2 text-sm text-body">
                    <option value="all" x-text="$t('common.all')"></option>
                    <template x-for="item in tags" :key="item">
                        <option :value="item" x-text="item"></option>
                    </template>
                </select>
            </label>
        </x-ui.filter-bar>

        <template x-if="filtered.length === 0">
            <div class="surface-card rounded-2xl border">
                <x-ui.empty-state icon="users" titleKey="contacts.emptyTitle" descKey="contacts.emptyDesc">
                    <x-slot:action>
                        <button type="button" @click="term = ''; tag = 'all'"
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
                        <table class="w-full min-w-[52rem] text-left text-sm">
                            <thead>
                                <tr class="border-b border-themed">
                                    <th class="px-5 py-3 font-medium text-muted" x-text="$t('contacts.person')"></th>
                                    <th class="px-5 py-3 font-medium text-muted" x-text="$t('contacts.tags')"></th>
                                    <th class="px-5 py-3 font-medium text-muted" x-text="$t('contacts.origin')"></th>
                                    <th class="px-5 py-3 text-right font-medium text-muted" x-text="$t('contacts.responses')"></th>
                                    <th class="px-5 py-3 text-center font-medium text-muted" x-text="$t('contacts.score')"></th>
                                    <th class="px-5 py-3 font-medium text-muted" x-text="$t('contacts.lastAt')"></th>
                                    <th class="px-5 py-3 text-right font-medium text-muted" x-text="$t('common.actions')"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="row in pageRows" :key="row.contact.id">
                                    <tr class="border-b border-themed last:border-0 hover:bg-gray-50 dark:hover:bg-white/5">
                                        <td class="max-w-[18rem] px-5 py-3">
                                            <div class="flex min-w-0 items-center gap-3">
                                                <x-ui.avatar src="row.contact.avatar" name="row.contact.name" size="sm" />
                                                <div class="min-w-0">
                                                    <p class="truncate font-medium text-heading" x-text="row.contact.name"></p>
                                                    <p class="truncate text-xs text-muted" x-text="row.contact.email"></p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-5 py-3">
                                            <div class="flex flex-wrap gap-1.5">
                                                <template x-if="row.contact.tags.length === 0">
                                                    <span class="text-xs text-muted">—</span>
                                                </template>
                                                <template x-for="item in row.contact.tags" :key="item">
                                                    <x-ui.badge color="gray"><span x-text="item"></span></x-ui.badge>
                                                </template>
                                            </div>
                                        </td>
                                        <td class="px-5 py-3"><x-sv.source-badge source="row.source" /></td>
                                        <td class="px-5 py-3 text-right tabular-nums text-body" x-text="row.responses"></td>
                                        <td class="px-5 py-3 text-center">
                                            <template x-if="scoreTone(row.score) === 'success'">
                                                <x-ui.badge color="success"><span x-text="row.score"></span></x-ui.badge>
                                            </template>
                                            <template x-if="scoreTone(row.score) === 'warning'">
                                                <x-ui.badge color="warning"><span x-text="row.score"></span></x-ui.badge>
                                            </template>
                                            <template x-if="scoreTone(row.score) === 'error'">
                                                <x-ui.badge color="error"><span x-text="row.score"></span></x-ui.badge>
                                            </template>
                                            <template x-if="scoreTone(row.score) === 'gray'">
                                                <x-ui.badge color="gray"><span>—</span></x-ui.badge>
                                            </template>
                                        </td>
                                        <td class="px-5 py-3 text-muted" x-text="row.lastAt ? $date(row.lastAt) : '—'"></td>
                                        <td class="px-5 py-3">
                                            <div class="flex items-center justify-end gap-1.5">
                                                <button type="button" @click="openEdit(row.contact)"
                                                    :title="$t('contacts.editTags')" :aria-label="$t('contacts.editTags')"
                                                    class="flex h-9 w-9 items-center justify-center rounded-lg border border-themed text-muted transition hover:text-heading">
                                                    <x-icon name="tag" :size="15" />
                                                </button>
                                                <a :href="`mailto:${row.contact.email}`"
                                                    :title="$t('contacts.sendEmail')" :aria-label="$t('contacts.sendEmail')"
                                                    class="flex h-9 w-9 items-center justify-center rounded-lg border border-themed text-muted transition hover:text-heading">
                                                    <x-icon name="mail" :size="15" />
                                                </a>
                                                <button type="button" @click="$store.survey.removeContact(row.contact.id); $store.ui.notifySuccess($t('contacts.removed'))"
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

                <div class="mt-5">
                    <x-ui.pagination page="page" totalPages="totalPages" change="page = n" />
                </div>
            </div>
        </template>

        <x-ui.modal open="editing !== null" close="editing = null" title="$t('contacts.editTags')"
            subtitle="editing ? editing.name : ''">
            <label class="mb-1.5 block text-sm font-medium text-heading" for="tags" x-text="$t('contacts.tags')"></label>
            <input id="tags" x-model="tagDraft" :placeholder="$t('contacts.tagsPlaceholder')"
                class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body placeholder:text-muted" />
            <p class="mt-1.5 text-xs text-muted" x-text="$t('contacts.tagsHint')"></p>
            <x-slot:footer>
                <button type="button" @click="editing = null"
                    class="h-10 rounded-lg border border-themed px-4 text-sm font-medium text-body" x-text="$t('common.cancel')"></button>
                <button type="button" @click="saveTags()"
                    class="h-10 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600"
                    x-text="$t('common.save')"></button>
            </x-slot:footer>
        </x-ui.modal>
    </div>

    @push('scripts')
        <script>
            function contactsPage() {
                return {
                    term: '',
                    tag: 'all',
                    page: 1,
                    pageSize: 10,
                    editing: null,
                    tagDraft: '',

                    get tags() {
                        return window.SV.allTags($store.survey.contacts);
                    },
                    /** Origem e nota (NPS) vêm das respostas — nada disso é gravado no contato. */
                    get enriched() {
                        return $store.survey.contacts.map((contact) => {
                            const rows = $store.survey.responses
                                .filter((r) => r.contactId === contact.id)
                                .sort((a, b) => b.at.localeCompare(a.at));
                            let score = null;
                            for (const response of rows) {
                                const survey = $store.survey.surveyById(response.surveyId);
                                if (!survey) continue;
                                const question = window.SV.ordered(survey.questions).find((q) => q.type === 'nps');
                                if (!question) continue;
                                const answer = response.answers.find((a) => a.questionId === question.id);
                                if (answer && typeof answer.value === 'number') {
                                    score = answer.value;
                                    break;
                                }
                            }
                            return {
                                contact,
                                responses: rows.length,
                                lastAt: rows.length ? rows[0].at : contact.lastAt,
                                source: rows.length ? rows[0].source : 'link',
                                score,
                            };
                        });
                    },
                    get filtered() {
                        const needle = this.term.trim().toLowerCase();
                        return this.enriched
                            .filter((row) => `${row.contact.name} ${row.contact.email}`.toLowerCase().includes(needle))
                            .filter((row) => (this.tag === 'all' ? true : row.contact.tags.includes(this.tag)))
                            .sort((a, b) => (b.lastAt || '').localeCompare(a.lastAt || ''));
                    },
                    get totalPages() {
                        return Math.max(1, Math.ceil(this.filtered.length / this.pageSize));
                    },
                    get pageRows() {
                        return this.filtered.slice((this.page - 1) * this.pageSize, this.page * this.pageSize);
                    },
                    scoreTone(score) {
                        if (score === null) return 'gray';
                        if (score >= 9) return 'success';
                        if (score >= 7) return 'warning';
                        return 'error';
                    },
                    openEdit(contact) {
                        this.editing = contact;
                        this.tagDraft = contact.tags.join(', ');
                    },
                    saveTags() {
                        if (!this.editing) return;
                        const parsed = this.tagDraft
                            .split(',')
                            .map((s) => s.trim())
                            .filter(Boolean);
                        $store.survey.updateContact(this.editing.id, { tags: [...new Set(parsed)] });
                        this.editing = null;
                        $store.ui.notifySuccess($t('contacts.saved'));
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
