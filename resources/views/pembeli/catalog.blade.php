@extends('layouts.app')

@section('title', 'Jelajah Produk - Toko Kita')

@section('content')
<!-- Hero Section -->
<div style="background: linear-gradient(135deg, hsl(250, 60%, 20%) 0%, hsl(270, 70%, 15%) 100%); color: white; padding: 60px 5%; text-align: center; border-bottom: 5px solid hsl(var(--primary));">
    <h1 style="font-size: 42px; font-weight: 800; margin-bottom: 15px; color: white;">Temukan Produk Terbaik Dari UMKM Lokal</h1>
    <p style="color: #e2e8f0; font-size: 18px; max-width: 700px; margin: 0 auto 30px;">Dukung ekonomi kreatif lokal dengan berbelanja langsung dari produsen lokal tepercaya.</p>
    
    <!-- Search Bar -->
    <form action="{{ route('home') }}" method="GET" style="max-width: 600px; margin: 0 auto; display: flex; gap: 10px; background: rgba(255, 255, 255, 0.15); padding: 8px; border-radius: 50px; border: 1px solid rgba(255,255,255,0.25); backdrop-filter: blur(10px);">
        <input type="text" name="search" placeholder="Cari barang elektronik, sambal, keripik, pakaian..." class="form-control" style="background: transparent; border: none; color: white; border-radius: 40px; padding: 10px 20px;" value="{{ request('search') }}">
        <button type="submit" class="btn btn-primary" style="border-radius: 40px; padding: 10px 25px;">
            <i class="fa-solid fa-magnifying-glass"></i> Cari
        </button>
    </form>
</div>

<!-- Categories & Filter Section -->
<div style="background: white; border-bottom: 1px solid hsl(var(--border)); padding: 20px 5%; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
    <div style="display: flex; gap: 12px; overflow-x: auto; padding-bottom: 5px;">
        <a href="{{ route('home') }}" class="btn {{ !request('category') ? 'btn-primary' : 'btn-secondary' }} btn-sm" style="border-radius: 20px;">Semua Kategori</a>
        <a href="{{ route('home', ['category' => 'elektronik']) }}" class="btn {{ request('category') === 'elektronik' ? 'btn-primary' : 'btn-secondary' }} btn-sm" style="border-radius: 20px;"><i class="fa-solid fa-laptop-code"></i> Elektronik</a>
        <a href="{{ route('home', ['category' => 'makanan-minuman']) }}" class="btn {{ request('category') === 'makanan-minuman' ? 'btn-primary' : 'btn-secondary' }} btn-sm" style="border-radius: 20px;"><i class="fa-solid fa-utensils"></i> Makanan & Minuman</a>
        <a href="{{ route('home', ['category' => 'pakaian-mode']) }}" class="btn {{ request('category') === 'pakaian-mode' ? 'btn-primary' : 'btn-secondary' }} btn-sm" style="border-radius: 20px;"><i class="fa-solid fa-shirt"></i> Pakaian & Mode</a>
        <a href="{{ route('home', ['category' => 'kerajinan-tangan']) }}" class="btn {{ request('category') === 'kerajinan-tangan' ? 'btn-primary' : 'btn-secondary' }} btn-sm" style="border-radius: 20px;"><i class="fa-solid fa-palette"></i> Kerajinan Tangan</a>
    </div>
    
    @if(request('search') || request('category'))
        <a href="{{ route('home') }}" style="font-weight: 700; color: hsl(var(--danger)); font-size: 14px;"><i class="fa-solid fa-times-circle"></i> Bersihkan Filter</a>
    @endif
</div>

<!-- Products Grid -->
<div class="catalog-grid">
    @forelse($products as $product)
        <div class="product-card">
            <div class="product-img-wrapper">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" class="product-img" alt="{{ $product->name }}">
                @else
                    <div class="product-img" style="background: hsl(var(--border)); display: flex; align-items: center; justify-content: center; font-size: 50px; color: #a1a1aa;">
                        <i class="fa-solid fa-image"></i>
                    </div>
                @endif
                
                @if($product->discount > 0)
                    <span class="discount-tag">Diskon {{ round($product->discount) }}%</span>
                @endif
            </div>
            
            <div class="product-details">
                <div class="product-store">
                    <i class="fa-solid fa-store"></i> {{ $product->store->name }}
                </div>
                <h3 class="product-name">{{ $product->name }}</h3>
                <p style="color: hsl(var(--text-secondary)); font-size: 13px; margin-bottom: 15px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; height: 38px;">
                    {{ $product->description }}
                </p>
                
                <div class="product-price-row">
                    @if($product->discount > 0)
                        @php
                            $discountedPrice = $product->price - ($product->price * ($product->discount / 100));
                        @endphp
                        <span class="price-original">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        <span class="price-final">Rp {{ number_format($discountedPrice, 0, ',', '.') }}</span>
                    @else
                        <span class="price-final">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                    @endif
                </div>
                
                <div style="display: flex; gap: 10px; margin-top: auto;">
                    <a href="{{ route('pembeli.product.show', $product->slug) }}" class="btn btn-secondary btn-sm" style="flex-grow: 1; border-radius: 8px;">
                        <i class="fa-solid fa-eye"></i> Detail
                    </a>
                    
                    @auth
                        @if(auth()->user()->role === 'pembeli')
                            <form action="{{ route('pembeli.cart.add') }}" method="POST" style="margin: 0; display: inline-flex;">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn btn-primary btn-sm" style="border-radius: 8px;" title="Tambah Ke Keranjang">
                                    <i class="fa-solid fa-cart-plus"></i>
                                </button>
                            </form>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary btn-sm" style="border-radius: 8px;" title="Login Untuk Membeli">
                            <i class="fa-solid fa-cart-plus"></i>
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    @empty
        <div style="grid-column: 1 / -1; text-align: center; padding: 80px 20px;">
            <i class="fa-solid fa-box-open" style="font-size: 60px; color: #a1a1aa; margin-bottom: 20px;"></i>
            <h3 style="font-size: 22px; font-weight: 700; margin-bottom: 8px;">Produk Tidak Ditemukan</h3>
            <p style="color: hsl(var(--text-secondary));">Silakan cari kata kunci lain atau pilih kategori yang berbeda.</p>
        </div>
    @endforelse
</div>

<div style="padding: 0 5% 40px; display: flex; justify-content: center;">
    {{ $products->links() }}
</div>
@endsection
