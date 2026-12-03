@extends('layouts.shop', ['title' => 'Entrar · Parallex'])

@section('content')
<div class="auth-wrap">
    <h1>Entrar</h1>
    <p class="sub">Accede a tu cuenta para ver pedidos y acelerar el checkout.</p>

    <form action="{{ route('login.store') }}" method="POST" class="auth-form">
        @csrf
        <label>Email<input type="email" name="email" value="{{ old('email') }}" required autofocus></label>
        <label>Contraseña<input type="password" name="password" required></label>
        <label style="flex-direction:row;align-items:center;gap:8px;text-transform:none;letter-spacing:1px;font-size:0.85rem;color:var(--shop-muted);">
            <input type="checkbox" name="remember" value="1" style="accent-color:var(--cherry-red);"> Recordarme
        </label>
        @if($errors->any())
            <ul class="errors">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        @endif
        <button type="submit" class="btn-cherry">Entrar</button>
        <a href="{{ route('register') }}" class="auth-link">¿Nuevo aquí? Crear cuenta →</a>
    </form>
</div>
@endsection
