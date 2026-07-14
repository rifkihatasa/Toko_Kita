@extends('layouts.app')

@section('title', 'Keranjang Belanja - Toko Kita')

@section('content')
<div style="max-width: 1200px; margin: 40px auto; padding: 0 20px;">
    <h1 style="font-size: 30px; font-weight: 800; margin-bottom: 30px;"><i class="fa-solid fa-cart-shopping"></i> Keranjang Belanja</h1>

    @if(empty($cart))
        <div class="glass-panel" style="background: white; padding: 60px 20px; text-align: center; border-radius: var(--radius-lg);">
            <i class="fa-solid fa-cart-arrow-down" style="font-size: 60px; color: #cbd5e1; margin-bottom: 20px; display: block;"></i>
            <h3 style="font-size: 22px; font-weight: 700; margin-bottom: 8px;">Keranjang Belanja Anda Kosong</h3>
            <p style="color: hsl(var(--text-secondary)); margin-bottom: 25px;">Jelajahi produk-produk menarik kami dan tambahkan ke keranjang.</p>
            <a href="{{ route('home') }}" class="btn btn-primary"><i class="fa-solid fa-store"></i> Jelajahi Produk</a>
        </div>
    @else
        <div class="cart-layout">
            <!-- Cart Items List -->
            <div class="glass-panel" style="background: white; border-radius: var(--radius-lg); padding: 30px; border: 1px solid hsl(var(--border));">
                <form action="{{ route('pembeli.cart.update') }}" method="POST">
                    @csrf
                    
                    <div class="table-responsive">
                        <table class="table" style="vertical-align: middle;">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Toko</th>
                                    <th style="width: 120px;">Harga</th>
                                    <th style="width: 100px;">Jumlah</th>
                                    <th style="width: 120px;">Subtotal</th>
                                    <th style="width: 50px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $total = 0; @endphp
                                @foreach($cart as $key => $item)
                                    @php 
                                        $subtotal = $item['price'] * $item['quantity']; 
                                        $total += $subtotal;
                                    @endphp
                                    <tr>
                                        <td>
                                            <div style="display: flex; align-items: center; gap: 15px;">
                                                @if($item['image'])
                                                    <img src="{{ asset('storage/' . $item['image']) }}" style="width: 60px; height: 60px; object-fit: cover; border-radius: var(--radius-sm);" alt="{{ $item['name'] }}">
                                                @else
                                                    <div style="width: 60px; height: 60px; background: hsl(var(--border)); display: flex; align-items: center; justify-content: center; font-size: 24px; color: #a1a1aa; border-radius: var(--radius-sm);">
                                                        <i class="fa-solid fa-image"></i>
                                                    </div>
                                                @endif
                                                <div>
                                                    @if(isset($item['slug']))
                                                        <a href="{{ route('pembeli.product.show', $item['slug']) }}" style="font-weight: 700; color: hsl(var(--text-primary));">{{ $item['name'] }}</a>
                                                    @else
                                                        <span style="font-weight: 700; color: hsl(var(--text-primary));">{{ $item['name'] }}</span>
                                                    @endif
                                                    @if($item['variant_name'])
                                                        <div style="font-size: 12px; color: hsl(var(--primary)); font-weight: 600; margin-top: 3px;">
                                                            Varian: {{ $item['variant_name'] }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span style="font-size: 13px; font-weight: 600; color: hsl(var(--text-secondary));"><i class="fa-solid fa-store"></i> {{ $item['store_name'] }}</span>
                                        </td>
                                        <td>Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
                                        <td>
                                            <input type="number" name="quantities[{{ $key }}]" value="{{ $item['quantity'] }}" min="1" class="form-control" style="padding: 8px 10px; width: 70px; text-align: center;">
                                        </td>
                                        <td>Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                                        <td>
                                            <button type="submit" form="delete-form-{{ $key }}" class="btn btn-danger btn-sm" style="padding: 8px; border-radius: 4px;" title="Hapus Barang">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid hsl(var(--border)); padding-top: 20px;">
                        <a href="{{ route('home') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Lanjut Belanja</a>
                        <button type="submit" class="btn btn-secondary"><i class="fa-solid fa-arrows-rotate"></i> Perbarui Keranjang</button>
                    </div>
                </form>

                @foreach($cart as $key => $item)
                    <form id="delete-form-{{ $key }}" action="{{ route('pembeli.cart.remove', $key) }}" method="POST" style="display: none;">
                        @csrf
                        @method('DELETE')
                    </form>
                @endforeach
            </div>

            <!-- Checkout Summary Box -->
            <div class="glass-panel cart-summary-box" style="background: white; border-radius: var(--radius-lg); border: 1px solid hsl(var(--border));">
                <h3 style="font-size: 20px; font-weight: 800; margin-bottom: 20px; border-bottom: 1px solid hsl(var(--border)); padding-bottom: 10px;">Ringkasan Belanja</h3>
                
                <form action="{{ route('pembeli.checkout') }}" method="POST">
                    @csrf
                    
                    <div style="display: flex; justify-content: space-between; margin-bottom: 15px; font-weight: 600;">
                        <span>Total Harga ({{ count($cart) }} Barang)</span>
                        <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>

                    <div class="form-group">
                        <label for="voucher_code">Kode Voucher</label>
                        <input type="text" name="voucher_code" id="voucher_code" class="form-control" placeholder="Contoh: TOKOKITAPROMO" style="text-transform: uppercase;">
                        <span style="font-size: 11px; color: hsl(var(--text-secondary)); display: block; margin-top: 4px;">*Diterapkan saat memproses checkout jika valid.</span>
                    </div>

                    <div class="form-group">
                        <label for="shipping_courier">Pilih Kurir Pengiriman</label>
                        <select name="shipping_courier" id="shipping_courier" class="form-control" required style="cursor: pointer;">
                            <option value="">-- Pilih Kurir --</option>
                            @foreach($couriers as $courier)
                                <option value="{{ $courier->code }}">{{ $courier->name }} (Base: Rp {{ number_format($courier->base_rate, 0, ',', '.') }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="shipping_address">Alamat Pengiriman Lengkap</label>
                        <textarea name="shipping_address" id="shipping_address" class="form-control" placeholder="Masukkan alamat pengiriman Anda" rows="3" required>{{ auth()->user()->address }}</textarea>
                    </div>

                    <div class="form-group" style="margin-bottom: 30px;">
                        <label for="notes">Catatan Pembelian (Opsional)</label>
                        <input type="text" name="notes" id="notes" class="form-control" placeholder="Kirim warna biru, dll.">
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; font-size: 16px; padding: 14px;">
                        Proses Checkout <i class="fa-solid fa-receipt"></i>
                    </button>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection
