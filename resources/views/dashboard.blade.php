{{-- resources/views/dashboard.blade.php --}}
@extends('layouts.app')
@section('title', 'Dashboard – Kuchex Laundry')

@section('content')
<h2 style="font-size:1.5rem;font-weight:800;margin-bottom:20px;">
    Selamat datang, {{ Auth::user()->name }}! 👋
</h2>

<div class="grid-4">
    <div class="stat-card">
        <div class="stat-label">Total Layanan</div>
        <div class="stat-value" style="color:#0f766e">{{ $stats['total_layanan'] }}</div>
        <a href="{{ route('layanan.index') }}" style="font-size:.8rem;color:#0f766e;font-weight:700;">Lihat semua →</a>
    </div>
    <div class="stat-card">
        <div class="stat-label">Total Pelanggan</div>
        <div class="stat-value" style="color:#0f766e">{{ $stats['total_pelanggan'] }}</div>
        <a href="{{ route('pelanggan.index') }}" style="font-size:.8rem;color:#0f766e;font-weight:700;">Lihat semua →</a>
    </div>
    <div class="stat-card">
        <div class="stat-label">Item di Keranjang</div>
        <div class="stat-value" style="color:#c85c2e">{{ $stats['cart_items'] }}</div>
        <div style="font-size:.82rem;color:#617177;font-weight:600;">Total: Rp {{ number_format($stats['cart_total'],0,',','.') }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Data Terhapus (Trash)</div>
        <div class="stat-value" style="color:#d97706">{{ $stats['layanan_trash'] + $stats['pelanggan_trash'] }}</div>
        <div style="font-size:.8rem;color:#617177;">
            <a href="{{ route('layanan.trash') }}" style="color:#d97706;font-weight:700;">Layanan ({{ $stats['layanan_trash'] }})</a>
            &nbsp;·&nbsp;
            <a href="{{ route('pelanggan.trash') }}" style="color:#d97706;font-weight:700;">Pelanggan ({{ $stats['pelanggan_trash'] }})</a>
        </div>
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Layanan Terbaru</h3>
            <a href="{{ route('layanan.create') }}" class="btn btn-primary btn-sm">+ Tambah</a>
        </div>
        <table class="table">
            <thead><tr><th>Nama</th><th>Kategori</th><th>Harga</th></tr></thead>
            <tbody>
            @forelse($layanan_terbaru as $l)
            <tr>
                <td>{{ $l->nama_layanan }}</td>
                <td><span class="badge badge-blue">{{ $l->label_kategori }}</span></td>
                <td>Rp {{ number_format($l->harga_efektif,0,',','.') }}/{{ $l->satuan }}</td>
            </tr>
            @empty
            <tr><td colspan="3" style="color:#617177;text-align:center;padding:20px;">Belum ada layanan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Pelanggan Terbaru</h3>
            <a href="{{ route('pelanggan.create') }}" class="btn btn-primary btn-sm">+ Tambah</a>
        </div>
        <table class="table">
            <thead><tr><th>Nama</th><th>No. HP</th><th>Bergabung</th></tr></thead>
            <tbody>
            @forelse($pelanggan_terbaru as $p)
            <tr>
                <td>{{ $p->nama }}</td>
                <td>{{ $p->nomor_hp }}</td>
                <td>{{ $p->tanggal_bergabung?->format('d M Y') ?? '-' }}</td>
            </tr>
            @empty
            <tr><td colspan="3" style="color:#617177;text-align:center;padding:20px;">Belum ada pelanggan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
