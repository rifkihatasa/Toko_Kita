@extends('layouts.app')

@section('title', 'Voucher Belanja Toko - Toko Kita')

@section('content')
<div style="margin-bottom: 30px;">
    <h1 style="font-size: 28px; font-weight: 800; margin-bottom: 5px;"><i class="fa-solid fa-ticket"></i> Voucher Belanja Toko</h1>
    <p style="color: hsl(var(--text-secondary)); font-size: 15px;">Buat promo kupon diskon untuk memikat pembeli dan meningkatkan omzet transaksi toko Anda.</p>
</div>

<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 30px; align-items: start;">
    
    <!-- Left Column: Add Voucher Form -->
    <div class="glass-panel" style="background: white; padding: 30px; border-radius: var(--radius-lg); border: 1px solid hsl(var(--border));">
        <h3 style="font-size: 18px; font-weight: 800; margin-bottom: 20px; border-bottom: 1px solid hsl(var(--border)); padding-bottom: 10px;">Buat Voucher Baru</h3>
        
        <form action="{{ route('penjual.vouchers.store') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="code">Kode Voucher (Kombinasi Huruf/Angka)</label>
                <input type="text" name="code" id="code" class="form-control" placeholder="Contoh: BUDISPESIAL5" style="text-transform: uppercase;" required>
            </div>

            <div class="form-group">
                <label for="discount_type">Tipe Diskon</label>
                <select name="discount_type" id="discount_type" class="form-control" required style="cursor: pointer;">
                    <option value="fixed">Potongan Flat (Nominal Rp)</option>
                    <option value="percentage">Potongan Persen (%)</option>
                </select>
            </div>

            <div class="form-group">
                <label for="discount_value">Nilai Diskon (Rp / %)</label>
                <input type="number" name="discount_value" id="discount_value" class="form-control" placeholder="10000 / 10" required min="0">
            </div>

            <div class="form-group">
                <label for="min_spend">Minimal Pembelian (Rp)</label>
                <input type="number" name="min_spend" id="min_spend" class="form-control" value="0" required min="0">
            </div>

            <div class="form-group">
                <label for="max_discount">Maksimal Diskon (Rp - Khusus tipe persen)</label>
                <input type="number" name="max_discount" id="max_discount" class="form-control" placeholder="Biarkan kosong jika tidak dibatasi" min="0">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div class="form-group">
                    <label for="start_date">Mulai Berlaku</label>
                    <input type="date" name="start_date" id="start_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>

                <div class="form-group">
                    <label for="end_date">Selesai Berlaku</label>
                    <input type="date" name="end_date" id="end_date" class="form-control" value="{{ date('Y-m-d', strtotime('+30 days')) }}" required>
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 25px;">
                <label for="quota">Kuota Pemakaian Kupon</label>
                <input type="number" name="quota" id="quota" class="form-control" value="10" required min="1">
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; height: 44px;">
                <i class="fa-solid fa-plus-circle"></i> Buat & Aktifkan Kupon
            </button>
        </form>
    </div>

    <!-- Right Column: Vouchers List -->
    <div class="glass-panel" style="background: white; padding: 30px; border-radius: var(--radius-lg); border: 1px solid hsl(var(--border));">
        <h3 style="font-size: 18px; font-weight: 800; margin-bottom: 20px; border-bottom: 1px solid hsl(var(--border)); padding-bottom: 10px;">Daftar Voucher Toko Anda</h3>
        
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nilai Potongan</th>
                        <th>Min. Belanja</th>
                        <th>Periode Valid</th>
                        <th>Kuota</th>
                        <th style="width: 50px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vouchers as $voucher)
                        <tr>
                            <td>
                                <strong style="color: hsl(var(--primary)); font-size: 15px; letter-spacing: 0.5px; background: rgba(80, 70, 230, 0.05); padding: 4px 8px; border-radius: 4px;">{{ $voucher->code }}</strong>
                            </td>
                            <td>
                                @if($voucher->discount_type === 'fixed')
                                    Rp {{ number_format($voucher->discount_value, 0, ',', '.') }}
                                @else
                                    {{ round($voucher->discount_value) }}% 
                                    @if($voucher->max_discount)
                                        <span style="font-size: 11px; color: hsl(var(--text-secondary)); display: block;">(Maks: Rp {{ number_format($voucher->max_discount, 0, ',', '.') }})</span>
                                    @endif
                                @endif
                            </td>
                            <td>Rp {{ number_format($voucher->min_spend, 0, ',', '.') }}</td>
                            <td style="font-size: 13px; color: hsl(var(--text-secondary));">
                                {{ date('d M y', strtotime($voucher->start_date)) }} - {{ date('d M y', strtotime($voucher->end_date)) }}
                            </td>
                            <td>
                                <strong>{{ $voucher->quota }}</strong> Kupon
                            </td>
                            <td style="text-align: center;">
                                <form action="{{ route('penjual.vouchers.delete', $voucher->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus voucher ini?')" style="margin: 0; display: inline-flex;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" style="padding: 8px; border-radius: 4px;" title="Hapus Voucher">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; color: hsl(var(--text-secondary)); padding: 40px 10px;">Belum ada voucher belanja yang dibuat untuk toko ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="display: flex; justify-content: center; margin-top: 20px;">
            {{ $vouchers->links() }}
        </div>
    </div>

</div>
@endsection
