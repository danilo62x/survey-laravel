@php($channels = [
    ['icon' => 'mail', 'labelKey' => 'contact.channels.email', 'value' => 'contato@sondagem.com'],
    ['icon' => 'message-circle', 'labelKey' => 'contact.channels.chat', 'value' => 'Seg a sex, 9h às 18h'],
    ['icon' => 'clock', 'labelKey' => 'contact.channels.sla', 'value' => 'Resposta em até 1 dia útil'],
    ['icon' => 'globe', 'labelKey' => 'contact.channels.status', 'value' => 'status.sondagem.com'],
])
@php($subjects = ['demo', 'plan', 'support', 'other'])

<x-layout.public :pageTitle="$pageTitle ?? null">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16" x-data="contactPage()">
        <header class="max-w-2xl">
            <p class="text-sm font-semibold tracking-wider text-brand-500 uppercase" x-text="$t('contact.eyebrow')"></p>
            <h1 class="mt-2 text-title-sm font-bold text-heading sm:text-title-md" x-text="$t('contact.title')"></h1>
            <p class="mt-3 text-muted" x-text="$t('contact.subtitle')"></p>
        </header>

        <div class="mt-10 grid gap-8 lg:grid-cols-5">
            <div class="lg:col-span-3">
                <div class="surface-card rounded-2xl border p-6 shadow-theme-sm md:p-8">
                    <form class="space-y-5" @submit.prevent="submit()">
                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-heading" for="c-name" x-text="$t('contact.form.name')"></label>
                                <input id="c-name" x-model="form.name" placeholder="Ana Martins"
                                    class="focus-ring w-full rounded-lg border bg-transparent px-3.5 py-2.5 text-sm text-body placeholder:text-muted"
                                    :class="errors.name ? 'border-error-500' : 'border-themed'" />
                                <p x-show="errors.name" x-cloak class="mt-1.5 text-xs text-error-500" x-text="errors.name"></p>
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-heading" for="c-email" x-text="$t('contact.form.email')"></label>
                                <input id="c-email" type="email" x-model="form.email" placeholder="ana@empresa.com"
                                    class="focus-ring w-full rounded-lg border bg-transparent px-3.5 py-2.5 text-sm text-body placeholder:text-muted"
                                    :class="errors.email ? 'border-error-500' : 'border-themed'" />
                                <p x-show="errors.email" x-cloak class="mt-1.5 text-xs text-error-500" x-text="errors.email"></p>
                            </div>
                        </div>

                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" for="c-subject" x-text="$t('contact.form.subject')"></label>
                            <select id="c-subject" x-model="form.subject"
                                class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body">
                                <option value="" x-text="$t('contact.form.subjectPlaceholder')"></option>
                                @foreach ($subjects as $subject)
                                    <option value="{{ $subject }}" x-text="$t('contact.subjects.{{ $subject }}')"></option>
                                @endforeach
                            </select>
                            <p class="mt-1.5 text-xs text-muted" x-text="$t('contact.form.subjectHint')"></p>
                        </div>

                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" for="c-message" x-text="$t('contact.form.message')"></label>
                            <textarea id="c-message" rows="5" x-model="form.message" :placeholder="$t('contact.form.messagePlaceholder')"
                                class="focus-ring w-full resize-y rounded-lg border bg-transparent px-3.5 py-2.5 text-sm text-body placeholder:text-muted"
                                :class="errors.message ? 'border-error-500' : 'border-themed'"></textarea>
                            <p x-show="errors.message" x-cloak class="mt-1.5 text-xs text-error-500" x-text="errors.message"></p>
                            <p x-show="!errors.message" class="mt-1.5 text-xs text-muted" x-text="$t('contact.form.messageHint')"></p>
                        </div>

                        <button type="submit"
                            class="inline-flex h-12 items-center gap-2 rounded-xl bg-brand-500 px-6 text-sm font-medium text-white transition hover:bg-brand-600">
                            <span x-text="$t('contact.form.submit')"></span>
                            <x-icon name="arrow-right" :size="18" />
                        </button>
                    </form>
                </div>
            </div>

            <aside class="space-y-4 lg:col-span-2">
                @foreach ($channels as $channel)
                    <div class="surface-card flex gap-4 rounded-2xl border p-5">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                            <x-icon name="{{ $channel['icon'] }}" :size="20" />
                        </span>
                        <div class="min-w-0">
                            <p class="text-xs tracking-wider text-muted uppercase" x-text="$t('{{ $channel['labelKey'] }}')"></p>
                            <p class="mt-1 text-sm font-medium break-words text-heading">{{ $channel['value'] }}</p>
                        </div>
                    </div>
                @endforeach

                <div class="rounded-2xl border border-dashed border-themed p-5">
                    <p class="text-sm font-semibold text-heading" x-text="$t('contact.tipTitle')"></p>
                    <p class="mt-2 text-sm text-muted" x-text="$t('contact.tipDesc')"></p>
                </div>
            </aside>
        </div>
    </div>

    @push('scripts')
        <script>
            function contactPage() {
                return {
                    form: { name: '', email: '', subject: '', message: '' },
                    errors: {},
                    submit() {
                        const e = {};
                        if (!this.form.name.trim()) e.name = $t('validation.required');
                        if (!this.form.email.trim()) e.email = $t('validation.required');
                        else if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(this.form.email.trim())) e.email = $t('validation.email');
                        if (!this.form.message.trim()) e.message = $t('validation.required');
                        else if (this.form.message.trim().length < 10) e.message = $t('validation.minChars', { count: 10 });
                        this.errors = e;
                        if (Object.keys(e).length > 0) return;
                        $store.ui.notifySuccess($t('contact.success'));
                        this.form = { name: '', email: '', subject: '', message: '' };
                    },
                };
            }
        </script>
    @endpush
</x-layout.public>
