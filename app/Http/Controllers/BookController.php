<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookController extends Controller
{
    /**
     * Display a listing of books
     */
    public function index(Request $request)
    {
        $query = Book::query();

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Filter by availability
        if ($request->filled('availability')) {
            if ($request->availability === 'available') {
                $query->where('available_stock', '>', 0);
            } elseif ($request->availability === 'unavailable') {
                $query->where('available_stock', 0);
            }
        }

        // Search by title, author, or book code
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%")
                    ->orWhere('book_code', 'like', "%{$search}%");
            });
        }

        // Get unique categories for filter
        $categories = Book::distinct()->pluck('category')->filter();

        $books = $query->latest('created_at')->paginate(12);

        return view('books.index', compact('books', 'categories'));
    }

    /**
     * Show the form for creating a new book
     */
    public function create()
    {
        // Only admin can create book
        $this->authorize('create', Book::class);

        return view('books.create');
    }

    /**
     * Store a newly created book in storage
     */
    public function store(StoreBookRequest $request)
    {
        // Only admin can store book
        $this->authorize('create', Book::class);

        try {
            // Data is already validated by StoreBookRequest
            $validated = $request->validated();
            
            // Set available_stock same as stock initially
            $validated['available_stock'] = $validated['stock'];

            $book = Book::create($validated);

            return redirect()->route('books.show', $book)
                ->with('success', 'Buku berhasil ditambahkan.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified book
     */
    public function show(Book $book)
    {
        // Get borrowing history for this book
        $borrowings = $book->borrowings()
            ->with('user')
            ->latest('created_at')
            ->limit(10)
            ->get();

        // Get active borrowings count
        $activeBorrowings = $book->borrowings()
            ->where('status', 'borrowed')
            ->count();

        return view('books.show', compact('book', 'borrowings', 'activeBorrowings'));
    }

    /**
     * Show the form for editing the specified book
     */
    public function edit(Book $book)
    {
        // Only admin can edit book
        $this->authorize('update', $book);

        return view('books.edit', compact('book'));
    }

    /**
     * Update the specified book in storage
     */
    public function update(UpdateBookRequest $request, Book $book)
    {
        // Only admin can update book
        $this->authorize('update', $book);

        try {
            $validated = $request->validated();

            // Update book with stock adjustment logic in model
            $book->updateWithStockAdjustment($validated);

            return redirect()->route('books.show', $book)
                ->with('success', 'Buku berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified book from storage
     */
    public function destroy(Book $book)
    {
        // Only admin can delete book
        $this->authorize('delete', $book);

        try {
            // Check if book is borrowed
            if ($book->borrowings()->where('status', 'borrowed')->exists()) {
                return back()->with('error', 'Tidak dapat menghapus buku yang sedang dipinjam.');
            }

            $book->delete();

            return redirect()->route('books.index')
                ->with('success', 'Buku berhasil dihapus.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Get books available for borrowing
     */
    public function available(Request $request)
    {
        $books = Book::where('available_stock', '>', 0)
            ->latest('created_at')
            ->paginate(12);

        return view('books.available', compact('books'));
    }

    /**
     * Get book statistics (admin only)
     */
    public function statistics()
    {
        $this->authorize('viewAny', Book::class);

        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized');
        }

        $stats = [
            'total_books' => Book::count(),
            'total_stock' => Book::sum('stock'),
            'available_stock' => Book::sum('available_stock'),
            'borrowed_count' => Book::sum(function ($book) {
                return $book->borrowings()->where('status', 'borrowed')->count();
            }),
            'categories' => Book::distinct()->pluck('category')->count(),
            'books_by_category' => Book::selectRaw('category, COUNT(*) as count')
                ->groupBy('category')
                ->get(),
            'most_borrowed' => Book::withCount(['borrowings' => function ($q) {
                $q->where('status', 'returned');
            }])->orderByDesc('borrowings_count')->limit(5)->get(),
        ];

        return view('books.statistics', compact('stats'));
    }
}
