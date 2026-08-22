@php($sections = [
    ['titleKey' => 'appNav.researchSection', 'items' => [
        ['route' => 'dashboard', 'pattern' => 'dashboard', 'labelKey' => 'appNav.dashboard', 'icon' => 'dashboard'],
        ['route' => 'app.forms', 'pattern' => 'app.forms', 'labelKey' => 'appNav.forms', 'icon' => 'clipboard-list'],
        ['route' => 'app.templates', 'pattern' => 'app.templates', 'labelKey' => 'appNav.templates', 'icon' => 'layers'],
    ]],
    ['titleKey' => 'appNav.audienceSection', 'items' => [
        ['route' => 'app.contacts', 'pattern' => 'app.contacts', 'labelKey' => 'appNav.contacts', 'icon' => 'users'],
    ]],
    ['titleKey' => 'appNav.settingsSection', 'items' => [
        ['route' => 'app.settings', 'pattern' => 'app.settings', 'labelKey' => 'appNav.settings', 'icon' => 'settings'],
    ]],
])
<aside x-data="{
        get week() {
            const limit = new Date();
            limit.setDate(limit.getDate() - 7);
            return this.$store.survey.responses.filter((r) => new Date(r.at) >= limit).length;
        }
    }"
    :style="`width: ${$store.ui.sidebarCollapsed ? '90px' : '280px'}`"
    class="surface-sidebar fixed top-0 left-0 z-50 flex h-screen flex-col overflow-y-hidden border-r px-4 transition-[transform,width] duration-300 lg:static lg:translate-x-0"
    :class="$store.ui.sidebarMobileOpen ? 'translate-x-0' : '-translate-x-full'">

    <div class="flex items-center pt-7 pb-6" :class="$store.ui.sidebarCollapsed ? 'justify-center' : 'justify-between'">
        <a href="{{ route('dashboard') }}" class="flex min-w-0 items-center gap-2.5">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-brand-500 text-white shadow-theme-sm">
                <x-icon name="clipboard-list" :size="18" />
            </span>
            <span x-show="!$store.ui.sidebarCollapsed" data-brand-text class="truncate text-lg font-semibold" x-text="$t('brand')">Sondagem</span>
        </a>
        <button type="button" x-show="!$store.ui.sidebarCollapsed" @click="$store.ui.toggleSidebar()"
            class="is-sidebar-inactive hidden h-8 w-8 items-center justify-center rounded-lg border border-themed lg:flex"
            :title="$t('appNav.collapse')">
            <x-icon name="chevron-right" :size="14" class="rotate-180" />
        </button>
    </div>

    <div class="no-scrollbar flex flex-col gap-5 overflow-y-auto pb-4">
        @foreach ($sections as $section)
            <nav>
                <h3 x-show="!$store.ui.sidebarCollapsed" class="mb-2 px-2 text-[11px] font-semibold tracking-wider uppercase"
                    x-text="$t('{{ $section['titleKey'] }}')"></h3>
                <ul class="flex flex-col gap-1">
                    @foreach ($section['items'] as $item)
                        @php($active = request()->routeIs($item['pattern']) || ($item['pattern'] === 'app.forms' && request()->routeIs('app.builder', 'app.results')))
                        <li>
                            <a href="{{ route($item['route']) }}"
                                @click="$store.ui.toggleSidebarMobile(false)"
                                :title="$store.ui.sidebarCollapsed ? $t('{{ $item['labelKey'] }}') : null"
                                class="group flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition-colors {{ $active ? 'is-sidebar-active' : 'is-sidebar-inactive' }}"
                                :class="$store.ui.sidebarCollapsed ? 'justify-center' : ''">
                                <x-icon name="{{ $item['icon'] }}" :size="20" />
                                <span x-show="!$store.ui.sidebarCollapsed" class="min-w-0 flex-1 truncate" x-text="$t('{{ $item['labelKey'] }}')"></span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        @endforeach
    </div>

    <div class="mt-auto space-y-3 border-t border-themed py-4">
        <div x-show="!$store.ui.sidebarCollapsed" class="rounded-xl bg-brand-50 p-4 dark:bg-brand-500/10">
            <p class="text-xs font-medium text-muted" x-text="$t('appNav.weekTitle')">Últimos 7 dias</p>
            <p class="mt-0.5 text-sm font-semibold text-heading" x-text="$t('appNav.weekDesc', { count: week })"></p>
            <a href="{{ route('app.forms') }}"
                class="mt-3 flex h-9 w-full items-center justify-center rounded-lg bg-brand-500 text-xs font-medium text-white transition hover:bg-brand-600"
                x-text="$t('appNav.openForms')">Abrir formulários</a>
        </div>
        <form method="POST" action="{{ route('logout') }}" @submit="$store.auth.logout()">
            @csrf
            <button type="submit"
                :title="$store.ui.sidebarCollapsed ? $t('appNav.logout') : null"
                class="is-sidebar-inactive group flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition-colors"
                :class="$store.ui.sidebarCollapsed ? 'justify-center' : ''">
                <x-icon name="logout" :size="20" />
                <span x-show="!$store.ui.sidebarCollapsed" x-text="$t('appNav.logout')">Sair</span>
            </button>
        </form>
    </div>
</aside>
