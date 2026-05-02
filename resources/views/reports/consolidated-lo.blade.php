<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Konsolidasi LO</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            @page { margin: 1cm; size: landscape; }
            body { background: white; }
            .no-print { display: none; }
            #print-area { width: 100%; border: none; }
        }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid black; padding: 4px 8px; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .font-bold { font-weight: bold; }
        .uppercase { text-transform: uppercase; }
    </style>
</head>
<body class="bg-gray-100 p-4 md:p-10">
    <div class="max-w-7xl mx-auto bg-white p-8 shadow-lg border border-gray-200" id="print-area">
        <div class="text-center mb-6 pb-2">
            <h1 class="text-lg font-bold uppercase tracking-wider">PEMERINTAH PROVINSI JAWA BARAT</h1>
            <h2 class="text-xl font-bold uppercase tracking-wide">LAPORAN KONSOLIDASI LO</h2>
            <h3 class="text-lg font-bold uppercase tracking-normal">UPTD LABORATORIUM ESDM</h3>
            <p class="text-md font-medium mt-1">Periode: {{ $periode->tahun }} - {{ $periode->jenis_periode }}</p>
            <div class="border-b-2 border-black mt-4"></div>
            <div class="border-b-1 border-black mt-0.5"></div>
        </div>

        <table class="w-full text-xs">
            <thead>
                <tr class="bg-gray-50">
                    <th rowspan="2" class="border border-black p-2 font-bold text-center align-middle">Nama Rekening</th>
                    <th colspan="2" class="border border-black p-1 font-bold text-center uppercase tracking-tighter">SIPD</th>
                    <th colspan="2" class="border border-black p-1 font-bold text-center uppercase tracking-tighter">BLUD</th>
                    <th colspan="2" class="border border-black p-1 font-bold text-center uppercase tracking-tighter">KONSOLIDASI</th>
                    <th rowspan="2" class="border border-black p-2 font-bold text-center align-middle">Lebih/(Kurang)</th>
                    <th rowspan="2" class="border border-black p-2 font-bold text-center align-middle">%</th>
                </tr>
                <tr class="bg-gray-50">
                    <th class="border border-black p-1 text-center font-semibold">Anggaran</th>
                    <th class="border border-black p-1 text-center font-semibold">Realisasi</th>
                    <th class="border border-black p-1 text-center font-semibold">Anggaran</th>
                    <th class="border border-black p-1 text-center font-semibold">Realisasi</th>
                    <th class="border border-black p-1 text-center font-semibold">Anggaran</th>
                    <th class="border border-black p-1 text-center font-semibold">Realisasi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $row)
                @php
                    $lowerName = trim(strtolower($row->nama_rekening));
                    if ($lowerName === 'uraian') continue;
                @endphp
                <tr class="hover:bg-gray-50">
                    <td class="border border-black px-2 py-1 leading-tight">{{ $row->nama_rekening }}</td>
                    <td class="border border-black px-2 py-1 text-right">{{ number_format($row->anggaran_sipd, 0, ',', '.') }}</td>
                    <td class="border border-black px-2 py-1 text-right">{{ number_format($row->realisasi_sipd, 0, ',', '.') }}</td>
                    <td class="border border-black px-2 py-1 text-right">{{ number_format($row->anggaran_blud, 0, ',', '.') }}</td>
                    <td class="border border-black px-2 py-1 text-right">{{ number_format($row->realisasi_blud, 0, ',', '.') }}</td>
                    <td class="border border-black px-2 py-1 text-right font-bold">{{ number_format($row->anggaran_total, 0, ',', '.') }}</td>
                    <td class="border border-black px-2 py-1 text-right font-bold">{{ number_format($row->realisasi_total, 0, ',', '.') }}</td>
                    <td class="border border-black px-2 py-1 text-right {{ $row->lebih_kurang < 0 ? 'text-red-700' : '' }}">
                        {{ number_format($row->lebih_kurang, 0, ',', '.') }}
                    </td>
                    <td class="border border-black px-2 py-1 text-center">{{ number_format($row->persentase, 2, ',', '.') . '%' }}</td>
                </tr>
                @endforeach

                {{-- Baris Uraian di bagian paling bawah sesuai permintaan --}}
                <tr class="hover:bg-gray-50">
                    <td class="border border-black px-2 py-1 leading-tight">Uraian</td>
                    <td class="border border-black px-2 py-1"></td>
                    <td class="border border-black px-2 py-1"></td>
                    <td class="border border-black px-2 py-1"></td>
                    <td class="border border-black px-2 py-1"></td>
                    <td class="border border-black px-2 py-1"></td>
                    <td class="border border-black px-2 py-1"></td>
                    <td class="border border-black px-2 py-1"></td>
                    <td class="border border-black px-2 py-1"></td>
                </tr>
            </tbody>
        </table>

        <div class="mt-10 flex justify-end no-print">
            <div class="w-1/3 text-center text-sm">
                <p>Bandung, {{ now()->translatedFormat('d F Y') }}</p>
                <p class="mb-24 mt-2 font-medium">Kepala UPTD,</p>
                <p class="font-bold border-b border-black inline-block px-8">(.......................................)</p>
                <p class="mt-1">NIP. .................................</p>
            </div>
        </div>
    </div>

    <div class="fixed bottom-5 right-5 no-print">
        <button onclick="window.print()" class="bg-red-600 text-white px-6 py-2 rounded-full shadow-lg hover:bg-red-700 transition">
            Klik untuk Cetak / Save PDF
        </button>
    </div>

    <script>
        // Otomatis buka dialog print saat halaman dimuat
        window.onload = function() {
            // setTimeout agar tailwind selesai merender via CDN
            setTimeout(() => {
                window.print();
            }, 500);
        }
    </script>
</body>
</html>
