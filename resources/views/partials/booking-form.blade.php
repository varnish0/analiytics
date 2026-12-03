<div class="booking-wrapper">
    
    <!-- MASTER STICKY CONTAINER (Nunca se desliza horizontalmente) -->
    <div class="master-sticky-container" style="position: sticky; left: 0; top: 0; width: 100vw; height: 100vh; margin-right: -100vw; flex-shrink: 0; display: flex; justify-content: center; align-items: center; z-index: 10; pointer-events: none;">
        
        <!-- Título Recto (Phase 1) -->
        <div class="straight-title-container" id="straight-title">
            <h1 style="font-size: 5rem; font-weight: 200; letter-spacing: 5px; color: var(--text-primary); margin:0;">NUEVA <span style="color: var(--cherry-red); font-weight: 600;">RESERVA</span></h1>
        </div>

        <!-- Anillo Dinámico (Phase 2+) -->
        <svg viewBox="0 0 1000 1000" class="circular-text-svg" id="ring-title" style="opacity: 0; transform: scale(1.1);">
            <path id="circle-path" d="M 500, 120 A 380,380 0 1,1 499.9,120" fill="none" />
            <text class="circular-text">
                <textPath href="#circle-path" id="booking-title-path"></textPath>
            </text>
        </svg>

        <!-- UI CENTRAL (Inputs estáticos que nunca salen del círculo) -->
        <div class="center-ui-container" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 100%; max-width: 360px; pointer-events: auto;">
            
            <!-- Phase 1: Intro -->
            <div class="ui-phase" id="ui-1" style="position: absolute; top:50%; left:50%; transform: translate(-50%, -50%); opacity: 1; transition: opacity 0.4s ease; width: 100%;">
                <p class="scramble-text" style="color: var(--text-secondary); font-size: 1.2rem; letter-spacing: 5px; text-transform: uppercase; font-weight: 200; text-align: center; margin:0;" data-text="DESLIZA PARA EMPEZAR">DESLIZA PARA EMPEZAR</p>
            </div>

            <!-- Phase 2: Nombre y Fecha -->
            <div class="ui-phase" id="ui-2" style="position: absolute; top:50%; left:50%; transform: translate(-50%, -50%); opacity: 0; pointer-events: none; transition: opacity 0.4s ease; width: 100%; display: flex; flex-direction: column; gap: 2rem;">
                <input type="text" id="b-nombre" class="minimal-input scramble-input" placeholder="TU NOMBRE" data-placeholder="TU NOMBRE">
                <!-- Se usa type='text' por defecto para forzar el centrado absoluto. Cambia a 'date' solo al enfocar. -->
                <input type="text" id="b-fecha" class="minimal-input scramble-input" placeholder="FECHA DE VISITA" data-placeholder="FECHA DE VISITA" onfocus="(this.type='date')" onblur="if(!this.value) this.type='text'">
            </div>

            <!-- Phase 3: Correo y Hora -->
            <div class="ui-phase" id="ui-3" style="position: absolute; top:50%; left:50%; transform: translate(-50%, -50%); opacity: 0; pointer-events: none; transition: opacity 0.4s ease; width: 100%; display: flex; flex-direction: column; gap: 2rem;">
                <input type="email" id="b-email" class="minimal-input scramble-input" placeholder="TU CORREO" data-placeholder="TU CORREO">
                <input type="text" id="b-hora" class="minimal-input scramble-input" placeholder="HORA ESTIMADA" data-placeholder="HORA ESTIMADA" onfocus="(this.type='time')" onblur="if(!this.value) this.type='text'">
            </div>

            <!-- Phase 4: Confirmar -->
            <div class="ui-phase" id="ui-4" style="position: absolute; top:50%; left:50%; transform: translate(-50%, -50%); opacity: 0; pointer-events: none; transition: opacity 0.4s ease; width: 100%; display: flex; justify-content: center;">
                <button type="button" class="btn scramble-btn" style="padding: 1.5rem 5rem; font-size: 1.2rem;" data-text="CONFIRMAR">CONFIRMAR</button>
            </div>

        </div>
    </div>

    <!-- Puntos de Anclaje Fantasmas para arrastrar el scroll nativo -->
    <div class="scroll-ghost" data-target="ui-1" style="width: 100vw; height: 100vh; scroll-snap-align: center; flex-shrink: 0;"></div>
    <div class="scroll-ghost" data-target="ui-2" style="width: 100vw; height: 100vh; scroll-snap-align: center; flex-shrink: 0;"></div>
    <div class="scroll-ghost" data-target="ui-3" style="width: 100vw; height: 100vh; scroll-snap-align: center; flex-shrink: 0;"></div>
    <div class="scroll-ghost" data-target="ui-4" style="width: 100vw; height: 100vh; scroll-snap-align: center; flex-shrink: 0;"></div>

</div>

