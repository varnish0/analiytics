@extends('layouts.shop', ['title' => 'Carrito · Parallex'])

@section('content')
<section class="shop-heading">
    <div class="eyebrow">· Tu selección</div>
    <h1>Car<strong>rito</strong>.</h1>
</section>

@if($cart->items->isEmpty())
    <div class="empty-state">
        <h2>Vacío.</h2>
        <p>Aún no has elegido nada. La colección te espera.</p>
        <a href="{{ route('shop.index') }}" class="btn-cherry" style="margin-top:24px;">Ir a la tienda</a>
    </div>
@else
    <div class="cart-wrap">
        <div class="cart-list">
            @foreach($cart->items as $item)
                <div class="cart-row">
                    <img src="{{ $item->product?->main_image ?? '/images/foto1.svg' }}" alt="{{ $item->product?->name }}">
                    <div>
                        <div class="name">{{ $item->product?->name ?? 'Producto' }}</div>
                        <div class="meta">{{ number_format((float)$item->unit_price, 2, ',', '.') }} € · ud</div>
                    </div>
                    <form action="{{ route('cart.update', $item) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="number" name="quantity" min="0" max="99" value="{{ $item->quantity }}" onchange="this.form.submit()">
                    </form>
                    <div style="color:#fff;font-weight:600;min-width:100px;text-align:right;">
                        {{ number_format($item->lineTotal(), 2, ',', '.') }} €
                    </div>
                    <form action="{{ route('cart.destroy', $item) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="remove" aria-label="Eliminar">×</button>
                    </form>
                </div>
            @endforeach
        </div>

        @php
            $subtotal = $cart->total();
            $shipping = $subtotal >= 60 ? 0 : 4.95;
            $tax = round($subtotal * 0.21, 2);
            $total = round($subtotal + $shipping + $tax, 2);
        @endphp

        <aside class="cart-summary">
            <h3>Resumen</h3>
            <div class="line"><span>Subtotal</span><span>{{ number_format($subtotal, 2, ',', '.') }} €</span></div>
            <div class="line"><span>Envío</span><span>{{ $shipping === 0.0 ? 'Gratis' : number_format($shipping, 2, ',', '.').' €' }}</span></div>
            <div class="line"><span>IVA (21%)</span><span>{{ number_format($tax, 2, ',', '.') }} €</span></div>
            <div class="line total"><span>Total</span><span>{{ number_format($total, 2, ',', '.') }} €</span></div>
            <a href="{{ route('checkout.show') }}" class="btn-cherry">Finalizar compra</a>
            <a href="{{ route('shop.index') }}" class="btn-ghost" style="margin-top:12px;width:100%;">Seguir comprando</a>
        </aside>
    </div>
@endif
@endsection
