@extends('layouts.app')

@section('title', 'Pengaturan Toko - Toko Kita')

@section('content')
<div style="max-width: 800px; margin: 0 auto;">
    <h1 style="font-size: 28px; font-weight: 800; margin-bottom: 25px;"><i class="fa-solid fa-store-slash"></i> Pengaturan Toko</h1>

    <div class="glass-panel" style="background: white; padding: 40px; border-radius: var(--radius-lg); border: 1px solid hsl(var(--border));">
        <form action="{{ route('penjual.settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="form-group">
                <label for="name">Nama Toko UMKM</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $store->name) }}" required>
            </div>

            <div class="form-group">
                <label for="description">Deskripsi Toko / Slogan</label>
                <textarea name="description" id="description" class="form-control" rows="4" placeholder="Jelaskan produk utama Anda..." required>{{ old('description', $store->description) }}</textarea>
            </div>

            <div class="form-group">
                <label for="shipping_area">Area Layanan Pengiriman</label>
                <input type="text" name="shipping_area" id="shipping_area" class="form-control" value="{{ old('shipping_area', $store->shipping_area) }}" placeholder="Contoh: Seluruh Indonesia, Jabodetabek, dll.">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px;">
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="logo">Logo Toko (Maks 2MB)</label>
                    <input type="file" name="logo" id="logo" class="form-control" style="padding: 10px;">
                    @if($store->logo)
                        <img src="{{ asset('storage/' . $store->logo) }}" style="width: 80px; height: 80px; object-fit: cover; border-radius: 50%; margin-top: 10px; border: 1px solid hsl(var(--border));" alt="Logo Toko">
                    @endif
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label for="banner">Banner Toko (Maks 2MB)</label>
                    <input type="file" name="banner" id="banner" class="form-control" style="padding: 10px;">
                    @if($store->banner)
                        <img src="{{ asset('storage/' . $store->banner) }}" style="width: 150px; height: 80px; object-fit: cover; border-radius: 8px; margin-top: 10px; border: 1px solid hsl(var(--border));" alt="Banner Toko">
                    @endif
                </div>
            </div>

            <!-- Operational Hours JSON Builder -->
            <div style="border-top: 1px solid hsl(var(--border)); padding-top: 25px; margin-bottom: 30px;">
                <h3 style="font-size: 16px; font-weight: 700; color: hsl(var(--text-secondary)); text-transform: uppercase; margin-bottom: 15px;">Jam Operasional Harian</h3>
                
                @php
                    $days = ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu'];
                    $currentHours = $store->operational_hours ?? [];
                @endphp
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    @foreach($days as $day)
                        <div class="form-group" style="margin-bottom: 12px; display: flex; align-items: center; justify-content: space-between; gap: 15px;">
                            <span style="font-weight: 700; font-size: 14px; width: 80px; text-transform: capitalize;">{{ $day }}</span>
                            <input type="text" name="hours[{{ $day }}]" class="form-control" value="{{ $currentHours[$day] ?? '08:00 - 17:00' }}" placeholder="Contoh: 08:00 - 17:00 / Tutup" style="padding: 8px 12px;">
                        </div>
                    @endforeach
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; height: 48px;">
                <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan Pengaturan
            </button>
        </form>
    </div>
</div>
@endsection
