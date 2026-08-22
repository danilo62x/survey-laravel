@props([
    'value' => 'link',
    'size' => 160,
])
{{-- Marca visual de código para leitura, gerada a partir do endereço — sem
     dependência externa. Espelha survey/react sv/QrCode.tsx. Os módulos saem
     num único <path>: <template x-for> dentro de <svg> cairia no namespace
     errado e o Alpine não conseguiria clonar o conteúdo. --}}
<svg x-data="{ get qrD() { return window.SV.qrPath({{ $value }}); } }"
    viewBox="0 0 25 25" width="{{ $size }}" height="{{ $size }}"
    role="img" :aria-label="{{ $value }}" class="rounded-xl bg-white p-2 shadow-theme-xs">
    <path :d="qrD" fill="#101828" />
</svg>
