<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- User Info Card -->
            <div class="mb-6 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Pengguna yang Aktif</p>
                            <p class="text-2xl font-bold text-gray-900 dark:text-white mt-2">
                                {{ Auth::user()->name }}
                            </p>
                            <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">
                                {{ Auth::user()->email }}
                            </p>
                        </div>
                        <div class="text-right">
                            @if (Auth::user()->hasRole('admin'))
                                <span
                                    class="inline-flex items-center px-4 py-2 rounded-full text-sm font-bold bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-100">
                                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"></path>
                                    </svg>
                                    Admin
                                </span>
                            @elseif(Auth::user()->hasRole('user'))
                                <span
                                    class="inline-flex items-center px-4 py-2 rounded-full text-sm font-bold bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-100">
                                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"></path>
                                    </svg>
                                    User Reguler
                                </span>
                            @else
                                <span
                                    class="inline-flex items-center px-4 py-2 rounded-full text-sm font-bold bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-100">
                                    Role Tidak Diketahui
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dashboard Content -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-semibold mb-4">Selamat Datang di Sistem Peminjaman Buku</h3>

                    @if (Auth::user()->hasRole('admin'))
                        <div class="space-y-2 text-gray-600 dark:text-gray-300">
                            <p>✓ Anda memiliki akses sebagai Admin</p>
                            <p>✓ Anda dapat mengelola data buku, anggota, dan peminjaman</p>
                            <p>✓ Anda dapat membuat laporan dan statistik</p>
                        </div>
                    @else
                        <div class="space-y-2 text-gray-600 dark:text-gray-300">
                            <p>✓ Anda memiliki akses sebagai User Reguler</p>
                            <p>✓ Anda dapat meminjam dan mengembalikan buku</p>
                            <p>✓ Anda dapat melihat riwayat peminjaman Anda</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
