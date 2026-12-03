@extends('layouts.app')

@section('content')
<div class="user-page-container">
    
    <!-- LOGIN PARTIAL -->
    <div class="login-section">
        @include('partials.login-form')
        
        <div style="margin-top:20px; text-align:center; color:#555; font-size:0.8rem;">
            <p>Usuarios de prueba (1 al 5):</p>
            <p>Email: usuario1@test.com</p>
            <p>Contraseña: password123</p>
        </div>
    </div>

</div>

<style>
.user-page-container {
    width: 100vw;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 10vh 5vw;
    background: #050505;
}
.login-section {
    width: 100%;
    max-width: 400px;
    display: flex;
    flex-direction: column;
}
</style>
@endsection
