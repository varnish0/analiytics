<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Museo Transversal</title>
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@200;300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <!-- Abstract background blobs for Liquid Glass effect -->
    <div class="bg-blob blob-1"></div>
    <div class="bg-blob blob-2"></div>

    <div class="layout-wrapper">
        @include('partials.header')

        <main class="horizontal-scroll-container">
            @yield('content')
        </main>

        @include('partials.footer')
    </div>

    <!-- Toggle scripts and Auto-Hide -->
    <script>
        const header = document.getElementById('main-header');
        const footer = document.getElementById('main-footer');
        const toggleHeader = document.getElementById('toggle-header');
        const toggleFooter = document.getElementById('toggle-footer');
        const scrollContainer = document.querySelector('.horizontal-scroll-container');

        // Toggles manuales
        toggleHeader.addEventListener('click', function(e) {
            e.stopPropagation();
            header.classList.toggle('hidden');
        });
        
        toggleFooter.addEventListener('click', function(e) {
            e.stopPropagation();
            footer.classList.toggle('hidden');
        });

        // Prevenir que clics dentro del menú lo oculten
        header.addEventListener('click', function(e) { e.stopPropagation(); });
        footer.addEventListener('click', function(e) { e.stopPropagation(); });

        // Ocultar si se hace clic en cualquier otro lado (el lienzo)
        document.addEventListener('click', function() {
            if (!header.classList.contains('hidden')) header.classList.add('hidden');
            if (!footer.classList.contains('hidden')) footer.classList.add('hidden');
        });

        // Ocultar al hacer scroll y animar el título (Ola de letras)
        const waveTitle = document.getElementById('wave-title');
        let scrollTimeout;

        const handleScroll = function() {
            if (!header.classList.contains('hidden')) header.classList.add('hidden');
            if (!footer.classList.contains('hidden')) footer.classList.add('hidden');
            
            // Activar ola de letras
            if(waveTitle) {
                waveTitle.classList.add('is-surfing');
                
                window.clearTimeout(scrollTimeout);
                scrollTimeout = setTimeout(() => {
                    // Detener ola cuando paras de deslizar
                    waveTitle.classList.remove('is-surfing');
                }, 100);
            }
        };

        scrollContainer.addEventListener('scroll', handleScroll, { passive: true });
        document.addEventListener('wheel', handleScroll, { passive: true });
        document.addEventListener('touchmove', handleScroll, { passive: true });
    </script>
    <script src="{{ asset('js/tracking.js') }}" defer></script>
</body>
</html>
