<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Book;
use App\Models\Member;
use App\Http\Requests\StoreBorrowingRequest;
use App\Http\Requests\UpdateBorrowingRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BorrowingController extends Controller
{
    /**
     * Display a listing of borrowings
     */
    public function index(Request $request)
    {
        $query = Borrowing::with(['user', 'book', 'processedBy']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by user (only own borrowings for non-admin)
        if (Auth::user()->hasRole('user')) {
            $query->where('user_id', Auth::id());
        }

        // Filter by date range
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('borrow_date', [
                $request->start_date,
                $request->end_date,
            ]);
        }

        // Search by book title or user name
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('book', function ($subQ) use ($search) {
                    $subQ->where('title', 'like', "%{$search}%");
                })->orWhereHas('user', function ($subQ) use ($search) {
                    $subQ->where('name', 'like', "%{$search}%");
                });
            });
        }

        $borrowings = $query->latest('created_at')->paginate(15);

        return view('borrowings.index', compact('borrowings'));
    }

    /**
     * Show the form for creating a new borrowing
     */
    public function create()
    {
        // Only admin can create borrowing
        $this->authorize('create', Borrowing::class);

        $books = Book::where('available_stock', '>', 0)->get();
        $members = Member::where('is_active', true)
            ->whereNull('banned_until')
            ->orWhere('banned_until', '<=', now())
            ->with('user')
            ->get();

        return view('borrowings.create', compact('books', 'members'));
    }

    /**
     * Store a newly created borrowing in storage
     */
    public function store(StoreBorrowingRequest $request)
    {
        // Only admin can store borrowing
        $this->authorize('create', Borrowing::class);

        try {
            // Create borrowing
            $validated = $request->validated();
            $validated['processed_by'] = Auth::id();
            
            // If book stock is handled by observer or manual decrement here?
            // Since we didn't add logic to decrement available_stock in Model yet, let's keep it here or adding it to Model would be better.
            // Wait, implementation plan said "Move 'mark as returned' logic to Borrowing model".
            // It didn't explicitly say move "create" logic. But let's check StoreBorrowingRequest. 
            // We validated stock there. We should decrement it.
            // Let's optimize: The best place is actually in the model via events (Observer) or just do it here for now to match the plan which focused on "Return" logic.
            // But to be consistent with Book logic, let's look at BookController. 
            // Actually, for consistency, let's decrement stock here or add a method to Member/Book.
            
            $borrowing = Borrowing::create($validated);
            
            // Decrement book available stock
            $borrowing->book->decrement('available_stock');

            return redirect()->route('borrowings.show', $borrowing)
                ->with('success', 'Peminjaman berhasil dibuat.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified borrowing
     */
    public function show(Borrowing $borrowing)
    {
        // User hanya bisa lihat borrowing mereka sendiri
        if (Auth::user()->hasRole('user') && $borrowing->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $borrowing->load(['user', 'book', 'processedBy']);

        return view('borrowings.show', compact('borrowing'));
    }

    /**
     * Show the form for editing the specified borrowing
     */
    public function edit(Borrowing $borrowing)
    {
        // Only admin can edit borrowing
        $this->authorize('update', $borrowing);

        if ($borrowing->status !== 'borrowed') {
            return back()->with('error', 'Hanya peminjaman yang aktif yang bisa diedit.');
        }

        return view('borrowings.edit', compact('borrowing'));
    }

    /**
     * Update the specified borrowing (return book, mark as lost, etc)
     */
    public function update(UpdateBorrowingRequest $request, Borrowing $borrowing)
    {
        // Only admin can update borrowing
        $this->authorize('update', $borrowing);

        try {
            if ($borrowing->status !== 'borrowed') {
                return back()->with('error', 'Hanya peminjaman yang aktif yang bisa diproses.');
            }

            // Auto-calculate fine if returning late
            $fine = $borrowing->calculateFine();

            $data = $request->validated();
            $data['fine_amount'] = $fine > 0 ? $fine : ($request->fine_amount ?? 0);
            
            // Use model method
            $borrowing->returnBook($data);

            $statusLabel = [
                'returned' => 'dikembalikan',
                'lost' => 'ditandai hilang',
                'damaged' => 'ditandai rusak',
            ][$request->status] ?? $request->status;

            return redirect()->route('borrowings.show', $borrowing)
                ->with('success', "Peminjaman berhasil {$statusLabel}.");
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified borrowing from storage
     */
    public function destroy(Borrowing $borrowing)
    {
        // Only admin can delete borrowing
        $this->authorize('delete', $borrowing);

        try {
            $borrowing->delete();

            return redirect()->route('borrowings.index')
                ->with('success', 'Peminjaman berhasil dihapus.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Mark as returned (quick action)
     */
    public function markReturned(Borrowing $borrowing)
    {
        $this->authorize('update', $borrowing);

        if ($borrowing->status !== 'borrowed') {
            return back()->with('error', 'Hanya peminjaman aktif yang bisa dikembalikan.');
        }

        try {
            $fine = $borrowing->calculateFine();

            $borrowing->returnBook([
                'return_date' => now()->toDateString(),
                'status' => 'returned',
                'fine_amount' => $fine > 0 ? $fine : 0,
            ]);

            $message = $fine > 0
                ? "Buku dikembalikan. Denda: Rp " . number_format($fine)
                : "Buku dikembalikan dengan tepat waktu.";

            return back()->with('success', $message);
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Get overdue borrowings
     */
    public function overdue(Request $request)
    {
        $borrowings = Borrowing::overdue()
            ->with(['user', 'book'])
            ->latest('due_date')
            ->paginate(15);

        return view('borrowings.overdue', compact('borrowings'));
    }
}
