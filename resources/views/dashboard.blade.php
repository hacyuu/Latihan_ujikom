<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- CARD UTAMA -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    {{ __("You're logged in!") }}
                </div>
            </div>


            <div>
            <div class="text-white text-2xl">
                <h2>Log Aktivitas</h2>
            </div>

            @foreach($log as $l)
            <div class="text-white border-b-2">
                <p class="">{{ $l -> aksi}}</p>
                <p>{{ $l -> deskripsi}}</p>
                <p>{{ $l -> created_at}}</p>
            </div>
           @endforeach

            </div>
            <!-- 🔥 LOG AKTIVITAS -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h2 class="text-lg font-bold text-gray-800 dark:text-gray-200 mb-4">
                        Log Aktivitas
                    </h2>

                    @forelse($log as $l)
                        <div class="border-b py-2">
                            <p class="text-sm font-semibold
                                @if($l->aksi == 'create') text-green-500
                                @elseif($l->aksi == 'update') text-yellow-500
                                @elseif($l->aksi == 'delete') text-red-500
                                @endif
                            ">
                                {{ $l->aksi }}
                            </p>

                            <p class="text-gray-600 dark:text-gray-300 text-sm">
                                {{ $l->deskripsi }}
                            </p>

                            <p class="text-xs text-gray-400">
                                {{ $l->created_at->format('d-m-Y H:i') }}
                            </p>
                        </div>
                    @empty
                        <p class="text-gray-500">Belum ada aktivitas</p>
                    @endforelse

                </div>
            </div>

        </div>
    </div>
</x-app-layout>