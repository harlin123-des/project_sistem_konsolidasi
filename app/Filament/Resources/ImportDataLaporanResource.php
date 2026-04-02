<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ImportDataLaporanResource\Pages;
use App\Filament\Resources\ImportDataLaporanResource\RelationManagers;
use App\Models\ImportDataLaporan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Enums\FiltersLayout;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

//tambahan
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;

class ImportDataLaporanResource extends Resource
{
    protected static ?string $model = ImportDataLaporan::class;
    // TAMBAHAN SUPAYA TIDAK ADA S DI NAMA MENU
    // Atur label sidebar
    protected static ?string $navigationLabel = 'Import Data Laporan';

    // Atur label tunggal
    protected static ?string $label = 'Import Data Laporan';

    // Atur label jamak (judul halaman list)
    protected static ?string $pluralLabel = 'Import Data Laporan';

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    // tambahan buat grup masterdata
    protected static ?string $navigationGroup = 'Data Proses';

    //fungsi untuk membatasi akses berdasarkan role
    public static function canViewAny(): bool
    {
        // Hanya izinkan jika role user adalah 'akuntansi'
        return auth()->user()->role === 'akuntansi';
    }

    public static function form(Form $form): Form
    {
        return $form
        ->schema([
           // SEKSI ATAS: Informasi Dasar
            Forms\Components\Section::make('Informasi Laporan')
                ->columns(3)
                ->schema([
                    Forms\Components\Select::make('periode_id')
                        ->label('Periode Laporan')
                        ->options(function () {
                          // Di dalam options Select periode_id
                            return \App\Models\Periode::all()->mapWithKeys(function ($item) {
                                return [
                                    // Ganti bagian ini:
                                    $item->id => "{$item->tahun} - {$item->jenis_periode} (Ke-{$item->periode_ke})"
                                ];
                            })->toArray();
                        })
                        ->searchable()
                        ->required()
                        ->placeholder('Pilih Tahun dan Tahapan Periode...'),

        Select::make('jenis_sistem')
            ->label('Jenis Sistem')
            ->options([
                'BLUD' => 'BLUD',
                'SIPD' => 'SIPD',
            ])
            ->required(),

            //yang diubah jadi status yang otomatis berubah saat file diupload hari inii 17 maret 2026
            Select::make('status')
            ->options([
            'Draft' => 'Draft',
            'Siap Validasi' => 'Siap Validasi',
            ])
            ->disabled() // User tidak bisa klik/ubah
            ->dehydrated() // Tetap tersimpan ke database saat disave
            ->default('Draft'),
        ]),
            // SEKSI BAWAH: Unggah Berkas Laporan
            Forms\Components\Section::make('Unggah Berkas Laporan')
                ->description('Pastikan format file adalah .xlsx (Excel)')
                ->columns(2) // File diatur berdampingan
                ->schema([
                    FileUpload::make('file_lra')->label('File LRA (Laporan Realisasi Anggaran)'),
                    FileUpload::make('file_lo')->label('File LO (Laporan Operasional)'),
                    FileUpload::make('file_lak')->label('File LAK (Laporan Arus Kas)'),
                    FileUpload::make('file_lpsal')->label('File LPSAL'),
                    FileUpload::make('file_neraca')->label('File Neraca'),
                    FileUpload::make('file_lpe')->label('File LPE'),
                    FileUpload::make('file_calk')->label('File CALK')->columnSpanFull(),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
           // 1. Kembalikan kolom periode yang berdiri sendiri
           Tables\Columns\TextColumn::make('periodeRelasi.tahun') // Tetap pemicu utamanya adalah tahun
            ->label('Periode Laporan')
           ->description(fn ($record) => 
                // Menambahkan tanda ? setelah periodeRelasi
                $record->periodeRelasi?->jenis_periode . " Ke-" . $record->periodeRelasi?->ke ?? 'Periode tidak ditemukan'
            )
            ->sortable()
            ->searchable()
            ->color('primary')
            ->weight('bold'),

            TextColumn::make('jenis_sistem')
            ->badge()
                    ->color(fn ($state) => match ($state) {
                    'BLUD' => 'success',
                    'SIPD' => 'warning',
                }),
           // --- GABUNGKAN SEMUA FILE KE SATU KOLOM INI ---
           // 2. Gunakan kolom 'id' atau kolom lain yang tersembunyi sebagai wadah berkas
            Tables\Columns\TextColumn::make('created_at')
    ->label('Berkas Laporan')
    ->html() // PENTING: Mengizinkan tag HTML agar baris baru (<br>) berfungsi
    ->formatStateUsing(function ($record) {
        $files = [];
        // Gunakan basename() agar yang tampil hanya nama filenya saja, bukan path lengkapnya
        if ($record->file_lra) $files[] = "📄 LRA: " . basename($record->file_lra);
        if ($record->file_lo) $files[] = "📄 LO: " . basename($record->file_lo);
        if ($record->file_lak) $files[] = "📄 LAK: " . basename($record->file_lak);
        if ($record->file_lpsal) $files[] = "📄 LPSAL: " . basename($record->file_lpsal);
        if ($record->file_neraca) $files[] = "📄 Neraca: " . basename($record->file_neraca);
        if ($record->file_lpe) $files[] = "📄 LPE: " . basename($record->file_lpe);
        if ($record->file_calk) $files[] = "📄 CALK: " . basename($record->file_calk);
        
        // Gabungkan array menjadi satu string teks dengan pemisah baris baru <br>
        if (count($files) > 0) {
            return new \Illuminate\Support\HtmlString(implode('<br>', $files));
        }

        return '<span class="text-gray-400 italic">Tidak ada berkas</span>';
    }),
            // yang diubah jadi status yang otomatis berubah saat file diupload hari inii 17 maret 2026
            //TextColumn::make('status')->badge(),
            TextColumn::make('status')
            ->badge()
            ->color(fn (string $state): string => match ($state) {
                'Siap Validasi' => 'success', // Jadi Hijau
                'Draft' => 'gray',           // Jadi Abu-abu
                default => 'warning',
            })
            ->icon(fn (string $state): string => match ($state) {
                'Siap Validasi' => 'heroicon-m-check-circle',
                'Draft' => 'heroicon-m-pencil-square',
                default => 'heroicon-m-question-mark-circle',
            }),

            // 3. Kolom tambahan untuk menunjukkan jumlah file yang sudah diupload yang diubah 
           Tables\Columns\TextColumn::make('total_data')
            ->label('Kelengkapan')
            ->alignCenter()
            ->getStateUsing(function ($record) {
                $files = ['file_lra', 'file_lo', 'file_lak', 'file_lpsal', 'file_neraca', 'file_lpe', 'file_calk'];
                $count = 0;
                foreach ($files as $field) {
                    if ($record->$field) $count++;
                }
                return "$count / 7 Berkas"; // Format 3 / 7 Berkas
            })
            ->badge() // Membuat tampilan seperti kapsul/tombol
            ->color(fn (string $state): string => 
                str_contains($state, '7 / 7') ? 'success' : 'warning'
            )
            ->description('File terunggah', position: 'above') 
            ->weight('bold'),
            ])
// yang diubah sampai atas weight bold

             ->filters([
                Tables\Filters\SelectFilter::make('periode')
                    ->label('Filter Periode')
                    ->options(function () {
                        // Ambil data periode dari database untuk dropdown filter
                        return \App\Models\Periode::pluck('tahun', 'id')->toArray();
                    }),      
                Tables\Filters\SelectFilter::make('jenis_sistem')
                    ->options([
                        'SIPD' => 'SIPD',
                        'BLUD' => 'BLUD',
                    ]),
            ])

            ->filters([
                Tables\Filters\SelectFilter::make('tahun')
                    ->options([
                        '2024' => '2024',
                        '2025' => '2025',
                        '2026' => '2026',
                    ]),      
                Tables\Filters\SelectFilter::make('jenis_sistem')
                    ->options([
                        'SIPD' => 'SIPD',
                        'BLUD' => 'BLUD',
                    ]),
            ])
        // 2. Kunci utama: Mengatur Layout filter agar tampil di atas konten
        ->filtersLayout(FiltersLayout::AboveContent) 
        // 3. Mengatur kolom filter agar sejajar (Tombol + Tahun + Status)
        ->filtersFormColumns(3)
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListImportDataLaporans::route('/'),
            'create' => Pages\CreateImportDataLaporan::route('/create'),
            'edit' => Pages\EditImportDataLaporan::route('/{record}/edit'),
        ];
    }
}
