@props([
    'search' => null,
    'searchPlaceholderKey' => 'common.search',
])
{{-- Barra de busca + filtros — espelha survey/react ui/FilterBar.tsx.
     `$search` é o x-model do campo; os selects entram pelo slot. --}}
<div {{ $attributes->merge(['class' => 'surface-card mb-5 flex flex-col gap-3 rounded-xl border p-4 lg:flex-row lg:items-center']) }}>
    @if ($search)
        <label class="relative w-full lg:max-w-xs">
            <span class="pointer-events-none absolute top-1/2 left-3 -translate-y-1/2 text-muted">
                <x-icon name="search" :size="16" />
            </span>
            <input x-model="{{ $search }}" data-i18n-ph="{{ $searchPlaceholderKey }}"
                :placeholder="$t('{{ $searchPlaceholderKey }}')"
                class="focus-ring w-full rounded-lg border border-themed bg-transparent py-2 pr-3 pl-9 text-sm text-body" />
        </label>
    @endif
    @if (trim($slot) !== '')
        <div class="flex flex-wrap items-center gap-3">{{ $slot }}</div>
    @endif
    @isset($action)
        <div class="lg:ml-auto">{{ $action }}</div>
    @endisset
</div>
