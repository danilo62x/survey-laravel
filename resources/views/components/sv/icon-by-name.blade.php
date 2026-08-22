@props([
    'name' => '',
    'size' => 20,
    'options' => ['activity', 'message-circle', 'calendar', 'chart', 'users'],
])
{{-- Ícone escolhido em tempo de execução (os cinco usados pelos modelos). --}}
<span {{ $attributes->merge(['class' => 'inline-flex shrink-0 items-center justify-center']) }}>
    @foreach ($options as $icon)
        <template x-if="({{ $name }}) === '{{ $icon }}'"><x-icon name="{{ $icon }}" :size="$size" /></template>
    @endforeach
</span>