<!-- Lógica Completa -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // --- 1. Lógica del Anillo Multicolor ---
        const titlePath = document.getElementById('booking-title-path');
        const iNombre = document.getElementById('b-nombre');
        const iFecha = document.getElementById('b-fecha');
        const iHora = document.getElementById('b-hora');

        const updateTitle = () => {
            const nom = iNombre.value.trim();
            const fec = iFecha.value;
            const hor = iHora.value;

            let htmlDetails = [];
            let plainLength = 0;

            htmlDetails.push(`<tspan fill="#ffffff">RESERVA DE</tspan>`);
            plainLength += 10;
            
            htmlDetails.push(`<tspan fill="rgba(255,255,255,0.3)">•</tspan>`);
            plainLength += 3;

            if (nom) {
                htmlDetails.push(`<tspan fill="var(--cherry-red)" font-weight="600">${nom.toUpperCase()}</tspan>`);
                plainLength += nom.length;
                htmlDetails.push(`<tspan fill="rgba(255,255,255,0.3)">•</tspan>`);
                plainLength += 3;
            }

            if (fec) {
                const fecFormatted = fec.split('-').reverse().join('/');
                htmlDetails.push(`<tspan fill="#ffffff">${fecFormatted}</tspan>`);
                plainLength += fecFormatted.length;
                htmlDetails.push(`<tspan fill="rgba(255,255,255,0.3)">•</tspan>`);
                plainLength += 3;
            }

            if (hor) {
                htmlDetails.push(`<tspan fill="var(--cherry-red)" font-weight="600">${hor}</tspan>`);
                plainLength += hor.length;
                htmlDetails.push(`<tspan fill="rgba(255,255,255,0.3)">•</tspan>`);
                plainLength += 3;
            }

            const htmlText = htmlDetails.join(' ');
            const R = 380;
            const circumference = 2 * Math.PI * R;
            const charAspect = 0.55; 
            const maxFontSize = 75; 
            
            let fontSize = maxFontSize;
            let expectedLength = plainLength * fontSize * charAspect;
            const isComplete = (nom && fec && hor);

            if (isComplete) {
                fontSize = circumference / (plainLength * charAspect);
                if (fontSize > 180) fontSize = 180;
                titlePath.setAttribute('textLength', circumference);
                titlePath.setAttribute('lengthAdjust', 'spacing');
            } else {
                if (expectedLength > circumference) {
                    fontSize = circumference / (plainLength * charAspect);
                    titlePath.setAttribute('textLength', circumference);
                    titlePath.setAttribute('lengthAdjust', 'spacing');
                } else {
                    fontSize = maxFontSize;
                    titlePath.removeAttribute('textLength');
                    titlePath.removeAttribute('lengthAdjust');
                }
            }
            titlePath.innerHTML = htmlText;
            titlePath.style.fontSize = `${fontSize}px`;
        };

        iNombre.addEventListener('input', updateTitle);
        iFecha.addEventListener('change', updateTitle);
        iHora.addEventListener('change', updateTitle);
        updateTitle();

        // --- 2. Transición del Círculo al hacer Scroll ---
        const scrollContainer = document.querySelector('.horizontal-scroll-container');
        const straightTitle = document.getElementById('straight-title');
        const ringTitle = document.getElementById('ring-title');

        const handleScroll = () => {
            if (!scrollContainer) return;
            const scrollLeft = scrollContainer.scrollLeft;
            const vw = window.innerWidth;
            
            if (scrollLeft > vw * 0.1) {
                straightTitle.style.opacity = '0';
                straightTitle.style.transform = 'translate(-50%, -50%) scale(0.9)';
                ringTitle.style.opacity = '1';
                ringTitle.style.transform = 'scale(1)';
            } else {
                straightTitle.style.opacity = '1';
                straightTitle.style.transform = 'translate(-50%, -50%) scale(1)';
                ringTitle.style.opacity = '0';
                ringTitle.style.transform = 'scale(1.1)';
            }
        };
        scrollContainer.addEventListener('scroll', handleScroll);
        handleScroll();

        // --- 3. Animación Cipher de Inputs en el Centro ---
        const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789@#$%&*';

        const scrambleText = (element, finalString, isInput) => {
            let iterations = 0;
            const interval = setInterval(() => {
                let scrambled = finalString.split('').map((char, index) => {
                    if (char === ' ') return ' ';
                    if(index < iterations) return char;
                    return chars[Math.floor(Math.random() * chars.length)];
                }).join('');
                
                if (isInput) element.setAttribute('placeholder', scrambled);
                else element.innerText = scrambled;
                
                iterations += 1/2; 
                if(iterations >= finalString.length) {
                    clearInterval(interval);
                    if (isInput) element.setAttribute('placeholder', finalString);
                    else element.innerText = finalString;
                }
            }, 30);
        };

        const triggerCipher = (phaseNode) => {
            // Textos normales
            phaseNode.querySelectorAll('.scramble-text, .scramble-btn').forEach(el => {
                scrambleText(el, el.getAttribute('data-text'), false);
            });
            // Placeholders de los inputs
            phaseNode.querySelectorAll('.scramble-input').forEach(el => {
                if(!el.value) { // Solo si están vacíos
                    scrambleText(el, el.getAttribute('data-placeholder'), true);
                }
            });
        };

        // Observador que dispara el Cipher al cambiar de fase
        const ghosts = document.querySelectorAll('.scroll-ghost');
        let activePhaseId = null;

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if(entry.isIntersecting) {
                    const targetId = entry.target.getAttribute('data-target');
                    if (activePhaseId !== targetId) {
                        
                        if(activePhaseId) {
                            const oldUI = document.getElementById(activePhaseId);
                            if(oldUI) {
                                oldUI.style.opacity = '0';
                                oldUI.style.pointerEvents = 'none';
                            }
                        }
                        
                        const newUI = document.getElementById(targetId);
                        if(newUI) {
                            newUI.style.opacity = '1';
                            newUI.style.pointerEvents = 'auto';
                            triggerCipher(newUI);
                        }
                        
                        activePhaseId = targetId;
                    }
                }
            });
        }, { threshold: 0.5 }); // Se activa al llegar a la mitad de la pantalla

        ghosts.forEach(g => observer.observe(g));
    });
</script>
