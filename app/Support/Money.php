<?php

namespace App\Support;

class Money
{
    /**
     * Format angka menjadi tampilan Rupiah, selalu diawali "Rp.".
     * Contoh: 15000 => "Rp. 15.000"
     */
    public static function rupiah($amount): string
    {
        return 'Rp. ' . number_format((float) $amount, 0, ',', '.');
    }
}
