<?php
// app/Http/Controllers/PelangganController.php
// SOAL 01: CRUD Pelanggan dengan soft delete

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $query = Pelanggan::query();

        if ($request->filled('cari')) {
            $query->cari($request->cari);
        }

        $pelanggans = $query->latest()->paginate(10)->withQueryString();

        return view('pelanggan.index', compact('pelanggans'));
    }

    public function trash()
    {
        $pelanggans = Pelanggan::onlyTrashed()->latest('deleted_at')->paginate(10);
        return view('pelanggan.trash', compact('pelanggans'));
    }

    public function create()
    {
        return view('pelanggan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'              => 'required|string|max:100',
            'nomor_hp'          => 'required|string|max:20|unique:pelanggans,nomor_hp',
            'email'             => 'nullable|email|max:100',
            'alamat'            => 'nullable|string|max:300',
            'jenis_kelamin'     => 'nullable|in:L,P',
            'tanggal_bergabung' => 'nullable|date',
        ], [
            'nama.required'     => 'Nama pelanggan wajib diisi.',
            'nomor_hp.required' => 'Nomor HP wajib diisi.',
            'nomor_hp.unique'   => 'Nomor HP sudah terdaftar.',
            'email.email'       => 'Format email tidak valid.',
        ]);

        Pelanggan::create($validated);

        return redirect()->route('pelanggan.index')
                         ->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    public function edit(Pelanggan $pelanggan)
    {
        return view('pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        $validated = $request->validate([
            'nama'              => 'required|string|max:100',
            'nomor_hp'          => 'required|string|max:20|unique:pelanggans,nomor_hp,' . $pelanggan->id,
            'email'             => 'nullable|email|max:100',
            'alamat'            => 'nullable|string|max:300',
            'jenis_kelamin'     => 'nullable|in:L,P',
            'tanggal_bergabung' => 'nullable|date',
        ]);

        $pelanggan->update($validated);

        return redirect()->route('pelanggan.index')
                         ->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    /** SOAL 01: Soft Delete */
    public function destroy(Pelanggan $pelanggan)
    {
        $pelanggan->delete();

        return redirect()->route('pelanggan.index')
                         ->with('success', "Pelanggan \"{$pelanggan->nama}\" dipindahkan ke tempat sampah.");
    }

    public function restore(int $id)
    {
        $pelanggan = Pelanggan::onlyTrashed()->findOrFail($id);
        $pelanggan->restore();

        return redirect()->route('pelanggan.trash')
                         ->with('success', "Pelanggan \"{$pelanggan->nama}\" berhasil dipulihkan.");
    }

    public function forceDelete(int $id)
    {
        $pelanggan = Pelanggan::onlyTrashed()->findOrFail($id);
        $pelanggan->forceDelete();

        return redirect()->route('pelanggan.trash')
                         ->with('success', 'Data pelanggan dihapus permanen.');
    }
}
