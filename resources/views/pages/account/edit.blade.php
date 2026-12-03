@extends('layouts.shop', ['title' => 'Mi cuenta · Parallex'])

@section('content')
<section class="shop-heading">
    <div class="eyebrow">· Perfil</div>
    <h1>Mi <strong>cuenta</strong>.</h1>
</section>

<div class="account-grid">
    <nav class="account-nav">
        <a href="{{ route('account.edit') }}" class="active">Perfil</a>
        <a href="{{ route('account.orders') }}">Mis pedidos</a>
    </nav>

    <div>
        <div class="panel-card">
            <h3>Datos personales</h3>
            <form action="{{ route('account.update') }}" method="POST" class="auth-form">
                @csrf
                @method('PATCH')
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                    <label>Nombre<input type="text" name="name" value="{{ old('name', $user->name) }}" required></label>
                    <label>Email<input type="email" name="email" value="{{ old('email', $user->email) }}" required></label>
                    <label>Teléfono<input type="text" name="phone" value="{{ old('phone', $user->phone) }}"></label>
                    <label>Dirección<input type="text" name="address" value="{{ old('address', $user->address) }}"></label>
                    <label>Ciudad<input type="text" name="city" value="{{ old('city', $user->city) }}"></label>
                    <label>CP<input type="text" name="postal_code" value="{{ old('postal_code', $user->postal_code) }}"></label>
                    <label>País<input type="text" name="country" value="{{ old('country', $user->country) }}" maxlength="3"></label>
                </div>
                <button type="submit" class="btn-cherry" style="justify-self:start;">Guardar</button>
            </form>
        </div>

        <div class="panel-card">
            <h3>Cambiar contraseña</h3>
            <form action="{{ route('account.password') }}" method="POST" class="auth-form">
                @csrf
                @method('PATCH')
                <label>Contraseña actual<input type="password" name="current_password" required></label>
                <label>Nueva contraseña<input type="password" name="password" required></label>
                <label>Repetir contraseña<input type="password" name="password_confirmation" required></label>
                <button type="submit" class="btn-cherry" style="justify-self:start;">Actualizar</button>
            </form>
        </div>

        <div class="panel-card">
            <h3 class="danger">Eliminar cuenta</h3>
            <p style="color:var(--shop-muted);margin-bottom:18px;">Esta acción es irreversible. Se eliminarán tus datos y tu historial.</p>
            <form action="{{ route('account.destroy') }}" method="POST" class="danger-form auth-form" onsubmit="return confirm('¿Seguro? No se puede deshacer.');">
                @csrf
                @method('DELETE')
                <label>Confirma tu contraseña<input type="password" name="password" required></label>
                <button type="submit">Eliminar cuenta definitivamente</button>
            </form>
        </div>

        @if($errors->any())
            <div class="panel-card">
                <ul class="errors" style="color:#ff5577;list-style:none;">
                    @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                </ul>
            </div>
        @endif
    </div>
</div>
@endsection
