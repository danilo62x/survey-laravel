@props(['items' => []])
{{-- Espelha survey/react ui/Breadcrumb.tsx. Item: ['labelKey'|'label'|'labelExpr', 'href'?, 'icon'?] --}}
<nav aria-label="Breadcrumb" x-data>
    <ol class="flex flex-wrap items-center gap-1.5 text-sm">
        @foreach ($items as $i => $item)
            @php($last = $i === count($items) - 1)
            <li class="flex min-w-0 items-center gap-1.5">
                @if (!empty($item['href']) && !$last)
                    <a href="{{ $item['href'] }}" class="inline-flex min-w-0 items-center gap-1.5 text-muted transition hover:text-brand-600 dark:hover:text-brand-400">
                        @isset($item['icon'])<x-icon name="{{ $item['icon'] }}" :size="15" />@endisset
                        <span class="min-w-0 truncate"
                            @isset($item['labelKey']) data-i18n="{{ $item['labelKey'] }}" x-text="$t('{{ $item['labelKey'] }}')" @endisset
                            @isset($item['labelExpr']) x-text="{{ $item['labelExpr'] }}" @endisset
                        >{{ $item['label'] ?? '' }}</span>
                    </a>
                @else
                    <span @if ($last) aria-current="page" @endif class="inline-flex min-w-0 items-center gap-1.5 {{ $last ? 'font-medium text-heading' : 'text-muted' }}">
                        @isset($item['icon'])<x-icon name="{{ $item['icon'] }}" :size="15" />@endisset
                        <span class="min-w-0 truncate"
                            @isset($item['labelKey']) data-i18n="{{ $item['labelKey'] }}" x-text="$t('{{ $item['labelKey'] }}')" @endisset
                            @isset($item['labelExpr']) x-text="{{ $item['labelExpr'] }}" @endisset
                        >{{ $item['label'] ?? '' }}</span>
                    </span>
                @endif
                @unless ($last)
                    <x-icon name="chevron-right" :size="14" class="text-gray-400" />
                @endunless
            </li>
        @endforeach
    </ol>
</nav>
