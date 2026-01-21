<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Proses Peminjaman') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ route('borrowings.update', $borrowing) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-6 p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                            <h3 class="font-bold text-lg mb-2">Detail Peminjaman</h3>
                            <p><strong>Buku:</strong> {{ $borrowing->book->title }} ({{ $borrowing->book->book_code }})
                            </p>
                            <p><strong>Peminjam:</strong> {{ $borrowing->user->name }}</p>
                            <p><strong>Tanggal Pinjam:</strong> {{ $borrowing->borrow_date }}</p>
                            <p><strong>Jatuh Tempo:</strong> {{ $borrowing->due_date }}</p>

                            @php
                                $fine = $borrowing->calculateFine();
                            @endphp
                            @if($fine > 0)
                                <p class="text-red-600 font-bold mt-2">Estimasi Denda Keterlambatan: Rp
                                    {{ number_format($fine) }}</p>
                            @endif
                        </div>

                        <!-- Status Update -->
                        <div class="mb-4">
                            <x-input-label for="status" :value="__('Update Status')" />
                            <select id="status" name="status"
                                class="block mt-1 w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 shadow-sm"
                                required>
                                <option value="borrowed" {{ $borrowing->status == 'borrowed' ? 'selected' : '' }}>Masih
                                    Dipinjam (Perpanjang/Edit)</option>
                                <option value="returned" {{ $borrowing->status == 'returned' ? 'selected' : '' }}>
                                    Dikembalikan</option>
                                <option value="lost" {{ $borrowing->status == 'lost' ? 'selected' : '' }}>Hilang</option>
                                <option value="damaged" {{ $borrowing->status == 'damaged' ? 'selected' : '' }}>Rusak
                                </option>
                            </select>
                            <x-input-error :messages="$errors->get('status')" class="mt-2" />
                        </div>

                        <!-- Return Date -->
                        <div class="mb-4">
                            <x-input-label for="return_date" :value="__('Tanggal Pengembalian (Jika dikembalikan)')" />
                            <x-text-input id="return_date" class="block mt-1 w-full" type="date" name="return_date"
                                :value="old('return_date', date('Y-m-d'))" />
                            <x-input-error :messages="$errors->get('return_date')" class="mt-2" />
                        </div>

                        <!-- Manual Fine Amount -->
                        <div class="mb-4">
                            <x-input-label for="fine_amount" :value="__('Nominal Denda (Opsional / Manual)')" />
                            <x-text-input id="fine_amount" class="block mt-1 w-full" type="number" name="fine_amount"
                                :value="old('fine_amount', $fine)" min="0" />
                            <p class="text-sm text-gray-500 mt-1">Biarkan kosong atau sesuai estimasi untuk perhitungan
                                otomatis saat dikembalikan.</p>
                            <x-input-error :messages="$errors->get('fine_amount')" class="mt-2" />
                        </div>

                        <!-- Notes -->
                        <div class="mb-4">
                            <x-input-label for="notes" :value="__('Catatan')" />
                            <textarea id="notes" name="notes"
                                class="block mt-1 w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 shadow-sm"
                                rows="3">{{ old('notes', $borrowing->notes) }}</textarea>
                            <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <a href="{{ route('borrowings.show', $borrowing) }}"
                                class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-500 rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 disabled:opacity-25 transition ease-in-out duration-150 mr-2">
                                {{ __('Batal') }}
                            </a>
                            <x-primary-button>
                                {{ __('Simpan Perubahan') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>