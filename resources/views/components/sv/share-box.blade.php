@props([
    'survey' => 'survey',
])
{{-- Link público, código de leitura e trecho para incorporar.
     Espelha survey/react sv/ShareBox.tsx. --}}
<div class="grid gap-5 lg:grid-cols-3" x-data="{
        copied: null,
        get survey() { return {{ $survey }}; },
        get link() { return `${window.location.origin}/f/${this.survey.slug}`; },
        get embed() {
            return `<iframe src=&quot;${this.link}&quot; width=&quot;100%&quot; height=&quot;640&quot; frameborder=&quot;0&quot; title=&quot;${this.survey.title}&quot;></iframe>`;
        },
        async copy(text, key) {
            await window.SV.copyText(text);
            this.copied = key;
            $store.ui.notifySuccess($t('share.copied'));
            setTimeout(() => { this.copied = null; }, 2000);
        },
    }">
    <div class="surface-card rounded-2xl border p-5 md:p-6 lg:col-span-2">
        <h3 class="text-base font-semibold text-heading" x-text="$t('share.linkTitle')"></h3>
        <p class="mt-1 text-sm text-muted" x-text="$t('share.linkDesc')"></p>

        <div class="mt-4 flex flex-col gap-2 sm:flex-row">
            <input readonly :value="link" :aria-label="$t('share.linkTitle')"
                class="focus-ring min-w-0 flex-1 rounded-lg border border-themed bg-gray-50 px-3.5 py-2.5 text-sm text-body dark:bg-gray-900/40" />
            <button type="button" @click="copy(link, 'link')"
                class="inline-flex h-11 shrink-0 items-center justify-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                <template x-if="copied === 'link'"><x-icon name="check" :size="16" /></template>
                <template x-if="copied !== 'link'"><x-icon name="copy" :size="16" /></template>
                <span x-text="copied === 'link' ? $t('share.copiedShort') : $t('common.copy')"></span>
            </button>
        </div>

        <h3 class="mt-8 text-base font-semibold text-heading" x-text="$t('share.embedTitle')"></h3>
        <p class="mt-1 text-sm text-muted" x-text="$t('share.embedDesc')"></p>
        <textarea readonly rows="3" :value="embed" :aria-label="$t('share.embedTitle')"
            class="focus-ring mt-4 w-full resize-none rounded-lg border border-themed bg-gray-50 px-3.5 py-2.5 font-mono text-xs text-body dark:bg-gray-900/40"></textarea>
        <button type="button" @click="copy(embed, 'embed')"
            class="mt-3 inline-flex h-10 items-center gap-2 rounded-lg border border-themed px-4 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
            <template x-if="copied === 'embed'"><x-icon name="check" :size="16" /></template>
            <template x-if="copied !== 'embed'"><x-icon name="code" :size="16" /></template>
            <span x-text="copied === 'embed' ? $t('share.copiedShort') : $t('share.copyEmbed')"></span>
        </button>
    </div>

    <div class="surface-card flex flex-col items-center rounded-2xl border p-5 text-center md:p-6">
        <h3 class="text-base font-semibold text-heading" x-text="$t('share.qrTitle')"></h3>
        <p class="mt-1 text-sm text-muted" x-text="$t('share.qrDesc')"></p>
        <div class="mt-5">
            <x-sv.qr-code value="link" />
        </div>
        <a :href="link" target="_blank" rel="noreferrer"
            class="mt-5 inline-flex h-10 items-center gap-2 rounded-lg border border-themed px-4 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
            <x-icon name="external-link" :size="16" />
            <span x-text="$t('share.openForm')"></span>
        </a>
    </div>
</div>
