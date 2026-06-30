{{-- resources/views/layanan/edit.blade.php --}}
@extends('layouts.app')
@section('title', 'Edit Layanan')

@section('content')
<div class="card" style="max-width:640px;">
    <div class="card-header">
        <h2 class="card-title">✏️ Edit Layanan</h2>
        <a href="{{ route('layanan.index') }}" class="btn btn-ghost btn-sm">← Kembali</a>
    </div>

    <form method="POST" action="{{ route('layanan.update', $layanan) }}">
        @csrf @method('PUT')

        <div class="grid-2">
            <div class="form-group" style="grid-column:1/-1">
                <label class="form-label">Nama Layanan <span style="color:red">*</span></label>
                <input type="text" name="nama_layanan" class="form-control {{ $errors->has('nama_layanan') ? 'is-invalid' : '' }}"
                    value="{{ old('nama_layanan', $layanan->nama_layanan) }}"/>
                @error('nama_layanan')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Kategori</label>
                <select name="kategori" class="form-control">
                    <option value="cuci"         {{ old('kategori', $layanan->kategori)=='cuci'         ? 'selected' : '' }}>Cuci</option>
                    <option value="cuci_setrika" {{ old('kategori', $layanan->kategori)=='cuci_setrika' ? 'selected' : '' }}>Cuci + Setrika</option>
                    <option value="setrika"      {{ old('kategori', $layanan->kategori)=='setrika'      ? 'selected' : '' }}>Setrika</option>
                    <option value="dry_clean"    {{ old('kategori', $layanan->kategori)=='dry_clean'    ? 'selected' : '' }}>Dry Clean</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Satuan</label>
                <select name="satuan" class="form-control">
                    <option value="kg"  {{ old('satuan', $layanan->satuan)=='kg'  ? 'selected' : '' }}>Kilogram (kg)</option>
                    <option value="pcs" {{ old('satuan', $layanan->satuan)=='pcs' ? 'selected' : '' }}>Satuan (pcs)</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Harga per Kg (Rp)</label>
                <input type="number" name="harga_per_kg" class="form-control" value="{{ old('harga_per_kg', $layanan->harga_per_kg) }}" min="0"/>
            </div>

            <div class="form-group">
                <label class="form-label">Harga Satuan (Rp)</label>
                <input type="number" name="harga_satuan" class="form-control" value="{{ old('harga_satuan', $layanan->harga_satuan) }}" min="0"/>
            </div>

            <div class="form-group">
                <label class="form-label">Estimasi Selesai (Hari)</label>
                <input type="number" name="estimasi_hari" class="form-control" value="{{ old('estimasi_hari', $layanan->estimasi_hari) }}" min="0"/>
            </div>

            <div class="form-group" style="grid-column:1/-1">
                <label class="form-label">Keterangan</label>
                <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan', $layanan->keterangan) }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Status Tersedia</label>
                <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                    <input type="checkbox" name="tersedia" value="1" {{ old('tersedia', $layanan->tersedia) ? 'checked' : '' }} style="width:18px;height:18px;">
                    Layanan ini tersedia
                </label>
            </div>
        </div>

        <div style="display:flex;gap:10px;margin-top:8px;">
            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="{{ route('layanan.index') }}" class="btn btn-ghost">Batal</a>
        </div>
    </form>
</div>
@endsection
