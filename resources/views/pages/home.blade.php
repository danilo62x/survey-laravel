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
@php($steps = ['build', 'share', 'read'])
@php($faq = ['logic', 'export', 'brand', 'limits', 'privacy'])

<x-layout.public :pageTitle="$pageTitle ?? null">
    <div x-data="homePage()">
        {{-- Hero --}}
        <section class="relative overflow-hidden border-b border-themed">
            <div class="pointer-events-none absolute inset-x-0 -top-40 h-96 bg-brand-500/10 blur-3xl"></div>
            <div class="relative mx-auto grid max-w-7xl gap-10 px-4 py-16 sm:px-6 lg:grid-cols-2 lg:items-center lg:px-8 lg:py-24">
                <div class="min-w-0">
                    <span class="inline-flex items-center gap-2 rounded-full border border-themed px-3 py-1 text-xs font-medium text-muted">
                        <span class="h-1.5 w-1.5 rounded-full bg-success-500"></span>
                        <span x-text="$t('home.hero.badge', { total: $number(totalResponses) })"></span>
                    </span>
                    <h1 class="mt-5 text-title-sm font-bold text-heading sm:text-title-md" x-text="$t('home.hero.title')"></h1>
                    <p class="mt-4 max-w-xl text-base text-muted sm:text-lg" x-text="$t('home.hero.subtitle')"></p>

                    <div class="mt-8 flex flex-wrap gap-3">
                        <a :href="heroLink"
                            class="inline-flex h-12 items-center gap-2 rounded-xl bg-brand-500 px-6 text-sm font-medium text-white transition hover:bg-brand-600">
                            <x-icon name="play" :size="18" />
                            <span x-text="$t('home.hero.tryForm')"></span>
                        </a>
                        <a href="{{ route('templates') }}"
                            class="inline-flex h-12 items-center gap-2 rounded-xl border border-themed px-6 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                            <x-icon name="layers" :size="18" />
                            <span x-text="$t('home.hero.seeTemplates')"></span>
                        </a>
                    </div>

                    <dl class="mt-10 grid max-w-md grid-cols-3 gap-4">
                        <div class="min-w-0">
                            <dt class="truncate text-xs text-muted" x-text="$t('home.hero.statForms')"></dt>
                            <dd class="text-title-sm font-bold text-heading" x-text="$store.survey.surveys.length"></dd>
                        </div>
                        <div class="min-w-0">
                            <dt class="truncate text-xs text-muted" x-text="$t('home.hero.statResponses')"></dt>
                            <dd class="text-title-sm font-bold text-heading" x-text="totalResponses"></dd>
                        </div>
                        <div class="min-w-0">
                            <dt class="truncate text-xs text-muted" x-text="$t('home.hero.statTypes')"></dt>
                            <dd class="text-title-sm font-bold text-heading">{{ count($questionTypes) }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="relative min-w-0">
                    <div class="surface-card overflow-hidden rounded-3xl border shadow-theme-xl">
                        <img src="{{ \App\Support\SvData::image('hero-sondagem', 960, 640) }}" alt=""
                            class="h-52 w-full object-cover sm:h-64" loading="eager" />
                        <div class="p-6">
                            <p class="text-xs font-medium tracking-wide text-brand-500 uppercase" x-text="$t('home.hero.previewEyebrow')"></p>
                            <p class="mt-2 text-base font-semibold break-words text-heading"
                                x-text="highlight ? highlight.survey.title : $t('home.hero.previewFallback')"></p>
                            <div class="mt-4 h-2 w-full overflow-hidden rounded-full bg-gray-200 dark:bg-gray-700">
                                <div class="h-full w-2/3 rounded-full bg-brand-500"></div>
                            </div>
                            <p class="mt-2 text-xs text-muted" x-text="$t('home.hero.previewProgress')"></p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Tipos de pergunta --}}
        <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <p class="text-sm font-semibold tracking-wider text-brand-500 uppercase" x-text="$t('home.types.eyebrow')"></p>
                <h2 class="mt-2 text-title-sm font-bold text-heading" x-text="$t('home.types.title')"></h2>
                <p class="mt-3 text-muted" x-text="$t('home.types.subtitle')"></p>
            </div>
            <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                @foreach ($questionTypes as $type => $meta)
                    <div class="surface-card min-w-0 rounded-2xl border p-5 transition hover:shadow-theme-md">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl text-white" style="background-color: {{ $meta['color'] }}">
                            <x-icon name="{{ $meta['icon'] }}" :size="19" />
                        </span>
                        <h3 class="mt-4 text-sm font-semibold text-heading" x-text="$t('questionTypes.{{ $type }}')"></h3>
                        <p class="mt-1 text-xs text-muted" x-text="$t('questionTypeHints.{{ $type }}')"></p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Como funciona --}}
        <section class="border-y border-themed bg-gray-50 dark:bg-gray-900/40">
            <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
                <div class="max-w-2xl">
                    <p class="text-sm font-semibold tracking-wider text-brand-500 uppercase" x-text="$t('home.steps.eyebrow')"></p>
                    <h2 class="mt-2 text-title-sm font-bold text-heading" x-text="$t('home.steps.title')"></h2>
                </div>
                <ol class="mt-8 grid gap-6 lg:grid-cols-3">
                    @foreach ($steps as $i => $step)
                        <li class="surface-card min-w-0 rounded-2xl border p-6">
                            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-brand-500 text-sm font-bold text-white">{{ $i + 1 }}</span>
                            <h3 class="mt-4 text-base font-semibold text-heading" x-text="$t('home.steps.{{ $step }}.title')"></h3>
                            <p class="mt-2 text-sm text-muted" x-text="$t('home.steps.{{ $step }}.desc')"></p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>

        {{-- Modelos prontos --}}
        <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div class="max-w-2xl">
                    <p class="text-sm font-semibold tracking-wider text-brand-500 uppercase" x-text="$t('home.templates.eyebrow')"></p>
                    <h2 class="mt-2 text-title-sm font-bold text-heading" x-text="$t('home.templates.title')"></h2>
                    <p class="mt-3 text-muted" x-text="$t('home.templates.subtitle')"></p>
                </div>
                <a href="{{ route('templates') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-brand-600 dark:text-brand-400">
                    <span x-text="$t('home.templates.all')"></span>
                    <x-icon name="arrow-right" :size="16" />
                </a>
            </div>
            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <template x-for="template in $store.survey.templates" :key="template.id">
                    <a :href="`{{ route('templates') }}#${template.slug}`"
                        class="surface-card min-w-0 rounded-2xl border p-5 text-left transition hover:shadow-theme-md">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl text-white" :style="`background-color: ${template.color}`">
                            <x-sv.icon-by-name name="template.icon" :size="19" />
                        </span>
                        <h3 class="mt-4 text-base font-semibold text-heading" x-text="template.name"></h3>
                        <p class="mt-1.5 text-sm text-muted" x-text="template.objective"></p>
                        <p class="mt-4 text-xs text-muted" x-text="$t('templates.questionCount', { count: template.questions.length })"></p>
                    </a>
                </template>
            </div>
        </section>

        {{-- Depoimentos --}}
        <section class="border-y border-themed bg-gray-50 dark:bg-gray-900/40">
            <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
                <h2 class="text-title-sm font-bold text-heading" x-text="$t('home.testimonials.title')"></h2>
                <div class="mt-8 grid gap-5 lg:grid-cols-3">
                    @foreach ($testimonials as $item)
                        <figure class="surface-card min-w-0 rounded-2xl border p-6">
                            <x-icon name="message-circle" :size="22" class="text-brand-500" />
                            <blockquote class="mt-4 text-sm text-body" x-text="'“' + $t('home.testimonials.{{ $item['quoteKey'] }}') + '”'"></blockquote>
                            <figcaption class="mt-5 flex items-center gap-3">
                                <img src="{{ $item['avatar'] }}" alt="{{ $item['name'] }}" loading="lazy" class="h-9 w-9 shrink-0 rounded-full object-cover" />
                                <span class="min-w-0">
                                    <span class="block truncate text-sm font-medium text-heading">{{ $item['name'] }}</span>
                                    <span class="block truncate text-xs text-muted">{{ $item['role'] }}</span>
                                </span>
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Planos --}}
        <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <p class="text-sm font-semibold tracking-wider text-brand-500 uppercase" x-text="$t('home.plans.eyebrow')"></p>
                <h2 class="mt-2 text-title-sm font-bold text-heading" x-text="$t('home.plans.title')"></h2>
                <p class="mt-3 text-muted" x-text="$t('home.plans.subtitle')"></p>
            </div>
            <div class="mt-8 grid gap-6 lg:grid-cols-3">
                @foreach ($plans as $plan)
                    <div class="surface-card flex min-w-0 flex-col rounded-2xl border p-6 {{ $plan['featured'] ? 'border-brand-500 shadow-theme-lg' : '' }}">
                        @if ($plan['featured'])
                            <span class="mb-3 inline-flex w-fit rounded-full bg-brand-50 px-3 py-1 text-xs font-medium text-brand-600 dark:bg-brand-500/15 dark:text-brand-400"
                                x-text="$t('home.plans.featured')"></span>
                        @endif
                        <h3 class="text-base font-semibold text-heading" x-text="$t('home.plans.names.{{ $plan['id'] }}')"></h3>
                        <p class="mt-3 text-title-sm font-bold text-heading">
                            @if ($plan['priceMonthly'] === 0)
                                <span x-text="$t('home.plans.free')"></span>
                            @else
                                <span x-text="$currency({{ $plan['priceMonthly'] }})"></span><span class="text-sm font-normal text-muted" x-text="$t('home.plans.perMonth')"></span>
                            @endif
                        </p>
                        <p class="mt-2 text-sm text-muted" x-text="$t('home.plans.descs.{{ $plan['id'] }}')"></p>
                        <ul class="mt-5 flex flex-1 flex-col gap-2">
                            @foreach ($plan['featureKeys'] as $key)
                                <li class="flex items-start gap-2 text-sm text-body">
                                    <x-icon name="check" :size="16" class="mt-0.5 shrink-0 text-success-500" />
                                    <span class="min-w-0" x-text="$t('home.plans.features.{{ $plan['id'] }}.{{ $key }}')"></span>
                                </li>
                            @endforeach
                        </ul>
                        <a href="{{ route('register') }}"
                            class="mt-6 flex h-11 items-center justify-center rounded-xl text-sm font-medium transition {{ $plan['featured'] ? 'bg-brand-500 text-white hover:bg-brand-600' : 'border border-themed text-body hover:bg-gray-50 dark:hover:bg-gray-800' }}"
                            x-text="$t('home.plans.cta')"></a>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- FAQ --}}
        <section class="border-t border-themed">
            <div class="mx-auto max-w-3xl px-4 py-14 sm:px-6 lg:px-8">
                <h2 class="text-title-sm font-bold text-heading" x-text="$t('home.faq.title')"></h2>
                <div class="mt-8 flex flex-col gap-3">
                    @foreach ($faq as $item)
                        <div class="surface-card rounded-2xl border">
                            <button type="button" @click="openFaq = openFaq === '{{ $item }}' ? null : '{{ $item }}'"
                                :aria-expanded="openFaq === '{{ $item }}'"
                                class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left">
                                <span class="min-w-0 text-sm font-medium text-heading" x-text="$t('home.faq.{{ $item }}.q')"></span>
                                <x-icon name="chevron-down" :size="18" class="shrink-0 text-muted transition"
                                    ::class="openFaq === '{{ $item }}' ? 'rotate-180' : ''" />
                            </button>
                            <p x-show="openFaq === '{{ $item }}'" x-collapse class="px-5 pb-5 text-sm text-muted"
                                x-text="$t('home.faq.{{ $item }}.a')"></p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    </div>

    @push('scripts')
        <script>
            // Os magics do Alpine chegam por window (ver o shim no topo de app.js).
            function homePage() {
                return {
                    openFaq: 'logic',
                    get totalResponses() {
                        return $store.survey.responses.length;
                    },
                    get highlight() {
                        const published = $store.survey.surveys.filter((s) => s.status === 'publicado');
                        return window.SV.surveyStats(published, $store.survey.responses).sort((a, b) => b.responses - a.responses)[0];
                    },
                    get heroLink() {
                        return this.highlight ? `{{ url('/f') }}/${this.highlight.survey.slug}` : '{{ route('templates') }}';
                    },
                };
            }
        </script>
    @endpush
</x-layout.public>
