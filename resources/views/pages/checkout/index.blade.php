@extends('layouts.shop', ['title' => 'Checkout · Parallex'])

@section('content')
<section class="shop-heading">
    <div class="eyebrow">· Último paso</div>
    <h1>Check<strong>out</strong>.</h1>
</section>

<div class="checkout-wrap">
    <form action="{{ route('checkout.store') }}" method="POST" class="checkout-form">
        @csrf
        <label class="full">Nombre completo<input type="text" name="full_name" required value="{{ old('full_name', $user?->name) }}"></label>
        <label>Email<input type="email" name="email" required value="{{ old('email', $user?->email) }}"></label>
        <label>Teléfono<input type="text" name="phone" value="{{ old('phone', $user?->phone) }}"></label>
        <label class="full">Dirección<input type="text" name="shipping_address" required value="{{ old('shipping_address', $user?->address) }}"></label>
        <label>Ciudad<input type="text" name="shipping_city" required value="{{ old('shipping_city', $user?->city) }}"></label>
        <label>CP<input type="text" name="shipping_postal_code" required value="{{ old('shipping_postal_code', $user?->postal_code) }}"></label>
        <label>País<input type="text" name="shipping_country" required value="{{ old('shipping_country', $user?->country ?? 'ES') }}" maxlength="3"></label>
        <label class="full">Notas<textarea name="notes" rows="3">{{ old('notes') }}</textarea></label>

        @if($errors->any())
            <ul class="errors full" style="color:#ff5577;list-style:none;">
                @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
            </ul>
        @endif

        <button type="submit" class="btn-cherry full" style="justify-self:start;">Pagar (demo)</button>
    </form>

    @php
        $subtotal = $cart->total();
        $shipping = $subtotal >= 60 ? 0 : 4.95;
        $tax = round($subtotal * 0.21, 2);
        $total = round($subtotal + $shipping + $tax, 2);
    @endphp

    <aside class="cart-summary" style="position:static;">
        <h3>Tu pedido</h3>
        @foreach($cart->items as $item)
            <div class="line">
                <span>{{ $item->product?->name }} × {{ $item->quantity }}</span>
                <span>{{ number_format($item->lineTotal(), 2, ',', '.') }} €</span>
            </div>
        @endforeach
        <div class="line"><span>Subtotal</span><span>{{ number_format($subtotal, 2, ',', '.') }} €</span></div>
        <div class="line"><span>Envío</span><span>{{ $shipping === 0.0 ? 'Gratis' : number_format($shipping, 2, ',', '.').' €' }}</span></div>
        <div class="line"><span>IVA (21%)</span><span>{{ number_format($tax, 2, ',', '.') }} €</span></div>
        <div class="line total"><span>Total</span><span>{{ number_format($total, 2, ',', '.') }} €</span></div>
    </aside>
</div>
@endsection
