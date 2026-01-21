<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Member extends Model
{
    protected $fillable = [
        'user_id',
        'nis',
        'class',
        'phone',
        'address',
        'is_active',
        'banned_until',
        'ban_reason',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'banned_until' => 'datetime',
    ];

    /**
     * Get the user associated with this member
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get borrowings for this member
     */
    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class, 'user_id', 'user_id');
    }

    /**
     * Check if member is currently banned (temporary or permanent)
     */
    public function isBanned(): bool
    {
        // Permanen inactive
        if (!$this->is_active) {
            return true;
        }

        // Temporary ban masih aktif
        if ($this->banned_until && now()->isBefore($this->banned_until)) {
            return true;
        }

        return false;
    }

    /**
     * Check if member can borrow books
     */
    public function canBorrow(): bool
    {
        return $this->is_active && !$this->isBanned();
    }

    /**
     * Get active/overdue borrowings
     */
    public function getActiveBorrowings()
    {
        return $this->borrowings()
                    ->where('status', 'borrowed')
                    ->get();
    }

    /**
     * Get overdue borrowings
     */
    public function getOverdueBorrowings()
    {
        return $this->borrowings()
                    ->overdue()
                    ->get();
    }

    /**
     * Get total fine amount for overdue items
     */
    public function getTotalFine(): int
    {
        return $this->borrowings()
                    ->where('status', 'borrowed')
                    ->get()
                    ->sum(fn($b) => $b->calculateFine());
    }

    /**
     * Ban member temporarily
     */
    public function banTemporarily($days = 7, $reason = null): void
    {
        $this->update([
            'banned_until' => now()->addDays($days),
            'ban_reason' => $reason,
        ]);
    }

    /**
     * Ban member permanently
     */
    public function banPermanently($reason = null): void
    {
        $this->update([
            'is_active' => false,
            'ban_reason' => $reason,
        ]);
    }

    /**
     * Unban member
     */
    public function unban(): void
    {
        $this->update([
            'is_active' => true,
            'banned_until' => null,
            'ban_reason' => null,
        ]);
    }
}
