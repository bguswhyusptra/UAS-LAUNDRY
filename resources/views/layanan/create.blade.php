{{-- resources/views/layanan/create.blade.php --}}
@extends('layouts.app')
@section('title', 'Tambah Layanan')

@section('content')
<div class="card" style="max-width:640px;">
    <div class="card-header">
        <h2 class="card-title">➕ Tambah Layanan Baru</h2>
        <a href="{{ route('layanan.index') }}" class="btn btn-ghost btn-sm">← Kembali</a>
    </div>

    <form method="POST" action="{{ route('layanan.store') }}">
        @csrf

        <div class="grid-2">
            <div class="form-group" style="grid-column:1/-1">
                <label class="form-label">Nama Layanan <span style="color:red">*</span></label>
                <input type="text" name="nama_layanan" class="form-control {{ $errors->has('nama_layanan') ? 'is-invalid' : '' }}"
                    value="{{ old('nama_layanan') }}" placeholder="cth: Cuci Kiloan Biasa"/>
                @error('nama_layanan')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Kategori <span style="color:red">*</span></label>
                <select name="kategori" class="form-control {{ $errors->has('kategori') ? 'is-invalid' : '' }}">
                    <option value="">-- Pilih --</option>
                    <option value="cuci"         {{ old('kategori')=='cuci'         ? 'selected' : '' }}>Cuci</option>
                    <option value="cuci_setrika" {{ old('kategori')=='cuci_setrika' ? 'selected' : '' }}>Cuci + Setrika</option>
                    <option value="setrika"      {{ old('kategori')=='setrika'      ? 'selected' : '' }}>Setrika</option>
                    <option value="dry_clean"    {{ old('kategori')=='dry_clean'    ? 'selected' : '' }}>Dry Clean</option>
                </select>
                @error('kategori')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Satuan <span style="color:red">*</span></label>
                <select name="satuan" class="form-control">
                    <option value="kg"  {{ old('satuan','kg')=='kg'  ? 'selected' : '' }}>Kilogram (kg)</option>
                    <option value="pcs" {{ old('satuan')=='pcs' ? 'selected' : '' }}>Satuan (pcs)</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Harga per Kg (Rp)</label>
                <input type="number" name="harga_per_kg" class="form-control" value="{{ old('harga_per_kg') }}" min="0" placeholder="cth: 7000"/>
                <small style="color:#617177;">Isi jika satuan = kg</small>
            </div>

            <div class="form-group">
                <label class="form-label">Harga Satuan (Rp)</label>
                <input type="number" name="harga_satuan" class="form-control" value="{{ old('harga_satuan') }}" min="0" placeholder="cth: 25000"/>
                <small style="color:#617177;">Isi jika satuan = pcs</small>
            </div>

            <div class="form-group">
                <label class="form-label">Estimasi Selesai (Hari) <span style="color:red">*</span></label>
                <input type="number" name="estimasi_hari" class="form-control {{ $errors->has('estimasi_hari') ? 'is-invalid' : '' }}"
                    value="{{ old('estimasi_hari', 2) }}" min="0"/>
                <small style="color:#617177;">0 = selesai hari ini / 6 jam</small>
                @error('estimasi_hari')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="form-group" style="grid-column:1/-1">
                <label class="form-label">Keterangan</label>
                <textarea name="keterangan" class="form-control" rows="3" placeholder="Deskripsi singkat layanan...">{{ old('keterangan') }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Status Tersedia</label>
                <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                    <input type="checkbox" name="tersedia" value="1" {{ old('tersedia', true) ? 'checked' : '' }} style="width:18px;height:18px;">
                    Layanan ini tersedia
                </label>
            </div>
        </div>

        <div style="display:flex;gap:10px;margin-top:8px;">
            <button type="submit" class="btn btn-primary">Simpan Layanan</button>
            <a href="{{ route('layanan.index') }}" class="btn btn-ghost">Batal</a>
        </div>
    </form>
</div>
@endsection
