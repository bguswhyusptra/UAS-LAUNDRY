{{-- resources/views/pelanggan/trash.blade.php --}}
@extends('layouts.app')
@section('title', 'Trash – Pelanggan')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title">🗑️ Tempat Sampah – Pelanggan</h2>
        <a href="{{ route('pelanggan.index') }}" class="btn btn-ghost btn-sm">← Kembali</a>
    </div>
    <table class="table">
        <thead>
            <tr><th>#</th><th>Nama</th><th>No. HP</th><th>Dihapus Pada</th><th>Aksi</th></tr>
        </thead>
        <tbody>
        @forelse($pelanggans as $i => $p)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $p->nama }}</td>
            <td>{{ $p->nomor_hp }}</td>
            <td>{{ $p->deleted_at->format('d M Y H:i') }}</td>
            <td>
                <div style="display:flex;gap:6px;">
                    <form method="POST" action="{{ route('pelanggan.restore', $p->id) }}">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn btn-warning btn-sm">♻️ Pulihkan</button>
                    </form>
                    <form method="POST" action="{{ route('pelanggan.force-delete', $p->id) }}"
                          onsubmit="return confirm('Hapus permanen?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">🗑 Hapus Permanen</button>
                    </form>
                </div>
            </td>
        </tr>
        @empty
        <tr><td colspan="5" style="text-align:center;padding:30px;color:#617177;">Trash kosong. 🎉</td></tr>
        @endforelse
        </tbody>
    </table>
    <div class="pagination">{{ $pelanggans->links() }}</div>
</div>
@endsection
