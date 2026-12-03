@extends('layouts.app')

@section('content')
<style>
/* Bloquear el scroll horizontal nativo para que el usuario pueda usar el scroll para jugar */
.horizontal-scroll-container {
    overflow: hidden !important; 
}

.museum-game-container {
    display: flex;
    width: 100vw;
    height: 100vh;
    padding: 15vh 5vw 10vh 5vw;
    gap: 4vw;
}

/* === LADO IZQUIERDO: TRAGAPERRAS === */
.slot-section {
    width: 35vw;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
}

.slot-header h2 {
    color: var(--cherry-red);
    font-size: 3rem;
    letter-spacing: 6px;
    margin-bottom: 10px;
    font-weight: 200;
}
.slot-header p {
    color: #666;
    margin-bottom: 40px;
    text-align: center;
    font-size: 1.1rem;
}

.slot-machine {
    background: #0a0a0a;
    border: 1px solid rgba(255,255,255,0.05);
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 30px 60px rgba(0,0,0,0.9), inset 0 0 30px rgba(255,42,75,0.05);
    display: flex;
    gap: 15px;
}

.reel-window {
    width: 120px;
    height: 150px;
    background: #000;
    border-radius: 8px;
    border: 1px solid #222;
    overflow: hidden;
    position: relative;
    box-shadow: inset 0 20px 30px rgba(0,0,0,1);
}

.reel-strip {
    display: flex;
    flex-direction: column;
    width: 100%;
}

.symbol {
    width: 120px;
    height: 150px;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 4rem;
    color: #333;
    font-weight: 200;
    flex-shrink: 0;
}
.symbol.win {
    color: var(--cherry-red);
    text-shadow: 0 0 25px rgba(255,42,75,0.9);
}

.spin-indicator {
    margin-top: 50px;
    color: #555;
    font-size: 1.2rem;
    text-transform: uppercase;
    letter-spacing: 4px;
    animation: pulse 2s infinite;
}
@keyframes pulse {
    0% { opacity: 0.4; }
    50% { opacity: 1; color: var(--cherry-red); }
    100% { opacity: 0.4; }
}

/* === LADO DERECHO: CAJAS BLOQUEADAS === */
.gallery-section {
    flex: 1;
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    grid-template-rows: repeat(3, 1fr);
    gap: 1.5vw;
}

.unlock-box {
    background: #080808;
    border: 1px dashed #222;
    border-radius: 10px;
    display: flex;
    justify-content: center;
    align-items: center;
    position: relative;
    overflow: hidden;
    transition: all 0.5s ease;
}

.unlock-box.locked::after {
    content: 'BLOQUEADO';
    color: #222;
    letter-spacing: 2px;
    font-size: 0.8rem;
    font-weight: 600;
    position: absolute;
    z-index: 2;
}

.unlock-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    opacity: 0;
    transform: scale(1.2);
    transition: all 0.8s ease;
    filter: grayscale(100%);
}

.unlock-box.unlocked {
    border: 1px solid rgba(255,42,75,0.5);
    box-shadow: 0 0 20px rgba(255,42,75,0.1);
}
.unlock-box.unlocked img {
    opacity: 1;
    transform: scale(1);
}
.unlock-box.unlocked:hover img {
    filter: grayscale(0%);
    cursor: pointer;
}

/* Modal Fullscreen */
.unlocked-modal {
    position: fixed;
    top: 0; left: 0; width: 100vw; height: 100vh;
    background: rgba(0,0,0,0.95);
    z-index: 1000;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.5s;
}
.unlocked-modal.active {
    opacity: 1;
    pointer-events: auto;
}
.unlocked-modal img {
    max-width: 80vw;
    max-height: 75vh;
    border-radius: 10px;
    box-shadow: 0 0 60px rgba(255,42,75,0.3);
}
.close-modal {
    margin-top: 40px;
    background: transparent;
    border: 1px solid var(--cherry-red);
    color: #fff;
    padding: 12px 40px;
    cursor: pointer;
    letter-spacing: 3px;
    font-size: 1rem;
    transition: all 0.3s;
}
.close-modal:hover {
    background: var(--cherry-red);
    box-shadow: 0 0 20px rgba(255,42,75,0.5);
}
</style>

<div class="museum-game-container">
    <div class="slot-section">
        <div class="slot-header">
            <h2>GABINETE</h2>
            <p>Haz scroll para jugar. Desbloquea las 12 obras ocultas.</p>
        </div>
        
        <div class="slot-machine">
            <div class="reel-window"><div class="reel-strip" id="strip-1">
                <div class="symbol">Δ</div>
            </div></div>
            <div class="reel-window"><div class="reel-strip" id="strip-2">
                <div class="symbol">Σ</div>
            </div></div>
            <div class="reel-window"><div class="reel-strip" id="strip-3">
                <div class="symbol">Ω</div>
            </div></div>
        </div>
        
        <div class="spin-indicator" id="spin-ind">Desliza el ratón para tirar</div>
    </div>
    
    <div class="gallery-section" id="gallery-grid">
        <!-- Generado por JS -->
    </div>
</div>

