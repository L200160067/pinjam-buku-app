<?php

namespace App\Observers;

use App\Models\Borrowing;
use App\Models\Member;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class BorrowingObserver
{
    /**
     * Handle the Borrowing "creating" event - Validate before create
     */
    public function creating(Borrowing $borrowing): void
    {
        // Check if member exists and is active
        $member = Member::where('user_id', $borrowing->user_id)->firstOrFail();

        if (!$member->canBorrow()) {
            throw new \Exception('Member tidak dapat meminjam. Sedang di-ban atau tidak aktif.');
        }

        // Check book availability
        if ($borrowing->book->available_stock <= 0) {
            throw new \Exception('Buku tidak tersedia untuk dipinjam.');
        }
    }

    /**
     * Handle the Borrowing "created" event.
     */
    public function created(Borrowing $borrowing): void
    {
        // Kurangi available_stock saat buku dipinjam
        $borrowing->book->decrement('available_stock');
    }

    /**
     * Handle the Borrowing "updating" event - Validate before update
     */
    public function updating(Borrowing $borrowing): void
    {
        // Prevent invalid status transitions
        if ($borrowing->isDirty('status')) {
            $oldStatus = $borrowing->getOriginal('status');
            $newStatus = $borrowing->status;

            // Valid transitions from 'borrowed'
            if ($oldStatus === 'borrowed' && !in_array($newStatus, ['returned', 'lost', 'damaged'])) {
                throw new \Exception("Tidak bisa mengubah status dari '{$oldStatus}' ke '{$newStatus}'");
            }

            // Once returned/lost/damaged, tidak bisa diubah
            if (in_array($oldStatus, ['returned', 'lost', 'damaged'])) {
                throw new \Exception("Status '{$oldStatus}' tidak bisa diubah lagi");
            }
        }
    }

    /**
     * Handle the Borrowing "updated" event.
     */
    public function updated(Borrowing $borrowing): void
    {
        // Jika status berubah menjadi 'returned', tambah available_stock
        if ($borrowing->isDirty('status') && $borrowing->status === 'returned') {
            $borrowing->book->increment('available_stock');

            // Auto-calculate fine if overdue
            $fine = $borrowing->calculateFine();
            if ($fine > 0) {
                $borrowing->update(['fine_amount' => $fine]);
            }
        }

        // Jika status 'lost', kurangi total stock permanen
        if ($borrowing->isDirty('status') && $borrowing->status === 'lost') {
            $borrowing->book->decrement('stock');
        }

        // Jika status 'damaged', kurangi stock atau mark untuk repair
        if ($borrowing->isDirty('status') && $borrowing->status === 'damaged') {
            $borrowing->book->decrement('stock');
        }
    }

    /**
     * Handle the Borrowing "deleted" event.
     */
    public function deleted(Borrowing $borrowing): void
    {
        // Jika data pengembalian dihapus dan status masih 'borrowed', kembalikan stock
        if ($borrowing->status === 'borrowed') {
            $borrowing->book->increment('available_stock');
        }
    }

    /**
     * Handle the Borrowing "force deleted" event.
     */
    public function forceDeleted(Borrowing $borrowing): void
    {
        // Force delete: kembalikan stock jika masih borrowed
        if ($borrowing->status === 'borrowed') {
            $borrowing->book->increment('available_stock');
        }
    }
}
