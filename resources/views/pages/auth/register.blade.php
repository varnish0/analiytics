@extends('layouts.shop', ['title' => 'Registro · Parallex'])

@section('content')
<div class="auth-wrap">
    <h1>Crear cuenta</h1>
    <p class="sub">Un paso rápido. Luego podrás comprar sin reescribir tus datos.</p>

    <form action="{{ route('register.store') }}" method="POST" class="auth-form">
        @csrf
        <label>Nombre<input type="text" name="name" value="{{ old('name') }}" required autofocus></label>
        <label>Email<input type="email" name="email" value="{{ old('email') }}" required></label>
        <label>Contraseña<input type="password" name="password" required></label>
        <label>Repetir contraseña<input type="password" name="password_confirmation" required></label>
        @if($errors->any())
            <ul class="errors">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        @endif
        <button type="submit" class="btn-cherry">Crear cuenta</button>
        <a href="{{ route('login') }}" class="auth-link">¿Ya tienes cuenta? Entrar →</a>
    </form>
</div>
@endsection
