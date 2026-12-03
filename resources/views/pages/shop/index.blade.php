@extends('layouts.shop', ['title' => 'Parallex · Tienda'])

@section('content')
<section class="shop-heading">
    <div class="eyebrow">· Catálogo transversal</div>
    <h1>Objetos que <strong>desafían</strong><br>el contexto.</h1>
    <p>Edición limitada. Piezas seleccionadas para habitar la tensión entre lo cotidiano y lo imposible.</p>
</section>

<form method="GET" action="{{ route('shop.index') }}" class="filters-bar">
    <label>
        Buscar
        <input type="text" name="q" value="{{ $filters['q'] }}" placeholder="Objeto, autor, categoría...">
    </label>
    <label>
        Categoría
        <select name="category">
            <option value="">Todas</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->slug }}" @selected($filters['category'] === $cat->slug)>{{ $cat->name }}</option>
            @endforeach
        </select>
    </label>
    <label>
        Min €
        <input type="number" name="min" value="{{ $filters['min'] }}" min="0" step="1">
    </label>
    <label>
        Max €
        <input type="number" name="max" value="{{ $filters['max'] }}" min="0" step="1">
    </label>
    <label>
        Orden
        <select name="sort">
            <option value="name" @selected($filters['sort']==='name')>A → Z</option>
            <option value="price_asc" @selected($filters['sort']==='price_asc')>Precio ↑</option>
            <option value="price_desc" @selected($filters['sort']==='price_desc')>Precio ↓</option>
            <option value="newest" @selected($filters['sort']==='newest')>Novedades</option>
        </select>
    </label>

    <div class="filter-checks" style="grid-column: 1 / -2;">
        <label><input type="checkbox" name="featured" value="1" @checked($filters['featured'])> Destacados</label>
        <label><input type="checkbox" name="in_stock" value="1" @checked($filters['in_stock'])> En stock</label>
    </div>

    <button type="submit" class="btn-cherry">Filtrar</button>
</form>

@if($products->isEmpty())
    <div class="empty-state">
        <h2>Sin resultados</h2>
        <p>Prueba con otros filtros o explora toda la colección.</p>
        <a href="{{ route('shop.index') }}" class="btn-ghost" style="margin-top:20px;">Ver todo</a>
    </div>
@else
    <div class="product-grid">
        @foreach($products as $product)
            <a href="{{ route('shop.show', $product->slug) }}" class="product-card">
                @if($product->isOnSale())
                    <span class="sale-tag">OFERTA</span>
                @endif
                @unless($product->isInStock())
                    <span class="out-of-stock">AGOTADO</span>
                @endunless
                <div class="media">
                    <img src="{{ $product->main_image ?? '/images/foto1.svg' }}" alt="{{ $product->name }}" loading="lazy">
                </div>
                <div class="body">
                    @if($product->category)
                        <span class="category">{{ $product->category->name }}</span>
                    @endif
                    <span class="name">{{ $product->name }}</span>
                    <div class="price-row">
                        <span class="price">{{ number_format((float)$product->price, 2, ',', '.') }} €</span>
                        @if($product->isOnSale())
                            <span class="compare">{{ number_format((float)$product->compare_at_price, 2, ',', '.') }} €</span>
                        @endif
                    </div>
                </div>
            </a>
        @endforeach
    </div>

    <div class="shop-pagination">
        {{ $products->links('pagination::simple-tailwind') }}
    </div>
@endif
@endsection