<div class="unlocked-modal" id="win-modal">
    <h3 style="color: var(--cherry-red); font-size: 2.5rem; margin-bottom: 30px; font-weight:200; letter-spacing: 5px;">OBRA REVELADA</h3>
    <img src="" id="win-img">
    <button class="close-modal" id="close-modal">CONTINUAR</button>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const images = [];
    for(let i=1; i<=12; i++) {
        images.push(`{{ asset('images/museum') }}${i}.jpg`);
    }
    const unlockedIndices = new Set();
    
    // Generar la grilla de 12 cajas
    const grid = document.getElementById('gallery-grid');
    images.forEach((src, idx) => {
        const box = document.createElement('div');
        box.className = 'unlock-box locked';
        box.id = 'box-' + idx;
        const img = document.createElement('img');
        img.src = src;
        box.appendChild(img);
        grid.appendChild(box);
    });

    // Símbolos alternativos para las tragaperras
    const symbols = ['Δ', 'Σ', 'Ω', 'Ψ', 'Φ', 'Λ', 'Γ'];
    
    const strips = [
        document.getElementById('strip-1'),
        document.getElementById('strip-2'),
        document.getElementById('strip-3')
    ];

    function generateStrip(stripElement, targetSymbol) {
        stripElement.innerHTML = '';
        stripElement.style.transition = 'none';
        stripElement.style.transform = 'translateY(0)';
        
        // 30 símbolos para el efecto de movimiento
        for(let i=0; i<30; i++) {
            const sym = document.createElement('div');
            sym.className = 'symbol';
            sym.textContent = symbols[Math.floor(Math.random() * symbols.length)];
            stripElement.appendChild(sym);
        }
        // El símbolo ganador al final
        const finalSym = document.createElement('div');
        finalSym.className = 'symbol final-symbol';
        finalSym.textContent = targetSymbol;
        stripElement.appendChild(finalSym);
    }

    let isSpinning = false;
    let spinCount = 0;
    const indicator = document.getElementById('spin-ind');

    function spin() {
        if(isSpinning) return;
        if(unlockedIndices.size >= 12) {
            indicator.textContent = "COLECCIÓN COMPLETA";
            indicator.style.animation = 'none';
            return;
        }

        isSpinning = true;
        spinCount++;
        indicator.textContent = "GIRANDO...";
        indicator.style.animation = 'none';
        indicator.style.color = '#555';

        // Lógica de Gane: Garantizado a los 5 tiros o aleatorio (15%)
        let isWin = false;
        if (spinCount >= 5) {
            isWin = true;
            spinCount = 0; 
        } else if (Math.random() < 0.15) {
            isWin = true;
            spinCount = 0; 
        }

        const winSymbol = symbols[Math.floor(Math.random() * symbols.length)];
        
        const target1 = isWin ? winSymbol : symbols[Math.floor(Math.random() * symbols.length)];
        const target2 = isWin ? winSymbol : symbols[Math.floor(Math.random() * symbols.length)];
        
        let target3 = winSymbol;
        if (!isWin) {
            // Evitar victoria accidental
            target3 = symbols.find(s => s !== target1) || symbols[0];
        }

        generateStrip(strips[0], target1);
        generateStrip(strips[1], target2);
        generateStrip(strips[2], target3);

        // Forzar reflow del DOM
        void strips[0].offsetWidth;

        // Deslizar las tiras hacia abajo (efecto visual de giro)
        setTimeout(() => {
            strips[0].style.transition = 'transform 2s cubic-bezier(0.15, 0.85, 0.35, 1)';
            strips[0].style.transform = `translateY(-4500px)`; // 30 items * 150px
        }, 50);

        setTimeout(() => {
            strips[1].style.transition = 'transform 2.5s cubic-bezier(0.15, 0.85, 0.35, 1)';
            strips[1].style.transform = `translateY(-4500px)`;
        }, 200);

        setTimeout(() => {
            strips[2].style.transition = 'transform 3s cubic-bezier(0.15, 0.85, 0.35, 1)';
            strips[2].style.transform = `translateY(-4500px)`;
        }, 350);

        // Finalizar y evaluar resultado
        setTimeout(() => {
            if (isWin) {
                strips.forEach(s => s.lastChild.classList.add('win'));
                setTimeout(() => handleWin(), 800);
            } else {
                resetSpin();
            }
        }, 3500);
    }

    function handleWin() {
        let available = [];
        for(let i=0; i<12; i++) {
            if(!unlockedIndices.has(i)) available.push(i);
        }
        
        if (available.length > 0) {
            const unlockId = available[Math.floor(Math.random() * available.length)];
            unlockedIndices.add(unlockId);
            
            const box = document.getElementById('box-' + unlockId);
            box.classList.remove('locked');
            box.classList.add('unlocked');
            
            const modal = document.getElementById('win-modal');
            document.getElementById('win-img').src = images[unlockId];
            modal.classList.add('active');
        }
    }

    function resetSpin() {
        isSpinning = false;
        indicator.textContent = "Desliza el ratón para tirar";
        indicator.style.animation = 'pulse 2s infinite';
        indicator.style.color = '';
    }

    document.getElementById('close-modal').addEventListener('click', () => {
        document.getElementById('win-modal').classList.remove('active');
        resetSpin();
    });

    // Detectar scroll para lanzar la palanca automáticamente
    window.addEventListener('wheel', (e) => {
        if (Math.abs(e.deltaY) > 10 || Math.abs(e.deltaX) > 10) {
            if (!isSpinning && !document.getElementById('win-modal').classList.contains('active')) {
                spin();
            }
        }
    });

    let touchStartY = 0;
    window.addEventListener('touchstart', e => touchStartY = e.touches[0].clientY);
    window.addEventListener('touchend', e => {
        let touchEndY = e.changedTouches[0].clientY;
        if (Math.abs(touchStartY - touchEndY) > 30) {
            if (!isSpinning && !document.getElementById('win-modal').classList.contains('active')) {
                spin();
            }
        }
    });
});
</script>
@endsection
