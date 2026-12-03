<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Parallex · Tienda' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@200;300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/shop.css') }}">
</head>
<body class="shop-body">
    <div class="bg-blob blob-1"></div>
    <div class="bg-blob blob-2"></div>

    <div class="shop-layout">
        @include('partials.header')

        <main class="shop-main">
            @if (session('status'))
                <div class="shop-flash">{{ session('status') }}</div>
            @endif
            @yield('content')
        </main>

        @include('partials.footer')
    </div>

    <script>
        // Header show/hide igual que layout app
        const header = document.getElementById('main-header');
        const toggleHeader = document.getElementById('toggle-header');
        const footer = document.getElementById('main-footer');
        const toggleFooter = document.getElementById('toggle-footer');

        toggleHeader?.addEventListener('click', (e) => { e.stopPropagation(); header.classList.toggle('hidden'); });
        toggleFooter?.addEventListener('click', (e) => { e.stopPropagation(); footer.classList.toggle('hidden'); });
        header?.addEventListener('click', (e) => e.stopPropagation());
        footer?.addEventListener('click', (e) => e.stopPropagation());
        document.addEventListener('click', () => {
            if (header && !header.classList.contains('hidden')) header.classList.add('hidden');
            if (footer && !footer.classList.contains('hidden')) footer.classList.add('hidden');
        });

        // Auto-hide con scroll
        let scrollTimeout;
        window.addEventListener('scroll', () => {
            if (header && !header.classList.contains('hidden')) header.classList.add('hidden');
            if (footer && !footer.classList.contains('hidden')) footer.classList.add('hidden');
        }, { passive: true });
    </script>
    <script src="{{ asset('js/tracking.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
