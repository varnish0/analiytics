@extends('layouts.app')

@section('content')
<div class="timeline-wrapper" id="timeline-scroll-area">
    
    <!-- Título Fijo de Introducción -->
    <div class="timeline-intro">
        <h1>NUESTRA<br><span style="color: var(--cherry-red); font-weight: 600;">HISTORIA</span></h1>
    </div>

    <!-- Línea de Progreso Base -->
    <div class="timeline-line"></div>
    <!-- Línea de Progreso Activa (Roja) -->
    <div class="timeline-progress" id="timeline-progress"></div>

    <!-- Nodos del Timeline -->
    @php
        $events = [
            ['year' => '2004', 'title' => 'La Visión', 'desc' => 'Nace la idea de crear un museo sin fronteras físicas, enfocado en el arte transversal.'],
            ['year' => '2005', 'title' => 'Primera Exposición', 'desc' => 'Se realiza la primera muestra temporal en un garaje remodelado.'],
            ['year' => '2006', 'title' => 'Fundación Parallex', 'desc' => 'Se establece legalmente la fundación para preservar la visión artística.'],
            ['year' => '2007', 'title' => 'Colección Orígenes', 'desc' => 'Adquisición de la primera colección permanente de obras contemporáneas.'],
            ['year' => '2008', 'title' => 'Expansión Digital', 'desc' => 'Lanzamiento del primer catálogo interactivo del museo en internet.'],
            ['year' => '2009', 'title' => 'Premio a la Innovación', 'desc' => 'Galardonados por nuestra integración pionera de tecnología y arte clásico.'],
            ['year' => '2010', 'title' => 'El Gran Pabellón', 'desc' => 'Inauguración de la monumental sede arquitectónica principal.'],
            ['year' => '2011', 'title' => 'Alianzas Globales', 'desc' => 'Iniciamos el primer intercambio cultural y de obras con museos europeos.'],
            ['year' => '2012', 'title' => 'Archivo Abierto', 'desc' => 'Apertura de nuestros extensos archivos históricos al público investigador.'],
            ['year' => '2013', 'title' => 'Arte Inmersivo', 'desc' => 'Primera sala del mundo dedicada a proyecciones 360 y arte generativo.'],
            ['year' => '2014', 'title' => 'Década Transversal', 'desc' => 'Celebración de los 10 primeros años con una espectacular muestra retrospectiva.'],
            ['year' => '2015', 'title' => 'Programa Educativo', 'desc' => 'Lanzamiento de talleres inmersivos gratuitos para escuelas y academias.'],
            ['year' => '2016', 'title' => 'Colección Líquida', 'desc' => 'Gran exhibición centrada en obras de cristal líquido, espejos y luz de neón.'],
            ['year' => '2017', 'title' => 'Realidad Aumentada', 'desc' => 'Implementación pionera de recorridos interactivos con AR a través del museo.'],
            ['year' => '2018', 'title' => 'El Anexo Oscuro', 'desc' => 'Apertura de una nueva ala dedicada exclusivamente al minimalismo y diseño conceptual.'],
            ['year' => '2019', 'title' => 'Récord Histórico', 'desc' => 'El museo supera oficialmente el millón de visitantes físicos en un solo año.'],
            ['year' => '2020', 'title' => 'Santuario Virtual', 'desc' => 'Transición exitosa a una experiencia 100% digital durante la coyuntura global.'],
            ['year' => '2021', 'title' => 'Renacimiento Híbrido', 'desc' => 'Reapertura oficial fusionando la experiencia física con el plano digital.'],
            ['year' => '2022', 'title' => 'Bóveda de Cristal', 'desc' => 'Nueva colección permanente de esculturas transparentes y arte fotónico.'],
            ['year' => '2023', 'title' => 'Simbiosis IA', 'desc' => 'La primera exposición curada y co-creada enteramente con Inteligencia Artificial.'],
            ['year' => '2024', 'title' => 'Futuro Infinito', 'desc' => 'Consolidación definitiva como el museo de arte transversal líder a nivel mundial.'],
        ];
    @endphp

    @foreach($events as $index => $event)
        <div class="timeline-node {{ $index % 2 == 0 ? 'top' : 'bottom' }}">
            <div class="node-content">
                <span class="node-year">{{ $event['year'] }}</span>
                <h3 class="node-title">{{ $event['title'] }}</h3>
                <p class="node-desc">{{ $event['desc'] }}</p>
            </div>
            <div class="node-point"></div>
        </div>
    @endforeach

    <!-- Espacio final -->
    <div id="end-spacer" style="min-width: 15vw; flex-shrink: 0;"></div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const nodes = document.querySelectorAll('.timeline-node');
    const scrollContainer = document.querySelector('.horizontal-scroll-container'); 
    const progressLine = document.getElementById('timeline-progress');
    const wrapper = document.getElementById('timeline-scroll-area');

    // Animación de aparición de Nodos al Scrollear
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            } else {
                // Efecto opcional: Que desaparezcan al salir
                entry.target.classList.remove('visible'); 
            }
        });
    }, {
        root: scrollContainer,
        threshold: 0.6,
        rootMargin: '0px -5% 0px -5%'
    });

    nodes.forEach(node => observer.observe(node));

    // Animación de la línea roja rellenándose (Porcentaje a medida que avanzas)
    scrollContainer.addEventListener('scroll', () => {
        const scrollLeft = scrollContainer.scrollLeft;
        const totalScrollableWidth = wrapper.scrollWidth - scrollContainer.clientWidth;
        
        if(totalScrollableWidth > 0) {
            let percentage = (scrollLeft / totalScrollableWidth) * 100;
            if (percentage > 100) percentage = 100;
            if (percentage < 0) percentage = 0;
            progressLine.style.width = `${percentage}%`;
        }
    });

    // Iniciar con la línea en la posición correcta (0 o más si se recarga ya scrolleado)
    scrollContainer.dispatchEvent(new Event('scroll'));
});
</script>
@endsection
