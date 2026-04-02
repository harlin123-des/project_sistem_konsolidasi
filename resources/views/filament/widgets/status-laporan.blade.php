<x-filament-widgets::widget>
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <h2 class="text-lg font-bold mb-4 text-gray-800 uppercase">Status Laporan</h2>
        
        <div class="grid grid-cols-2 gap-4">
            {{-- LRA --}}
            <div class="flex items-center gap-3 p-3 rounded-xl border" style="background-color: #d1f2da; border-color: #dcfce7;">
                <span class="flex items-center justify-center w-8 h-8 rounded-lg font-bold text-sm" style="background-color: #93dfad; color: #117a37;">
                    {{ $lra }}
                </span>
                <span class="text-[10px] font-bold text-gray-600 uppercase">LRA Selesai</span>
            </div>

            {{-- LO --}}
            <div class="flex items-center gap-3 p-3 rounded-xl border" style="background-color: #d6f1f8; border-color: #bff0fd;">
                <span class="flex items-center justify-center w-8 h-8 rounded-lg font-bold text-sm" style="background-color: #aae4f0; color: #157080;">
                    {{ $lo }}
                </span>
                <span class="text-[10px] font-bold text-gray-600 uppercase">LO Selesai</span>
            </div>

            {{-- LPE --}}
            <div class="flex items-center gap-3 p-3 rounded-xl border" style="background-color: #f7e7d3; border-color: #f7e3c8;">
                <span class="flex items-center justify-center w-8 h-8 rounded-lg font-bold text-sm" style="background-color: #f3c794; color: #c2410c;">
                    {{ $lpe }}
                </span>
                <span class="text-[10px] font-bold text-gray-600 uppercase">LPE Selesai</span>
            </div>

            {{-- LPSAL --}}
            <div class="flex items-center gap-3 p-3 rounded-xl border" style="background-color: #fff9b9; border-color: #f5e679;">
                <span class="flex items-center justify-center w-8 h-8 rounded-lg font-bold text-sm" style="background-color: #fef08a; color: #a16207;">
                    {{ $lpsal }}
                </span>
                <span class="text-[10px] font-bold text-gray-600 uppercase">LPSAL Selesai</span>
            </div>

            {{-- NERACA --}}
            <div class="flex items-center gap-3 p-3 rounded-xl border" style="background-color: #d1f2da; border-color: #dcfce7;">
                <span class="flex items-center justify-center w-8 h-8 rounded-lg font-bold text-sm" style="background-color: #93dfad; color: #117a37;">
                    {{ $neraca }}
                </span>
                <span class="text-[10px] font-bold text-gray-600 uppercase">Neraca Selesai</span>
            </div>

            {{-- LAK --}}
            <div class="flex items-center gap-3 p-3 rounded-xl border" style="background-color: #d6f1f8; border-color: #bff0fd;">
                <span class="flex items-center justify-center w-8 h-8 rounded-lg font-bold text-sm" style="background-color: #aae4f0; color: #157080;">
                    {{ $lak }}
                </span>
                <span class="text-[10px] font-bold text-gray-600 uppercase">LAK Selesai</span>
            </div>

            {{-- CALK --}}
            <div class="flex items-center gap-3 p-3 rounded-xl border" style="background-color: #f7e7d3; border-color: #f7e3c8;">
                <span class="flex items-center justify-center w-8 h-8 rounded-lg font-bold text-sm" style="background-color: #f3c794; color: #c2410c;">
                    {{ $lpe }}
                    {{ $calk }}
                </span>
                <span class="text-[10px] font-bold text-gray-600 uppercase">CALK Selesai</span>
            </div>
        </div>
    </div>
</x-filament-widgets::widget>