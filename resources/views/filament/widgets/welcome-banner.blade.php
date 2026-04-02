<x-filament-widgets::widget>
   <div class="flex flex-col gap-1 py-2">
        {{-- Judul Besar --}}
        <h1 class="text-2xl font-bold tracking-tight text-gray-950 dark:text-white">
            Selamat Datang Kembali, {{ auth()->user()->name }}
        </h1>
        
        {{-- Breadcrumb (Dashboard > Ringkasan) --}}
        <div class="flex items-center gap-2 text-sm text-gray-500">
            <span>Dashboard</span>
            <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
            </svg>
            <span class="font-medium text-gray-700">Ringkasan</span>
        </div>
    </div>
</x-filament-widgets::widget>
