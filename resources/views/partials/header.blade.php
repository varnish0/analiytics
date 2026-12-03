<div class="header-container">
    <button id="toggle-header" class="glass-btn toggle-left" title="Toggle Menu">
        <span class="line"></span>
        <span class="line"></span>
    </button>
    <header id="main-header" class="main-header glass-panel">
        <nav>
            <ul>
                <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Inicio</a></li>
                <li><a href="{{ route('aboutUs') }}" class="{{ request()->routeIs('aboutUs') ? 'active' : '' }}">Nosotros</a></li>
                <li><a href="{{ route('museum') }}" class="{{ request()->routeIs('museum') ? 'active' : '' }}">Colección</a></li>
                <li><a href="{{ route('shop.index') }}" class="{{ request()->routeIs('shop.*') ? 'active' : '' }}">Tienda</a></li>
                <li><a href="{{ route('booking') }}" class="{{ request()->routeIs('booking') ? 'active' : '' }}">Reservas</a></li>
                <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contacto</a></li>
                <li>
                    <a href="{{ route('cart.index') }}" class="{{ request()->routeIs('cart.*') ? 'active' : '' }}">
                        Carrito
                        @php
                            $itemCount = 0;
                            try {
                                $sessionCart = \App\Models\Cart::query()
                                    ->when(auth()->check(),
                                        fn ($q) => $q->where('user_id', auth()->id()),
                                        fn ($q) => $q->whereNull('user_id')->where('session_id', session()->getId()),
                                    )->first();
                                if ($sessionCart) {
                                    $itemCount = (int) $sessionCart->items()->sum('quantity');
                                }
                            } catch (\Throwable $e) {
                                $itemCount = 0;
                            }
                        @endphp
                        @if($itemCount > 0)
                            <span class="cart-badge">{{ $itemCount }}</span>
                        @endif
                    </a>
                </li>
                @auth
                    <li><a href="{{ route('account.edit') }}" class="{{ request()->routeIs('account.*') ? 'active' : '' }}">Mi cuenta</a></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST" class="inline-form">
                            @csrf
                            <button type="submit" class="nav-link-btn">Salir</button>
                        </form>
                    </li>
                @else
                    <li><a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'active' : '' }}">Entrar</a></li>
                    <li><a href="{{ route('register') }}" class="{{ request()->routeIs('register') ? 'active' : '' }}">Registro</a></li>
                @endauth
            </ul>
        </nav>
    </header>
</div>
