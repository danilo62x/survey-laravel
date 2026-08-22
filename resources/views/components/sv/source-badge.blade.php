@props([
    'source' => 'response.source',
])
@php($icons = ['link' => 'link', 'email' => 'mail', 'qr' => 'qr', 'incorporado' => 'code'])
{{-- Espelha survey/react sv/StatusPill.tsx → SourceBadge. --}}
<span class="inline-flex">
    @foreach ($icons as $key => $icon)
        <template x-if="({{ $source }}) === '{{ $key }}'">
            <x-ui.badge color="gray" :icon="$icon"><span x-text="$t('sources.{{ $key }}')"></span></x-ui.badge>
        </template>
    @endforeach
</span>
