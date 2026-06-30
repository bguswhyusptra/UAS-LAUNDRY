<?php
// app/Http/Controllers/LayananController.php
// SOAL 01: CRUD Layanan dengan soft delete
// SOAL 04: Export PDF (method pdf())

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf; // SOAL 04

class LayananController extends Controller
{
    /** Index: daftar layanan aktif */
    public function index(Request $request)
    {
        $query = Layanan::query();

        if ($request->filled('cari')) {
            $query->where('nama_layanan', 'like', '%' . $request->cari . '%')
                  ->orWhere('kategori', 'like', '%' . $request->cari . '%');
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $layanans = $query->latest()->paginate(10)->withQueryString();

        return view('layanan.index', compact('layanans'));
    }

    /** Daftar layanan yang di-soft-delete */
    public function trash()
    {
        $layanans = Layanan::onlyTrashed()->latest('deleted_at')->paginate(10);
        return view('layanan.trash', compact('layanans'));
    }

    public function create()
    {
        return view('layanan.create');
    }

    /** SOAL 01: Store */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_layanan'  => 'required|string|max:100',
            'kategori'      => 'required|in:cuci,cuci_setrika,setrika,dry_clean',
            'satuan'        => 'required|in:kg,pcs',
            'harga_per_kg'  => 'nullable|numeric|min:0',
            'harga_satuan'  => 'nullable|numeric|min:0',
            'estimasi_hari' => 'required|integer|min:0',
            'keterangan'    => 'nullable|string|max:500',
            'tersedia'      => 'boolean',
        ], [
            'nama_layanan.required' => 'Nama layanan wajib diisi.',
            'kategori.required'     => 'Kategori wajib dipilih.',
            'satuan.required'       => 'Satuan wajib dipilih.',
            'estimasi_hari.required'=> 'Estimasi hari wajib diisi.',
        ]);

        $validated['tersedia'] = $request->boolean('tersedia', true);

        Layanan::create($validated);

        return redirect()->route('layanan.index')
                         ->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Layanan $layanan)
    {
        return view('layanan.edit', compact('layanan'));
    }

    /** SOAL 01: Update */
    public function update(Request $request, Layanan $layanan)
    {
        $validated = $request->validate([
            'nama_layanan'  => 'required|string|max:100',
            'kategori'      => 'required|in:cuci,cuci_setrika,setrika,dry_clean',
            'satuan'        => 'required|in:kg,pcs',
            'harga_per_kg'  => 'nullable|numeric|min:0',
            'harga_satuan'  => 'nullable|numeric|min:0',
            'estimasi_hari' => 'required|integer|min:0',
            'keterangan'    => 'nullable|string|max:500',
        ]);

        $validated['tersedia'] = $request->boolean('tersedia');

        $layanan->update($validated);

        return redirect()->route('layanan.index')
                         ->with('success', 'Layanan berhasil diperbarui.');
    }

    /** SOAL 01: Soft Delete (bukan hapus permanen) */
    public function destroy(Layanan $layanan)
    {
        $layanan->delete(); // SoftDeletes: mengisi kolom deleted_at

        return redirect()->route('layanan.index')
                         ->with('success', "Layanan \"{$layanan->nama_layanan}\" dipindahkan ke tempat sampah.");
    }

    /** Restore dari soft delete */
    public function restore(int $id)
    {
        $layanan = Layanan::onlyTrashed()->findOrFail($id);
        $layanan->restore();

        return redirect()->route('layanan.trash')
                         ->with('success', "Layanan \"{$layanan->nama_layanan}\" berhasil dipulihkan.");
    }

    /** Hapus permanen dari trash */
    public function forceDelete(int $id)
    {
        $layanan = Layanan::onlyTrashed()->findOrFail($id);
        $layanan->forceDelete();

        return redirect()->route('layanan.trash')
                         ->with('success', 'Layanan dihapus permanen.');
    }

    /**
     * SOAL 04: Export halaman layanan ke PDF menggunakan Dompdf
     */
    public function pdf()
    {
        $layanans = Layanan::where('tersedia', true)->latest()->get();

        $pdf = Pdf::loadView('pdf.layanan', compact('layanans'))
                  ->setPaper('a4', 'portrait');

        return $pdf->stream('daftar-layanan-kuchex.pdf');
        // Gunakan ->download() jika ingin langsung download
    }
}
