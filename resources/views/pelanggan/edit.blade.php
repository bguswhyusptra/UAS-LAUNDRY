{{-- resources/views/pelanggan/edit.blade.php --}}
@extends('layouts.app')
@section('title', 'Edit Pelanggan')

@section('content')
<div class="card" style="max-width:580px;">
    <div class="card-header">
        <h2 class="card-title">✏️ Edit Pelanggan</h2>
        <a href="{{ route('pelanggan.index') }}" class="btn btn-ghost btn-sm">← Kembali</a>
    </div>
    <form method="POST" action="{{ route('pelanggan.update', $pelanggan) }}">
        @csrf @method('PUT')
        <div class="grid-2">
            <div class="form-group" style="grid-column:1/-1">
                <label class="form-label">Nama Lengkap <span style="color:red">*</span></label>
                <input type="text" name="nama" class="form-control {{ $errors->has('nama') ? 'is-invalid' : '' }}"
                    value="{{ old('nama', $pelanggan->nama) }}"/>
                @error('nama')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Nomor HP <span style="color:red">*</span></label>
                <input type="text" name="nomor_hp" class="form-control {{ $errors->has('nomor_hp') ? 'is-invalid' : '' }}"
                    value="{{ old('nomor_hp', $pelanggan->nomor_hp) }}"/>
                @error('nomor_hp')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control"
                    value="{{ old('email', $pelanggan->email) }}"/>
            </div>
            <div class="form-group">
                <label class="form-label">Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-control">
                    <option value="">-- Pilih --</option>
                    <option value="L" {{ old('jenis_kelamin', $pelanggan->jenis_kelamin)=='L' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="P" {{ old('jenis_kelamin', $pelanggan->jenis_kelamin)=='P' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Tanggal Bergabung</label>
                <input type="date" name="tanggal_bergabung" class="form-control"
                    value="{{ old('tanggal_bergabung', $pelanggan->tanggal_bergabung?->format('Y-m-d')) }}"/>
            </div>
            <div class="form-group" style="grid-column:1/-1">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" rows="2">{{ old('alamat', $pelanggan->alamat) }}</textarea>
            </div>
        </div>
        <div style="display:flex;gap:10px;margin-top:8px;">
            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="{{ route('pelanggan.index') }}" class="btn btn-ghost">Batal</a>
        </div>
    </form>
</div>
@endsection
