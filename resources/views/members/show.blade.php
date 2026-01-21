<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Profil Anggota') }}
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

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Profile Card -->
                <div class="md:col-span-1">
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900 dark:text-gray-100 text-center">
                            <div
                                class="w-24 h-24 bg-gray-200 dark:bg-gray-700 rounded-full mx-auto mb-4 flex items-center justify-center text-3xl font-bold text-gray-500 dark:text-gray-400">
                                {{ strtoupper(substr($member->user->name, 0, 1)) }}
                            </div>
                            <h3 class="text-xl font-bold">{{ $member->user->name }}</h3>
                            <p class="text-gray-500 dark:text-gray-400 text-sm mb-4">{{ $member->user->email }}</p>

                            <div class="text-left space-y-3 border-t border-gray-200 dark:border-gray-700 pt-4">
                                <div class="flex justify-between">
                                    <span class="text-gray-600 dark:text-gray-400">Status</span>
                                    @if($member->isBanned())
                                        <span class="text-red-600 font-bold">Banned</span>
                                    @elseif(!$member->is_active)
                                        <span class="text-gray-600">Inactive</span>
                                    @else
                                        <span class="text-green-600 font-bold">Active</span>
                                    @endif
                                </div>
                                @if($member->banned_until)
                                    <div class="flex justify-between text-sm text-red-600">
                                        <span>Sampai</span>
                                        <span>{{ \Carbon\Carbon::parse($member->banned_until)->format('d M Y') }}</span>
                                    </div>
                                @endif
                                <div class="flex justify-between">
                                    <span class="text-gray-600 dark:text-gray-400">NIS</span>
                                    <span class="font-medium">{{ $member->nis }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600 dark:text-gray-400">Kelas</span>
                                    <span class="font-medium">{{ $member->class }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600 dark:text-gray-400">Telepon</span>
                                    <span class="font-medium">{{ $member->phone }}</span>
                                </div>
                            </div>

                            @can('update', $member)
                                <div class="mt-6">
                                    <a href="{{ route('members.edit', $member) }}"
                                        class="inline-flex items-center px-4 py-2 bg-yellow-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-600 focus:bg-yellow-600 active:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 transition ease-in-out duration-150 w-full justify-center">
                                        Edit Profil
                                    </a>
                                </div>
                            @endcan

                            @can('ban', $member)
                                <div class="mt-6 border-t border-gray-200 dark:border-gray-700 pt-4">
                                    <h4 class="font-semibold mb-2">Tindakan Admin</h4>
                                    @if($member->isBanned())
                                        <form method="POST" action="{{ route('members.unban', $member) }}" class="mb-2">
                                            @csrf
                                            <button type="submit"
                                                class="w-full inline-flex justify-center items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:outline-none transition ease-in-out duration-150">
                                                Buka Ban (Unban)
                                            </button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('members.ban', $member) }}" class="mb-2">
                                            @csrf
                                            <input type="hidden" name="days" value="7">
                                            <button type="submit"
                                                class="w-full inline-flex justify-center items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:outline-none transition ease-in-out duration-150">
                                                Ban 7 Hari
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            @endcan
                        </div>
                    </div>
                </div>

                <!-- Stats and History -->
                <div class="md:col-span-2 space-y-6">
                    <!-- Stats Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-4 text-center">
                            <div class="text-sm text-gray-500 dark:text-gray-400">Sedang Dipinjam</div>
                            <div class="text-2xl font-bold text-blue-600">{{ $activeBorrowings->count() }}</div>
                        </div>
                        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-4 text-center">
                            <div class="text-sm text-gray-500 dark:text-gray-400">Terlambat</div>
                            <div class="text-2xl font-bold text-red-600">{{ $overdueBorrowings->count() }}</div>
                        </div>
                        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-4 text-center">
                            <div class="text-sm text-gray-500 dark:text-gray-400">Total Denda</div>
                            <div class="text-2xl font-bold text-orange-600">Rp {{ number_format($totalFine) }}</div>
                        </div>
                    </div>

                    <!-- Current Active Borrowings -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900 dark:text-gray-100">
                            <h3 class="font-bold text-lg mb-4">Peminjaman Aktif</h3>
                            @if($activeBorrowings->count() > 0)
                                <ul class="divide-y divide-gray-200 dark:divide-gray-700">
                                    @foreach($activeBorrowings as $borrowing)
                                        <li class="py-3 flex justify-between items-center">
                                            <div>
                                                <div class="font-medium">{{ $borrowing->book->title }}</div>
                                                <div class="text-sm text-gray-500">Jatuh Tempo:
                                                    {{ \Carbon\Carbon::parse($borrowing->due_date)->format('d M Y') }}</div>
                                            </div>
                                            @can('update', $borrowing)
                                                <a href="{{ route('borrowings.show', $borrowing) }}"
                                                    class="text-sm text-indigo-600 hover:text-indigo-900">Detail</a>
                                            @endcan
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="text-gray-500 text-sm italic">Tidak ada buku yang sedang dipinjam.</p>
                            @endif
                        </div>
                    </div>

                    <!-- History -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900 dark:text-gray-100">
                            <h3 class="font-bold text-lg mb-4">Riwayat Peminjaman</h3>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                    <thead>
                                        <tr>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">
                                                Buku</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">
                                                Tgl Pinjam</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">
                                                Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                        @foreach($borrowings as $borrowing)
                                            <tr>
                                                <td class="px-4 py-2 text-sm">{{ $borrowing->book->title }}</td>
                                                <td class="px-4 py-2 text-sm">
                                                    {{ \Carbon\Carbon::parse($borrowing->borrow_date)->format('d/m/Y') }}
                                                </td>
                                                <td class="px-4 py-2 text-sm">
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                            {{ $borrowing->status === 'returned' ? 'text-green-800 bg-green-100' : '' }}
                                                            {{ $borrowing->status === 'borrowed' ? 'text-blue-800 bg-blue-100' : '' }}
                                                            {{ $borrowing->status === 'lost' ? 'text-red-800 bg-red-100' : '' }}
                                                        ">
                                                        {{ ucfirst($borrowing->status) }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="mt-4">
                                {{ $borrowings->appends(request()->query())->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>