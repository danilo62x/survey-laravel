<header class="surface-header sticky top-0 z-30 flex w-full border-b"
    x-data="{
        notifOpen: false,
        dropdownOpen: false,
        get initials() {
            return window.SV.initials(this.$store.auth.user ? this.$store.auth.user.name : '');
        },
        get notifications() {
            return window.SV.latestResponses(this.$store.survey.responses, 4).map((r) => {
                const survey = this.$store.survey.surveyById(r.surveyId);
                return { id: r.id, title: survey ? survey.title : '', at: r.at, completed: r.completed };
            });
        },
        relative(iso) {
            this.$store.ui.lang;
            return window.SV.relativeTime(iso);
        },
    }">
    <div class="flex flex-grow items-center justify-between gap-4 px-4 py-3 md:px-6 2xl:px-10">
        <div class="flex items-center gap-3">
            <button type="button" :aria-label="$t('appNav.collapse')"
                @click="window.innerWidth < 1024 ? $store.ui.toggleSidebarMobile() : $store.ui.toggleSidebar()"
                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-themed text-muted hover:bg-gray-50 dark:hover:bg-gray-800">
                <x-icon name="menu" :size="20" />
            </button>

            <a href="{{ route('app.forms') }}?novo=1"
                class="hidden h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600 sm:flex">
                <x-icon name="plus" :size="18" />
                <span x-text="$t('forms.new')">Novo formulário</span>
            </a>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('app.templates') }}"
                class="hidden h-10 items-center gap-2 rounded-lg border border-themed px-4 text-sm text-muted transition hover:bg-gray-50 md:flex dark:hover:bg-gray-800">
                <x-icon name="layers" :size="16" />
                <span x-text="$t('appNav.templates')">Modelos</span>
            </a>
            <x-ui.language-switcher />
            <button type="button" :aria-label="$t('common.theme')" @click="$store.ui.toggleDarkMode()"
                class="flex h-10 w-10 items-center justify-center rounded-full border border-themed text-muted hover:bg-gray-50 dark:hover:bg-gray-800">
                <template x-if="$store.ui.darkMode"><x-icon name="sun" :size="18" /></template>
                <template x-if="!$store.ui.darkMode"><x-icon name="moon" :size="18" /></template>
            </button>

            <div class="relative" @click.outside="notifOpen = false">
                <button type="button" :aria-label="$t('appNav.notifications')" @click="notifOpen = !notifOpen"
                    class="relative flex h-10 w-10 items-center justify-center rounded-full border border-themed text-muted hover:bg-gray-50 dark:hover:bg-gray-800">
                    <x-icon name="bell" :size="18" />
                    <span x-show="notifications.length > 0" class="absolute top-1.5 right-1.5 flex h-2 w-2">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-error-400 opacity-75"></span>
                        <span class="relative inline-flex h-2 w-2 rounded-full bg-error-500"></span>
                    </span>
                </button>
                <div x-show="notifOpen" x-transition x-cloak
                    class="surface-card absolute right-0 mt-3 w-80 max-w-[calc(100vw-2rem)] rounded-xl border shadow-theme-lg">
                    <div class="flex items-center justify-between border-b border-themed px-4 py-3">
                        <p class="text-sm font-semibold text-heading" x-text="$t('appNav.notifications')">Notificações</p>
                    </div>
                    <ul class="max-h-72 divide-y divide-themed overflow-y-auto">
                        <template x-for="n in notifications" :key="n.id">
                            <li class="flex gap-3 px-4 py-3 hover:bg-gray-50 dark:hover:bg-gray-800">
                                <span class="mt-1 flex h-2 w-2 shrink-0 rounded-full"
                                    :class="n.completed ? 'bg-success-500' : 'bg-warning-500'"></span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-medium text-heading"
                                        x-text="$t(n.completed ? 'notifications.newResponse' : 'notifications.partial', { name: n.title })"></p>
                                    <p class="text-xs text-muted" x-text="relative(n.at)"></p>
                                </div>
                            </li>
                        </template>
                    </ul>
                </div>
            </div>

            <div class="relative" @click.outside="dropdownOpen = false">
                <button type="button" class="ml-1 flex items-center gap-3" @click="dropdownOpen = !dropdownOpen">
                    <span class="hidden text-right lg:block">
                        <span class="block text-sm font-medium text-heading"
                            x-text="($store.auth.user && $store.auth.user.name) || $t('common.guest')"></span>
                        <span class="block text-xs text-muted"
                            x-text="($store.auth.user && $store.auth.user.role) || '—'"></span>
                    </span>
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-brand-500 font-semibold text-white" x-text="initials"></span>
                    <x-icon name="chevron-down" :size="16" class="text-muted" />
                </button>

                <div x-show="dropdownOpen" x-transition x-cloak class="surface-card absolute right-0 mt-3 w-56 rounded-xl border shadow-theme-lg">
                    <div class="border-b border-themed px-4 py-3">
                        <p class="truncate text-sm font-medium text-heading"
                            x-text="($store.auth.user && $store.auth.user.name) || $t('common.guest')"></p>
                        <p class="truncate text-xs text-muted" x-text="($store.auth.user && $store.auth.user.email) || ''"></p>
                    </div>
                    <ul class="py-1">
                        <li>
                            <a href="{{ route('app.settings') }}" @click="dropdownOpen = false"
                                class="flex items-center gap-2 px-4 py-2 text-sm text-body hover:bg-gray-50 dark:hover:bg-gray-800">
                                <x-icon name="settings" :size="16" /> <span x-text="$t('appNav.settings')">Configurações</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('home') }}" @click="dropdownOpen = false"
                                class="flex items-center gap-2 px-4 py-2 text-sm text-body hover:bg-gray-50 dark:hover:bg-gray-800">
                                <x-icon name="globe" :size="16" /> <span x-text="$t('appNav.viewSite')">Ver o site público</span>
                            </a>
                        </li>
                    </ul>
                    <div class="border-t border-themed py-1">
                        <form method="POST" action="{{ route('logout') }}" @submit="$store.auth.logout()">
                            @csrf
                            <button type="submit"
                                class="flex w-full items-center gap-2 px-4 py-2 text-sm text-error-600 hover:bg-error-50 dark:hover:bg-error-500/10">
                                <x-icon name="logout" :size="16" /> <span x-text="$t('appNav.logout')">Sair</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
