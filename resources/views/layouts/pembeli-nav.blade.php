<nav class="buyer-navbar">
    <a href="{{ route('home') }}" class="buyer-logo">
        <i class="fa-solid fa-bag-shopping"></i> Toko Kita
    </a>
    
    <ul class="buyer-menu">
        <li>
            <a href="{{ route('home') }}" class="{{ Route::is('home') ? 'active' : '' }}">
                <i class="fa-solid fa-store"></i> Jelajah Produk
            </a>
        </li>
        @auth
            @if(auth()->user()->role === 'pembeli')
                <li>
                    <a href="{{ route('pembeli.cart') }}" class="{{ Route::is('pembeli.cart') ? 'active' : '' }}">
                        <i class="fa-solid fa-cart-shopping"></i> Keranjang 
                        @php
                            $cart = session('cart', []);
                            $cartCount = count($cart);
                        @endphp
                        @if($cartCount > 0)
                            <span style="background: hsl(var(--danger)); color: white; padding: 2px 8px; border-radius: 20px; font-size: 11px; font-weight: 700; margin-left: 4px;">{{ $cartCount }}</span>
                        @endif
                    </a>
                </li>
                <li>
                    <a href="{{ route('pembeli.dashboard') }}" class="{{ Route::is('pembeli.dashboard*') || Route::is('pembeli.order*') ? 'active' : '' }}">
                        <i class="fa-solid fa-clipboard-list"></i> Pesanan Saya
                    </a>
                </li>
            @endif
        @endauth
    </ul>

    <div style="display: flex; align-items: center; gap: 15px;">
        @auth
            <div style="font-size: 14px; font-weight: 600; color: hsl(var(--text-secondary));">
                Halo, <span style="color: hsl(var(--text-primary)); font-weight: 700;">{{ auth()->user()->name }}</span>
            </div>
            
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-secondary btn-sm">
                    <i class="fa-solid fa-right-from-bracket"></i> Keluar
                </button>
            </form>
        @else
            <a href="{{ route('login') }}" class="btn btn-secondary btn-sm">Masuk</a>
            <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Daftar</a>
        @endauth
    </div>
</nav>
