@props([
    'questions' => 'questions',
    'selectedId' => 'selectedId',
    'conditional' => 'conditional',
    'select' => 'selectedId = id',
    'move' => '',
    'remove' => '',
    'duplicate' => '',
])
{{-- Lista arrastável de perguntas — com setas para quem não usa o mouse.
     Espelha survey/react sv/QuestionList.tsx. `$move` recebe `from`/`to`;
     `$remove` e `$duplicate` recebem `id`. --}}
<ul class="flex flex-col gap-2" x-data="{
        dragIndex: null,
        overIndex: null,
        pick(id) { {{ $select }} },
        moveTo(from, to) { {{ $move }} },
        removeAt(id) { {{ $remove }} },
        duplicateAt(id) { {{ $duplicate }} },
        drop(to) {
            if (this.dragIndex !== null && this.dragIndex !== to) this.moveTo(this.dragIndex, to);
            this.dragIndex = null;
            this.overIndex = null;
        },
    }">
    <template x-for="(question, index) in {{ $questions }}" :key="question.id">
        <li draggable="true"
            @dragstart="dragIndex = index"
            @dragend="dragIndex = null; overIndex = null"
            @dragover.prevent="overIndex = index"
            @drop.prevent="drop(index)"
            class="group flex items-center gap-2 rounded-xl border px-3 py-2.5 transition"
            :class="[
                question.id === ({{ $selectedId }}) ? 'border-brand-500 bg-brand-50 dark:bg-brand-500/10' : 'border-themed surface-card',
                overIndex === index && dragIndex !== null && dragIndex !== index ? 'ring-2 ring-brand-300' : '',
                dragIndex === index ? 'opacity-50' : '',
            ]">
            <span class="cursor-grab text-gray-400 active:cursor-grabbing" :title="$t('builder.dragHint')">
                <x-icon name="grip" :size="16" />
            </span>

            <button type="button" @click="pick(question.id)" class="flex min-w-0 flex-1 items-center gap-2.5 text-left">
                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-gray-100 text-muted dark:bg-gray-800">
                    <x-sv.type-icon type="question.type" :size="14" />
                </span>
                <span class="min-w-0 flex-1">
                    <span class="block truncate text-sm font-medium text-heading"
                        x-text="`${index + 1}. ${question.title || $t('builder.untitledQuestion')}`"></span>
                    <span class="flex items-center gap-1.5 text-[11px] text-muted">
                        <span x-text="$t('questionTypes.' + question.type)"></span>
                        <template x-if="question.required"><span class="text-error-500">*</span></template>
                        <template x-if="({{ $conditional }}).includes(question.id)">
                            <span class="inline-flex items-center gap-1 text-brand-500">
                                <x-icon name="git-branch" :size="11" />
                                <span x-text="$t('builder.conditional')"></span>
                            </span>
                        </template>
                    </span>
                </span>
            </button>

            <div class="flex shrink-0 items-center gap-0.5 opacity-100 lg:opacity-0 lg:group-hover:opacity-100 lg:focus-within:opacity-100">
                <button type="button" @click="moveTo(index, index - 1)" :disabled="index === 0"
                    :title="$t('builder.moveUp')" :aria-label="$t('builder.moveUp')"
                    class="flex h-7 w-7 items-center justify-center rounded-md text-muted transition hover:text-heading disabled:opacity-30">
                    <x-icon name="chevron-up" :size="14" />
                </button>
                <button type="button" @click="moveTo(index, index + 1)" :disabled="index === ({{ $questions }}).length - 1"
                    :title="$t('builder.moveDown')" :aria-label="$t('builder.moveDown')"
                    class="flex h-7 w-7 items-center justify-center rounded-md text-muted transition hover:text-heading disabled:opacity-30">
                    <x-icon name="chevron-down" :size="14" />
                </button>
                <button type="button" @click="duplicateAt(question.id)"
                    :title="$t('builder.duplicateQuestion')" :aria-label="$t('builder.duplicateQuestion')"
                    class="flex h-7 w-7 items-center justify-center rounded-md text-muted transition hover:text-heading">
                    <x-icon name="copy" :size="14" />
                </button>
                <button type="button" @click="removeAt(question.id)"
                    :title="$t('builder.removeQuestion')" :aria-label="$t('builder.removeQuestion')"
                    class="flex h-7 w-7 items-center justify-center rounded-md text-muted transition hover:text-error-500">
                    <x-icon name="trash" :size="14" />
                </button>
            </div>
        </li>
    </template>
</ul>
