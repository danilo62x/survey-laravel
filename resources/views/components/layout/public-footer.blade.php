<footer class="surface-card border-t border-themed" x-data>
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="flex flex-col items-start justify-between gap-8 lg:flex-row">
            <div class="max-w-sm">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-500 text-white">
                        <x-icon name="clipboard-list" :size="18" />
                    </span>
                    <span class="text-lg font-bold text-heading" x-text="$t('brand')">Sondagem</span>
                </a>
                <p class="mt-4 text-sm text-muted" data-i18n="landing.footer.tagline" x-text="$t('landing.footer.tagline')"></p>
            </div>
            <div class="flex min-w-0 flex-wrap gap-x-10 gap-y-2 text-sm">
                <a href="{{ route('home') }}" class="text-muted transition hover:text-brand-600" data-i18n="nav.home" x-text="$t('nav.home')"></a>
                <a href="{{ route('templates') }}" class="text-muted transition hover:text-brand-600" data-i18n="nav.templates" x-text="$t('nav.templates')"></a>
                {{-- Os três primeiros formulários publicados, como no PublicFooter do React. --}}
                <template x-for="survey in $store.survey.surveys.filter(s => s.status === 'publicado').slice(0, 3)" :key="survey.id">
                    <a :href="'{{ url('/f') }}/' + survey.slug"
                        class="max-w-[16rem] truncate text-muted transition hover:text-brand-600" x-text="survey.title"></a>
                </template>
                <a href="{{ route('contact') }}" class="text-muted transition hover:text-brand-600" data-i18n="nav.contact" x-text="$t('nav.contact')"></a>
            </div>
        </div>
        <div class="mt-10 flex flex-col items-center justify-between gap-4 border-t border-themed pt-6 sm:flex-row">
            <p class="text-xs text-muted">© {{ date('Y') }} <span x-text="$t('brand')">Sondagem</span>. <span data-i18n="landing.footer.rights" x-text="$t('landing.footer.rights')"></span></p>
            <div class="flex items-center gap-3">
                @foreach (['github', 'slack', 'globe'] as $icon)
                    <a href="#" aria-label="{{ $icon }}"
                        class="flex h-9 w-9 items-center justify-center rounded-full border border-themed text-muted transition hover:text-brand-500">
                        <x-icon name="{{ $icon }}" :size="16" />
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</footer>
