<?php

namespace App\Http\Controllers;

use App\Http\Requests\InvoiceRequest;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Item;
use App\Services\Cart;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class InvoiceController extends Controller
{
    /**
     * Riwayat faktur. User melihat miliknya sendiri, admin melihat semuanya.
     */
    public function index()
    {
        $user = auth()->user();

        $invoices = Invoice::with('user')
            ->when(! $user->isAdmin(), fn ($q) => $q->where('user_id', $user->id))
            ->latest()
            ->paginate(10);

        return view('invoices.index', ['invoices' => $invoices]);
    }

    /**
     * Halaman faktur (draft): daftar barang, kuantitas, subtotal, total, alamat & kode pos.
     */
    public function create(Cart $cart)
    {
        $lines = $cart->lines();

        if ($lines->isEmpty()) {
            return redirect()
                ->route('catalog')
                ->with('error', 'Faktur masih kosong. Tambahkan barang dari katalog terlebih dahulu.');
        }

        return view('invoices.create', [
            'lines' => $lines,
            'total' => $cart->total(),
        ]);
    }

    /**
     * Simpan data faktur + kurangi stok barang.
     */
    public function store(InvoiceRequest $request, Cart $cart)
    {
        // Samakan kuantitas dari form dengan isi keranjang
        foreach ((array) $request->input('quantities', []) as $itemId => $quantity) {
            if ($cart->has((int) $itemId)) {
                $cart->set((int) $itemId, (int) $quantity);
            }
        }

        $lines = $cart->lines();

        if ($lines->isEmpty()) {
            return redirect()
                ->route('catalog')
                ->with('error', 'Faktur masih kosong. Tambahkan barang dari katalog terlebih dahulu.');
        }

        $itemIds = $lines->map(fn ($line) => $line['item']->id)->all();

        $invoice = DB::transaction(function () use ($request, $lines, $itemIds) {
            // Kunci baris barang agar stok tidak diperebutkan oleh dua transaksi sekaligus
            $items = Item::with('category')->whereIn('id', $itemIds)->lockForUpdate()->get()->keyBy('id');

            // Validasi stok (termasuk "barang sudah habis")
            $errors = [];
            foreach ($lines as $line) {
                $item = $items->get($line['item']->id);

                if (! $item) {
                    $errors[] = $line['item']->name . ' sudah tidak tersedia.';
                } elseif ($item->isOutOfStock()) {
                    $errors[] = $item->name . ': ' . Item::OUT_OF_STOCK_MESSAGE;
                } elseif ($line['quantity'] > $item->stock) {
                    $errors[] = 'Stok ' . $item->name . ' hanya tersisa ' . $item->stock . '. Kurangi kuantitasnya.';
                }
            }

            if ($errors) {
                throw ValidationException::withMessages(['stock' => $errors]);
            }

            $invoice = Invoice::create([
                'invoice_number' => 'TMP-' . Str::uuid(), // diganti nomor final di bawah
                'user_id' => $request->user()->id,
                'shipping_address' => $request->shipping_address,
                'postal_code' => $request->postal_code,
                'total_price' => 0,
            ]);

            $total = 0;

            foreach ($lines as $line) {
                $item = $items->get($line['item']->id);
                $subtotal = $item->price * $line['quantity'];
                $total += $subtotal;

                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'item_id' => $item->id,
                    'category_name' => $item->category->name,
                    'item_name' => $item->name,
                    'price' => $item->price,
                    'quantity' => $line['quantity'],
                    'subtotal' => $subtotal,
                ]);

                $item->decrement('stock', $line['quantity']);
            }

            // Nomor invoice otomatis, contoh: INV-20261219-00007
            $invoice->update([
                'invoice_number' => sprintf('INV-%s-%05d', now()->format('Ymd'), $invoice->id),
                'total_price' => $total,
            ]);

            return $invoice;
        });

        $cart->clear();

        return redirect()
            ->route('invoices.show', $invoice)
            ->with('success', 'Faktur berhasil disimpan. Silakan cetak faktur Anda.');
    }

    /**
     * Halaman khusus cetak faktur (struk).
     */
    public function show(Invoice $invoice)
    {
        $user = auth()->user();

        abort_unless($user->isAdmin() || $invoice->user_id === $user->id, 403);

        $invoice->load(['lines', 'user']);

        return view('invoices.show', ['invoice' => $invoice]);
    }
}
