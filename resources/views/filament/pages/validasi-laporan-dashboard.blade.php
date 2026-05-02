<x-filament-panels::page>
    <div class="space-y-6">
        {{-- Header & Filter --}}
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="text-2xl font-bold tracking-tight">Validasi Laporan</h2>
                <p class="text-sm text-gray-500">Pantau dan kelola proses validasi untuk setiap jenis laporan periode berjalan.</p>
            </div>
            <div class="flex items-center gap-3 bg-white p-2 rounded-xl shadow-sm border border-gray-100">
                <span class="text-sm font-medium text-gray-600 pl-2">Periode</span>
                <select wire:model.live="selectedPeriodeId" class="border-none focus:ring-0 text-sm font-bold bg-transparent pr-8">
                    @foreach($periodeOptions as $periode)
                        <option value="{{ $periode->id }}">{{ $periode->tahun }} ({{ $periode->jenis_periode }})</option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Dashboard Cards --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- LRA Section --}}
            @include('filament.pages.validasi-parts.card', [
                'title' => 'Validasi Laporan LRA',
                'subtitle' => 'Validasi Laporan Realisasi Anggaran (Pendapatan, Belanja, Transfer)',
                'icon' => 'heroicon-o-document-currency-dollar',
                'color' => 'success',
                'data' => $lraData,
                'type' => 'LRA'
            ])

            {{-- LO Section --}}
            @include('filament.pages.validasi-parts.card', [
                'title' => 'Validasi Laporan LO',
                'subtitle' => 'Validasi Laporan Operasional (Pendapatan - Beban)',
                'icon' => 'heroicon-o-chart-bar',
                'color' => 'primary',
                'data' => $loData,
                'type' => 'LO'
            ])

            {{-- Neraca Section --}}
            @include('filament.pages.validasi-parts.card', [
                'title' => 'Validasi Laporan Neraca',
                'subtitle' => 'Validasi Laporan Neraca (Aset, Kewajiban, Ekuitas)',
                'icon' => 'heroicon-o-scale',
                'color' => 'warning', // changed from purple to matches logo/style or just use custom color
                'data' => $neracaData,
                'type' => 'Neraca'
            ])
        </div>

        {{-- Info Alert --}}
        <div class="bg-blue-50 border-l-4 border-blue-400 p-4 rounded-r-xl">
            <div class="flex">
                <div class="flex-shrink-0">
                    <x-heroicon-m-information-circle class="h-5 w-5 text-blue-400" />
                </div>
                <div class="ml-3">
                    <p class="text-sm text-blue-700">
                        <span class="font-bold">Informasi:</span> Pastikan semua data SIPD dan BLUD telah lengkap sebelum melakukan validasi laporan.
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-filament-panels::page>
