<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Detail Buku') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative"
                    role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="md:col-span-2">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <h1 class="text-3xl font-bold mb-2">{{ $book->title }}</h1>
                                    <p class="text-xl text-gray-600 dark:text-gray-400 mb-2">{{ $book->author }}</p>
                                    <div class="flex gap-2">
                                        <span
                                            class="px-3 py-1 bg-indigo-100 text-indigo-800 rounded-full text-sm font-semibold dark:bg-indigo-900 dark:text-indigo-300">
                                            {{ $book->category }}
                                        </span>
                                        <span
                                            class="px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-sm font-semibold dark:bg-gray-700 dark:text-gray-300">
                                            {{ $book->publication_year }}
                                        </span>
                                    </div>
                                </div>
                                @can('update', $book)
                                    <div class="flex space-x-2">
                                        <a href="{{ route('books.edit', $book) }}"
                                            class="inline-flex items-center px-4 py-2 bg-yellow-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-600 focus:bg-yellow-600 active:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                            Edit
                                        </a>
                                        @can('delete', $book)
                                            <form action="{{ route('books.destroy', $book) }}" method="POST"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                @endcan
                            </div>

                            <div class="prose dark:prose-invert max-w-none mb-6">
                                <h3 class="text-lg font-semibold mb-2">Deskripsi</h3>
                                <p class="whitespace-pre-line">{{ $book->description }}</p>
                            </div>

                            <div
                                class="grid grid-cols-2 gap-4 text-sm text-gray-600 dark:text-gray-400 border-t border-gray-200 dark:border-gray-700 pt-4">
                                <div>
                                    <span class="block font-semibold">Kode Buku:</span>
                                    {{ $book->book_code }}
                                </div>
                                <div>
                                    <span class="block font-semibold">Penerbit:</span>
                                    {{ $book->publisher }}
                                </div>
                                <div>
                                    <span class="block font-semibold">Stok Total:</span>
                                    {{ $book->stock }}
                                </div>
                                <div>
                                    <span class="block font-semibold">Stok Tersedia:</span>
                                    <span
                                        class="{{ $book->available_stock > 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                                        {{ $book->available_stock }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="md:col-span-1 border-l border-gray-200 dark:border-gray-700 pl-6">
                            <h3 class="text-lg font-semibold mb-4">Statistik Peminjaman</h3>

                            <div class="bg-gray-50 dark:bg-gray-700/50 rounded-lg p-4 mb-4">
                                <span class="block text-sm text-gray-500 dark:text-gray-400">Sedang Dipinjam</span>
                                <span
                                    class="text-2xl font-bold text-indigo-600 dark:text-indigo-400">{{ $activeBorrowings }}</span>
                            </div>

                            <h4 class="font-medium text-gray-900 dark:text-gray-100 mb-3">Riwayat Peminjaman Terakhir
                            </h4>

                            @if($borrowings->count() > 0)
                                <div class="space-y-3">
                                    @foreach($borrowings as $borrowing)
                                                            <div
                                                                class="text-sm p-3 bg-white dark:bg-gray-800 rounded shadow-sm border border-gray-100 dark:border-gray-700">
                                                                <div class="font-medium mb-1">{{ $borrowing->user->name }}</div>
                                                                <div class="flex justify-between text-xs text-gray-500 dark:text-gray-400">
                                                                    <span>{{ $borrowing->borrow_date }}</span>
                                                                    <span class="{{ 
                                                                                $borrowing->status === 'returned' ? 'text-green-600' :
                                        ($borrowing->status === 'borrowed' ? 'text-blue-600' : 'text-red-600') 
                                                                            }}">
                                                                        {{ ucfirst($borrowing->status) }}
                                                                    </span>
                                                                </div>
                                                            </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-sm text-gray-500 dark:text-gray-400 italic">Belum ada riwayat peminjaman.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>