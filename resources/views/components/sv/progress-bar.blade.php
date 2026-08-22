@props([
    'current' => 'progress.current',
    'total' => 'progress.total',
    'percent' => 'progress.percent',
    'color' => "'#465fff'",
])
{{-- Barra de progresso do formulário — conta só as perguntas alcançáveis. --}}
<div>
    <div class="mb-2 flex items-center justify-between gap-3 text-xs text-muted">
        <span x-text="$t('fill.step', { current: {{ $current }}, total: {{ $total }} })"></span>
        <span x-text="({{ $percent }}) + '%'"></span>
    </div>
    <div class="h-2 w-full overflow-hidden rounded-full bg-gray-200 dark:bg-gray-700"
        role="progressbar" :aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100">
        <div class="h-full rounded-full transition-[width] duration-300"
            :style="`width: ${Math.max(4, {{ $percent }})}%; background-color: ${{{ $color }}}`"></div>
    </div>
</div>
