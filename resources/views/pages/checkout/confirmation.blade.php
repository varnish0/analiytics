@extends('layouts.shop', ['title' => 'Pedido confirmado · Parallex'])

@section('content')
<section class="shop-heading" style="text-align:center;">
    <div class="eyebrow">· Pedido {{ $order->reference }}</div>
    <h1>Gra<strong>cias</strong>.</h1>
    <p style="margin-left:auto;margin-right:auto;">Hemos recibido tu pedido. Te enviaremos un email a <strong>{{ $order->email }}</strong> con las actualizaciones de envío.</p>
</section>

<div class="cart-wrap">
    <div class="cart-list">
        @foreach($order->items as $item)
            <div class="cart-row" style="grid-template-columns: 1fr auto auto;">
                <div>
                    <div class="name">{{ $item->product_name }}</div>
                    <div class="meta">{{ number_format((float)$item->unit_price, 2, ',', '.') }} € · {{ $item->quantity }} ud.</div>
                </div>
                <div></div>
                <div style="color:#fff;font-weight:600;">{{ number_format((float)$item->line_total, 2, ',', '.') }} €</div>
            </div>
        @endforeach
    </div>
    <aside class="cart-summary" style="position:static;">
        <h3>Resumen</h3>
        <div class="line"><span>Subtotal</span><span>{{ number_format((float)$order->subtotal, 2, ',', '.') }} €</span></div>
        <div class="line"><span>Envío</span><span>{{ number_format((float)$order->shipping_cost, 2, ',', '.') }} €</span></div>
        <div class="line"><span>IVA</span><span>{{ number_format((float)$order->tax, 2, ',', '.') }} €</span></div>
        <div class="line total"><span>Total</span><span>{{ number_format((float)$order->total, 2, ',', '.') }} €</span></div>
        <div class="line" style="margin-top:20px;"><span>Estado</span><span style="color:var(--cherry-red);">{{ strtoupper($order->status) }}</span></div>
        <a href="{{ route('shop.index') }}" class="btn-ghost" style="width:100%;margin-top:20px;">Seguir explorando</a>
    </aside>
</div>
@endsection
