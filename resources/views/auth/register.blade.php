@extends('layouts.app')

@section('title', 'Daftar Akun Baru - Toko Kita')

@section('content')
<div style="display: flex; justify-content: center; align-items: center; min-height: 80vh; padding: 40px 20px;">
    <div class="glass-panel" style="width: 100%; max-width: 550px; padding: 40px; background: white; border-radius: var(--radius-lg);">
        <div style="text-align: center; margin-bottom: 30px;">
            <i class="fa-solid fa-user-plus" style="font-size: 40px; color: hsl(var(--primary)); margin-bottom: 15px;"></i>
            <h2 style="font-size: 26px; font-weight: 800; margin-bottom: 8px;">Daftar Akun</h2>
            <p style="color: hsl(var(--text-secondary)); font-size: 14px;">Mulai berbelanja atau kelola toko UMKM Anda sekarang</p>
        </div>

        @if($errors->any())
            <div class="alert alert-error" style="padding: 10px 15px; font-size: 14px; margin-bottom: 20px;">
                <i class="fa-solid fa-circle-exclamation"></i>
                <ul style="list-style: none; margin: 0; padding: 0;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <input type="text" name="name" id="name" class="form-control" placeholder="Nama Anda" value="{{ old('name') }}" required>
            </div>

            <div class="form-group">
                <label for="email">Alamat Email</label>
                <input type="email" name="email" id="email" class="form-control" placeholder="contoh@domain.com" value="{{ old('email') }}" required>
            </div>

            <div class="form-group">
                <label for="role">Daftar Sebagai</label>
                <select name="role" id="role" class="form-control" required style="cursor: pointer;">
                    <option value="pembeli" {{ old('role') === 'pembeli' ? 'selected' : '' }}>Pembeli Umum (Membeli Produk)</option>
                    <option value="penjual" {{ old('role') === 'penjual' ? 'selected' : '' }}>Pemilik UMKM (Menjual Produk & Kelola Toko)</option>
                </select>
            </div>

            <div class="form-group">
                <label for="phone">Nomor HP / WhatsApp</label>
                <input type="text" name="phone" id="phone" class="form-control" placeholder="08xxxxxxxxxx" value="{{ old('phone') }}">
            </div>

            <div class="form-group">
                <label for="address">Alamat Lengkap</label>
                <textarea name="address" id="address" class="form-control" placeholder="Masukkan alamat lengkap Anda" rows="3">{{ old('address') }}</textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label for="password">Kata Sandi</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="Min. 6 Karakter" required>
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Sandi</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Ulangi Sandi" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; font-size: 16px; padding: 14px; margin-top: 10px;">
                Daftar Akun Baru <i class="fa-solid fa-arrow-right-long"></i>
            </button>
        </form>

        <div style="text-align: center; margin-top: 30px; font-size: 14px; color: hsl(var(--text-secondary));">
            Sudah memiliki akun? <a href="{{ route('login') }}" style="font-weight: 700; color: hsl(var(--primary));">Masuk Sekarang</a>
        </div>
    </div>
</div>
@endsection
