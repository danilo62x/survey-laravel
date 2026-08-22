@props([
    'src' => null,
    'name' => null,
    'size' => 'sm',
])
@php($sizes = ['xs' => 'h-7 w-7 text-[10px]', 'sm' => 'h-9 w-9 text-xs', 'md' => 'h-11 w-11 text-sm', 'lg' => 'h-14 w-14 text-base', 'xl' => 'h-16 w-16 text-lg'])
{{-- Espelha survey/react ui/Avatar.tsx. $src / $name são expressões Alpine. --}}
<span x-data class="relative inline-flex shrink-0 items-center justify-center overflow-hidden rounded-full bg-brand-500 font-bold text-white {{ $sizes[$size] ?? $sizes['sm'] }}">
    <template x-if="{{ $src }}">
        <img :src="{{ $src }}" :alt="{{ $name ?? "''" }}" loading="lazy" class="h-full w-full object-cover" />
    </template>
    <template x-if="!({{ $src }})">
        <span x-text="window.SV.initials({{ $name ?? "''" }})"></span>
    </template>
</span>
