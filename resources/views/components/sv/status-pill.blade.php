@props([
    'status' => 'survey.status',
])
@php($colors = ['rascunho' => 'warning', 'publicado' => 'success', 'encerrado' => 'gray'])
{{-- Espelha survey/react sv/StatusPill.tsx → SurveyStatus. --}}
<span class="inline-flex">
    @foreach ($colors as $key => $color)
        <template x-if="({{ $status }}) === '{{ $key }}'">
            <x-ui.badge :color="$color" :dot="true"><span x-text="$t('statuses.{{ $key }}')"></span></x-ui.badge>
        </template>
    @endforeach
</span>
