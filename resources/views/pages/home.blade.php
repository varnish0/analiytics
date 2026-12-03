@extends('layouts.app')

@section('content')
<style>
    /* =========================================
       ESTILOS HOME (Monolito)
       ========================================= */
    .home-wrapper {
        width: 100vw;
        height: 100vh;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        position: relative;
        background: #030303;
        overflow: hidden;
        flex-shrink: 0;
    }

    /* Cuadrícula sutil (Estilo Nothing) */
    .home-wrapper::before {
        content: '';
        position: absolute;
        width: 100%;
        height: 100%;
        background-image: 
            linear-gradient(rgba(255, 255, 255, 0.02) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255, 255, 255, 0.02) 1px, transparent 1px);
        background-size: 80px 80px;
        z-index: 1;
        pointer-events: none;
    }

    /* Tipografía colosal con gradiente animado */
    .monolith-text {
        font-size: 16vw; /* Más grande porque PARALAX es más corto */
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: -8px;
        line-height: 0.85;
        margin: 0;
        z-index: 2;
        text-align: center;
        
        /* Gradiente premium animado en lugar de imagen */
        background: linear-gradient(
            110deg, 
            #222 0%, 
            #444 20%, 
            var(--cherry-red) 45%, 
            #ff4d6d 55%, 
            #ffffff 75%, 
            #222 100%
        );
        background-size: 250% auto;
        color: transparent;
        -webkit-background-clip: text;
        background-clip: text;
        
        /* Animación fluida del gradiente */
        animation: gradientPan 8s cubic-bezier(0.4, 0, 0.2, 1) infinite alternate;
        
        filter: drop-shadow(0 0 40px rgba(255, 42, 75, 0.15));
    }

    @keyframes gradientPan {
        0% { background-position: 0% 50%; }
        100% { background-position: 100% 50%; }
    }

    .subtitle {
        position: absolute;
        bottom: 25vh;
        left: 0;
        width: 100vw;
        text-align: center;
        color: #fff;
        font-size: 1rem;
        letter-spacing: 2vw;
        margin: 0;
        z-index: 10;
        font-weight: 300;
        text-transform: uppercase;
        opacity: 0.9;
        pointer-events: none; /* Para no interferir con el ratón */
    }
    
    /* Bloquear scroll nativo para que el script lo tome */
    .horizontal-scroll-container {
        overflow: hidden !important; 
    }
</style>

<div class="home-wrapper">
    <h1 class="monolith-text">PARALLAX</h1>
    <h2 class="subtitle">El arte no se mira, se atraviesa</h2>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const title = document.querySelector('.monolith-text');
    
    // Valores base para que por defecto se vea gigante y estirado como pediste
    let globalScale = 2.5; 
    let stretchX = 0.45;   

    // Aplicar los valores por defecto al cargar
    title.style.transform = `scale(${globalScale * stretchX}, ${globalScale})`;

    window.addEventListener('wheel', (e) => {
        // Prevenir la navegación o rebote del navegador
        e.preventDefault();

        // Rueda Vertical (e.deltaY): Hace las letras más grandes o pequeñas
        globalScale += e.deltaY * -0.003;
        
        // Rueda Horizontal/Lateral (e.deltaX): Hace las letras más largas (estira el eje X)
        stretchX += e.deltaX * 0.003;

        // Límites elásticos para no romper la pantalla
        globalScale = Math.max(0.5, Math.min(globalScale, 6));
        stretchX = Math.max(0.2, Math.min(stretchX, 5));

        // Aplicamos la deformación
        title.style.transform = `scale(${globalScale * stretchX}, ${globalScale})`;
        
    }, { passive: false }); // Permitir e.preventDefault()
});
</script>
@endsection
