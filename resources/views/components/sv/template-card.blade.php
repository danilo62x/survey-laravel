@props([
    'template' => 'template',
    'actionLabel' => "\$t('templates.use')",
    'action' => '',
    'showCover' => 'true',
])
{{-- Cartão de modelo com prévia das primeiras perguntas.
     Espelha survey/react sv/TemplateCard.tsx. --}}
<article class="surface-card flex flex-col overflow-hidden rounded-2xl border shadow-theme-sm transition hover:shadow-theme-md"
    x-data="{
        get tpl() { return {{ $template }}; },
        get preview() { return this.tpl.questions.slice(0, 4); },
        get cover() { return {{ $showCover }}; },
        run() { {{ $action }} },
    }">
    <template x-if="cover">
        <div class="relative h-28 overflow-hidden">
            <img :src="$img(tpl.slug, 640, 280)" alt="" loading="lazy" class="h-full w-full object-cover" />
            <span class="absolute bottom-3 left-4 flex h-10 w-10 items-center justify-center rounded-xl text-white shadow-theme-md"
                :style="`background-color: ${tpl.color}`">
                <x-sv.icon-by-name name="tpl.icon" :size="20" />
            </span>
        </div>
    </template>

    <div class="flex min-w-0 flex-1 flex-col p-5">
        <div class="flex min-w-0 items-start gap-3">
            <template x-if="!cover">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-white"
                    :style="`background-color: ${tpl.color}`">
                    <x-sv.icon-by-name name="tpl.icon" :size="20" />
                </span>
            </template>
            <div class="min-w-0">
                <h3 class="text-base font-semibold break-words text-heading" x-text="tpl.name"></h3>
                <p class="mt-1 text-sm text-muted" x-text="tpl.objective"></p>
            </div>
        </div>

        <ul class="mt-4 flex flex-1 flex-col gap-1.5">
            <template x-for="question in preview" :key="question.id">
                <li class="flex min-w-0 items-center gap-2 text-xs text-muted">
                    <x-sv.type-icon type="question.type" :size="13" />
                    <span class="min-w-0 truncate" x-text="question.title"></span>
                </li>
            </template>
            <template x-if="tpl.questions.length > preview.length">
                <li class="text-xs text-muted" x-text="$t('templates.more', { count: tpl.questions.length - preview.length })"></li>
            </template>
        </ul>

        <div class="mt-5 flex items-center justify-between gap-3">
            <span class="text-xs text-muted" x-text="$t('templates.questionCount', { count: tpl.questions.length })"></span>
            <button type="button" @click="run()"
                class="inline-flex h-9 shrink-0 items-center gap-1.5 rounded-lg bg-brand-500 px-3.5 text-xs font-medium text-white transition hover:bg-brand-600">
                <x-icon name="plus" :size="14" />
                <span x-text="{{ $actionLabel }}"></span>
            </button>
        </div>
    </div>
</article>
