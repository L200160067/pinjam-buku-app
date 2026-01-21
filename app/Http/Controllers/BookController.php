<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing; // Import Borrowing model untuk statistik efisien
use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class BookController extends Controller
{
    public function index(Request $request)
    {
        // Menggunakan 'when' untuk conditional query yang lebih rapi
        $books = Book::query()
            ->when($request->filled('category'), fn($q) => $q->where('category', $request->category))
            ->when($request->filled('availability'), function ($q) use ($request) {
                return $request->availability === 'available'
                    ? $q->where('available_stock', '>', 0)
                    : $q->where('available_stock', 0);
            })
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->search;
                $q->where(function ($w) use ($search) {
                    $w->where('title', 'like', "%{$search}%")
                      ->orWhere('author', 'like', "%{$search}%")
                      ->orWhere('book_code', 'like', "%{$search}%");
                });
            })
            ->latest('created_at')
            ->paginate(12)
            ->withQueryString(); // Agar parameter filter tetap ada saat pindah halaman

        // Optimasi: Ambil distinct category langsung dari DB, bukan load collection dulu
        $categories = Book::select('category')->distinct()->pluck('category');

        return view('books.index', compact('books', 'categories'));
    }

    public function create()
    {
        $this->authorize('create', Book::class);
        return view('books.create');
    }

    public function store(StoreBookRequest $request)
    {
        $this->authorize('create', Book::class);

        // Tidak perlu try-catch generik. Biarkan validasi error lewat.
        $validated = $request->validated();
        $validated['available_stock'] = $validated['stock'];

        $book = Book::create($validated);

        return redirect()->route('books.show', $book)
            ->with('success', 'Buku berhasil ditambahkan.');
    }

    public function show(Book $book)
    {
        // Optimasi: Eager load user pada borrowings
        $borrowings = $book->borrowings()
            ->with('user')
            ->latest()
            ->limit(10)
            ->get();

        // Hitung active borrowings menggunakan aggregate query, bukan load collection
        $activeBorrowings = $book->borrowings()->where('status', 'borrowed')->count();

        return view('books.show', compact('book', 'borrowings', 'activeBorrowings'));
    }

    public function edit(Book $book)
    {
        $this->authorize('update', $book);
        return view('books.edit', compact('book'));
    }

    public function update(UpdateBookRequest $request, Book $book)
    {
        $this->authorize('update', $book);

        try {
            // Gunakan Transaction untuk memastikan operasi atomik
            DB::transaction(function () use ($book, $request) {
                // Kita panggil method model yang sudah kita perbaiki sebelumnya
                $book->updateWithStockAdjustment($request->validated());
            });

            return redirect()->route('books.show', $book)
                ->with('success', 'Buku berhasil diperbarui.');

        } catch (InvalidArgumentException $e) {
            // CATCH 1: Menangkap error LOGIKA BISNIS (misal: stok minus)
            // Pesan error diambil langsung dari message yang kita tulis di Model ($e->getMessage())
            
            return back()
                ->withInput() // PENTING: Jangan paksa user ngetik ulang formnya!
                ->with('error', $e->getMessage()); 

        } catch (\Exception $e) {
            // CATCH 2: Menangkap error SISTEM (misal: DB down, syntax error lain)
            // Log error asli untuk developer (bisa ke file log/Sentry)
            // report($e); 
            
            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan sistem. Silakan coba lagi nanti.');
        }
    }

    public function destroy(Book $book)
    {
        $this->authorize('delete', $book);

        // Gunakan DB Transaction untuk atomicity
        // Note: Sebaiknya logic pengecekan ini ada di "DeleteBookAction" atau Model Policy
        try {
            DB::transaction(function () use ($book) {
                if ($book->borrowings()->where('status', 'borrowed')->exists()) {
                     // Throw exception spesifik agar ditangkap catch di bawah
                    throw new \Exception('Tidak dapat menghapus buku yang sedang dipinjam.');
                }
                $book->delete();
            });
        } catch (\Exception $e) {
            // Hanya tangkap exception logis bisnis, bukan error koding
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil dihapus.');
    }

    // Method 'available' DIHAPUS. Gunakan index() dengan filter.

    public function statistics()
    {
        $this->authorize('viewAny', Book::class);

        // Query Efisien (Single Query Aggregates jika memungkinkan, atau query terpisah yang cepat)
        $stats = [
            'total_books' => Book::count(),
            'total_stock' => Book::sum('stock'),
            'available_stock' => Book::sum('available_stock'),
            
            // PERBAIKAN MAJOR: Hitung langsung dari tabel borrowings
            'borrowed_count' => Borrowing::where('status', 'borrowed')->count(),
            
            'categories' => Book::distinct('category')->count('category'),
            
            // Group by SQL native
            'books_by_category' => Book::select('category', DB::raw('count(*) as count'))
                ->groupBy('category')
                ->get(),
                
            'most_borrowed' => Book::withCount(['borrowings' => function ($q) {
                $q->where('status', 'returned'); // Asumsi 'returned' berarti peminjaman sukses
            }])
            ->orderByDesc('borrowings_count')
            ->limit(5)
            ->get(),
        ];

        return view('books.statistics', compact('stats'));
    }
}