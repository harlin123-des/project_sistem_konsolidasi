@php
    $themeColors = [
        'LRA' => [
            'iconBg' => 'bg-[#e9f7ef]',
            'iconText' => 'text-[#27ae60]',
            'headerBg' => 'bg-[#27ae60]',
            'borderColor' => 'border-[#27ae60]/20',
            'btnOutline' => 'border-[#27ae60] text-[#27ae60]',
            'textColor' => 'text-[#27ae60]',
            'itemIcon' => 'text-[#27ae60]'
        ],
        'LO' => [
            'iconBg' => 'bg-[#ebf5fb]',
            'iconText' => 'text-[#2980b9]',
            'headerBg' => 'bg-[#2980b9]',
            'borderColor' => 'border-[#2980b9]/20',
            'btnOutline' => 'border-[#2980b9] text-[#2980b9]',
            'textColor' => 'text-[#2980b9]',
            'itemIcon' => 'text-[#2980b9]'
        ],
        'Neraca' => [
            'iconBg' => 'bg-[#f5eef8]',
            'iconText' => 'text-[#8e44ad]',
            'headerBg' => 'bg-[#8e44ad]',
            'borderColor' => 'border-[#8e44ad]/20',
            'btnOutline' => 'border-[#8e44ad] text-[#8e44ad]',
            'textColor' => 'text-[#8e44ad]',
            'itemIcon' => 'text-[#8e44ad]'
        ]
    ];
    $theme = $themeColors[$type] ?? $themeColors['LRA'];
@endphp

<div class="bg-white rounded-xl shadow-sm border {{ $theme['borderColor'] }} flex flex-col overflow-hidden h-full">
    {{-- Card Header --}}
    <div class="p-4 flex items-center gap-4">
        <div class="p-3 rounded-xl {{ $theme['iconBg'] }} {{ $theme['iconText'] }}">
            <x-dynamic-component :component="$icon" class="h-10 w-10" />
        </div>
        <div>
            <h3 class="font-extrabold text-lg text-gray-800 leading-tight">{{ $title }}</h3>
            <p class="text-[10px] text-gray-500 leading-tight mt-0.5">{{ $subtitle }}</p>
        </div>
    </div>

    {{-- Items List --}}
    <div class="flex-grow">
        @if($data->isEmpty())
            <div class="p-10 text-center text-gray-400">
                <x-heroicon-o-inbox class="h-10 w-10 mx-auto opacity-20" />
                <p class="text-xs mt-2 italic">Belum ada data</p>
            </div>
        @else
            <table class="w-full text-[10px]">
                <thead class="{{ $theme['headerBg'] }} text-white font-bold">
                    <tr>
                        <th class="px-2 py-1.5 text-center w-8 border-r border-white/20">No</th>
                        <th class="px-2 py-1.5 text-center border-r border-white/20 uppercase">SIPD</th>
                        <th class="px-2 py-1.5 text-center border-r border-white/20 uppercase">BLUD</th>
                        <th class="px-2 py-1.5 text-center uppercase">Hasil Validasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($data as $index => $item)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-2 py-3 text-center font-bold text-gray-500 border-r border-gray-50">{{ $index + 1 }}</td>
                            
                            {{-- SIPD column --}}
                            <td class="px-3 py-3 border-r border-gray-50">
                                <div class="space-y-1">
                                    <div class="flex items-start gap-1.5 text-[#3498db] font-semibold">
                                        <x-heroicon-s-document-text class="h-4 w-4 flex-shrink-0" />
                                        <span class="truncate w-32 tracking-tighter" title="{{ basename($item->file_lra_sipd ?? $item->file_lo_sipd ?? $item->file_neraca_sipd) }}">
                                            {{ basename($item->file_lra_sipd ?? $item->file_lo_sipd ?? $item->file_neraca_sipd ?? 'N/A') }}
                                        </span>
                                    </div>
                                    <div class="flex items-center gap-1 font-bold {{ $item->status_sipd === 'Error' ? 'text-red-500' : 'text-green-600' }}">
                                        <x-heroicon-s-check-circle class="h-3 w-3" />
                                        <span class="text-[9px]">Data SIPD Lengkap</span>
                                    </div>
                                    <div class="text-[9px] text-gray-400 font-medium pl-4">• {{ $item->updated_at->diffForHumans() }}</div>
                                </div>
                            </td>

                            {{-- BLUD column --}}
                            <td class="px-3 py-3 border-r border-gray-50">
                                <div class="space-y-1">
                                    <div class="flex items-start gap-1.5 text-[#3498db] font-semibold">
                                        <x-heroicon-s-document-text class="h-4 w-4 flex-shrink-0" />
                                        <span class="truncate w-32 tracking-tighter" title="{{ basename($item->file_lra_blud ?? $item->file_lo_blud ?? $item->file_neraca_blud) }}">
                                            {{ basename($item->file_lra_blud ?? $item->file_lo_blud ?? $item->file_neraca_blud ?? 'N/A') }}
                                        </span>
                                    </div>
                                    <div class="flex items-center gap-1 font-bold {{ $item->status_blud === 'Error' ? 'text-red-500' : 'text-green-600' }}">
                                        <x-heroicon-s-check-circle class="h-3 w-3" />
                                        <span class="text-[9px]">Data BLUD Lengkap</span>
                                    </div>
                                    <div class="text-[9px] text-gray-400 font-medium pl-4">• {{ $item->updated_at->diffForHumans() }}</div>
                                </div>
                            </td>

                            {{-- Result column --}}
                            <td class="px-2 py-3 bg-gray-50/30">
                                <div class="flex flex-col items-center justify-center gap-3">
                                    @if($item->status === 'Selesai' || $item->status === 'Siap Konsolidasi')
                                        <div class="flex items-center gap-1 text-green-600 font-extrabold uppercase tracking-tight text-[9px]">
                                            <x-heroicon-s-check-circle class="h-4 w-4" />
                                            <span>Selesai</span>
                                        </div>
                                    @else
                                        <div class="flex items-center gap-1 text-orange-500 font-extrabold uppercase tracking-tight text-[9px]">
                                            <x-heroicon-s-clock class="h-4 w-4" />
                                            <span>Pending</span>
                                        </div>
                                    @endif

                                    <button wire:click="runRevalidate({{ $item->id }})" class="flex items-center gap-1 text-orange-500 font-bold hover:underline">
                                        <x-heroicon-m-arrow-path class="h-3 w-3" />
                                        <span class="text-[9px]">Cek Ulang</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    {{-- Footer --}}
    <div class="p-4">
        @php
            $slug = match($type) {
                'LRA' => 'import-data-laporans',
                'LO' => 'import-data-laporan-los',
                'Neraca' => 'import-data-laporan-neracas',
                default => ''
            };
            $route = "filament.akuntansi.resources.{$slug}.index";
        @endphp
        <a href="{{ route($route) }}" class="flex items-center justify-center gap-2 py-2 px-4 rounded-lg border {{ $theme['btnOutline'] }} text-[10px] font-extrabold transition-all hover:bg-gray-50">
            <x-heroicon-m-document-text class="h-4 w-4" />
            LIHAT SEMUA VALIDASI {{ $type }}
        </a>
    </div>
</div>

