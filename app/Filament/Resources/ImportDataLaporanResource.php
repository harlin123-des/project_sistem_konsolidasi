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
    protected static ?string $navigationLabel = 'Import Data Laporan LRA';
    protected static ?int $navigationSort = 1;

    // Atur label tunggal
    protected static ?string $label = 'Import Data Laporan LRA';

    // Atur label jamak (judul halaman list)
    protected static ?string $pluralLabel = 'Import Data Laporan LRA';

    protected static ?string $navigationIcon = 'heroicon-o-cloud-arrow-up';

    protected static ?string $navigationGroup = 'Data Proses';

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()?->role === 'akuntansi';
    }

    public static function canAccess(): bool
    {
        return auth()->user()?->role === 'akuntansi';
    }

    public static function form(Form $form): Form
    {
        return $form
        ->schema([
            Forms\Components\Section::make('Informasi Dasar')
                ->columns(2)
                ->schema([
                    Forms\Components\Select::make('periode_id')
                        ->label('Periode Laporan')
                        ->options(fn () => \App\Models\Periode::all()->mapWithKeys(fn ($p) => [
                            $p->id => "{$p->tahun} - {$p->jenis_periode} (Ke-{$p->periode_ke})"
                        ]))
                        ->required()
                        ->searchable()
                        ->placeholder('Pilih Tahun dan Tahapan Periode...'),

                    Forms\Components\Select::make('tipe_laporan')
                        ->label('Jenis Laporan')
                        ->options([
                            'lra' => 'Laporan Realisasi Anggaran (LRA)',
                            'lo' => 'Laporan Operasional (LO)',
                            'neraca' => 'Neraca',
                            'lak' => 'Laporan Arus Kas (LAK)',
                            'lpsal' => 'Laporan Perubahan SAL (LPSAL)',
                            'lpe' => 'Laporan Perubahan Ekuitas (LPE)',
                            'calk' => 'Catatan atas Laporan Keuangan (CALK)'
                        ])
                        ->default('lra')
                        ->required()
                        ->reactive()
                        ->afterStateUpdated(fn (callable $set) => $set('status', 'Draft')),
                    
                    Forms\Components\TextInput::make('status')
                        ->label('Status Konsolidasi')
                        ->disabled()
                        ->default('Draft')
                        ->dehydrated(),
                ]),

    Forms\Components\Grid::make(2)
                ->schema([
                    // SEKSI SIPD
                    Forms\Components\Section::make('Berkas SIPD')
                        ->description('Unggah laporan dari sistem SIPD')
                        ->columnSpan(1)
                        ->schema([
                            // LRA
                            FileUpload::make('file_lra_sipd')
                                ->label('LRA SIPD')
                                ->disk('public')
                                ->directory('imports')
                                ->visible(fn ($get) => $get('tipe_laporan') === 'lra'),
                            
                            // NERACA
                            FileUpload::make('file_neraca_sipd')
                                ->label('Neraca SIPD')
                                ->disk('public')
                                ->directory('imports')
                                ->visible(fn ($get) => $get('tipe_laporan') === 'neraca'),

                            // LO
                            FileUpload::make('file_lo_sipd')
                                ->label('LO SIPD')
                                ->disk('public')
                                ->directory('imports')
                                ->visible(fn ($get) => $get('tipe_laporan') === 'operasional'),

                            // LAK
                            FileUpload::make('file_lak_sipd')
                                ->label('LAK SIPD')
                                ->disk('public')
                                ->directory('imports')
                                ->visible(fn ($get) => $get('tipe_laporan') === 'lak'),

                            // LPSAL
                            FileUpload::make('file_lpsal_sipd')
                                ->label('LPSAL SIPD')
                                ->disk('public')
                                ->directory('imports')
                                ->visible(fn ($get) => $get('tipe_laporan') === 'lpsal'),

                            // LPE
                            FileUpload::make('file_lpe_sipd')
                                ->label('LPE SIPD')
                                ->disk('public')
                                ->directory('imports')
                                ->visible(fn ($get) => $get('tipe_laporan') === 'perubahan_ekuitas'),

                            // CALK
                            FileUpload::make('file_calk_sipd')
                                ->label('CALK SIPD')
                                ->disk('public')
                                ->directory('imports')
                                ->visible(fn ($get) => $get('tipe_laporan') === 'calk'),

                            Forms\Components\Placeholder::make('status_sipd_view')
                                ->label('Status Validasi SIPD')
                                ->content(fn ($record) => $record?->status_sipd ?? 'Draft'),
                        ])
                        ->visible(fn (callable $get) => $get('tipe_laporan')),

                    // SEKSI BLUD
                    Forms\Components\Section::make('Berkas BLUD')
                        ->description('Unggah laporan dari sistem BLUD')
                        ->columnSpan(1)
                        ->schema([
                            // LRA
                            FileUpload::make('file_lra_blud')
                                ->label('LRA BLUD')
                                ->disk('public')
                                ->directory('imports')
                                ->visible(fn ($get) => $get('tipe_laporan') === 'lra'),
                            
                            // NERACA
                            FileUpload::make('file_neraca_blud')
                                ->label('Neraca BLUD')
                                ->disk('public')
                                ->directory('imports')
                                ->visible(fn ($get) => $get('tipe_laporan') === 'neraca'),

                            // LO
                            FileUpload::make('file_lo_blud')
                                ->label('LO BLUD')
                                ->disk('public')
                                ->directory('imports')
                                ->visible(fn ($get) => $get('tipe_laporan') === 'operasional'),

                            // LAK
                            FileUpload::make('file_lak_blud')
                                ->label('LAK BLUD')
                                ->disk('public')
                                ->directory('imports')
                                ->visible(fn ($get) => $get('tipe_laporan') === 'lak'),

                            // LPSAL
                            FileUpload::make('file_lpsal_blud')
                                ->label('LPSAL BLUD')
                                ->disk('public')
                                ->directory('imports')
                                ->visible(fn ($get) => $get('tipe_laporan') === 'lpsal'),

                            // LPE
                            FileUpload::make('file_lpe_blud')
                                ->label('LPE BLUD')
                                ->disk('public')
                                ->directory('imports')
                                ->visible(fn ($get) => $get('tipe_laporan') === 'perubahan_ekuitas'),

                            // CALK
                            FileUpload::make('file_calk_blud')
                                ->label('CALK BLUD')
                                ->disk('public')
                                ->directory('imports')
                                ->visible(fn ($get) => $get('tipe_laporan') === 'calk'),

                            Forms\Components\Placeholder::make('status_blud_view')
                                ->label('Status Validasi BLUD')
                                ->content(fn ($record) => $record?->status_blud ?? 'Draft'),
                        ])
                        ->visible(fn (callable $get) => $get('tipe_laporan')),
                ]),
            ]);

    }

    protected static function getSipdFileField($tipe) {
        $map = [
            'lra' => 'file_lra_sipd',
            'neraca' => 'file_neraca_sipd',
            'lo' => 'file_lo_sipd',
            'lak' => 'file_lak_sipd',
            'lpsal' => 'file_lpsal_sipd',
            'lpe' => 'file_lpe_sipd',
            'calk' => 'file_calk_sipd',
        ];
        return $map[$tipe] ?? 'file_lra_sipd';
    }

    protected static function getBludFileField($tipe) {
        $map = [
            'lra' => 'file_lra_blud',
            'neraca' => 'file_neraca_blud',
            'lo' => 'file_lo_blud',
            'lak' => 'file_lak_blud',
            'lpsal' => 'file_lpsal_blud',
            'lpe' => 'file_lpe_blud',
            'calk' => 'file_calk_blud',
        ];
        return $map[$tipe] ?? 'file_lra_blud';
    }

    protected static function getReportLabel($tipe) {
        $map = [
            'lra' => 'LRA',
            'neraca' => 'Neraca',
            'lo' => 'LO',
            'lak' => 'LAK',
            'lpsal' => 'LPSAL',
            'lpe' => 'LPE',
            'calk' => 'CALK',
        ];
        return $map[$tipe] ?? 'Laporan';
    }

    public static function getEloquentQuery(): Builder
    {
        // Hanya tampilkan data yang belum divalidasi (Draft)
        return parent::getEloquentQuery()
            ->where('status', 'Draft');
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('periodeRelasi.tahun')
                    ->label('Periode')
                    ->description(fn ($record) => $record->periodeRelasi?->jenis_periode . " Ke-" . $record->periodeRelasi?->periode_ke)
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Waktu Terakhir')
                    ->dateTime('d M Y, H:i')
                    ->description(fn ($record) => $record->updated_at->diffForHumans())
                    ->sortable()
                    ->color('gray'),

                Tables\Columns\TextColumn::make('tipe_laporan')
                    ->label('Jenis Laporan')
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'lra' => 'Laporan Realisasi Anggaran',
                        'neraca' => 'Neraca',
                        'operasional' => 'Laporan Operasional',
                        'perubahan_ekuitas' => 'Laporan Perubahan Ekuitas',
                        'calk' => 'Catatan Atas Laporan Keuangan',
                        default => $state,
                    })
                    ->badge()
                    ->color('primary')
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('file_sipd_dynamic')
                    ->label('File SIPD')
                    ->getStateUsing(fn ($record) => $record->{self::getSipdFileField($record->tipe_laporan ?? 'lra')} ? basename($record->{self::getSipdFileField($record->tipe_laporan ?? 'lra')}) : '-')
                    ->icon(fn ($record) => $record->{self::getSipdFileField($record->tipe_laporan ?? 'lra')} ? 'heroicon-o-document-text' : null)
                    ->color('gray'),

                Tables\Columns\TextColumn::make('file_blud_dynamic')
                    ->label('File BLUD')
                    ->getStateUsing(fn ($record) => $record->{self::getBludFileField($record->tipe_laporan ?? 'lra')} ? basename($record->{self::getBludFileField($record->tipe_laporan ?? 'lra')}) : '-')
                    ->icon(fn ($record) => $record->{self::getBludFileField($record->tipe_laporan ?? 'lra')} ? 'heroicon-o-document-text' : null)
                    ->color('gray'),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->formatStateUsing(fn (string $state) => $state === 'Draft' ? 'Draft' : '')
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        'Draft' => 'gray',
                        default => 'success',
                    })
                    ->icon(fn (string $state) => match ($state) {
                        'Draft' => null,
                        default => 'heroicon-m-check-badge',
                    }),

                Tables\Columns\TextColumn::make('kelengkapan')
                    ->getStateUsing(function ($record) {
                        $sipdFile = self::getSipdFileField($record->tipe_laporan);
                        $bludFile = self::getBludFileField($record->tipe_laporan);
                        $count = 0;
                        if ($record->{$sipdFile}) $count++;
                        if ($record->{$bludFile}) $count++;
                        $label = match ($record->tipe_laporan) {
                            'lra' => 'LRA',
                            'neraca' => 'Neraca',
                            'operasional' => 'LO',
                            'perubahan_ekuitas' => 'LPE',
                            'calk' => 'CALK',
                            default => 'Laporan',
                        };
                        return "$count / 2 Berkas ({$label})";
                    })
                    ->badge()
                    ->color(fn ($state) => str_contains($state, '2 / 2') ? 'success' : 'warning'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('periode_id')
                    ->label('Filter Periode')
                    ->relationship('periodeRelasi', 'tahun'),
            ])
            ->actions([
                Tables\Actions\Action::make('validate')
                    ->label('PROSES VALIDASI')
                    ->icon('heroicon-o-magnifying-glass')
                    ->color('warning')
                    ->action(function ($record) {
                        self::runValidation($record);
                        return redirect()->to(\App\Filament\Resources\ValidasiLaporanResource::getUrl() . '?activeTab=lra');
                    }),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function runValidation(ImportDataLaporan $record): void
    {
        // Optimasi: Tambah waktu eksekusi untuk data besar (8000+ mapping)
        set_time_limit(300);

        try {
            // Update status ke Proses Validasi
            $record->update(['status' => 'Proses Validasi']);

            $errorsSipd = [];
            $errorsBlud = [];

            // 1 & 2. Proses SIPD & BLUD berdasarkan tipe_laporan
            if ($record->tipe_laporan === 'lo') {
                // --- PROSES LO ---
                if ($record->file_lo_sipd) {
                    \App\Models\SipdLo::where('periode_id', $record->periode_id)->delete();
                    $sipdImport = new \App\Imports\SipdLoExcelImport($record->periode_id);
                    \Maatwebsite\Excel\Facades\Excel::import($sipdImport, storage_path('app/public/' . $record->file_lo_sipd));
                    $errorsSipd = array_unique($sipdImport->importErrors);
                    $record->update(['status_sipd' => 'Valid']);
                }
                if ($record->file_lo_blud) {
                    \App\Models\BludLo::where('periode_id', $record->periode_id)->delete();
                    $bludImport = new \App\Imports\BludLoExcelImport($record->periode_id);
                    \Maatwebsite\Excel\Facades\Excel::import($bludImport, storage_path('app/public/' . $record->file_lo_blud));
                    $errorsBlud = array_unique($bludImport->importErrors);
                    $record->update(['status_blud' => 'Valid']);
                }
                $jenisLaporanStr = 'LO';
            } elseif ($record->tipe_laporan === 'neraca') {
                // --- PROSES NERACA ---
                if ($record->file_neraca_sipd) {
                    \App\Models\SipdNeraca::where('periode_id', $record->periode_id)->delete();
                    $sipdImport = new \App\Imports\SipdNeracaExcelImport($record->periode_id);
                    \Maatwebsite\Excel\Facades\Excel::import($sipdImport, storage_path('app/public/' . $record->file_neraca_sipd));
                    $errorsSipd = array_unique($sipdImport->importErrors);
                    $record->update(['status_sipd' => 'Valid']);
                }
                if ($record->file_neraca_blud) {
                    \App\Models\BludNeraca::where('periode_id', $record->periode_id)->delete();
                    $bludImport = new \App\Imports\BludNeracaExcelImport($record->periode_id);
                    \Maatwebsite\Excel\Facades\Excel::import($bludImport, storage_path('app/public/' . $record->file_neraca_blud));
                    $errorsBlud = array_unique($bludImport->importErrors);
                    $record->update(['status_blud' => 'Valid']);
                }
                $jenisLaporanStr = 'Neraca';
            } elseif ($record->tipe_laporan === 'lak') {
                // --- PROSES LAK ---
                if ($record->file_lak_sipd) {
                    \App\Models\SipdLak::where('periode_id', $record->periode_id)->delete();
                    $sipdImport = new \App\Imports\SipdLakExcelImport($record->periode_id);
                    \Maatwebsite\Excel\Facades\Excel::import($sipdImport, storage_path('app/public/' . $record->file_lak_sipd));
                    $errorsSipd = array_unique($sipdImport->importErrors);
                    $record->update(['status_sipd' => 'Valid']);
                }
                if ($record->file_lak_blud) {
                    \App\Models\BludLak::where('periode_id', $record->periode_id)->delete();
                    $bludImport = new \App\Imports\BludLakExcelImport($record->periode_id);
                    \Maatwebsite\Excel\Facades\Excel::import($bludImport, storage_path('app/public/' . $record->file_lak_blud));
                    $errorsBlud = array_unique($bludImport->importErrors);
                    $record->update(['status_blud' => 'Valid']);
                }
                $jenisLaporanStr = 'LAK';
            } else {
                // --- PROSES LRA ---
                if ($record->file_lra_sipd) {
                    \App\Models\SipdLra::where('periode_id', $record->periode_id)->delete();
                    $sipdImport = new \App\Imports\SipdLraExcelImport($record->periode_id);
                    \Maatwebsite\Excel\Facades\Excel::import($sipdImport, storage_path('app/public/' . $record->file_lra_sipd));
                    $errorsSipd = array_unique($sipdImport->importErrors);
                    $record->update(['status_sipd' => 'Valid']);
                }
                if ($record->file_lra_blud) {
                    \App\Models\BludLra::where('periode_id', $record->periode_id)->delete();
                    $bludImport = new \App\Imports\BludLraExcelImport($record->periode_id);
                    \Maatwebsite\Excel\Facades\Excel::import($bludImport, storage_path('app/public/' . $record->file_lra_blud));
                    $errorsBlud = array_unique($bludImport->importErrors);
                    $record->update(['status_blud' => 'Valid']);
                }
                $jenisLaporanStr = 'LRA';
            }

            // Susun pesan keterangan (limit 5 contoh agar tidak kepanjangan)
            $msgSipd = count($errorsSipd) > 0 
                ? "⚠️ " . count($errorsSipd) . " baris di-skip: " . implode(', ', array_slice($errorsSipd, 0, 3)) . "..." 
                : "✅ Data SIPD Lengkap.";
                
            $msgBlud = count($errorsBlud) > 0 
                ? "⚠️ " . count($errorsBlud) . " baris di-skip: " . implode(', ', array_slice($errorsBlud, 0, 3)) . "..." 
                : "✅ Data BLUD Lengkap.";

            // SET STATUS SIAP KONSOLIDASI AWAL
            $record->update([
                'status' => 'Proses Konsolidasi',
                'error_sipd' => $msgSipd,
                'error_blud' => $msgBlud
            ]);

            // EKSEKUSI OTOMATIS KONSOLIDASI (Backend)
            $result = \App\Services\ConsolidationService::consolidateFromImport($record, $jenisLaporanStr);

            if ($result['success']) {
                $record->update(['status' => 'Selesai']);

                \Filament\Notifications\Notification::make()
                    ->title('Proses Berhasil Selesai')
                    ->body("Validasi & Konsolidasi $jenisLaporanStr telah dilakukan otomatis.")
                    ->success()
                    ->send();
            } else {
                throw new \Exception("Gagal melakukan konsolidasi: " . $result['message']);
            }

        } catch (\Exception $e) {
            $record->update([
                'status' => 'Gagal Validasi',
                'error_sipd' => 'FATAL ERROR: ' . $e->getMessage()
            ]);

            \Filament\Notifications\Notification::make()
                ->title('Gagal Proses')
                ->body($e->getMessage())
                ->danger()
                ->send();
        }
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
