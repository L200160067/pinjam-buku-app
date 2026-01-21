<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Statistik Buku') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Summary Type -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Buku</div>
                    <div class="mt-2 text-3xl font-bold text-gray-900 dark:text-gray-100">{{ $stats['total_books'] }}
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Stok Fisik</div>
                    <div class="mt-2 text-3xl font-bold text-indigo-600 dark:text-indigo-400">
                        {{ $stats['total_stock'] }}</div>
                </div>
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Stok Tersedia</div>
                    <div class="mt-2 text-3xl font-bold text-green-600 dark:text-green-400">
                        {{ $stats['available_stock'] }}</div>
                </div>
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Sedang Dipinjam</div>
                    <div class="mt-2 text-3xl font-bold text-orange-600 dark:text-orange-400">
                        {{ $stats['borrowed_count'] }}</div>
                </div>
            </div>

            <!-- Charts / Detailed Lists -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Most Borrowed -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Buku Paling Sering Dipinjam
                        </h3>
                    </div>
                    <div class="p-6">
                        <ul class="space-y-4">
                            @foreach($stats['most_borrowed'] as $book)
                                <li class="flex items-center justify-between">
                                    <div>
                                        <a href="{{ route('books.show', $book) }}"
                                            class="font-medium text-gray-900 dark:text-gray-100 hover:text-indigo-600 dark:hover:text-indigo-400">
                                            {{ $book->title }}
                                        </a>
                                        <span
                                            class="block text-sm text-gray-500 dark:text-gray-400">{{ $book->author }}</span>
                                    </div>
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                        {{ $book->borrowings_count }} kali
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <!-- Categories -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Sebaran Kategori
                            ({{ $stats['categories'] }} Kategori)</h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            @foreach($stats['books_by_category'] as $item)
                                <div>
                                    <div class="flex justify-between items-center mb-1">
                                        <span
                                            class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ $item->category }}</span>
                                        <span class="text-sm text-gray-500 dark:text-gray-400">{{ $item->count }}
                                            Buku</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2.5 dark:bg-gray-700">
                                        @php
                                            $percentage = ($item->count / $stats['total_books']) * 100;
                                        @endphp
                                        <div class="bg-indigo-600 h-2.5 rounded-full" style="width: {{ $percentage }}%">
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>