<table>
    <thead>
        <tr>
            <th colspan="10" style="text-align: center; font-size: 14pt; font-weight: bold;">PEMERINTAH PROVINSI JAWA BARAT</th>
        </tr>
        <tr>
            <th colspan="10" style="text-align: center; font-size: 16pt; font-weight: bold;">LAPORAN KONSOLIDASI LO</th>
        </tr>
        <tr>
            <th colspan="10" style="text-align: center; font-size: 14pt; font-weight: bold;">UPTD LABORATORIUM ESDM</th>
        </tr>
        <tr>
            <th colspan="10" style="text-align: center; font-size: 12pt;">Periode: {{ $periode->tahun }} - {{ $periode->jenis_periode }}</th>
        </tr>
        <tr></tr>
        <tr>
            <th rowspan="2" style="background-color: #f3f4f6; border: 1px solid #000000; text-align: center; vertical-align: middle; font-weight: bold;">Kode Rekening</th>
            <th rowspan="2" style="background-color: #f3f4f6; border: 1px solid #000000; text-align: center; vertical-align: middle; font-weight: bold;">Nama Rekening</th>
            <th colspan="2" style="background-color: #f3f4f6; border: 1px solid #000000; text-align: center; font-weight: bold;">SIPD</th>
            <th colspan="2" style="background-color: #f3f4f6; border: 1px solid #000000; text-align: center; font-weight: bold;">BLUD</th>
            <th colspan="2" style="background-color: #f3f4f6; border: 1px solid #000000; text-align: center; font-weight: bold;">KONSOLIDASI</th>
            <th rowspan="2" style="background-color: #f3f4f6; border: 1px solid #000000; text-align: center; vertical-align: middle; font-weight: bold;">Lebih/(Kurang)</th>
            <th rowspan="2" style="background-color: #f3f4f6; border: 1px solid #000000; text-align: center; vertical-align: middle; font-weight: bold;">%</th>
        </tr>
        <tr>
            <th style="background-color: #f3f4f6; border: 1px solid #000000; text-align: center; font-weight: bold;">Anggaran</th>
            <th style="background-color: #f3f4f6; border: 1px solid #000000; text-align: center; font-weight: bold;">Realisasi</th>
            <th style="background-color: #f3f4f6; border: 1px solid #000000; text-align: center; font-weight: bold;">Anggaran</th>
            <th style="background-color: #f3f4f6; border: 1px solid #000000; text-align: center; font-weight: bold;">Realisasi</th>
            <th style="background-color: #f3f4f6; border: 1px solid #000000; text-align: center; font-weight: bold;">Anggaran</th>
            <th style="background-color: #f3f4f6; border: 1px solid #000000; text-align: center; font-weight: bold;">Realisasi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $row)
        <tr>
            <td style="border: 1px solid #000000;">{{ $row->kode_rekening }}</td>
            <td style="border: 1px solid #000000;">{{ $row->nama_rekening }}</td>
            <td style="border: 1px solid #000000; text-align: right;">{{ $row->anggaran_sipd }}</td>
            <td style="border: 1px solid #000000; text-align: right;">{{ $row->realisasi_sipd }}</td>
            <td style="border: 1px solid #000000; text-align: right;">{{ $row->anggaran_blud }}</td>
            <td style="border: 1px solid #000000; text-align: right;">{{ $row->realisasi_blud }}</td>
            <td style="border: 1px solid #000000; text-align: right; font-weight: bold;">{{ $row->anggaran_total }}</td>
            <td style="border: 1px solid #000000; text-align: right; font-weight: bold;">{{ $row->realisasi_total }}</td>
            <td style="border: 1px solid #000000; text-align: right;">{{ $row->lebih_kurang }}</td>
            <td style="border: 1px solid #000000; text-align: center;">{{ $row->persentase }}%</td>
        </tr>
        @endforeach
    </tbody>
</table>
