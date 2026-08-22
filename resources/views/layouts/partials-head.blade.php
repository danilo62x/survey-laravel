{{-- <head> compartilhado + bootstrap do window.SV para todos os layouts. --}}
<meta charset="UTF-8" />
<link rel="icon" type="image/svg+xml" href="/favicon.svg" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="manifest" href="/manifest.webmanifest" />
<meta name="theme-color" content="#465fff" />
<title>{{ isset($pageTitle) && $pageTitle ? $pageTitle . ' · ' : '' }}Sondagem — Pesquisas &amp; Formulários</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
<script>
    // Dados fictícios canônicos, compartilhados com os stores do Alpine
    // (espelham survey/react src/data + stores).
    window.SV = {
        surveys: @json(\App\Support\SvData::surveys()),
        responses: @json(\App\Support\SvData::responses()),
        contacts: @json(\App\Support\SvData::contacts()),
        templates: @json(\App\Support\SvData::templates()),
        testimonials: @json(\App\Support\SvData::testimonials()),
        plans: @json(\App\Support\SvData::plans()),
        user: @json(session('user')),
        demo: { email: '{{ \App\Support\MockUsers::DEMO_EMAIL }}', password: '{{ \App\Support\MockUsers::DEMO_PASSWORD }}' },
    };
</script>
@stack('head')
