@extends('layouts.app')

@section('title', 'Masuk - Toko Kita')

@section('content')
<div style="display: flex; justify-content: center; align-items: center; min-height: 70vh; padding: 40px 20px;">
    <div class="glass-panel" style="width: 100%; max-width: 450px; padding: 40px; background: white; border-radius: var(--radius-lg);">
        <div style="text-align: center; margin-bottom: 30px;">
            <i class="fa-solid fa-bag-shopping" style="font-size: 40px; color: hsl(var(--primary)); margin-bottom: 15px;"></i>
            <h2 style="font-size: 26px; font-weight: 800; margin-bottom: 8px;">Selamat Datang</h2>
            <p style="color: hsl(var(--text-secondary)); font-size: 14px;">Silakan masuk ke akun Toko Kita Anda</p>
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

        <form action="{{ route('login') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="email">Alamat Email</label>
                <input type="email" name="email" id="email" class="form-control" placeholder="contoh@domain.com" value="{{ old('email') }}" required autofocus>
            </div>

            <div class="form-group" style="margin-bottom: 15px;">
                <label for="password">Kata Sandi</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan kata sandi Anda" required>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; font-size: 14px;">
                <label style="display: flex; align-items: center; gap: 8px; font-weight: 600; color: hsl(var(--text-secondary)); cursor: pointer;">
                    <input type="checkbox" name="remember" style="accent-color: hsl(var(--primary));"> Ingat Saya
                </label>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; font-size: 16px; padding: 14px;">
                Masuk <i class="fa-solid fa-arrow-right-to-bracket"></i>
            </button>
        </form>

        <div style="text-align: center; margin-top: 30px; font-size: 14px; color: hsl(var(--text-secondary));">
            Belum punya akun? <a href="{{ route('register') }}" style="font-weight: 700; color: hsl(var(--primary));">Daftar Sekarang</a>
        </div>
    </div>
</div>
@endsection
