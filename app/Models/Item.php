<?php

namespace App\Models;

use App\Support\Money;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    public const OUT_OF_STOCK_MESSAGE = 'Barang sudah habis, silakan tunggu hingga barang di-restock ulang.';

    protected $fillable = ['category_id', 'name', 'price', 'stock', 'photo'];

    protected $casts = [
        'price' => 'integer',
        'stock' => 'integer',
    ];

    /**
     * Setiap barang milik satu kategori.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function isOutOfStock(): bool
    {
        return $this->stock <= 0;
    }

    /**
     * Harga untuk ditampilkan di HTML, selalu diawali "Rp.".
     */
    public function getFormattedPriceAttribute(): string
    {
        return Money::rupiah($this->price);
    }

    /**
     * URL foto barang (storage publik) atau placeholder bila belum ada foto.
     */
    public function getPhotoUrlAttribute(): string
    {
        return $this->photo
            ? asset('storage/' . $this->photo)
            : asset('images/no-image.svg');
    }
}
