@extends('layouts.app')

@section('title', 'Moderasi Ulasan - Toko Kita')

@section('content')
<div style="margin-bottom: 30px;">
    <h1 style="font-size: 28px; font-weight: 800; margin-bottom: 5px;"><i class="fa-solid fa-comments"></i> Moderasi Konten Ulasan</h1>
    <p style="color: hsl(var(--text-secondary)); font-size: 15px;">Tinjau ulasan produk yang dikirim oleh pembeli. Aktifkan ulasan agar tampil di halaman produk, atau sembunyikan ulasan yang melanggar ketentuan.</p>
</div>

<div class="glass-panel" style="background: white; padding: 30px; border-radius: var(--radius-lg); border: 1px solid hsl(var(--border));">
    <div class="table-responsive">
        <table class="table" style="vertical-align: middle;">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Nama Pembeli</th>
                    <th>Produk / Toko</th>
                    <th>Rating</th>
                    <th>Isi Komentar</th>
                    <th>Status Moderasi</th>
                    <th style="width: 180px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reviews as $review)
                    <tr>
                        <td style="font-size: 13px; color: hsl(var(--text-secondary));">{{ $review->created_at->format('Y-m-d H:i') }}</td>
                        <td>
                            <strong style="color: hsl(var(--text-primary));">{{ $review->user->name }}</strong>
                            <div style="font-size: 12px; color: hsl(var(--text-secondary)); margin-top: 3px;">{{ $review->user->email }}</div>
                        </td>
                        <td>
                            <div style="font-weight: 700;">{{ $review->product->name }}</div>
                            <div style="font-size: 12px; color: hsl(var(--text-secondary)); margin-top: 3px;"><i class="fa-solid fa-store"></i> {{ $review->product->store->name }}</div>
                        </td>
                        <td>
                            <div style="color: hsl(var(--warning)); font-size: 13px; display: flex; gap: 2px;">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $review->rating)
                                        <i class="fa-solid fa-star"></i>
                                    @else
                                        <i class="fa-regular fa-star"></i>
                                    @endif
                                @endfor
                            </div>
                        </td>
                        <td style="max-width: 250px; font-size: 14px; line-height: 1.4;">
                            "{{ $review->comment }}"
                        </td>
                        <td>
                            @if($review->is_moderated)
                                <span class="badge badge-completed" style="background: rgba(16, 185, 129, 0.15); color: hsl(var(--success));">Ditampilkan</span>
                            @else
                                <span class="badge badge-pending" style="background: rgba(245, 158, 11, 0.15); color: hsl(var(--warning));">Disembunyikan</span>
                            @endif
                        </td>
                        <td style="text-align: center;">
                            <div style="display: flex; gap: 8px; justify-content: center;">
                                <form action="{{ route('admin.reviews.moderate', $review->id) }}" method="POST" style="margin: 0;">
                                    @csrf
                                    <button type="submit" class="btn {{ $review->is_moderated ? 'btn-secondary' : 'btn-success' }} btn-sm" style="border-radius: 6px; padding: 6px 12px; font-size: 12px;">
                                        @if($review->is_moderated)
                                            <i class="fa-solid fa-eye-slash"></i> Sembunyikan
                                        @else
                                            <i class="fa-solid fa-eye"></i> Tampilkan
                                        @endif
                                    </button>
                                </form>
                                
                                <form action="{{ route('admin.reviews.delete', $review->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus ulasan ini secara permanen?')" style="margin: 0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" style="border-radius: 6px; padding: 6px 12px; font-size: 12px;">
                                        <i class="fa-solid fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; color: hsl(var(--text-secondary)); padding: 40px 10px;">Belum ada ulasan produk yang dikirim oleh pembeli.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="display: flex; justify-content: center; margin-top: 20px;">
        {{ $reviews->links() }}
    </div>
</div>
@endsection
