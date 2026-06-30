{{-- resources/views/layanan/index.blade.php --}}
{{-- SOAL 01: CRUD + soft delete | SOAL 04: tombol PDF --}}
@extends('layouts.app')
@section('title', 'Daftar Layanan')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title">🧴 Daftar Layanan Laundry</h2>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            {{-- SOAL 04: Export PDF --}}
            <a href="{{ route('layanan.pdf') }}" class="btn btn-warning btn-sm" target="_blank">📄 Export PDF</a>
            <a href="{{ route('layanan.trash') }}" class="btn btn-ghost btn-sm">🗑 Trash</a>
            <a href="{{ route('layanan.create') }}" class="btn btn-primary btn-sm">+ Tambah Layanan</a>
        </div>
    </div>

    {{-- Filter & Pencarian --}}
    <form method="GET" class="search-bar">
        <input type="text" name="cari" class="form-control" placeholder="Cari nama layanan..." value="{{ request('cari') }}"/>
        <select name="kategori" class="form-control" style="max-width:180px;">
            <option value="">Semua Kategori</option>
            <option value="cuci"         {{ request('kategori')=='cuci'         ? 'selected' : '' }}>Cuci</option>
            <option value="cuci_setrika" {{ request('kategori')=='cuci_setrika' ? 'selected' : '' }}>Cuci + Setrika</option>
            <option value="setrika"      {{ request('kategori')=='setrika'      ? 'selected' : '' }}>Setrika</option>
            <option value="dry_clean"    {{ request('kategori')=='dry_clean'    ? 'selected' : '' }}>Dry Clean</option>
        </select>
        <button type="submit" class="btn btn-primary btn-sm">Cari</button>
        @if(request()->hasAny(['cari','kategori']))
            <a href="{{ route('layanan.index') }}" class="btn btn-ghost btn-sm">Reset</a>
        @endif
    </form>

    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Nama Layanan</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Satuan</th>
                <th>Estimasi</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse($layanans as $i => $l)
        <tr>
            <td>{{ $layanans->firstItem() + $i }}</td>
            <td><strong>{{ $l->nama_layanan }}</strong>
                @if($l->keterangan)
                    <br/><small style="color:#617177;">{{ Str::limit($l->keterangan, 50) }}</small>
                @endif
            </td>
            <td><span class="badge badge-blue">{{ $l->label_kategori }}</span></td>
            <td>Rp {{ number_format($l->harga_efektif,0,',','.') }}</td>
            <td>{{ $l->satuan }}</td>
            <td>{{ $l->estimasi_hari == 0 ? '6 Jam' : $l->estimasi_hari . ' Hari' }}</td>
            <td>
                @if($l->tersedia)
                    <span class="badge badge-green">Tersedia</span>
                @else
                    <span class="badge badge-red">Tidak Tersedia</span>
                @endif
            </td>
            <td>
                <div style="display:flex;gap:6px;">
                    <a href="{{ route('layanan.edit', $l) }}" class="btn btn-warning btn-sm">Edit</a>
                    {{-- SOAL 01: Soft Delete --}}
                    <form method="POST" action="{{ route('layanan.destroy', $l) }}" onsubmit="return confirm('Hapus layanan ini ke trash?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </div>
            </td>
        </tr>
        @empty
        <tr><td colspan="8" style="text-align:center;padding:30px;color:#617177;">Belum ada layanan.</td></tr>
        @endforelse
        </tbody>
    </table>

    <div class="pagination">{{ $layanans->links() }}</div>
</div>
@endsection
