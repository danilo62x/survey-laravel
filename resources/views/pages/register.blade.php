<x-layout.blank :pageTitle="$pageTitle ?? null">
    <x-ui.auth-shell titleKey="auth.registerTitle" subtitleKey="auth.registerSubtitle">
        <form method="POST" action="{{ route('register.submit') }}" class="space-y-4"
            x-data="{ loading: false, accepted: false }" @submit="loading = true; $store.auth.setUser(null)">
            @csrf
            <div>
                <label class="mb-2 block text-sm font-medium text-heading" for="r-name" x-text="$t('auth.name')"></label>
                <input id="r-name" name="name" required value="{{ old('name') }}"
                    class="focus-ring h-11 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body outline-none focus:border-brand-300 dark:bg-gray-900" />
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-heading" for="r-org" x-text="$t('auth.organization')"></label>
                <input id="r-org" name="organization" value="{{ old('organization') }}"
                    class="focus-ring h-11 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body outline-none focus:border-brand-300 dark:bg-gray-900" />
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-heading" for="r-email" x-text="$t('auth.email')"></label>
                <input id="r-email" name="email" type="email" required value="{{ old('email') }}"
                    class="focus-ring h-11 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body outline-none focus:border-brand-300 dark:bg-gray-900" />
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-heading" for="r-password" x-text="$t('auth.password')"></label>
                <input id="r-password" name="password" type="password" required minlength="6" placeholder="••••••••"
                    class="focus-ring h-11 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body outline-none focus:border-brand-300 dark:bg-gray-900" />
            </div>
            <label class="flex items-center gap-2 text-sm text-body">
                <input type="checkbox" required x-model="accepted" class="h-4 w-4 rounded border-themed accent-brand-500" />
                <span x-text="$t('auth.terms')"></span>
            </label>
            <button type="submit" :disabled="loading"
                class="focus-ring flex h-11 w-full items-center justify-center gap-2 rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600 disabled:opacity-60">
                <template x-if="loading">
                    <span class="h-4 w-4 animate-spin rounded-full border-2 border-white/30 border-t-white"></span>
                </template>
                <template x-if="!loading">
                    <span class="flex items-center gap-2">
                        <x-icon name="check" :size="18" />
                        <span x-text="$t('auth.registerCta')"></span>
                    </span>
                </template>
            </button>

            @if ($errors->any())
                <p class="rounded-lg bg-error-50 px-4 py-2 text-center text-sm text-error-600 dark:bg-error-500/15 dark:text-error-500">
                    {{ $errors->first() }}
                </p>
            @endif
        </form>

        <x-slot:footer>
            <span x-data><span x-text="$t('auth.hasAccount')"></span>
                <a href="{{ route('login') }}" class="font-medium text-brand-500 hover:text-brand-600" x-text="$t('auth.loginLink')"></a>
            </span>
        </x-slot:footer>
    </x-ui.auth-shell>
</x-layout.blank>
