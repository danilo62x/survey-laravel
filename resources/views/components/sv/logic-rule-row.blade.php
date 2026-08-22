@props([
    'rule' => 'rule',
    'questions' => 'questions',
    'change' => '',
    'remove' => '',
])
@php($operators = ['igual', 'diferente', 'maior', 'menor', 'contem'])
@php($actions = ['pular-para', 'mostrar', 'esconder'])
{{-- Uma regra: "se a resposta de X for Y, então ação sobre Z".
     Espelha survey/react sv/LogicRuleRow.tsx. `$change` recebe o patch em `patch`. --}}
<li class="surface-card rounded-xl border p-4" x-data="{
        get r() { return {{ $rule }}; },
        get list() { return {{ $questions }}; },
        push(patch) { {{ $change }} },
        drop() { {{ $remove }} },
        get source() { return this.list.find((q) => q.id === this.r.questionId); },
        get numeric() { return this.source ? ['escala', 'nps', 'numero'].includes(this.source.type) : false; },
        get useSelect() {
            return !!this.source && this.source.choices.length > 0 && (this.r.operator === 'igual' || this.r.operator === 'diferente');
        },
        get targetTitle() {
            const q = this.list.find((x) => x.id === this.r.targetId);
            return (q && q.title) || $t('builder.untitledQuestion');
        },
        label(q, i) { return `${i + 1}. ${q.title || $t('builder.untitledQuestion')}`; },
    }">
    <div class="grid gap-3 lg:grid-cols-12">
        <div class="lg:col-span-4">
            <label class="mb-1 block text-xs font-medium text-muted" x-text="$t('logic.ifAnswer')"></label>
            <select :value="r.questionId" @change="push({ questionId: $event.target.value, value: '' })"
                class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2 text-sm text-body">
                <template x-for="(q, i) in list" :key="q.id">
                    <option :value="q.id" :selected="q.id === r.questionId" x-text="label(q, i)"></option>
                </template>
            </select>
        </div>

        <div class="lg:col-span-2">
            <label class="mb-1 block text-xs font-medium text-muted" x-text="$t('logic.operator')"></label>
            <select :value="r.operator" @change="push({ operator: $event.target.value })"
                class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2 text-sm text-body">
                @foreach ($operators as $op)
                    <option value="{{ $op }}" :selected="r.operator === '{{ $op }}'" x-text="$t('logic.operators.{{ $op }}')"></option>
                @endforeach
            </select>
        </div>

        <div class="lg:col-span-2">
            <label class="mb-1 block text-xs font-medium text-muted" x-text="$t('logic.value')"></label>
            <template x-if="useSelect">
                <select :value="r.value" @change="push({ value: $event.target.value })"
                    class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2 text-sm text-body">
                    <option value="" x-text="$t('logic.choose')"></option>
                    <template x-for="c in source.choices" :key="c.id">
                        <option :value="c.label" :selected="c.label === r.value" x-text="c.label"></option>
                    </template>
                </select>
            </template>
            <template x-if="!useSelect">
                <input :type="numeric ? 'number' : 'text'" :value="r.value" @input="push({ value: $event.target.value })"
                    :placeholder="$t('logic.valuePlaceholder')"
                    class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2 text-sm text-body" />
            </template>
        </div>

        <div class="lg:col-span-2">
            <label class="mb-1 block text-xs font-medium text-muted" x-text="$t('logic.action')"></label>
            <select :value="r.action" @change="push({ action: $event.target.value })"
                class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2 text-sm text-body">
                @foreach ($actions as $action)
                    <option value="{{ $action }}" :selected="r.action === '{{ $action }}'" x-text="$t('logic.actions.{{ $action }}')"></option>
                @endforeach
            </select>
        </div>

        <div class="flex items-end gap-2 lg:col-span-2">
            <div class="min-w-0 flex-1">
                <label class="mb-1 block text-xs font-medium text-muted" x-text="$t('logic.target')"></label>
                <select :value="r.targetId" @change="push({ targetId: $event.target.value })"
                    class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2 text-sm text-body">
                    <template x-for="(q, i) in list" :key="q.id">
                        <option :value="q.id" :selected="q.id === r.targetId" x-text="label(q, i)"></option>
                    </template>
                </select>
            </div>
            <button type="button" @click="drop()" :aria-label="$t('logic.removeRule')" :title="$t('logic.removeRule')"
                class="mb-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-themed text-muted transition hover:text-error-500">
                <x-icon name="trash" :size="15" />
            </button>
        </div>
    </div>

    <p class="mt-3 flex items-start gap-2 text-xs text-muted">
        <x-icon name="git-branch" :size="14" class="mt-0.5 shrink-0" />
        <span class="min-w-0" x-text="$t('logic.sentence', {
            question: (source && source.title) || $t('builder.untitledQuestion'),
            operator: $t('logic.operators.' + r.operator).toLowerCase(),
            value: r.value || '—',
            action: $t('logic.actions.' + r.action).toLowerCase(),
            target: targetTitle,
        })"></span>
    </p>
</li>
