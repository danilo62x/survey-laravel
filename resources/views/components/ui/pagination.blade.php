@props([
    'page' => 'page',
    'totalPages' => 'totalPages',
    'change' => 'page = n',
])
{{-- Espelha survey/react ui/Pagination.tsx: primeira, última e a janela ao redor
     da atual. `$change` é uma expressão Alpine que lê a página alvo em `n`. --}}
<nav x-data="{
        n: 1,
        get pageItems() {
            const total = {{ $totalPages }};
            const current = {{ $page }};
            const out = [];
            for (let i = 1; i <= total; i++) {
                if (i === 1 || i === total || (i >= current - 1 && i <= current + 1)) out.push(i);
                else if (out[out.length - 1] !== '…') out.push('…');
            }
            return out;
        },
    }"
    x-show="{{ $totalPages }} > 1" x-cloak class="flex flex-wrap items-center justify-center gap-2" aria-label="Pagination">
    <button type="button" @click="n = {{ $page }} - 1; {{ $change }}"
        :disabled="{{ $page }} <= 1" aria-label="Previous"
        class="flex h-10 min-w-10 items-center justify-center rounded-lg border border-themed px-3 text-sm font-medium text-muted transition hover:text-heading disabled:opacity-40">
        <x-icon name="chevron-left" :size="16" />
    </button>
    <template x-for="(item, i) in pageItems" :key="i">
        <span>
            <template x-if="item === '…'">
                <span class="px-1 text-muted">…</span>
            </template>
            <template x-if="item !== '…'">
                <button type="button" @click="n = item; {{ $change }}" x-text="item"
                    class="flex h-10 min-w-10 items-center justify-center rounded-lg border px-3 text-sm font-medium transition"
                    :class="item === {{ $page }} ? 'border-brand-500 bg-brand-500 text-white' : 'border-themed text-body hover:text-heading'"></button>
            </template>
        </span>
    </template>
    <button type="button" @click="n = {{ $page }} + 1; {{ $change }}"
        :disabled="{{ $page }} >= {{ $totalPages }}" aria-label="Next"
        class="flex h-10 min-w-10 items-center justify-center rounded-lg border border-themed px-3 text-sm font-medium text-muted transition hover:text-heading disabled:opacity-40">
        <x-icon name="chevron-right" :size="16" />
    </button>
</nav>
