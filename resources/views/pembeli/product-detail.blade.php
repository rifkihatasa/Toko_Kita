@extends('layouts.app')

@section('title', $product->name . ' - Toko Kita')

@section('content')
<div style="max-width: 1200px; margin: 40px auto; padding: 0 20px;">
    <a href="{{ route('home') }}" style="font-weight: 700; color: hsl(var(--text-secondary)); display: inline-flex; align-items: center; gap: 8px; margin-bottom: 24px;">
        <i class="fa-solid fa-arrow-left"></i> Kembali ke Jelajah Produk
    </a>

    <div class="glass-panel" style="background: white; border-radius: var(--radius-lg); padding: 40px; display: grid; grid-template-columns: 1fr 1.2fr; gap: 40px; margin-bottom: 40px;">
        <!-- Product Image -->
        <div style="position: relative; border-radius: var(--radius-md); overflow: hidden; border: 1px solid hsl(var(--border)); background: #f8f9fc;">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" style="width: 100%; height: auto; display: block; object-fit: cover;" alt="{{ $product->name }}">
            @else
                <div style="width: 100%; height: 350px; display: flex; align-items: center; justify-content: center; font-size: 80px; color: #cbd5e1;">
                    <i class="fa-solid fa-image"></i>
                </div>
            @endif

            @if($product->discount > 0)
                <span class="discount-tag" style="font-size: 14px; padding: 6px 12px;">Diskon {{ round($product->discount) }}%</span>
            @endif
        </div>

        <!-- Product Purchase Information -->
        <div style="display: flex; flex-direction: column;">
            <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 12px;">
                <span style="font-size: 13px; font-weight: 700; color: hsl(var(--primary)); text-transform: uppercase; background: rgba(80,70,230,0.1); padding: 4px 10px; border-radius: 4px;">
                    <i class="fa-solid fa-store"></i> {{ $product->store->name }}
                </span>
                <span style="color: hsl(var(--text-secondary)); font-size: 14px;">
                    Kategori: <strong>{{ $product->category ? $product->category->name : 'Umum' }}</strong>
                </span>
            </div>

            <h1 style="font-size: 32px; font-weight: 800; line-height: 1.2; margin-bottom: 15px;">{{ $product->name }}</h1>

            <!-- Prices -->
            <div style="background: #f8f9fc; padding: 20px; border-radius: var(--radius-sm); margin-bottom: 25px; display: flex; align-items: center; gap: 15px;">
                @if($product->discount > 0)
                    @php
                        $discountedPrice = $product->price - ($product->price * ($product->discount / 100));
                    @endphp
                    <span style="text-decoration: line-through; color: hsl(var(--text-secondary)); font-size: 16px;">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                    <span style="font-size: 28px; font-weight: 800; color: hsl(var(--primary));" id="displayed-price">Rp {{ number_format($discountedPrice, 0, ',', '.') }}</span>
                @else
                    <span style="font-size: 28px; font-weight: 800; color: hsl(var(--primary));" id="displayed-price">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                @endif
            </div>

            <!-- Description -->
            <div style="margin-bottom: 30px;">
                <h3 style="font-size: 16px; font-weight: 700; color: hsl(var(--text-secondary)); text-transform: uppercase; margin-bottom: 8px;">Deskripsi Produk</h3>
                <p style="color: hsl(var(--text-secondary)); font-size: 15px; white-space: pre-line;">{{ $product->description }}</p>
            </div>

            <!-- Operational Hours -->
            @if($product->store->operational_hours)
                <div style="margin-bottom: 30px; padding: 15px; border: 1px dashed hsl(var(--border)); border-radius: var(--radius-sm); font-size: 14px; background-color: #fafafa;">
                    <strong style="display: block; margin-bottom: 5px;"><i class="fa-solid fa-clock"></i> Jam Operasional Toko:</strong>
                    <ul style="list-style: none; display: grid; grid-template-columns: 1fr 1fr; gap: 5px; color: hsl(var(--text-secondary));">
                        @foreach($product->store->operational_hours as $day => $time)
                            <li>{{ ucfirst($day) }}: {{ $time }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Purchase Form -->
            @auth
                @if(auth()->user()->role === 'pembeli')
                    <form action="{{ route('pembeli.cart.add') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        <!-- Variants -->
                        @if($product->variants->count() > 0)
                            <div class="form-group" style="margin-bottom: 25px;">
                                <label for="variant_id" style="font-weight: 700;">Pilih Varian Produk</label>
                                <select name="variant_id" id="variant_id" class="form-control" onchange="updatePrice(this)" required>
                                    <option value="" data-addprice="0">-- Pilih Varian --</option>
                                    @foreach($product->variants as $variant)
                                        <option value="{{ $variant->id }}" data-addprice="{{ $variant->additional_price }}">
                                            {{ $variant->name }} @if($variant->additional_price > 0) (+ Rp {{ number_format($variant->additional_price, 0, ',', '.') }}) @endif - Stok ({{ $variant->stock }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @else
                            <div style="margin-bottom: 20px; font-size: 14px; font-weight: 600; color: hsl(var(--text-secondary));">
                                Stok Produk: <span style="color: hsl(var(--text-primary)); font-weight: 700;">{{ $product->stock }} barang</span>
                            </div>
                        @endif

                        <div style="display: grid; grid-template-columns: 100px 1fr; gap: 20px; align-items: end;">
                            <div class="form-group" style="margin-bottom: 0;">
                                <label for="quantity" style="font-weight: 700;">Jumlah</label>
                                <input type="number" name="quantity" id="quantity" class="form-control" value="1" min="1" max="{{ $product->stock }}" required>
                            </div>
                            
                            <button type="submit" class="btn btn-primary" style="height: 48px; justify-content: center;">
                                <i class="fa-solid fa-cart-plus"></i> Masukkan Keranjang
                            </button>
                        </div>
                    </form>
                @else
                    <div class="alert alert-error" style="margin-bottom: 0; font-size: 14px;">
                        <i class="fa-solid fa-triangle-exclamation"></i> Anda masuk sebagai {{ auth()->user()->role }}. Login sebagai pembeli untuk memesan produk ini.
                    </div>
                @endif
            @else
                <div style="text-align: center; border: 1px solid hsl(var(--border)); padding: 25px; border-radius: var(--radius-sm); background: #fafafa;">
                    <p style="color: hsl(var(--text-secondary)); margin-bottom: 15px; font-weight: 600;">Silakan masuk terlebih dahulu untuk membeli produk ini.</p>
                    <a href="{{ route('login') }}" class="btn btn-primary"><i class="fa-solid fa-right-to-bracket"></i> Masuk Sekarang</a>
                </div>
            @endauth
        </div>
    </div>

    <!-- Product Reviews -->
    <div class="glass-panel" style="background: white; border-radius: var(--radius-lg); padding: 40px;">
        <h2 style="font-size: 22px; font-weight: 800; margin-bottom: 25px; border-bottom: 1px solid hsl(var(--border)); padding-bottom: 10px;">
            <i class="fa-solid fa-star" style="color: hsl(var(--warning));"></i> Ulasan Produk ({{ $product->reviews->count() }})
        </h2>

        @forelse($product->reviews as $review)
            <div style="border-bottom: 1px solid hsl(var(--border)); padding-bottom: 20px; margin-bottom: 20px;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 8px; flex-wrap: wrap;">
                    <div style="font-weight: 700;">{{ $review->user->name }}</div>
                    <div style="font-size: 12px; color: hsl(var(--text-secondary));">{{ $review->created_at->format('d M Y H:i') }}</div>
                </div>
                
                <!-- Star Rating -->
                <div style="color: hsl(var(--warning)); margin-bottom: 8px; font-size: 14px;">
                    @for($i = 1; $i <= 5; $i++)
                        @if($i <= $review->rating)
                            <i class="fa-solid fa-star"></i>
                        @else
                            <i class="fa-regular fa-star"></i>
                        @endif
                    @endfor
                </div>

                <p style="color: hsl(var(--text-secondary)); font-size: 14px;">{{ $review->comment }}</p>
            </div>
        @empty
            <div style="text-align: center; padding: 40px 10px; color: hsl(var(--text-secondary));">
                <i class="fa-regular fa-message" style="font-size: 36px; margin-bottom: 15px; display: block; opacity: 0.6;"></i>
                Belum ada ulasan untuk produk ini.
            </div>
        @endforelse
    </div>
</div>

@push('scripts')
<script>
    const basePrice = {{ $product->discount > 0 ? ($product->price - ($product->price * ($product->discount / 100))) : $product->price }};
    
    function updatePrice(selectElement) {
        const option = selectElement.options[selectElement.selectedIndex];
        const addPrice = parseFloat(option.getAttribute('data-addprice')) || 0;
        const total = basePrice + addPrice;
        
        // Format to IDR string
        const formatted = 'Rp ' + total.toLocaleString('id-ID', { minimumFractionDigits: 0, maximumFractionDigits: 0 });
        document.getElementById('displayed-price').innerText = formatted;
    }
</script>
@endpush
@endsection
