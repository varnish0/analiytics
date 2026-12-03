@extends('layouts.shop', ['title' => 'Mis pedidos · Parallex'])

@section('content')
<section class="shop-heading">
    <div class="eyebrow">· Historial</div>
    <h1>Mis <strong>pedidos</strong>.</h1>
</section>

<div class="account-grid">
    <nav class="account-nav">
        <a href="{{ route('account.edit') }}">Perfil</a>
        <a href="{{ route('account.orders') }}" class="active">Mis pedidos</a>
    </nav>

    <div>
        @forelse($orders as $order)
            <div class="panel-card">
                <div style="display:flex;justify-content:space-between;align-items:baseline;margin-bottom:14px;flex-wrap:wrap;gap:10px;">
                    <div>
                        <div style="color:var(--cherry-red);font-size:0.75rem;letter-spacing:3px;">PEDIDO {{ $order->reference }}</div>
                        <div style="color:var(--shop-muted);font-size:0.85rem;margin-top:4px;">{{ $order->created_at->format('d/m/Y H:i') }}</div>
                    </div>
                    <div>
                        <span style="color:#fff;font-weight:600;font-size:1.1rem;">{{ number_format((float)$order->total, 2, ',', '.') }} €</span>
                        <span style="color:var(--cherry-red);margin-left:14px;letter-spacing:2px;font-size:0.75rem;">{{ strtoupper($order->status) }}</span>
                    </div>
                </div>
                <div style="color:var(--shop-muted);font-size:0.9rem;">
                    @foreach($order->items as $item)
                        <div>· {{ $item->product_name }} × {{ $item->quantity }}</div>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="empty-state">
                <h2>Aún no has comprado nada.</h2>
                <a href="{{ route('shop.index') }}" class="btn-cherry" style="margin-top:20px;">Ir a la tienda</a>
            </div>
        @endforelse

        <div class="shop-pagination">{{ $orders->links() }}</div>
    </div>
</div>
@endsection
