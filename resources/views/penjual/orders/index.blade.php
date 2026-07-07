@extends('layouts.app')

@section('title', 'Daftar Pesanan Toko - Toko Kita')

@section('content')
<div style="margin-bottom: 30px;">
    <h1 style="font-size: 28px; font-weight: 800; margin-bottom: 5px;"><i class="fa-solid fa-cart-shopping"></i> Daftar Pesanan Masuk</h1>
    <p style="color: hsl(var(--text-secondary)); font-size: 15px;">Pantau pembayaran, konfirmasi pesanan baru, masukkan nomor resi pengiriman, dan kelola retur pembeli.</p>
</div>

<div class="glass-panel" style="background: white; padding: 30px; border-radius: var(--radius-lg); border: 1px solid hsl(var(--border));">
    <div class="table-responsive">
        <table class="table" style="vertical-align: middle;">
            <thead>
                <tr>
                    <th>Invoice</th>
                    <th>Tanggal Pesan</th>
                    <th>Nama Pembeli</th>
                    <th>Jumlah Transfer</th>
                    <th>Kurir</th>
                    <th>Status</th>
                    <th style="width: 120px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>
                            <strong style="color: hsl(var(--primary)); font-size: 15px;">{{ $order->invoice_number }}</strong>
                        </td>
                        <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                        <td>
                            <strong style="color: hsl(var(--text-primary));">{{ $order->buyer->name }}</strong>
                            <div style="font-size: 12px; color: hsl(var(--text-secondary)); margin-top: 3px;">{{ $order->buyer->email }}</div>
                        </td>
                        <td>
                            <strong style="color: hsl(var(--success));">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</strong>
                        </td>
                        <td>
                            <span style="font-weight: 700; text-transform: uppercase;">{{ $order->shipping_courier }}</span>
                        </td>
                        <td>
                            <span class="badge badge-{{ $order->status }}">{{ $order->status }}</span>
                        </td>
                        <td style="text-align: center;">
                            <a href="{{ route('penjual.orders.show', $order->id) }}" class="btn btn-secondary btn-sm" style="padding: 6px 12px; border-radius: 6px;">
                                <i class="fa-solid fa-magnifying-glass"></i> Periksa
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; color: hsl(var(--text-secondary)); padding: 40px 10px;">
                            <i class="fa-solid fa-basket-shopping" style="font-size: 40px; margin-bottom: 15px; display: block; opacity: 0.6;"></i>
                            Belum ada pesanan belanja masuk dari pembeli.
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
@endsection
