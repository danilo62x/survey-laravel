<x-layout.public :pageTitle="$pageTitle ?? null">
    <div class="mx-auto w-full max-w-3xl px-4 py-12 sm:px-6 lg:py-20" x-data="thanksPage(@js($slug))">
        <div class="surface-card rounded-3xl border p-6 text-center shadow-theme-lg sm:p-10">
            <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-success-50 text-success-600 dark:bg-success-500/15">
                <x-icon name="check-circle" :size="32" />
            </span>
            <h1 class="mt-6 text-title-sm font-bold text-heading" x-text="$t('thanks.title')"></h1>
            <p class="mx-auto mt-3 max-w-xl text-sm break-words text-muted sm:text-base"
                x-text="survey ? survey.thankYou : $t('thanks.generic')"></p>

            <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
                <button type="button" @click="answerAgain()"
                    class="inline-flex h-11 items-center justify-center gap-2 rounded-xl bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="refresh-cw" :size="16" />
                    <span x-text="$t('thanks.again')"></span>
                </button>
                <a href="{{ route('home') }}"
                    class="inline-flex h-11 items-center justify-center gap-2 rounded-xl border border-themed px-5 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                    <x-icon name="globe" :size="16" />
                    <span x-text="$t('thanks.home')"></span>
                </a>
            </div>
        </div>

        <template x-if="rows.length > 0">
            <section class="surface-card mt-6 rounded-3xl border p-6 sm:p-8">
                <h2 class="text-base font-semibold text-heading" x-text="$t('thanks.summary')"></h2>
                <p class="mt-1 text-sm text-muted" x-text="$t('thanks.summaryDesc')"></p>
                <dl class="mt-6 flex flex-col gap-4">
                    <template x-for="(question, index) in rows" :key="question.id">
                        <div class="min-w-0 border-b border-themed pb-4 last:border-0 last:pb-0">
                            <dt class="text-sm font-medium break-words text-heading" x-text="`${index + 1}. ${question.title}`"></dt>
                            <dd class="mt-1 text-sm break-words text-muted" x-text="window.SV.answerToText(answered[question.id])"></dd>
                        </div>
                    </template>
                </dl>
            </section>
        </template>
    </div>

    @push('scripts')
        <script>
            function thanksPage(slug) {
                return {
                    slug,
                    get survey() {
                        return $store.survey.surveyBySlug(this.slug);
                    },
                    get answered() {
                        return this.survey && $store.filling.slug === this.survey.slug
                            ? $store.filling.submittedAnswers
                            : {};
                    },
                    get rows() {
                        if (!this.survey) return [];
                        const map = this.answered;
                        return window.SV.ordered(this.survey.questions).filter((q) => map[q.id] !== undefined);
                    },
                    answerAgain() {
                        $store.filling.restart();
                        window.location.href = `{{ url('/f') }}/${this.slug}`;
                    },
                };
            }
        </script>
    @endpush
</x-layout.public>
