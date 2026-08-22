<x-layout.public :pageTitle="$pageTitle ?? null">
    <div x-data="fillPage(@js($slug))">
        {{-- Formulário inexistente --}}
        <template x-if="!survey">
            <div class="mx-auto flex max-w-xl flex-col items-center px-4 py-24 text-center">
                <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                    <x-icon name="clipboard-list" :size="30" />
                </span>
                <h1 class="mt-6 text-xl font-semibold text-heading" x-text="$t('fill.notFoundTitle')"></h1>
                <p class="mt-2 text-sm text-muted" x-text="$t('fill.notFoundDesc')"></p>
                <a href="{{ route('home') }}"
                    class="mt-8 inline-flex h-11 items-center gap-2 rounded-xl bg-brand-500 px-5 text-sm font-medium text-white">
                    <x-icon name="arrow-right" :size="16" />
                    <span x-text="$t('fill.backHome')"></span>
                </a>
            </div>
        </template>

        {{-- Rascunho ou encerrado --}}
        <template x-if="survey && survey.status !== 'publicado'">
            <div class="mx-auto flex max-w-xl flex-col items-center px-4 py-24 text-center">
                <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-warning-50 text-warning-600 dark:bg-warning-500/15">
                    <template x-if="survey.status === 'encerrado'"><x-icon name="lock" :size="30" /></template>
                    <template x-if="survey.status !== 'encerrado'"><x-icon name="edit" :size="30" /></template>
                </span>
                <h1 class="mt-6 text-xl font-semibold text-heading"
                    x-text="$t(survey.status === 'encerrado' ? 'fill.closedTitle' : 'fill.draftTitle')"></h1>
                <p class="mt-2 text-sm text-muted"
                    x-text="$t(survey.status === 'encerrado' ? 'fill.closedDesc' : 'fill.draftDesc')"></p>
                <a href="{{ route('templates') }}"
                    class="mt-8 inline-flex h-11 items-center gap-2 rounded-xl bg-brand-500 px-5 text-sm font-medium text-white">
                    <x-icon name="layers" :size="16" />
                    <span x-text="$t('fill.seeTemplates')"></span>
                </a>
            </div>
        </template>

        {{-- Formulário publicado --}}
        <template x-if="survey && survey.status === 'publicado'">
            <div class="mx-auto w-full max-w-3xl px-4 py-10 sm:px-6 lg:py-16">
                {{-- Abertura --}}
                <template x-if="intro">
                    <div class="surface-card overflow-hidden rounded-3xl border shadow-theme-lg">
                        <img :src="$img(survey.coverSeed, 960, 420)" alt="" class="h-40 w-full object-cover sm:h-56" />
                        <div class="p-6 sm:p-8">
                            <h1 class="text-title-sm font-bold break-words text-heading" x-text="survey.title"></h1>
                            <p class="mt-3 text-sm break-words text-muted sm:text-base" x-text="survey.description"></p>

                            <dl class="mt-6 flex flex-wrap gap-x-8 gap-y-3">
                                <div>
                                    <dt class="text-xs text-muted" x-text="$t('fill.questionsCount')"></dt>
                                    <dd class="text-sm font-semibold text-heading" x-text="questions.length"></dd>
                                </div>
                                <div>
                                    <dt class="text-xs text-muted" x-text="$t('fill.estimated')"></dt>
                                    <dd class="text-sm font-semibold text-heading" x-text="$t('fill.minutes', { count: estimatedMinutes })"></dd>
                                </div>
                                <div>
                                    <dt class="text-xs text-muted" x-text="$t('fill.oneAtATime')"></dt>
                                    <dd class="text-sm font-semibold text-heading" x-text="$t('fill.oneAtATimeValue')"></dd>
                                </div>
                            </dl>

                            <button type="button" @click="intro = false"
                                class="mt-8 inline-flex h-12 w-full items-center justify-center gap-2 rounded-xl px-6 text-sm font-medium text-white transition sm:w-auto"
                                :style="`background-color: ${survey.color}`">
                                <x-icon name="play" :size="18" />
                                <span x-text="$t('fill.start')"></span>
                            </button>
                        </div>
                    </div>
                </template>

                {{-- Preenchimento --}}
                <template x-if="!intro">
                    <div class="surface-card rounded-3xl border p-6 shadow-theme-lg sm:p-8">
                        <div class="mb-8">
                            <x-sv.progress-bar current="progress.current" total="progress.total"
                                percent="progress.percent" color="survey.color" />
                        </div>

                        <template x-if="question">
                            <div>
                                <x-sv.question-renderer question="question" value="answer" set="setAnswer(v)"
                                    error="error" color="survey.color" />

                                <div class="mt-8 flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between">
                                    <button type="button" @click="back()" :disabled="progress.current <= 1"
                                        class="inline-flex h-11 items-center justify-center gap-2 rounded-xl border border-themed px-5 text-sm font-medium text-body transition hover:bg-gray-50 disabled:opacity-40 dark:hover:bg-gray-800">
                                        <x-icon name="chevron-left" :size="16" />
                                        <span x-text="$t('common.back')"></span>
                                    </button>

                                    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center">
                                        <template x-if="!question.required">
                                            <button type="button" @click="skip()"
                                                class="inline-flex h-11 items-center justify-center rounded-xl px-4 text-sm font-medium text-muted transition hover:text-heading"
                                                x-text="$t('fill.skip')"></button>
                                        </template>
                                        <button type="button" @click="next()"
                                            class="inline-flex h-11 items-center justify-center gap-2 rounded-xl px-6 text-sm font-medium text-white transition"
                                            :style="`background-color: ${survey.color}`">
                                            <span x-text="isLast ? $t('fill.submit') : $t('common.next')"></span>
                                            <template x-if="isLast"><x-icon name="send" :size="16" /></template>
                                            <template x-if="!isLast"><x-icon name="arrow-right" :size="16" /></template>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </template>

                        <template x-if="!question">
                            <div class="py-10 text-center">
                                <p class="text-sm text-muted" x-text="$t('fill.done')"></p>
                                <button type="button" @click="submitNow()"
                                    class="mt-6 inline-flex h-11 items-center gap-2 rounded-xl bg-brand-500 px-6 text-sm font-medium text-white">
                                    <x-icon name="send" :size="16" />
                                    <span x-text="$t('fill.submit')"></span>
                                </button>
                            </div>
                        </template>

                        <p class="mt-8 border-t border-themed pt-5 text-xs text-muted" x-text="$t('fill.logicHint')"></p>
                    </div>
                </template>
            </div>
        </template>
    </div>

    @push('scripts')
        <script>
            function fillPage(slug) {
                return {
                    slug,
                    intro: true,
                    error: null,
                    viewed: false,

                    init() {
                        if (!this.survey) return;
                        $store.filling.start(this.survey);
                        if (!this.viewed) {
                            this.viewed = true;
                            $store.survey.registerView(this.survey.id);
                        }
                        // Rascunho retomado: pula a tela de abertura.
                        if ($store.filling.slug === this.survey.slug && Object.keys($store.filling.answers).length > 0) {
                            this.intro = false;
                        }
                    },

                    get survey() {
                        return $store.survey.surveyBySlug(this.slug);
                    },
                    get questions() {
                        return this.survey ? window.SV.ordered(this.survey.questions) : [];
                    },
                    get question() {
                        return this.questions[$store.filling.index];
                    },
                    get answer() {
                        return this.question ? $store.filling.answers[this.question.id] : undefined;
                    },
                    get progress() {
                        return this.survey ? $store.filling.progress(this.survey) : { current: 0, total: 0, percent: 0 };
                    },
                    get isLast() {
                        return this.survey ? $store.filling.isLast(this.survey) : false;
                    },
                    get estimatedMinutes() {
                        return Math.max(1, Math.round(this.questions.length * 0.6));
                    },

                    setAnswer(v) {
                        $store.filling.setAnswer(this.question.id, v);
                        this.error = null;
                    },

                    submitNow() {
                        const { answers, durationSec } = $store.filling.submit(this.survey);
                        $store.survey.registerResponse({
                            surveyId: this.survey.id,
                            answers,
                            durationSec,
                            completed: true,
                            source: 'link',
                        });
                        window.location.href = `{{ url('/f') }}/${this.survey.slug}/obrigado`;
                    },

                    next() {
                        if (!this.question) {
                            this.submitNow();
                            return;
                        }
                        const err = window.SV.validateAnswer(this.question, this.answer);
                        if (err) {
                            this.error = err;
                            return;
                        }
                        this.error = null;
                        if (this.isLast) {
                            this.submitNow();
                            return;
                        }
                        $store.filling.goNext(this.survey);
                    },

                    back() {
                        this.error = null;
                        $store.filling.goBack(this.survey);
                    },

                    skip() {
                        this.error = null;
                        if (this.isLast) {
                            this.next();
                            return;
                        }
                        $store.filling.goNext(this.survey);
                    },
                };
            }
        </script>
    @endpush
</x-layout.public>
