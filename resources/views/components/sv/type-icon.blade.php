@props([
    'type' => '',
    'size' => 16,
])
@php($icons = [
    'texto-curto' => 'type',
    'texto-longo' => 'align-left',
    'escolha-unica' => 'circle-dot',
    'multipla-escolha' => 'check-square',
    'escala' => 'sliders',
    'nps' => 'gauge',
    'data' => 'calendar',
    'email' => 'mail',
    'numero' => 'hash',
    'matriz' => 'table',
])
{{-- Ícone do tipo de pergunta resolvido em tempo de execução (QUESTION_ICON). --}}
<span {{ $attributes->merge(['class' => 'inline-flex shrink-0 items-center justify-center']) }}>
    @foreach ($icons as $key => $icon)
        <template x-if="({{ $type }}) === '{{ $key }}'"><x-icon name="{{ $icon }}" :size="$size" /></template>
    @endforeach
</span>
