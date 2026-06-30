{{-- resources/views/cart/index.blade.php --}}
{{-- SOAL 05: Keranjang belanja – insert, update, total, remove, destroy --}}
@extends('layouts.app')
@section('title', 'Keranjang Belanja')

@section('content')
<div style="display:grid;grid-template-columns:1fr 340px;gap:20px;align-items:start;">

    {{-- Kiri: form tambah + daftar keranjang --}}
    <div>
        {{-- Form insert() --}}
        <div class="card" style="margin-bottom:20px;">
            <h3 style="font-size:1.1rem;font-weight:800;margin-bottom:16px;">🛒 Tambah ke Keranjang</h3>
            <form method="POST" action="{{ route('cart.insert') }}">
                @csrf
                <div class="grid-2">
                    <div class="form-group" style="grid-column:1/-1">
                        <label class="form-label">Pilih Layanan <span style="color:red">*</span></label>
                        <select name="layanan_id" class="form-control {{ $errors->has('layanan_id') ? 'is-invalid' : '' }}">
                            <option value="">-- Pilih Layanan --</option>
                            @foreach($layananAll as $l)
                            <option value="{{ $l->id }}" {{ old('layanan_id')==$l->id ? 'selected' : '' }}>
                                {{ $l->nama_layanan }} – Rp {{ number_format($l->harga_efektif,0,',','.') }}/{{ $l->satuan }}
                            </option>
                            @endforeach
                        </select>
                        @error('layanan_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Jumlah (kg/pcs) <span style="color:red">*</span></label>
                        <input type="number" name="quantity" class="form-control {{ $errors->has('quantity') ? 'is-invalid' : '' }}"
                            value="{{ old('quantity', 1) }}" min="0.5" step="0.5"/>
                        @error('quantity')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div style="display:flex;align-items:end;">
                        <button type="submit" class="btn btn-primary" style="width:100%;">+ Tambah ke Keranjang</button>
                    </div>
                </div>
            </form>
        </div>

        {{-- Daftar item keranjang --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">📋 Item Keranjang</h3>
                @if($cartItems->count() > 0)
                {{-- destroy() –– Kosongkan keranjang --}}
                <form method="POST" action="{{ route('cart.destroy') }}"
                      onsubmit="return confirm('Kosongkan seluruh keranjang?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">🗑 Kosongkan</button>
                </form>
                @endif
            </div>

            @if($cartItems->count() > 0)
            <table class="table">
                <thead>
                    <tr><th>Layanan</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                @foreach($cartItems as $item)
                <tr>
                    <td>
                        <strong>{{ $item->name }}</strong><br/>
                        <small style="color:#617177;">{{ $item->attributes->kategori ?? '' }}</small>
                    </td>
                    <td>Rp {{ number_format($item->price,0,',','.') }}/{{ $item->attributes->satuan ?? '' }}</td>
                    <td>
                        {{-- update() – Ubah quantity --}}
                        <form method="POST" action="{{ route('cart.update', $item->id) }}"
                              style="display:flex;gap:6px;align-items:center;">
                            @csrf @method('PATCH')
                            <input type="number" name="quantity"
                                   value="{{ $item->quantity }}" min="0.5" step="0.5"
                                   class="form-control" style="width:80px;padding:6px 10px;"/>
                            <button type="submit" class="btn btn-warning btn-sm">✓</button>
                        </form>
                    </td>
                    <td style="font-weight:800;">
                        Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                    </td>
                    <td>
                        {{-- remove() – Hapus satu item --}}
                        <form method="POST" action="{{ route('cart.remove', $item->id) }}"
                              onsubmit="return confirm('Hapus item ini dari keranjang?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">✕</button>
                        </form>
                    </td>
                </tr>
                @endforeach
                </tbody>
            </table>
            @else
            <div style="text-align:center;padding:40px;color:#617177;">
                <div style="font-size:3rem;margin-bottom:12px;">🛒</div>
                <p style="font-weight:700;">Keranjang masih kosong.</p>
                <p style="font-size:.85rem;">Pilih layanan di atas untuk mulai memesan.</p>
            </div>
            @endif
        </div>
    </div>

    {{-- Kanan: Total (SOAL 05: total()) --}}
    <div class="card" style="position:sticky;top:80px;">
        <h3 style="font-size:1.1rem;font-weight:800;margin-bottom:16px;">💰 Ringkasan Pesanan</h3>

        <div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid #e6ddd2;font-size:.88rem;">
            <span style="color:#617177;">Total Item</span>
            <strong>{{ $cartItems->count() }} jenis</strong>
        </div>
        <div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid #e6ddd2;font-size:.88rem;">
            <span style="color:#617177;">Total Quantity</span>
            <strong>{{ $cartItems->sum('quantity') }}</strong>
        </div>
        <div style="display:flex;justify-content:space-between;padding:14px 0;font-size:1.1rem;">
            <span style="font-weight:800;">TOTAL</span>
            <strong style="color:#0f766e;font-size:1.3rem;">
                Rp {{ number_format($cartTotal, 0, ',', '.') }}
            </strong>
        </div>

        @if($cartItems->count() > 0)
        <button class="btn btn-primary" style="width:100%;margin-top:8px;padding:13px;">
            ✅ Konfirmasi Pesanan
        </button>
        @endif

        <div style="margin-top:16px;background:#f0fdf4;border-radius:12px;padding:14px;font-size:.82rem;color:#14532d;">
            <strong>ℹ️ Info:</strong><br/>
            Total dihitung otomatis dengan fungsi <code>total()</code> dari library cart.
            Gunakan <code>remove()</code> untuk hapus satu item, <code>destroy()</code> untuk kosongkan semua.
        </div>
    </div>
</div>

@push('styles')
<style>
@media (max-width: 768px) {
    .cart-layout { grid-template-columns: 1fr !important; }
}
</style>
@endpush
@endsection
