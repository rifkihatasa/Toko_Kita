@extends('layouts.app')

@section('title', 'Rekonsiliasi Pembayaran - Toko Kita')

@section('content')
<div style="margin-bottom: 30px;">
    <h1 style="font-size: 28px; font-weight: 800; margin-bottom: 5px;"><i class="fa-solid fa-money-check-dollar"></i> Rekonsiliasi Pembayaran Bank</h1>
    <p style="color: hsl(var(--text-secondary)); font-size: 15px;">Daftar transfer masuk yang dikirim pembeli. Verifikasi gambar bukti transfer untuk mengonfirmasi pembayaran pesanan.</p>
</div>

<div class="glass-panel" style="background: white; padding: 30px; border-radius: var(--radius-lg); border: 1px solid hsl(var(--border));">
    <div class="table-responsive">
        <table class="table" style="vertical-align: middle;">
            <thead>
                <tr>
                    <th>Invoice</th>
                    <th>Pembeli</th>
                    <th>Toko Tujuan</th>
                    <th>Nominal Invoice</th>
                    <th>Metode Transfer</th>
                    <th>Bukti Transfer</th>
                    <th>Status Verifikasi</th>
                    <th style="width: 180px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $payment)
                    <tr>
                        <td>
                            <strong style="color: hsl(var(--primary)); font-size: 15px;">{{ $payment->order->invoice_number }}</strong>
                            <div style="font-size: 11px; color: hsl(var(--text-secondary)); margin-top: 3px;">Tanggal: {{ $payment->created_at->format('Y-m-d H:i') }}</div>
                        </td>
                        <td>
                            <strong style="color: hsl(var(--text-primary));">{{ $payment->order->buyer->name }}</strong>
                            <div style="font-size: 12px; color: hsl(var(--text-secondary)); margin-top: 3px;">{{ $payment->order->buyer->email }}</div>
                        </td>
                        <td>
                            <span style="font-weight: 600;"><i class="fa-solid fa-store"></i> {{ $payment->order->store->name }}</span>
                        </td>
                        <td>
                            <strong style="color: hsl(var(--text-primary));">Rp {{ number_format($payment->amount, 0, ',', '.') }}</strong>
                        </td>
                        <td>
                            <strong>{{ $payment->payment_method }}</strong>
                        </td>
                        <td>
                            @if($payment->payment_proof)
                                <a href="{{ asset('storage/' . $payment->payment_proof) }}" target="_blank" style="display: inline-flex; align-items: center; gap: 5px; font-weight: 700;">
                                    <i class="fa-solid fa-image"></i> Lihat Bukti
                                </a>
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            @if($payment->status === 'verified')
                                <span class="badge badge-completed" style="background: rgba(16, 185, 129, 0.15); color: hsl(var(--success));">Diverifikasi</span>
                                <div style="font-size: 11px; color: hsl(var(--text-secondary)); margin-top: 3px;">Recon: {{ $payment->reconciled_at ? $payment->reconciled_at->format('d M y H:i') : '-' }}</div>
                            @elseif($payment->status === 'rejected')
                                <span class="badge badge-cancelled" style="background: rgba(239, 68, 68, 0.15); color: hsl(var(--danger));">Ditolak</span>
                            @else
                                <span class="badge badge-pending" style="background: rgba(245, 158, 11, 0.15); color: hsl(var(--warning));">Pending</span>
                            @endif
                        </td>
                        <td style="text-align: center;">
                            @if($payment->status === 'pending')
                                <div style="display: flex; gap: 8px; justify-content: center;">
                                    <form action="{{ route('admin.payments.verify', $payment->id) }}" method="POST" style="margin: 0;">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm" style="border-radius: 6px; padding: 6px 12px; font-size: 12px;">
                                            <i class="fa-solid fa-check"></i> Setujui
                                        </button>
                                    </form>
                                    
                                    <form action="{{ route('admin.payments.reject', $payment->id) }}" method="POST" style="margin: 0;">
                                        @csrf
                                        <button type="submit" class="btn btn-danger btn-sm" style="border-radius: 6px; padding: 6px 12px; font-size: 12px;">
                                            <i class="fa-solid fa-xmark"></i> Tolak
                                        </button>
                                    </form>
                                </div>
                            @else
                                <span style="font-size: 13px; color: hsl(var(--text-secondary)); font-style: italic; font-weight: 500;">Oleh: {{ $payment->verifiedBy ? $payment->verifiedBy->name : 'Sistem' }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; color: hsl(var(--text-secondary)); padding: 40px 10px;">Belum ada konfirmasi transfer pembayaran yang masuk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="display: flex; justify-content: center; margin-top: 20px;">
        {{ $payments->links() }}
    </div>
</div>
@endsection
