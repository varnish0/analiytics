@extends('layouts.shop', ['title' => $product->name.' · Parallex'])

@section('content')
<article class="product-detail">
    <div class="gallery">
        <div class="main-image">
            <img id="main-img" src="{{ $product->main_image ?? '/images/foto1.svg' }}" alt="{{ $product->name }}">
        </div>
        @if(!empty($product->images))
            <div class="thumbs">
                @foreach($product->images as $img)
                    <img src="{{ $img }}" alt="{{ $product->name }}" onclick="document.getElementById('main-img').src=this.src">
                @endforeach
            </div>
        @endif
    </div>

    <div class="info">
        @if($product->category)
            <div class="category">{{ $product->category->name }}</div>
        @endif
        <h1>{{ $product->name }}</h1>
        <p class="short">{{ $product->short_description }}</p>

        <div class="price-row">
            <span class="price">{{ number_format((float)$product->price, 2, ',', '.') }} €</span>
            @if($product->isOnSale())
                <span class="compare">{{ number_format((float)$product->compare_at_price, 2, ',', '.') }} €</span>
            @endif
        </div>

        <form action="{{ route('cart.add', $product) }}" method="POST" class="add-row">
            @csrf
            @if($product->isInStock())
                <input type="number" name="quantity" class="qty-input" value="1" min="1" max="{{ min(99, $product->stock) }}">
                <button type="submit" class="btn-cherry">Añadir al carrito</button>
                <span style="color:var(--shop-muted);font-size:0.85rem;letter-spacing:1px;">{{ $product->stock }} disponibles</span>
            @else
                <button type="button" class="btn-ghost" disabled style="opacity:0.5;cursor:not-allowed;">Agotado</button>
            @endif
        </form>

        @if(session('status'))
            <div class="shop-flash" style="margin:0 0 20px 0;">{{ session('status') }}</div>
        @endif
        @if($errors->any())
            <ul class="errors" style="color:#ff5577;list-style:none;margin-bottom:20px;">
                @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
            </ul>
        @endif

        <div class="description">{{ $product->description }}</div>
    </div>
</article>

@if($related->isNotEmpty())
    <section class="related-section">
        <h3>Explorar relacionados</h3>
        <div class="product-grid">
            @foreach($related as $r)
                <a href="{{ route('shop.show', $r->slug) }}" class="product-card">
                    <div class="media"><img src="{{ $r->main_image ?? '/images/foto1.svg' }}" alt="{{ $r->name }}"></div>
                    <div class="body">
                        <span class="name">{{ $r->name }}</span>
                        <div class="price-row">
                            <span class="price">{{ number_format((float)$r->price, 2, ',', '.') }} €</span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </section>
@endif
@endsection
