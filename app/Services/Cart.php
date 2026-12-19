<?php

namespace App\Services;

use App\Models\Item;
use Illuminate\Support\Collection;

/**
 * Keranjang (draft faktur) yang disimpan di session: [item_id => quantity].
 */
class Cart
{
    private const KEY = 'cart';

    /**
     * @return array<int, int>
     */
    public function items(): array
    {
        return session(self::KEY, []);
    }

    public function has(int $itemId): bool
    {
        return isset($this->items()[$itemId]);
    }

    public function quantityOf(int $itemId): int
    {
        return (int) ($this->items()[$itemId] ?? 0);
    }

    public function count(): int
    {
        return (int) array_sum($this->items());
    }

    public function set(int $itemId, int $quantity): void
    {
        $items = $this->items();

        if ($quantity <= 0) {
            unset($items[$itemId]);
        } else {
            $items[$itemId] = $quantity;
        }

        session([self::KEY => $items]);
    }

    public function remove(int $itemId): void
    {
        $this->set($itemId, 0);
    }

    public function clear(): void
    {
        session()->forget(self::KEY);
    }

    /**
     * Baris faktur: item, quantity, dan subtotal (harga x jumlah).
     * Barang yang sudah dihapus admin otomatis dibuang dari keranjang.
     *
     * @return \Illuminate\Support\Collection<int, array{item: \App\Models\Item, quantity: int, subtotal: int}>
     */
    public function lines(): Collection
    {
        $items = $this->items();

        if (empty($items)) {
            return collect();
        }

        $models = Item::with('category')->whereIn('id', array_keys($items))->get()->keyBy('id');
        $lines = collect();

        foreach ($items as $itemId => $quantity) {
            $item = $models->get($itemId);

            if (! $item) {
                $this->remove((int) $itemId);
                continue;
            }

            $lines->push([
                'item' => $item,
                'quantity' => (int) $quantity,
                'subtotal' => $item->price * (int) $quantity,
            ]);
        }

        return $lines;
    }

    /**
     * Total = jumlah dari (harga x kuantitas) setiap barang.
     */
    public function total(): int
    {
        return (int) $this->lines()->reduce(
            fn ($carry, $line) => $carry + ($line['item']->price * $line['quantity']),
            0
        );
    }
}
