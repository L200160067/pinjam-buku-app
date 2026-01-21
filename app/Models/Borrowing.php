<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Borrowing extends Model
{
    protected $fillable = [
        'user_id',
        'book_id',
        'borrow_date',
        'due_date',
        'return_date',
        'status',
        'fine_amount',
        'notes',
        'processed_by',
    ];

    protected $casts = [
        'borrow_date' => 'date',
        'due_date' => 'date',
        'return_date' => 'date',
        'fine_amount' => 'integer',
    ];

    /**
     * Get the user that borrowed the book
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the book that was borrowed
     */
    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    /**
     * Get the staff that processed the borrowing
     */
    public function processedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    /**
     * Scope: Get active borrowings (not yet returned)
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'borrowed');
    }

    /**
     * Scope: Get overdue borrowings
     */
    public function scopeOverdue($query)
    {
        return $query->where('status', 'borrowed')
            ->where('due_date', '<', now()->toDateString());
    }

    /**
     * Check if borrowing is overdue
     */
    public function isOverdue(): bool
    {
        return $this->status === 'borrowed' && $this->due_date < now()->toDateString();
    }

    /**
     * Calculate fine based on days overdue
     */
    public function calculateFine($finePerDay = 5000): int
    {
        if ($this->status !== 'borrowed') {
            return 0;
        }

        // Calculate days overdue (positive = late, negative = not yet due)
        $daysOverdue = now()->startOfDay()->diffInDays(
            \Carbon\Carbon::parse($this->due_date)->startOfDay(),
            absolute: false
        );

        // Return fine only if overdue (positive days)
        return max(0, $daysOverdue * $finePerDay);
    }

    /**
     * Mark borrowing as returned or other status
     */
    public function returnBook(array $data)
    {
        $this->update([
            'return_date' => $data['return_date'] ?? now(),
            'status' => $data['status'],
            'fine_amount' => $data['fine_amount'] ?? 0,
            'notes' => $data['notes'] ?? $this->notes,
            'processed_by' => $data['processed_by'] ?? auth()->id(),
        ]);

        // If returned, increment book stock
        if ($data['status'] === 'returned') {
            $this->book->increment('available_stock');
        }
    }
}
