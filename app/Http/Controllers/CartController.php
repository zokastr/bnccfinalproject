<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Services\Cart;
use Illuminate\Http\Request;

/**
 * Keranjang = draft faktur. Tombol "Tambah ke Faktur" ada di katalog.
 */
class CartController extends Controller
{
    public function add(Item $item, Cart $cart)
    {
        // Validasi stok habis
        if ($item->isOutOfStock()) {
            return back()->with('error', $item->name . ': ' . Item::OUT_OF_STOCK_MESSAGE);
        }

        $current = $cart->quantityOf($item->id);

        if ($current + 1 > $item->stock) {
            return back()->with(
                'error',
                'Jumlah ' . $item->name . ' di faktur sudah mencapai stok yang tersedia (' . $item->stock . ').'
            );
        }

        $cart->set($item->id, $current + 1);

        return back()->with('success', $item->name . ' ditambahkan ke faktur.');
    }

    /**
     * Ubah kuantitas semua barang di faktur sekaligus.
     */
    public function update(Request $request, Cart $cart)
    {
        $request->validate([
            'quantities' => ['required', 'array'],
            'quantities.*' => ['required', 'integer', 'min:0', 'max:100000'],
        ], [
            'quantities.*.integer' => 'Kuantitas harus berupa angka.',
            'quantities.*.min' => 'Kuantitas tidak boleh negatif.',
        ]);

        $warnings = [];

        foreach ($request->input('quantities') as $itemId => $quantity) {
            $itemId = (int) $itemId;

            if (! $cart->has($itemId)) {
                continue;
            }

            $item = Item::find($itemId);

            if (! $item) {
                $cart->remove($itemId);
                continue;
            }

            $quantity = (int) $quantity;

            if ($quantity > 0 && $item->isOutOfStock()) {
                $cart->remove($itemId);
                $warnings[] = $item->name . ': ' . Item::OUT_OF_STOCK_MESSAGE;
                continue;
            }

            if ($quantity > $item->stock) {
                $quantity = $item->stock;
                $warnings[] = 'Kuantitas ' . $item->name . ' disesuaikan dengan stok tersedia (' . $item->stock . ').';
            }

            $cart->set($itemId, $quantity);
        }

        $redirect = redirect()->route('invoices.create')->with('success', 'Faktur diperbarui.');

        return $warnings ? $redirect->with('error', implode(' ', $warnings)) : $redirect;
    }

    public function remove(int $itemId, Cart $cart)
    {
        $cart->remove($itemId);

        return redirect()->route('invoices.create')->with('success', 'Barang dihapus dari faktur.');
    }
}
