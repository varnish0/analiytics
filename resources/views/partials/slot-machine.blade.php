<div class="slot-machine-container">
    <div class="slot-header">
        <h2>SALA SECRETA</h2>
        <p>Alinea 3 obras idénticas para desbloquear una galería oculta.</p>
    </div>
    
    <div class="slot-reels">
        <div class="reel" id="reel-1"><img src="{{ asset('images/museum1.jpg') }}" alt="Reel 1"></div>
        <div class="reel" id="reel-2"><img src="{{ asset('images/museum2.jpg') }}" alt="Reel 2"></div>
        <div class="reel" id="reel-3"><img src="{{ asset('images/museum3.jpg') }}" alt="Reel 3"></div>
    </div>
    
    <button class="slot-button" id="spin-btn">TIRAR</button>
    
    <div class="slot-result-overlay" id="slot-result">
        <h3 id="result-title">OBRA DESBLOQUEADA</h3>
        <img id="unlocked-img" src="" alt="Unlocked">
        <button id="close-result" class="slot-button">CERRAR</button>
    </div>
</div>

<style>
.slot-machine-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    background: rgba(10,10,10,0.8);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255,42,75,0.2);
    border-radius: 20px;
    padding: 4rem;
    width: 60vw;
    max-width: 900px;
    position: relative;
    box-shadow: 0 30px 60px rgba(0,0,0,0.8), inset 0 0 40px rgba(255,42,75,0.05);
}

.slot-header h2 {
    font-size: 2.5rem;
    font-weight: 200;
    color: var(--cherry-red);
    margin-bottom: 0.5rem;
    text-align: center;
    letter-spacing: 5px;
}
.slot-header p {
    color: var(--text-secondary);
    margin-bottom: 3rem;
    text-align: center;
    font-weight: 300;
    letter-spacing: 1px;
}

.slot-reels {
    display: flex;
    gap: 30px;
    margin-bottom: 4rem;
}

.reel {
    width: 200px;
    height: 300px;
    background: #000;
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 10px;
    overflow: hidden;
    position: relative;
    box-shadow: inset 0 0 30px rgba(0,0,0,1);
}

.reel img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    filter: grayscale(100%) brightness(0.5);
    transition: filter 0.5s ease, transform 0.1s linear;
}
.reel.winning img {
    filter: grayscale(0%) brightness(1.2);
}

.slot-button {
    background: transparent;
    color: #fff;
    border: 1px solid var(--cherry-red);
    padding: 1rem 4rem;
    font-size: 1.2rem;
    letter-spacing: 4px;
    cursor: pointer;
    transition: all 0.3s;
    border-radius: 5px;
    text-transform: uppercase;
}
.slot-button:hover:not(:disabled) {
    background: var(--cherry-red);
    box-shadow: 0 0 25px rgba(255,42,75,0.6);
}
.slot-button:disabled {
    opacity: 0.4;
    cursor: not-allowed;
    border-color: #555;
    background: transparent;
    box-shadow: none;
}

.slot-result-overlay {
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(5,5,5,0.98);
    border-radius: 20px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.6s ease;
    z-index: 20;
    padding: 2rem;
}
.slot-result-overlay.active {
    opacity: 1;
    pointer-events: auto;
}

#result-title {
    color: var(--cherry-red);
    font-size: 2.5rem;
    font-weight: 200;
    margin-bottom: 2rem;
    text-shadow: 0 0 20px rgba(255,42,75,0.5);
    letter-spacing: 3px;
}
#unlocked-img {
    width: 90%;
    max-height: 45vh;
    object-fit: contain;
    border-radius: 10px;
    box-shadow: 0 0 50px rgba(255,42,75,0.3);
    margin-bottom: 3rem;
}

.spinning img {
    filter: blur(3px) grayscale(80%) brightness(0.8);
    transform: scale(1.05);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // Array con las 12 imágenes del museo
    const images = [];
    for(let i=1; i<=12; i++) {
        images.push(`{{ asset('images/museum') }}${i}.jpg`);
    }

    const reel1 = document.querySelector('#reel-1 img');
    const reel2 = document.querySelector('#reel-2 img');
    const reel3 = document.querySelector('#reel-3 img');
    const btn = document.getElementById('spin-btn');
    const overlay = document.getElementById('slot-result');
    const unlockedImg = document.getElementById('unlocked-img');
    const closeBtn = document.getElementById('close-result');
    
    let isSpinning = false;

    const randomImage = () => images[Math.floor(Math.random() * images.length)];

    btn.addEventListener('click', () => {
        if(isSpinning) return;
        isSpinning = true;
        btn.disabled = true;
        btn.textContent = "GIRANDO...";

        const reels = document.querySelectorAll('.reel');
        reels.forEach(r => {
            r.classList.add('spinning');
            r.classList.remove('winning');
        });

        // Simular giro cambiando el src muy rápido
        const int1 = setInterval(() => reel1.src = randomImage(), 80);
        const int2 = setInterval(() => reel2.src = randomImage(), 80);
        const int3 = setInterval(() => reel3.src = randomImage(), 80);

        // Frenar los rodillos progresivamente
        setTimeout(() => {
            clearInterval(int1);
            document.getElementById('reel-1').classList.remove('spinning');
        }, 1200);

        setTimeout(() => {
            clearInterval(int2);
            document.getElementById('reel-2').classList.remove('spinning');
        }, 2200);

        setTimeout(() => {
            clearInterval(int3);
            document.getElementById('reel-3').classList.remove('spinning');
            
            // Para asegurar que el usuario vea el efecto (20% de probabilidad de ganar automático)
            if(Math.random() < 0.20 || (reel1.src === reel2.src && reel2.src === reel3.src)) {
                reel2.src = reel1.src;
                reel3.src = reel1.src; 
            }

            checkWin();
        }, 3400);
    });

    function checkWin() {
        if(reel1.src === reel2.src && reel2.src === reel3.src) {
            document.querySelectorAll('.reel').forEach(r => r.classList.add('winning'));
            setTimeout(() => {
                unlockedImg.src = reel1.src;
                overlay.classList.add('active');
            }, 800);
        } else {
            btn.disabled = false;
            btn.textContent = "VOLVER A INTENTAR";
        }
        isSpinning = false;
    }

    closeBtn.addEventListener('click', () => {
        overlay.classList.remove('active');
        btn.disabled = false;
        btn.textContent = "TIRAR";
        document.querySelectorAll('.reel').forEach(r => r.classList.remove('winning'));
    });
});
</script>
