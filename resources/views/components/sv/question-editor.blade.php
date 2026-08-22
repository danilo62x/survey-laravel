@props([
    'question' => 'selected',
    'change' => '',
    'remove' => '',
])
@php($types = ['texto-curto', 'texto-longo', 'escolha-unica', 'multipla-escolha', 'escala', 'nps', 'data', 'email', 'numero', 'matriz'])
{{-- Painel lateral que edita a pergunta selecionada — espelha
     survey/react sv/QuestionEditor.tsx. `$change` recebe o patch em `patch`. --}}
<div class="flex flex-col gap-5" x-data="{
        get q() { return {{ $question }}; },
        push(patch) { {{ $change }} },
        drop() { {{ $remove }} },
        get hasChoices() { return this.q.type === 'escolha-unica' || this.q.type === 'multipla-escolha'; },
        get hasRange() { return this.q.type === 'escala' || this.q.type === 'numero'; },
        get isMatrix() { return this.q.type === 'matriz'; },
        setChoice(id, value) {
            this.push({ choices: this.q.choices.map((c) => (c.id === id ? { ...c, label: value } : c)) });
        },
        addChoice() {
            const next = {
                id: `${this.q.id}-o${this.q.choices.length + 1}-${Math.random().toString(36).slice(2, 5)}`,
                label: $t('builder.newOption', { index: this.q.choices.length + 1 }),
            };
            this.push({ choices: [...this.q.choices, next] });
        },
        removeChoice(id) { this.push({ choices: this.q.choices.filter((c) => c.id !== id) }); },
        setListItem(key, index, value) {
            this.push({ [key]: this.q[key].map((item, i) => (i === index ? value : item)) });
        },
        addListItem(key) {
            this.push({ [key]: [...this.q[key], $t(key === 'rows' ? 'builder.newRow' : 'builder.newColumn')] });
        },
        removeListItem(key, index) { this.push({ [key]: this.q[key].filter((_, i) => i !== index) }); },
        changeType(type) {
            const patch = { type };
            if ((type === 'escolha-unica' || type === 'multipla-escolha') && this.q.choices.length === 0) {
                patch.choices = [1, 2, 3].map((n) => ({ id: `${this.q.id}-o${n}`, label: $t('builder.newOption', { index: n }) }));
            }
            if (type === 'escala' && this.q.min === null) { patch.min = 1; patch.max = 5; }
            if (type === 'numero' && this.q.min === null) { patch.min = 0; patch.max = 100; }
            if (type === 'matriz' && this.q.rows.length === 0) {
                patch.rows = [$t('builder.newRow')];
                patch.columns = [$t('builder.newColumn')];
            }
            this.push(patch);
        },
    }">
    <div>
        <label class="mb-1.5 block text-sm font-medium text-heading" for="q-type" x-text="$t('builder.fields.type')"></label>
        <div class="relative">
            <span class="pointer-events-none absolute top-1/2 left-3 -translate-y-1/2 text-muted">
                <x-sv.type-icon type="q.type" :size="16" />
            </span>
            <select id="q-type" :value="q.type" @change="changeType($event.target.value)"
                class="focus-ring w-full rounded-lg border border-themed bg-transparent py-2.5 pr-3 pl-9 text-sm text-body">
                @foreach ($types as $type)
                    <option value="{{ $type }}" :selected="q.type === '{{ $type }}'" x-text="$t('questionTypes.{{ $type }}')"></option>
                @endforeach
            </select>
        </div>
    </div>

    <div>
        <label class="mb-1.5 block text-sm font-medium text-heading" for="q-title" x-text="$t('builder.fields.title')"></label>
        <textarea id="q-title" rows="2" :value="q.title" @input="push({ title: $event.target.value })"
            :placeholder="$t('builder.fields.titlePlaceholder')"
            class="focus-ring w-full resize-y rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body placeholder:text-muted"></textarea>
    </div>

    <div>
        <label class="mb-1.5 block text-sm font-medium text-heading" for="q-help" x-text="$t('builder.fields.help')"></label>
        <input id="q-help" :value="q.help" @input="push({ help: $event.target.value })"
            :placeholder="$t('builder.fields.helpPlaceholder')"
            class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body placeholder:text-muted" />
    </div>

    <div class="flex items-center justify-between rounded-xl border border-themed px-4 py-3">
        <div class="min-w-0 pr-3">
            <p class="text-sm font-medium text-heading" x-text="$t('builder.fields.required')"></p>
            <p class="text-xs text-muted" x-text="$t('builder.fields.requiredHint')"></p>
        </div>
        <x-ui.switch-toggle checked="q.required" toggle="push({ required: !q.required })" />
    </div>

    <template x-if="hasChoices">
        <div>
            <p class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('builder.fields.options')"></p>
            <ul class="flex flex-col gap-2">
                <template x-for="choice in q.choices" :key="choice.id">
                    <li class="flex items-center gap-2">
                        <input :value="choice.label" @input="setChoice(choice.id, $event.target.value)"
                            class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body" />
                        <button type="button" @click="removeChoice(choice.id)" :disabled="q.choices.length <= 1"
                            :aria-label="$t('common.remove')"
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-themed text-muted transition hover:text-error-500 disabled:opacity-40">
                            <x-icon name="trash" :size="15" />
                        </button>
                    </li>
                </template>
            </ul>
            <button type="button" @click="addChoice()"
                class="mt-2 inline-flex items-center gap-1.5 text-sm font-medium text-brand-600 dark:text-brand-400">
                <x-icon name="plus" :size="15" />
                <span x-text="$t('builder.addOption')"></span>
            </button>
        </div>
    </template>

    <template x-if="hasRange">
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="mb-1.5 block text-sm font-medium text-heading" for="q-min" x-text="$t('builder.fields.min')"></label>
                <input id="q-min" type="number" :value="q.min ?? ''"
                    @input="push({ min: $event.target.value === '' ? null : Number($event.target.value) })"
                    class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body" />
            </div>
            <div>
                <label class="mb-1.5 block text-sm font-medium text-heading" for="q-max" x-text="$t('builder.fields.max')"></label>
                <input id="q-max" type="number" :value="q.max ?? ''"
                    @input="push({ max: $event.target.value === '' ? null : Number($event.target.value) })"
                    class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body" />
            </div>
        </div>
    </template>

    @foreach (['rows' => 'builder.fields.rows', 'columns' => 'builder.fields.columns'] as $key => $labelKey)
        <template x-if="isMatrix">
            <div>
                <p class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('{{ $labelKey }}')"></p>
                <ul class="flex flex-col gap-2">
                    <template x-for="(item, index) in q.{{ $key }}" :key="'{{ $key }}-' + index">
                        <li class="flex items-center gap-2">
                            <input :value="item" @input="setListItem('{{ $key }}', index, $event.target.value)"
                                class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body" />
                            <button type="button" @click="removeListItem('{{ $key }}', index)" :disabled="q.{{ $key }}.length <= 1"
                                :aria-label="$t('common.remove')"
                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-themed text-muted transition hover:text-error-500 disabled:opacity-40">
                                <x-icon name="trash" :size="15" />
                            </button>
                        </li>
                    </template>
                </ul>
                <button type="button" @click="addListItem('{{ $key }}')"
                    class="mt-2 inline-flex items-center gap-1.5 text-sm font-medium text-brand-600 dark:text-brand-400">
                    <x-icon name="plus" :size="15" />
                    <span x-text="$t('{{ $key === 'rows' ? 'builder.addRow' : 'builder.addColumn' }}')"></span>
                </button>
            </div>
        </template>
    @endforeach

    <button type="button" @click="drop()"
        class="inline-flex items-center justify-center gap-2 rounded-lg border border-error-200 px-4 py-2.5 text-sm font-medium text-error-600 transition hover:bg-error-50 dark:border-error-500/30 dark:hover:bg-error-500/10">
        <x-icon name="trash" :size="16" />
        <span x-text="$t('builder.removeQuestion')"></span>
    </button>
</div>
