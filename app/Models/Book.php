<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;

class Book extends Model
{
    // 'available_stock' saya hapus dari fillable untuk mencegah manipulasi langsung dari form request.
    // Ini harus dihitung, bukan diinput manual sembarangan.
    protected $fillable = [
        'book_code',
        'title',
        'author',
        'publisher',
        'publication_year',
        'description',
        'category',
        'stock',
    ];

    protected $casts = [
        'publication_year' => 'integer',
        'stock' => 'integer',
        'available_stock' => 'integer',
    ];

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }

    /**
     * Update book attributes and adjust available stock safely.
     * * @throws InvalidArgumentException Jika pengurangan stok melanggar batas buku yang sedang dipinjam.
     */
    public function updateWithStockAdjustment(array $attributes): bool
    {
        // 1. Amankan available stock dari array input agar tidak tertimpa fill()
        // Kita ingin available_stock HANYA berubah lewat kalkulasi, bukan input user.
        unset($attributes['available_stock']);

        $oldStock = $this->stock;
        
        // 2. Isi atribut baru (kecuali available_stock)
        $this->fill($attributes);

        // 3. Jika stok tidak berubah, simpan dan selesai
        if (!isset($attributes['stock']) || $attributes['stock'] == $oldStock) {
            return $this->save();
        }

        // 4. Kalkulasi Logika Bisnis
        $newStock = (int) $attributes['stock'];
        $stockDifference = $newStock - $oldStock;
        
        $newAvailableStock = $this->available_stock + $stockDifference;

        // 5. PENGECEKAN FATAL: Mencegah stok negatif
        if ($newAvailableStock < 0) {
            // Hitung berapa yang sedang dipinjam
            $currentlyBorrowed = $oldStock - $this->available_stock;
            
            throw new InvalidArgumentException(
                "Stok tidak bisa dikurangi menjadi {$newStock}. " .
                "Saat ini ada {$currentlyBorrowed} buku yang sedang dipinjam. " .
                "Stok minimal harus {$currentlyBorrowed}."
            );
        }

        $this->available_stock = $newAvailableStock;

        return $this->save();
    }
}