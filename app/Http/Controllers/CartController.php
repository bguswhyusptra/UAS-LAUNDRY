<?php
// app/Http/Controllers/CartController.php
// SOAL 05: Keranjang belanja menggunakan darryldecode/cart
// Fitur: insert(), update(), total(), remove(), destroy()

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;
use Cart; // Facade dari darryldecode/cart

class CartController extends Controller
{
    /** Tampilkan keranjang belanja */
    public function index()
    {
        $cartItems  = Cart::getContent();
        $cartTotal  = Cart::getTotal();     // SOAL 05: total()
        $layananAll = Layanan::tersedia()->get();

        return view('cart.index', compact('cartItems', 'cartTotal', 'layananAll'));
    }

    /**
     * SOAL 05: insert() – Menambah item ke keranjang
     */
    public function insert(Request $request)
    {
        $request->validate([
            'layanan_id' => 'required|exists:layanans,id',
            'quantity'   => 'required|numeric|min:0.5|max:999',
        ], [
            'layanan_id.required' => 'Pilih layanan terlebih dahulu.',
            'layanan_id.exists'   => 'Layanan tidak ditemukan.',
            'quantity.required'   => 'Jumlah wajib diisi.',
            'quantity.min'        => 'Jumlah minimal 0.5.',
        ]);

        $layanan  = Layanan::findOrFail($request->layanan_id);
        $harga    = $layanan->harga_per_kg ?? $layanan->harga_satuan ?? 0;
        $quantity = (float) $request->quantity;

        // Cek apakah sudah ada di cart, jika ada tambah qty-nya
        $existing = Cart::get($layanan->id);
        if ($existing) {
            Cart::update($layanan->id, [
                'quantity' => ['relative' => true, 'value' => $quantity],
            ]);
        } else {
            Cart::add([
                'id'         => $layanan->id,
                'name'       => $layanan->nama_layanan,
                'price'      => $harga,
                'quantity'   => $quantity,
                'attributes' => [
                    'satuan'        => $layanan->satuan,
                    'kategori'      => $layanan->label_kategori,
                    'estimasi_hari' => $layanan->estimasi_hari,
                ],
            ]);
        }

        return redirect()->route('cart.index')
                         ->with('success', "\"{$layanan->nama_layanan}\" ditambahkan ke keranjang.");
    }

    /**
     * SOAL 05: update() – Mengubah quantity barang di keranjang
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|numeric|min:0.5|max:999',
        ], [
            'quantity.required' => 'Jumlah wajib diisi.',
            'quantity.min'      => 'Jumlah minimal 0.5.',
        ]);

        Cart::update($id, [
            'quantity' => ['relative' => false, 'value' => (float) $request->quantity],
        ]);

        return redirect()->route('cart.index')
                         ->with('success', 'Jumlah layanan diperbarui.');
    }

    /**
     * SOAL 05: remove() – Hapus satu item dari keranjang
     */
    public function remove($id)
    {
        $item = Cart::get($id);
        Cart::remove($id);

        return redirect()->route('cart.index')
                         ->with('success', ($item ? "\"{$item->name}\"" : 'Item') . ' dihapus dari keranjang.');
    }

    /**
     * SOAL 05: destroy() – Kosongkan seluruh keranjang
     */
    public function destroy()
    {
        Cart::clear(); // darryldecode/cart: clear() = destroy semua

        return redirect()->route('cart.index')
                         ->with('success', 'Keranjang berhasil dikosongkan.');
    }

    /**
     * SOAL 05: total() – Menghitung total (tampil ringkasan)
     * Bisa dipanggil via AJAX atau return JSON
     */
    public function total()
    {
        return response()->json([
            'total'   => Cart::getTotal(),
            'count'   => Cart::getTotalQuantity(),
            'items'   => Cart::getContent()->count(),
        ]);
    }
}
