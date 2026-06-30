{{-- resources/views/layanan/trash.blade.php --}}
{{-- SOAL 01: Halaman trash untuk soft delete --}}
@extends('layouts.app')
@section('title', 'Trash – Layanan')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title">🗑️ Tempat Sampah – Layanan</h2>
        <a href="{{ route('layanan.index') }}" class="btn btn-ghost btn-sm">← Kembali</a>
    </div>

    <p style="color:#617177;font-size:.88rem;margin-bottom:16px;">
        Data di sini sudah dihapus (soft delete). Anda bisa memulihkan atau menghapus permanen.
    </p>

    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Nama Layanan</th>
                <th>Kategori</th>
                <th>Dihapus Pada</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse($layanans as $i => $l)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $l->nama_layanan }}</td>
            <td><span class="badge badge-blue">{{ $l->label_kategori }}</span></td>
            <td>{{ $l->deleted_at->format('d M Y H:i') }}</td>
            <td>
                <div style="display:flex;gap:6px;">
                    {{-- Restore --}}
                    <form method="POST" action="{{ route('layanan.restore', $l->id) }}">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn btn-warning btn-sm">♻️ Pulihkan</button>
                    </form>
                    {{-- Force Delete --}}
                    <form method="POST" action="{{ route('layanan.force-delete', $l->id) }}"
                          onsubmit="return confirm('Hapus PERMANEN? Tidak bisa dikembalikan!')">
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

    <div class="pagination">{{ $layanans->links() }}</div>
</div>
@endsection
