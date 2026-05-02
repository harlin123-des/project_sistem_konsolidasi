<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Konsolidasi LRA</title>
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
        <div class="text-center mb-8 border-b-2 border-black pb-4">
            <h1 class="text-xl font-bold uppercase">PEMERINTAH PROVINSI JAWA BARAT</h1>
            <h2 class="text-2xl font-bold uppercase">LAPORAN KONSOLIDASI LRA</h2>
            <h3 class="text-xl font-bold uppercase">UPTD LABORATORIUM ESDM</h3>
            <p class="text-lg font-semibold mt-2">Periode: {{ $periode->tahun }} - {{ $periode->jenis_periode }}</p>
        </div>

        <table class="text-sm">
            <thead>
                <tr class="bg-gray-100">
                    <th rowspan="2">Kode Rekening</th>
                    <th rowspan="2">Nama Rekening</th>
                    <th colspan="2">SIPD</th>
                    <th colspan="2">BLUD</th>
                    <th colspan="2">KONSOLIDASI</th>
                    <th rowspan="2">Lebih/(Kurang)</th>
                    <th rowspan="2">%</th>
                </tr>
                <tr class="bg-gray-100">
                    <th class="text-xs">Anggaran</th>
                    <th class="text-xs">Realisasi</th>
                    <th class="text-xs">Anggaran</th>
                    <th class="text-xs">Realisasi</th>
                    <th class="text-xs">Anggaran</th>
                    <th class="text-xs">Realisasi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $row)
                <tr>
                    <td class="font-mono">{{ $row->kode_rekening }}</td>
                    <td>{{ $row->nama_rekening }}</td>
                    <td class="text-right">{{ number_format($row->anggaran_sipd, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($row->realisasi_sipd, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($row->anggaran_blud, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($row->realisasi_blud, 0, ',', '.') }}</td>
                    <td class="text-right font-bold">{{ number_format($row->anggaran_total, 0, ',', '.') }}</td>
                    <td class="text-right font-bold">{{ number_format($row->realisasi_total, 0, ',', '.') }}</td>
                    <td class="text-right {{ $row->lebih_kurang < 0 ? 'text-red-600' : '' }}">
                        {{ number_format($row->lebih_kurang, 0, ',', '.') }}
                    </td>
                    <td class="text-center">{{ $row->persentase }}%</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-12 flex justify-end">
            <div class="text-center">
                <p>Bandung, {{ now()->translatedFormat('d F Y') }}</p>
                <p class="mb-20">Kepala UPTD,</p>
                <p class="font-bold underline">(.......................................)</p>
                <p>NIP. .................................</p>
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
