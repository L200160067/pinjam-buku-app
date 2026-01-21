<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Detail Peminjaman') }}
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

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-lg font-semibold mb-4 border-b pb-2">Informasi Buku</h3>
                            <dl class="grid grid-cols-1 gap-2">
                                <div class="flex justify-between">
                                    <dt class="font-medium text-gray-500 dark:text-gray-400">Judul:</dt>
                                    <dd class="font-bold"><a href="{{ route('books.show', $borrowing->book) }}"
                                            class="text-indigo-600 hover:underline">{{ $borrowing->book->title }}</a>
                                    </dd>
                                </div>
                                <div class="flex justify-between">
                                    <dt class="font-medium text-gray-500 dark:text-gray-400">Kode Buku:</dt>
                                    <dd>{{ $borrowing->book->book_code }}</dd>
                                </div>
                                <div class="flex justify-between">
                                    <dt class="font-medium text-gray-500 dark:text-gray-400">Penulis:</dt>
                                    <dd>{{ $borrowing->book->author }}</dd>
                                </div>
                            </dl>

                            <h3 class="text-lg font-semibold mt-6 mb-4 border-b pb-2">Informasi Peminjam</h3>
                            <dl class="grid grid-cols-1 gap-2">
                                <div class="flex justify-between">
                                    <dt class="font-medium text-gray-500 dark:text-gray-400">Nama:</dt>
                                    <dd>{{ $borrowing->user->name }}</dd>
                                </div>
                                <div class="flex justify-between">
                                    <dt class="font-medium text-gray-500 dark:text-gray-400">Email:</dt>
                                    <dd>{{ $borrowing->user->email }}</dd>
                                </div>
                            </dl>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold mb-4 border-b pb-2">Detail Transaksi</h3>
                            <dl class="grid grid-cols-1 gap-3">
                                <div class="flex justify-between items-center bg-gray-50 dark:bg-gray-700 p-2 rounded">
                                    <dt class="font-medium text-gray-500 dark:text-gray-400">Status:</dt>
                                    <dd>
                                        <span class="px-2 py-1 text-sm font-semibold rounded 
                                            {{ $borrowing->status === 'borrowed' ? 'bg-blue-100 text-blue-800' : '' }}
                                            {{ $borrowing->status === 'returned' ? 'bg-green-100 text-green-800' : '' }}
                                            {{ $borrowing->status === 'lost' ? 'bg-red-100 text-red-800' : '' }}
                                            {{ $borrowing->status === 'damaged' ? 'bg-orange-100 text-orange-800' : '' }}
                                        ">
                                            {{ ucfirst($borrowing->status) }}
                                        </span>
                                    </dd>
                                </div>
                                <div class="flex justify-between">
                                    <dt class="font-medium text-gray-500 dark:text-gray-400">Tanggal Pinjam:</dt>
                                    <dd>{{ \Carbon\Carbon::parse($borrowing->borrow_date)->format('d F Y') }}</dd>
                                </div>
                                <div class="flex justify-between">
                                    <dt class="font-medium text-gray-500 dark:text-gray-400">Jatuh Tempo:</dt>
                                    <dd
                                        class="{{ \Carbon\Carbon::parse($borrowing->due_date)->isPast() && $borrowing->status === 'borrowed' ? 'text-red-600 font-bold' : '' }}">
                                        {{ \Carbon\Carbon::parse($borrowing->due_date)->format('d F Y') }}
                                    </dd>
                                </div>
                                @if($borrowing->return_date)
                                    <div class="flex justify-between">
                                        <dt class="font-medium text-gray-500 dark:text-gray-400">Tanggal Kembali:</dt>
                                        <dd>{{ \Carbon\Carbon::parse($borrowing->return_date)->format('d F Y') }}</dd>
                                    </div>
                                @endif
                                @if($borrowing->fine_amount > 0)
                                    <div class="flex justify-between text-red-600 font-bold">
                                        <dt>Denda:</dt>
                                        <dd>Rp {{ number_format($borrowing->fine_amount) }}</dd>
                                    </div>
                                @endif
                                <div class="mt-2">
                                    <dt class="font-medium text-gray-500 dark:text-gray-400 mb-1">Catatan:</dt>
                                    <dd class="text-sm bg-gray-50 dark:bg-gray-700 p-2 rounded min-h-[50px]">
                                        {{ $borrowing->notes ?? '-' }}</dd>
                                </div>
                            </dl>

                            @if($borrowing->status === 'borrowed')
                                <div class="mt-6 flex flex-col gap-2">
                                    @can('update', $borrowing)
                                        <form action="{{ route('borrowings.mark-returned', $borrowing) }}" method="POST">
                                            @csrf
                                            <button type="submit"
                                                class="w-full justify-center inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                                Tandai Dikembalikan (Quick Return)
                                            </button>
                                        </form>
                                        <a href="{{ route('borrowings.edit', $borrowing) }}"
                                            class="w-full justify-center inline-flex items-center px-4 py-2 bg-yellow-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-600 focus:bg-yellow-600 active:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                            Proses Pengembalian / Edit
                                        </a>
                                    @endcan
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>