@php($notificationKeys = ['response', 'weekly', 'closing'])

<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="settingsPage()">
        <x-app.page-header title="settings.title" subtitle="settings.subtitle" />

        <x-ui.tabs model="tab" :tabs="[
            ['labelKey' => 'settings.tabs.profile', 'icon' => 'user'],
            ['labelKey' => 'settings.tabs.org', 'icon' => 'briefcase'],
            ['labelKey' => 'settings.tabs.notifications', 'icon' => 'bell'],
            ['labelKey' => 'settings.tabs.appearance', 'icon' => 'palette'],
        ]" />

        <div class="pt-5 text-sm text-body">
            {{-- Perfil --}}
            <div x-show="tab === 0" x-cloak class="surface-card max-w-2xl rounded-2xl border p-5 md:p-6">
                <h2 class="text-base font-semibold text-heading" x-text="$t('settings.profile.title')"></h2>
                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" for="p-name" x-text="$t('settings.profile.name')"></label>
                        <input id="p-name" x-model="name"
                            class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" for="p-email" x-text="$t('settings.profile.email')"></label>
                        <input id="p-email" type="email" x-model="email"
                            class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                    </div>
                    <div class="sm:col-span-2">
                        <label class="mb-1.5 block text-sm font-medium text-heading" for="p-role" x-text="$t('settings.profile.role')"></label>
                        <input id="p-role" x-model="role"
                            class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                    </div>
                </div>
                <button type="button" @click="saveProfile()"
                    class="mt-5 inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="check" :size="16" />
                    <span x-text="$t('common.save')"></span>
                </button>
            </div>

            {{-- Organização --}}
            <div x-show="tab === 1" x-cloak class="surface-card max-w-2xl rounded-2xl border p-5 md:p-6">
                <h2 class="text-base font-semibold text-heading" x-text="$t('settings.org.title')"></h2>
                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" for="o-name" x-text="$t('settings.org.name')"></label>
                        <input id="o-name" x-model="org"
                            class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" for="o-domain" x-text="$t('settings.org.domain')"></label>
                        <input id="o-domain" x-model="domain"
                            class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                    </div>
                </div>
                <p class="mt-3 text-xs text-muted" x-text="$t('settings.org.domainHint')"></p>
                <button type="button" @click="saveOrg()"
                    class="mt-5 inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="check" :size="16" />
                    <span x-text="$t('common.save')"></span>
                </button>
            </div>

            {{-- Notificações --}}
            <div x-show="tab === 2" x-cloak class="surface-card max-w-2xl rounded-2xl border p-5 md:p-6">
                <h2 class="text-base font-semibold text-heading" x-text="$t('settings.notifications.title')"></h2>
                <ul class="mt-5 flex flex-col gap-3">
                    @foreach ($notificationKeys as $key)
                        <li class="flex items-center justify-between gap-4 rounded-xl border border-themed px-4 py-3">
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-heading" x-text="$t('settings.notifications.{{ $key }}')"></p>
                                <p class="text-xs text-muted" x-text="$t('settings.notifications.{{ $key }}Desc')"></p>
                            </div>
                            @if ($key === 'response')
                                <x-ui.switch-toggle checked="$store.ui.notifyOnResponse"
                                    toggle="$store.ui.setNotifyOnResponse(!$store.ui.notifyOnResponse); $store.ui.notifySuccess($t('settings.saved'))" />
                            @else
                                <x-ui.switch-toggle checked="{{ $key }}" toggle="{{ $key }} = !{{ $key }}" />
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Aparência --}}
            <div x-show="tab === 3" x-cloak class="flex max-w-2xl flex-col gap-6">
                <div class="surface-card rounded-2xl border p-5 md:p-6">
                    <h2 class="text-base font-semibold text-heading" x-text="$t('settings.tabs.appearance')"></h2>
                    <div class="mt-5 flex items-center justify-between gap-4 rounded-xl border border-themed px-4 py-3">
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-heading" x-text="$t('settings.appearance.dark')"></p>
                            <p class="text-xs text-muted" x-text="$t('settings.appearance.darkDesc')"></p>
                        </div>
                        <x-ui.switch-toggle checked="$store.ui.darkMode" toggle="$store.ui.toggleDarkMode()" />
                    </div>

                    <div class="mt-5">
                        <label class="mb-1.5 block text-sm font-medium text-heading" for="lang" x-text="$t('settings.appearance.language')"></label>
                        <select id="lang" @change="$store.ui.setLang($event.target.value)"
                            class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body">
                            <template x-for="lang in $store.ui.languages" :key="lang.code">
                                <option :value="lang.code" :selected="lang.code === $store.ui.lang"
                                    x-text="`${lang.flag} ${lang.label}`"></option>
                            </template>
                        </select>
                        <p class="mt-1.5 text-xs text-muted" x-text="$t('settings.appearance.languageHint')"></p>
                    </div>
                </div>

                <div class="rounded-2xl border border-dashed border-themed p-5 md:p-6">
                    <h2 class="text-base font-semibold text-heading" x-text="$t('settings.reset.title')"></h2>
                    <p class="mt-1 text-sm text-muted" x-text="$t('settings.reset.desc')"></p>
                    <button type="button" @click="$store.survey.reset(); $store.ui.notifySuccess($t('settings.reset.done'))"
                        class="mt-4 inline-flex h-10 items-center gap-2 rounded-lg border border-themed px-4 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                        <x-icon name="refresh-cw" :size="16" />
                        <span x-text="$t('settings.reset.action')"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function settingsPage() {
                const user = $store.auth.user || {};
                return {
                    tab: 0,
                    name: user.name || '',
                    email: user.email || '',
                    role: user.role || '',
                    org: user.organization || 'Sondagem',
                    domain: 'sondagem.com',
                    weekly: true,
                    closing: true,

                    saveProfile() {
                        $store.auth.updateProfile({ name: this.name, email: this.email, role: this.role });
                        $store.ui.notifySuccess($t('settings.profile.saved'));
                    },
                    saveOrg() {
                        $store.auth.updateProfile({ organization: this.org });
                        $store.ui.notifySuccess($t('settings.org.saved'));
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
