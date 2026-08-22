@props([
    'question' => 'question',
    'value' => 'value',
    'set' => '',
    'error' => 'null',
    'color' => "'#465fff'",
    'preview' => 'false',
])
{{-- Espelha survey/react sv/QuestionRenderer.tsx: um controle por tipo de
     pergunta, com a mensagem de erro embaixo do campo (nunca em alerta).
     `$set` é uma expressão Alpine que recebe o novo valor em `v`. --}}
<div class="min-w-0" x-data="{
        get q() { return {{ $question }}; },
        get val() { return {{ $value }}; },
        get err() { return {{ $error }}; },
        get tint() { return {{ $color }}; },
        get inert() { return {{ $preview }}; },
        apply(v) { {{ $set }} },
        get borderClass() { return this.err ? 'border-error-500' : 'border-themed'; },
        get selectedList() { return Array.isArray(this.val) ? this.val : []; },
        get matrixValue() {
            return this.val && typeof this.val === 'object' && !Array.isArray(this.val) ? this.val : {};
        },
        get scaleSteps() {
            const min = this.q.min ?? 1;
            const max = this.q.max ?? 5;
            return Array.from({ length: max - min + 1 }, (_, i) => min + i);
        },
        get npsSteps() { return Array.from({ length: 11 }, (_, i) => i); },
        npsTone(step) { return step <= 6 ? '#f04438' : step <= 8 ? '#f79009' : '#12b76a'; },
        optionClass(active) {
            return [
                'flex w-full items-center gap-3 rounded-xl border px-4 py-3 text-left text-sm transition',
                active
                    ? 'border-brand-500 bg-brand-50 text-heading dark:bg-brand-500/15'
                    : 'border-themed text-body hover:border-brand-300',
                this.inert ? 'cursor-default' : 'cursor-pointer',
            ].join(' ');
        },
        toggleChoice(label) {
            const list = this.selectedList;
            this.apply(list.includes(label) ? list.filter((x) => x !== label) : [...list, label]);
        },
        setMatrix(row, column) { this.apply({ ...this.matrixValue, [row]: column }); },
        get numberPlaceholder() {
            return this.q.min !== null && this.q.max !== null
                ? $t('fill.placeholders.numberRange', { min: this.q.min, max: this.q.max })
                : $t('fill.placeholders.number');
        },
    }">
    <h2 class="text-lg font-semibold break-words text-heading sm:text-xl">
        <span x-text="q.title || $t('builder.untitledQuestion')"></span>
        <template x-if="q.required"><span class="ml-1 text-error-500">*</span></template>
    </h2>
    <template x-if="q.help">
        <p class="mt-1.5 text-sm text-muted" x-text="q.help"></p>
    </template>

    <div class="mt-5">
        {{-- texto-longo --}}
        <template x-if="q.type === 'texto-longo'">
            <textarea rows="5" :disabled="inert" :value="typeof val === 'string' ? val : ''"
                @input="apply($event.target.value)" :placeholder="$t('fill.placeholders.longText')"
                class="focus-ring w-full resize-y rounded-xl border bg-transparent px-4 py-3 text-sm text-body placeholder:text-muted"
                :class="borderClass"></textarea>
        </template>

        {{-- email --}}
        <template x-if="q.type === 'email'">
            <input type="email" inputmode="email" :disabled="inert" :value="typeof val === 'string' ? val : ''"
                @input="apply($event.target.value)" placeholder="voce@empresa.com"
                class="focus-ring w-full rounded-xl border bg-transparent px-4 py-3 text-sm text-body placeholder:text-muted"
                :class="borderClass" />
        </template>

        {{-- numero --}}
        <template x-if="q.type === 'numero'">
            <input type="number" inputmode="numeric" :disabled="inert"
                :min="q.min ?? undefined" :max="q.max ?? undefined"
                :value="val === undefined || val === null ? '' : String(val)"
                @input="apply($event.target.value === '' ? '' : Number($event.target.value))"
                :placeholder="numberPlaceholder"
                class="focus-ring w-full rounded-xl border bg-transparent px-4 py-3 text-sm text-body placeholder:text-muted"
                :class="borderClass" />
        </template>

        {{-- data --}}
        <template x-if="q.type === 'data'">
            <input type="date" :disabled="inert" :value="typeof val === 'string' ? val : ''"
                @input="apply($event.target.value)"
                class="focus-ring w-full rounded-xl border bg-transparent px-4 py-3 text-sm text-body placeholder:text-muted"
                :class="borderClass" />
        </template>

        {{-- escolha-unica --}}
        <template x-if="q.type === 'escolha-unica'">
            <div class="flex flex-col gap-2">
                <template x-for="choice in q.choices" :key="choice.id">
                    <button type="button" :disabled="inert" @click="apply(choice.label)"
                        :class="optionClass(val === choice.label)">
                        <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full border-2"
                            :class="val === choice.label ? 'border-brand-500' : 'border-gray-300 dark:border-gray-600'">
                            <template x-if="val === choice.label">
                                <span class="h-2.5 w-2.5 rounded-full" :style="`background-color: ${tint}`"></span>
                            </template>
                        </span>
                        <span class="min-w-0 flex-1 break-words" x-text="choice.label"></span>
                    </button>
                </template>
            </div>
        </template>

        {{-- multipla-escolha --}}
        <template x-if="q.type === 'multipla-escolha'">
            <div class="flex flex-col gap-2">
                <template x-for="choice in q.choices" :key="choice.id">
                    <button type="button" :disabled="inert" @click="toggleChoice(choice.label)"
                        :class="optionClass(selectedList.includes(choice.label))">
                        <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-md border-2"
                            :class="selectedList.includes(choice.label) ? 'border-brand-500' : 'border-gray-300 dark:border-gray-600'"
                            :style="selectedList.includes(choice.label) ? `background-color: ${tint}; border-color: ${tint}` : ''">
                            <template x-if="selectedList.includes(choice.label)">
                                <x-icon name="check" :size="12" :strokeWidth="3" class="text-white" />
                            </template>
                        </span>
                        <span class="min-w-0 flex-1 break-words" x-text="choice.label"></span>
                    </button>
                </template>
            </div>
        </template>

        {{-- escala --}}
        <template x-if="q.type === 'escala'">
            <div>
                <div class="flex flex-wrap gap-2">
                    <template x-for="step in scaleSteps" :key="step">
                        <button type="button" :disabled="inert" @click="apply(step)" x-text="step"
                            class="h-11 min-w-11 flex-1 rounded-xl border text-sm font-semibold transition sm:flex-none"
                            :class="Number(val) === step ? 'text-white' : 'border-themed text-body hover:border-brand-300'"
                            :style="Number(val) === step ? `background-color: ${tint}; border-color: ${tint}` : ''"></button>
                    </template>
                </div>
                <div class="mt-2 flex justify-between text-xs text-muted">
                    <span x-text="$t('fill.scaleLow')"></span>
                    <span x-text="$t('fill.scaleHigh')"></span>
                </div>
            </div>
        </template>

        {{-- nps --}}
        <template x-if="q.type === 'nps'">
            <div>
                <div class="grid grid-cols-6 gap-1.5 sm:grid-cols-11">
                    <template x-for="step in npsSteps" :key="step">
                        <button type="button" :disabled="inert" @click="apply(step)" x-text="step"
                            class="h-11 rounded-lg border text-sm font-semibold transition"
                            :class="Number(val) === step ? 'text-white' : 'border-themed text-body hover:border-brand-300'"
                            :style="Number(val) === step ? `background-color: ${npsTone(step)}; border-color: ${npsTone(step)}` : ''"></button>
                    </template>
                </div>
                <div class="mt-2 flex justify-between text-xs text-muted">
                    <span x-text="$t('fill.npsLow')"></span>
                    <span x-text="$t('fill.npsHigh')"></span>
                </div>
            </div>
        </template>

        {{-- matriz --}}
        <template x-if="q.type === 'matriz'">
            <div class="-mx-1 overflow-x-auto px-1">
                <table class="w-full min-w-[32rem] border-collapse text-sm">
                    <thead>
                        <tr>
                            <th class="w-1/3 px-2 pb-2 text-left text-xs font-medium text-muted"></th>
                            <template x-for="column in q.columns" :key="column">
                                <th class="px-2 pb-2 text-center text-xs font-medium text-muted" x-text="column"></th>
                            </template>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="row in q.rows" :key="row">
                            <tr class="border-t border-themed">
                                <th scope="row" class="py-3 pr-3 text-left text-sm font-medium text-body" x-text="row"></th>
                                <template x-for="column in q.columns" :key="column">
                                    <td class="px-2 py-3 text-center">
                                        <button type="button" :disabled="inert" :aria-label="`${row} — ${column}`"
                                            @click="setMatrix(row, column)"
                                            class="mx-auto flex h-6 w-6 items-center justify-center rounded-full border-2 transition"
                                            :class="matrixValue[row] === column ? 'border-brand-500' : 'border-gray-300 dark:border-gray-600'">
                                            <template x-if="matrixValue[row] === column">
                                                <span class="h-3 w-3 rounded-full" :style="`background-color: ${tint}`"></span>
                                            </template>
                                        </button>
                                    </td>
                                </template>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </template>

        {{-- texto-curto (padrão) --}}
        <template x-if="q.type === 'texto-curto'">
            <input type="text" :disabled="inert" :value="typeof val === 'string' ? val : ''"
                @input="apply($event.target.value)" :placeholder="$t('fill.placeholders.shortText')"
                class="focus-ring w-full rounded-xl border bg-transparent px-4 py-3 text-sm text-body placeholder:text-muted"
                :class="borderClass" />
        </template>
    </div>

    <template x-if="err">
        <p class="mt-2 flex items-center gap-1.5 text-sm text-error-500">
            <x-icon name="alert-triangle" :size="14" />
            <span x-text="$t(err.key, err.params)"></span>
        </p>
    </template>
</div>
