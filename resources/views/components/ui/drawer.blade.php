@props([
    'open' => 'false',
    'close' => 'open = false',
    'title' => null,
    'subtitle' => null,
    'width' => 'max-w-xl',
])
{{-- Gaveta lateral — espelha survey/react ui/Drawer.tsx. --}}
<div class="fixed inset-0 z-[70]" :class="({{ $open }}) ? '' : 'pointer-events-none'" :aria-hidden="!({{ $open }})">
    <div class="absolute inset-0 bg-gray-900/50 transition-opacity"
        :class="({{ $open }}) ? 'opacity-100' : 'opacity-0'" @click="{{ $close }}"></div>
    <aside role="dialog" @keydown.escape.window="{{ $close }}"
        class="surface-card absolute top-0 right-0 flex h-full w-full {{ $width }} flex-col border-l shadow-theme-xl transition-transform duration-300"
        :class="({{ $open }}) ? 'translate-x-0' : 'translate-x-full'">
        <div class="flex items-start justify-between gap-3 border-b border-themed px-5 py-4">
            <div class="min-w-0">
                <h2 class="truncate text-lg font-semibold text-heading" @if ($title) x-text="{{ $title }}" @endif></h2>
                @if ($subtitle)
                    <p class="mt-0.5 text-xs text-muted" x-text="{{ $subtitle }}"></p>
                @endif
            </div>
            <button type="button" @click="{{ $close }}" :aria-label="$t('common.close')"
                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-muted hover:text-heading">
                <x-icon name="x" :size="20" />
            </button>
        </div>
        <div class="flex-1 overflow-y-auto px-5 py-4">{{ $slot }}</div>
    </aside>
</div>
