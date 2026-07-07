@extends('layouts.app')

@section('title', 'Detail Pesanan #' . $order->invoice_number . ' - Toko Kita')

@section('content')
<div style="max-width: 1200px; margin: 0 auto; padding: 20px;">
    
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; flex-wrap: wrap; gap: 15px;">
        <a href="{{ route('penjual.orders') }}" style="font-weight: 700; color: hsl(var(--text-secondary)); display: inline-flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Pesanan
        </a>
        
        <div style="display: flex; gap: 10px;">
            <a href="{{ route('report.invoice', $order->id) }}" class="btn btn-secondary btn-sm" style="border-radius: 8px;">
                <i class="fa-solid fa-file-pdf"></i> Unduh Invoice (PDF)
            </a>
            @if($order->status !== 'pending' && $order->status !== 'cancelled')
                <a href="{{ route('report.surat-jalan', $order->id) }}" class="btn btn-primary btn-sm" style="border-radius: 8px;">
                    <i class="fa-solid fa-truck"></i> Cetak Surat Jalan (PDF)
                </a>
            @endif
        </div>
    </div>

    <!-- Main Order Details Grid -->
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px; align-items: start; margin-bottom: 40px;">
        
        <!-- Left Column: Itemization and Action Cards -->
        <div style="display: flex; flex-direction: column; gap: 30px;">
            
            <!-- Items Detail -->
            <div class="glass-panel" style="background: white; padding: 30px; border-radius: var(--radius-lg); border: 1px solid hsl(var(--border));">
                <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid hsl(var(--border)); padding-bottom: 15px; margin-bottom: 20px;">
                    <h2 style="font-size: 20px; font-weight: 800;">Pesanan #{{ $order->invoice_number }}</h2>
                    <span class="badge badge-{{ $order->status }}">{{ $order->status }}</span>
                </div>

                <div style="margin-bottom: 20px; font-size: 14px; color: hsl(var(--text-secondary));">
                    Tanggal Transaksi: <strong>{{ $order->created_at->format('d M Y H:i') }}</strong> | Pembeli: <strong>{{ $order->buyer->name }} ({{ $order->buyer->email }})</strong>
                </div>

                <div class="table-responsive">
                    <table class="table" style="vertical-align: middle;">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th style="width: 80px; text-align: center;">Jumlah</th>
                                <th style="width: 120px; text-align: right;">Harga</th>
                                <th style="width: 120px; text-align: right;">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td>
                                        <div style="font-weight: 700;">{{ $item->product->name }}</div>
                                        @if($item->variant)
                                            <div style="font-size: 12px; color: hsl(var(--primary)); font-weight: 600; margin-top: 3px;">
                                                Varian: {{ $item->variant->name }}
                                            </div>
                                        @endif
                                    </td>
                                    <td style="text-align: center;">{{ $item->quantity }}</td>
                                    <td style="text-align: right;">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td style="text-align: right;">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                            <!-- Subtotals -->
                            <tr>
                                <td colspan="3" style="text-align: right; border-bottom: none; padding: 10px 16px; font-weight: 600; color: hsl(var(--text-secondary));">Subtotal:</td>
                                <td style="text-align: right; border-bottom: none; padding: 10px 16px;">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            </tr>
                            @if($order->discount_amount > 0)
                                <tr>
                                    <td colspan="3" style="text-align: right; border-bottom: none; padding: 10px 16px; font-weight: 600; color: hsl(var(--danger));">Diskon Voucher:</td>
                                    <td style="text-align: right; border-bottom: none; padding: 10px 16px; color: hsl(var(--danger));">- Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</td>
                                </tr>
                            @endif
                            <tr>
                                <td colspan="3" style="text-align: right; border-bottom: none; padding: 10px 16px; font-weight: 600; color: hsl(var(--text-secondary));">Ongkos Kirim ({{ $order->shipping_courier }}):</td>
                                <td style="text-align: right; border-bottom: none; padding: 10px 16px;">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</td>
                            </tr>
                            <tr style="font-size: 18px; font-weight: 800;">
                                <td colspan="3" style="text-align: right; padding-top: 15px;">Total Tagihan:</td>
                                <td style="text-align: right; padding-top: 15px; color: hsl(var(--primary));">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div style="border-top: 1px solid hsl(var(--border)); padding-top: 20px; font-size: 14px;">
                    <div style="font-weight: 700; margin-bottom: 8px;">Alamat Pengiriman Pembeli:</div>
                    <div style="color: hsl(var(--text-secondary)); background: #f8f9fc; padding: 15px; border-radius: var(--radius-sm); border: 1px solid hsl(var(--border));">
                        {{ $order->shipping_address }}
                    </div>
                </div>
            </div>

            <!-- Seller Processing Actions -->
            @if($order->status === 'paid' || $order->status === 'processed')
                <div class="glass-panel" style="background: white; padding: 30px; border-radius: var(--radius-lg); border: 1px solid hsl(var(--border));">
                    <h3 style="font-size: 18px; font-weight: 800; margin-bottom: 20px; border-bottom: 1px solid hsl(var(--border)); padding-bottom: 10px;"><i class="fa-solid fa-gears"></i> Kelola Proses Pesanan</h3>
                    
                    @if($order->status === 'paid')
                        <p style="font-size: 14px; color: hsl(var(--text-secondary)); margin-bottom: 20px;">Pembayaran pesanan telah diverifikasi oleh Admin. Anda dapat mengubah status pesanan ke sedang diproses untuk mulai menyiapkan barang.</p>
                        <form action="{{ route('penjual.orders.process', $order->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; height: 44px;">
                                <i class="fa-solid fa-circle-play"></i> Mulai Proses Kemas Barang
                            </button>
                        </form>
                    @elseif($order->status === 'processed')
                        <p style="font-size: 14px; color: hsl(var(--text-secondary)); margin-bottom: 20px;">Pesanan saat ini sedang dikemas. Setelah barang diserahkan ke jasa kurir ({{ $order->shipping_courier }}), masukkan nomor resi pengiriman untuk merubah status menjadi sedang dikirim.</p>
                        
                        <form action="{{ route('penjual.orders.ship', $order->id) }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label for="receipt_number">Nomor Resi Pengiriman (Receipt Code)</label>
                                <input type="text" name="receipt_number" id="receipt_number" class="form-control" placeholder="Contoh: JNE881234991" required>
                            </div>
                            <button type="submit" class="btn btn-success" style="width: 100%; justify-content: center; height: 44px;">
                                <i class="fa-solid fa-truck-fast"></i> Daftarkan Resi & Kirim Barang
                            </button>
                        </form>
                    @endif
                </div>
            @endif

            <!-- Return Requests Decisions -->
            @if($order->status === 'returned' && $order->orderReturn)
                <div class="glass-panel" style="background: white; padding: 30px; border-radius: var(--radius-lg); border: 1px solid hsl(var(--border));">
                    <h3 style="font-size: 18px; font-weight: 800; margin-bottom: 20px; border-bottom: 1px solid hsl(var(--border)); padding-bottom: 10px; color: hsl(var(--danger));"><i class="fa-solid fa-truck-arrow-right"></i> Permintaan Pengembalian Barang (Retur)</h3>
                    
                    <div style="font-size: 14px; margin-bottom: 15px;">
                        Alasan Pembeli: <strong style="color: hsl(var(--text-primary));">"{{ $order->orderReturn->reason }}"</strong>
                    </div>

                    @if($order->orderReturn->photo)
                        <div style="margin-bottom: 20px;">
                            <div style="font-size: 13px; font-weight: 700; color: hsl(var(--text-secondary)); margin-bottom: 6px;">Foto Bukti Kerusakan:</div>
                            <img src="{{ asset('storage/' . $order->orderReturn->photo) }}" style="max-width: 100%; max-height: 250px; border-radius: 8px; border: 1px solid hsl(var(--border));" alt="Bukti Retur">
                        </div>
                    @endif

                    @if($order->orderReturn->status === 'pending')
                        <form action="{{ route('penjual.orders.return', $order->id) }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label for="admin_notes">Catatan Keputusan Penjual</label>
                                <textarea name="admin_notes" id="admin_notes" class="form-control" rows="2" placeholder="Tulis alasan jika menolak, atau catatan pengembalian alamat..."></textarea>
                            </div>

                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                                <button type="submit" name="action" value="approved" class="btn btn-success" style="height: 44px; justify-content: center;">
                                    <i class="fa-solid fa-circle-check"></i> Setujui Retur
                                </button>
                                <button type="submit" name="action" value="rejected" class="btn btn-danger" style="height: 44px; justify-content: center;">
                                    <i class="fa-solid fa-circle-xmark"></i> Tolak Retur
                                </button>
                            </div>
                        </form>
                    @else
                        <div style="padding: 15px; border-radius: 4px; font-size: 14px; background: #f8f9fc; border: 1px solid hsl(var(--border));">
                            Status Keputusan Retur: <strong style="text-transform: uppercase;">{{ $order->orderReturn->status }}</strong>
                            @if($order->orderReturn->admin_notes)
                                <div style="margin-top: 5px;">Catatan: <em>"{{ $order->orderReturn->admin_notes }}"</em></div>
                            @endif
                        </div>
                    @endif
                </div>
            @endif

        </div>

        <!-- Right Column: Verification & Tracking Timeline -->
        <div style="display: flex; flex-direction: column; gap: 30px;">
            
            <!-- Payment Proof Status Card -->
            <div class="glass-panel" style="background: white; padding: 30px; border-radius: var(--radius-lg); border: 1px solid hsl(var(--border));">
                <h3 style="font-size: 18px; font-weight: 800; margin-bottom: 20px; border-bottom: 1px solid hsl(var(--border)); padding-bottom: 10px;"><i class="fa-solid fa-receipt"></i> Bukti Pembayaran</h3>
                
                @if($order->payment)
                    <div style="font-size: 14px; color: hsl(var(--text-secondary)); display: flex; flex-direction: column; gap: 10px;">
                        <div>Metode: <strong>{{ $order->payment->payment_method }}</strong></div>
                        <div>Jumlah Transfer: <strong>Rp {{ number_format($order->payment->amount, 0, ',', '.') }}</strong></div>
                        <div>Status Ulasan: 
                            <span class="badge badge-{{ $order->payment->status === 'verified' ? 'completed' : ($order->payment->status === 'rejected' ? 'cancelled' : 'pending') }}">
                                {{ $order->payment->status }}
                            </span>
                        </div>
                        @if($order->payment->payment_proof)
                            <div style="margin-top: 10px;">
                                <div style="font-weight: 700; margin-bottom: 5px;">Bukti Foto:</div>
                                <a href="{{ asset('storage/' . $order->payment->payment_proof) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $order->payment->payment_proof) }}" style="width: 100%; height: auto; max-height: 180px; object-fit: contain; border-radius: 8px; border: 1px solid hsl(var(--border));" alt="Bukti Bayar">
                                </a>
                            </div>
                        @endif
                    </div>
                @else
                    <p style="font-size: 14px; color: hsl(var(--text-secondary)); text-align: center;">Pembeli belum mengunggah bukti pembayaran.</p>
                @endif
            </div>

            <!-- Order Tracking Timeline -->
            <div class="glass-panel" style="background: white; padding: 30px; border-radius: var(--radius-lg); border: 1px solid hsl(var(--border));">
                <h3 style="font-size: 18px; font-weight: 800; margin-bottom: 25px; border-bottom: 1px solid hsl(var(--border)); padding-bottom: 10px;"><i class="fa-solid fa-truck-loading"></i> Riwayat Pelacakan</h3>
                
                <ul class="timeline">
                    @foreach($order->trackings as $tracking)
                        <li class="timeline-item">
                            <div class="timeline-time">{{ $tracking->created_at->format('d M Y H:i') }}</div>
                            <div class="timeline-title" style="text-transform: uppercase;">{{ $tracking->status }}</div>
                            <div class="timeline-desc" style="font-size: 13px;">{{ $tracking->notes }}</div>
                        </li>
                    @endforeach
                </ul>
            </div>
            
        </div>
    </div>
</div>
@endsection
