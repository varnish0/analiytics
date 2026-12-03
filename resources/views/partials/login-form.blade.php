<div class="login-partial-container">
    <div class="login-box">
        <h3 class="login-title">ACCESO</h3>
        <p class="login-subtitle">Introduce tus credenciales para acceder a la API</p>
        
        <form id="api-login-form">
            <div class="input-group">
                <input type="email" id="login-email" placeholder="Email" required>
            </div>
            <div class="input-group">
                <input type="password" id="login-password" placeholder="Contraseña" required>
            </div>
            
            <button type="submit" class="login-btn">INICIAR SESIÓN</button>
            <p id="login-feedback" class="feedback-msg"></p>
        </form>
    </div>
</div>

<style>
.login-partial-container {
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 2rem;
}
.login-box {
    background: #0a0a0a;
    border: 1px solid rgba(255,42,75,0.2);
    border-radius: 10px;
    padding: 2.5rem;
    width: 350px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.8), inset 0 0 15px rgba(255,42,75,0.05);
}
.login-title {
    color: var(--cherry-red);
    font-size: 1.5rem;
    letter-spacing: 3px;
    margin-bottom: 0.5rem;
    text-align: center;
    font-weight: 300;
}
.login-subtitle {
    color: #666;
    font-size: 0.8rem;
    text-align: center;
    margin-bottom: 2rem;
}
.input-group {
    margin-bottom: 1.5rem;
}
.input-group input {
    width: 100%;
    background: transparent;
    border: none;
    border-bottom: 1px solid #333;
    padding: 0.8rem 0;
    color: #fff;
    font-size: 1rem;
    transition: all 0.3s;
}
.input-group input:focus {
    outline: none;
    border-bottom-color: var(--cherry-red);
}
.login-btn {
    width: 100%;
    background: transparent;
    border: 1px solid var(--cherry-red);
    color: #fff;
    padding: 1rem;
    font-size: 0.9rem;
    letter-spacing: 2px;
    cursor: pointer;
    transition: all 0.3s;
    border-radius: 5px;
    margin-top: 1rem;
}
.login-btn:hover {
    background: var(--cherry-red);
    box-shadow: 0 0 15px rgba(255,42,75,0.4);
}
.feedback-msg {
    margin-top: 1rem;
    text-align: center;
    font-size: 0.85rem;
    min-height: 20px;
}
.feedback-msg.error { color: #ff4444; }
.feedback-msg.success { color: #00C851; }
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('api-login-form');
    if(form) {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const email = document.getElementById('login-email').value;
            const password = document.getElementById('login-password').value;
            const feedback = document.getElementById('login-feedback');
            
            feedback.textContent = "Autenticando...";
            feedback.className = "feedback-msg";
            
            try {
                const res = await fetch('/api/users/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ email, password })
                });
                
                const data = await res.json();
                
                if(res.ok) {
                    feedback.textContent = "Bienvenido " + data.user.name;
                    feedback.className = "feedback-msg success";
                    
                    // Disparar evento global para que otras partes (como la página de pruebas) se enteren
                    window.dispatchEvent(new CustomEvent('login-success', { detail: { user: data.user, email, password } }));
                } else {
                    feedback.textContent = data.message || data.errors?.email?.[0] || "Error al iniciar sesión.";
                    feedback.className = "feedback-msg error";
                }
            } catch (error) {
                feedback.textContent = "Error de conexión.";
                feedback.className = "feedback-msg error";
            }
        });
    }
});
</script>
