<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Catat Peminjaman Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ route('borrowings.store') }}">
                        @csrf

                        <!-- Member/User Selection -->
                        <div class="mb-4">
                            <x-input-label for="user_id" :value="__('Anggota / Peminjam')" />
                            <select id="user_id" name="user_id"
                                class="block mt-1 w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 shadow-sm"
                                required>
                                <option value="">Pilih Anggota...</option>
                                @foreach($members as $member)
                                    <option value="{{ $member->user_id }}" {{ old('user_id') == $member->user_id ? 'selected' : '' }}>
                                        {{ $member->user->name }} ({{ $member->member_code }})
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('user_id')" class="mt-2" />
                        </div>

                        <!-- Book Selection -->
                        <div class="mb-4">
                            <x-input-label for="book_id" :value="__('Buku')" />
                            <select id="book_id" name="book_id"
                                class="block mt-1 w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 shadow-sm"
                                required>
                                <option value="">Pilih Buku...</option>
                                @foreach($books as $book)
                                    <option value="{{ $book->id }}" {{ old('book_id') == $book->id ? 'selected' : '' }}>
                                        {{ $book->title }} ({{ $book->book_code }}) - Stok: {{ $book->available_stock }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('book_id')" class="mt-2" />
                        </div>

                        <!-- Borrow Date -->
                        <div class="mb-4">
                            <x-input-label for="borrow_date" :value="__('Tanggal Pinjam')" />
                            <x-text-input id="borrow_date" class="block mt-1 w-full" type="date" name="borrow_date"
                                :value="old('borrow_date', date('Y-m-d'))" required />
                            <x-input-error :messages="$errors->get('borrow_date')" class="mt-2" />
                        </div>

                        <!-- Due Date -->
                        <div class="mb-4">
                            <x-input-label for="due_date" :value="__('Tanggal Jatuh Tempo')" />
                            <x-text-input id="due_date" class="block mt-1 w-full" type="date" name="due_date"
                                :value="old('due_date', date('Y-m-d', strtotime('+7 days')))" required />
                            <p class="text-sm text-gray-500 mt-1">Default 7 hari peminjaman.</p>
                            <x-input-error :messages="$errors->get('due_date')" class="mt-2" />
                        </div>

                        <!-- Notes -->
                        <div class="mb-4">
                            <x-input-label for="notes" :value="__('Catatan (Opsional)')" />
                            <textarea id="notes" name="notes"
                                class="block mt-1 w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 shadow-sm"
                                rows="2">{{ old('notes') }}</textarea>
                            <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <a href="{{ route('borrowings.index') }}"
                                class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-500 rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 disabled:opacity-25 transition ease-in-out duration-150 mr-2">
                                {{ __('Batal') }}
                            </a>
                            <x-primary-button>
                                {{ __('Simpan Peminjaman') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>