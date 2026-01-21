<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'book_code',
        'title',
        'author',
        'publisher',
        'publication_year',
        'description',
        'category',
        'stock',
        'available_stock',
    ];

    protected $casts = [
        'publication_year' => 'integer',
        'stock' => 'integer',
        'available_stock' => 'integer',
    ];

    /**
     * Get borrowings for this book
     */
    /**
     * Get borrowings for this book
     */
    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }

    /**
     * Update book attributes and adjust available stock if total stock changes.
     */
    public function updateWithStockAdjustment(array $attributes): bool
    {
        $oldStock = $this->stock;
        
        // Fill attributes
        $this->fill($attributes);
        
        // Calculate stock difference if stock is changing
        if (isset($attributes['stock'])) {
            $newStock = $attributes['stock'];
            $stockDifference = $newStock - $oldStock;
            
            if ($stockDifference !== 0) {
                $this->available_stock += $stockDifference;
            }
        }
        
        return $this->save();
    }
}
