<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Buku Tersedia') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @forelse($books as $book)
                    <div
                        class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg flex flex-col h-full hover:shadow-md transition-shadow run-in">
                        <div class="p-6 flex-1">
                            <div class="flex justify-between items-start mb-2">
                                <span
                                    class="text-xs font-semibold px-2 py-1 bg-green-100 text-green-800 rounded dark:bg-green-900 dark:text-green-300">
                                    {{ $book->category }}
                                </span>
                                <span class="text-xs text-gray-500 dark:text-gray-400">
                                    {{ $book->book_code }}
                                </span>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-1">
                                <a href="{{ route('books.show', $book) }}"
                                    class="hover:text-indigo-600 dark:hover:text-indigo-400">
                                    {{ $book->title }}
                                </a>
                            </h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">{{ $book->author }}</p>
                        </div>
                        <div
                            class="p-6 pt-0 border-t border-gray-100 dark:border-gray-700 mt-auto bg-gray-50 dark:bg-gray-800/50">
                            <div class="flex justify-between items-center mt-4">
                                <div class="text-sm">
                                    <span class="block text-gray-500 dark:text-gray-400">Stok:</span>
                                    <span class="font-semibold text-green-600 dark:text-green-400">
                                        {{ $book->available_stock }}
                                    </span>
                                </div>
                                <a href="{{ route('books.show', $book) }}"
                                    class="inline-flex items-center px-3 py-1 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    Pinjam
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div
                        class="col-span-full bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 text-center text-gray-500 dark:text-gray-400">
                        Tidak ada buku yang tersedia saat ini.
                    </div>
                @endforelse
            </div>

            <div class="mt-6">
                {{ $books->links() }}
            </div>
        </div>
    </div>
</x-app-layout>