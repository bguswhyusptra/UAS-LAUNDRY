{{-- resources/views/pelanggan/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Daftar Pelanggan')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title">👥 Daftar Pelanggan</h2>
        <div style="display:flex;gap:8px;">
            <a href="{{ route('pelanggan.trash') }}" class="btn btn-ghost btn-sm">🗑 Trash</a>
            <a href="{{ route('pelanggan.create') }}" class="btn btn-primary btn-sm">+ Tambah Pelanggan</a>
        </div>
    </div>

    <form method="GET" class="search-bar">
        <input type="text" name="cari" class="form-control" placeholder="Cari nama atau No. HP..." value="{{ request('cari') }}"/>
        <button type="submit" class="btn btn-primary btn-sm">Cari</button>
        @if(request('cari'))
            <a href="{{ route('pelanggan.index') }}" class="btn btn-ghost btn-sm">Reset</a>
        @endif
    </form>

    <table class="table">
        <thead>
            <tr><th>#</th><th>Nama</th><th>No. HP</th><th>Email</th><th>Alamat</th><th>Bergabung</th><th>Aksi</th></tr>
        </thead>
        <tbody>
        @forelse($pelanggans as $i => $p)
        <tr>
            <td>{{ $pelanggans->firstItem() + $i }}</td>
            <td>
                <div style="display:flex;align-items:center;gap:10px;">
                    <div style="width:36px;height:36px;border-radius:50%;background:#0f766e;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:.8rem;flex-shrink:0;">
                        {{ $p->inisial }}
                    </div>
                    <strong>{{ $p->nama }}</strong>
                </div>
            </td>
            <td>{{ $p->nomor_hp }}</td>
            <td>{{ $p->email ?? '-' }}</td>
            <td>{{ Str::limit($p->alamat ?? '-', 40) }}</td>
            <td>{{ $p->tanggal_bergabung?->format('d M Y') ?? '-' }}</td>
            <td>
                <div style="display:flex;gap:6px;">
                    <a href="{{ route('pelanggan.edit', $p) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form method="POST" action="{{ route('pelanggan.destroy', $p) }}" onsubmit="return confirm('Hapus pelanggan ini ke trash?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </div>
            </td>
        </tr>
        @empty
        <tr><td colspan="7" style="text-align:center;padding:30px;color:#617177;">Belum ada pelanggan.</td></tr>
        @endforelse
        </tbody>
    </table>
    <div class="pagination">{{ $pelanggans->links() }}</div>
</div>
@endsection
