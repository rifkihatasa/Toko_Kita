@extends('layouts.app')

@section('title', 'Dasbor Pembeli - Toko Kita')

@section('content')
<div style="max-width: 1200px; margin: 40px auto; padding: 0 20px;">
    
    <!-- Welcome Header -->
    <div class="glass-panel" style="background: white; border-radius: var(--radius-lg); padding: 30px; display: flex; align-items: center; justify-content: space-between; margin-bottom: 40px; flex-wrap: wrap; gap: 20px;">
        <div>
            <h1 style="font-size: 28px; font-weight: 800; margin-bottom: 5px;">Dashboard Pembeli</h1>
            <p style="color: hsl(var(--text-secondary)); font-size: 15px;">Kelola pesanan, unggah bukti pembayaran, dan pantau status pengiriman.</p>
        </div>
        <div style="background: #f8f9fc; padding: 15px 25px; border-radius: var(--radius-sm); border: 1px solid hsl(var(--border));">
            <div style="font-size: 12px; font-weight: 700; color: hsl(var(--text-secondary)); text-transform: uppercase;">Saldo Belanja / Total Akun</div>
            <div style="font-size: 20px; font-weight: 800; color: hsl(var(--primary)); margin-top: 4px;">{{ auth()->user()->email }}</div>
        </div>
    </div>

    <!-- Orders History List -->
    <div class="glass-panel" style="background: white; border-radius: var(--radius-lg); padding: 30px; border: 1px solid hsl(var(--border));">
        <h2 style="font-size: 20px; font-weight: 800; margin-bottom: 25px; border-bottom: 1px solid hsl(var(--border)); padding-bottom: 10px;">Riwayat Pesanan Anda</h2>
        
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Tanggal Pesan</th>
                        <th>Nomor Invoice</th>
                        <th>Toko Penjual</th>
                        <th>Total Pembayaran</th>
                        <th>Metode Kirim</th>
                        <th>Status Pesanan</th>
                        <th style="width: 100px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                            <td><strong style="color: hsl(var(--primary));">{{ $order->invoice_number }}</strong></td>
                            <td><span style="font-weight: 600;"><i class="fa-solid fa-store"></i> {{ $order->store->name }}</span></td>
                            <td><strong style="color: hsl(var(--text-primary));">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</strong></td>
                            <td><span style="font-weight: 600; text-transform: uppercase;">{{ $order->shipping_courier }}</span></td>
                            <td>
                                <span class="badge badge-{{ $order->status }}">{{ $order->status }}</span>
                            </td>
                            <td style="text-align: center;">
                                <a href="{{ route('pembeli.order.show', $order->id) }}" class="btn btn-secondary btn-sm" style="padding: 6px 12px; border-radius: 6px;">
                                    <i class="fa-solid fa-circle-info"></i> Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 40px 10px; color: hsl(var(--text-secondary));">
                                <i class="fa-solid fa-receipt" style="font-size: 40px; margin-bottom: 15px; display: block; opacity: 0.6;"></i>
                                Anda belum memiliki riwayat pesanan belanja.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="display: flex; justify-content: center; margin-top: 20px;">
            {{ $orders->links() }}
        </div>
    </div>
</div>
@endsection
