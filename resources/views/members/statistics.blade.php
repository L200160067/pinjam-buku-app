<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Statistik Anggota') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Anggota</div>
                    <div class="mt-2 text-3xl font-bold text-gray-900 dark:text-gray-100">{{ $stats['total_members'] }}
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Anggota Aktif</div>
                    <div class="mt-2 text-3xl font-bold text-green-600 dark:text-green-400">
                        {{ $stats['active_members'] }}</div>
                </div>
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Sedang Dibanned</div>
                    <div class="mt-2 text-3xl font-bold text-red-600 dark:text-red-400">{{ $stats['banned_members'] }}
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Memiliki Keterlambatan</div>
                    <div class="mt-2 text-3xl font-bold text-orange-600 dark:text-orange-400">
                        {{ $stats['members_with_overdue'] }}</div>
                </div>
            </div>

            <!-- Demographics -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Demografi Kelas</h3>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @foreach($stats['by_class'] as $item)
                            <div>
                                <div class="flex justify-between items-center mb-1">
                                    <span
                                        class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ $item->class }}</span>
                                    <span class="text-sm text-gray-500 dark:text-gray-400">{{ $item->count }} Anggota</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2.5 dark:bg-gray-700">
                                    @php
                                        $percentage = $stats['total_members'] > 0 ? ($item->count / $stats['total_members']) * 100 : 0;
                                    @endphp
                                    <div class="bg-indigo-600 h-2.5 rounded-full" style="width: {{ $percentage }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>