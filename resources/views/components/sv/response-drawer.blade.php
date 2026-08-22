@props([
    'open' => 'selected !== null',
    'close' => 'selected = null',
    'survey' => 'survey',
    'response' => 'selected',
])
{{-- Resposta completa, pergunta a pergunta, com o que foi pulado marcado.
     Espelha survey/react sv/ResponseDrawer.tsx. Os getters usam nomes
     prefixados (rd*) para não colidirem com o escopo de quem chama. --}}
<div x-data="{
        get rdResponse() { return {{ $response }}; },
        get rdSurvey() { return {{ $survey }}; },
        get rdContact() { return this.rdResponse ? $store.survey.contactById(this.rdResponse.contactId) : null; },
        get rdMap() { return this.rdResponse ? window.SV.answersToMap(this.rdResponse.answers) : {}; },
        get rdRows() { return this.rdSurvey ? window.SV.ordered(this.rdSurvey.questions) : []; },
        rdHidden(question) { return window.SV.isHiddenQuestion(this.rdSurvey, question.id, this.rdMap); },
        rdText(value) { return window.SV.answerToText(value); },
        rdEntries(value) { return Object.entries(value || {}); },
        rdSeconds(v) { return window.SV.formatSeconds(v); },
    }">
    <x-ui.drawer :open="$open" :close="$close"
        title="$t('results.responseTitle', { id: rdResponse ? rdResponse.id : 0 })"
        subtitle="rdResponse ? $datetime(rdResponse.at) : ''" width="max-w-xl">
        <template x-if="rdResponse && rdSurvey">
            <div class="flex flex-col gap-5">
                <div class="flex flex-wrap items-center gap-2">
                    <x-sv.source-badge source="rdResponse.source" />
                    <template x-if="rdResponse.completed">
                        <x-ui.badge color="success" :dot="true"><span x-text="$t('results.completed')"></span></x-ui.badge>
                    </template>
                    <template x-if="!rdResponse.completed">
                        <x-ui.badge color="warning" :dot="true"><span x-text="$t('results.partial')"></span></x-ui.badge>
                    </template>
                    <x-ui.badge color="gray" icon="clock"><span x-text="rdSeconds(rdResponse.durationSec)"></span></x-ui.badge>
                </div>

                <template x-if="rdContact">
                    <div class="flex items-center gap-3 rounded-xl border border-themed p-3">
                        <x-ui.avatar src="rdContact.avatar" name="rdContact.name" size="sm" />
                        <div class="min-w-0">
                            <p class="truncate text-sm font-medium text-heading" x-text="rdContact.name"></p>
                            <p class="truncate text-xs text-muted" x-text="rdContact.email"></p>
                        </div>
                    </div>
                </template>

                <ol class="flex flex-col gap-4">
                    <template x-for="(question, index) in rdRows" :key="question.id">
                        <li class="min-w-0 border-b border-themed pb-4 last:border-0 last:pb-0">
                            <p class="text-xs text-muted"
                                x-text="$t('results.questionNumber', { index: index + 1 }) + ' · ' + $t('questionTypes.' + question.type)"></p>
                            <p class="mt-0.5 text-sm font-medium break-words text-heading" x-text="question.title"></p>

                            <template x-if="rdMap[question.id] !== undefined && question.type === 'matriz' && typeof rdMap[question.id] === 'object' && !Array.isArray(rdMap[question.id])">
                                <ul class="mt-2 flex flex-col gap-1">
                                    <template x-for="pair in rdEntries(rdMap[question.id])" :key="pair[0]">
                                        <li class="flex flex-wrap items-center gap-2 text-sm">
                                            <span class="text-muted" x-text="pair[0] + ':'"></span>
                                            <span class="font-medium text-body" x-text="pair[1]"></span>
                                        </li>
                                    </template>
                                </ul>
                            </template>

                            <template x-if="rdMap[question.id] !== undefined && !(question.type === 'matriz' && typeof rdMap[question.id] === 'object' && !Array.isArray(rdMap[question.id]))">
                                <p class="mt-2 text-sm break-words text-body" x-text="rdText(rdMap[question.id])"></p>
                            </template>

                            <template x-if="rdMap[question.id] === undefined">
                                <p class="mt-2 flex items-center gap-1.5 text-sm text-muted">
                                    <template x-if="rdHidden(question)"><x-icon name="git-branch" :size="14" /></template>
                                    <template x-if="!rdHidden(question)"><x-icon name="minus" :size="14" /></template>
                                    <span x-text="rdHidden(question) ? $t('results.hiddenByLogic') : $t('results.skipped')"></span>
                                </p>
                            </template>
                        </li>
                    </template>
                </ol>
            </div>
        </template>
    </x-ui.drawer>
</div>
