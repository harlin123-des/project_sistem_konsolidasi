<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ValidasiLaporanResource\Pages;
use App\Filament\Resources\ValidasiLaporanResource\RelationManagers;
use App\Models\ValidasiLaporan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
//tambahan
use Filament\Notifications\Notification; // Tambahan untuk notifikasi
use Filament\Tables\Columns\BadgeColumn; // Tambahan untuk kolom status validasi
use Illuminate\Database\Eloquent\Model; // Import Model


class ValidasiLaporanResource extends Resource
{
    protected static ?string $model = ValidasiLaporan::class;
    // TAMBAHAN SUPAYA TIDAK ADA S DI NAMA MENU
    // Atur label sidebar
    protected static ?string $navigationLabel = 'Validasi Laporan';

    // Atur label tunggal
    protected static ?string $label = 'Validasi Laporan';

    // Atur label jamak (judul halaman list)
    protected static ?string $pluralLabel = 'Validasi Laporan';

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';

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
                //
            ]);
    }

 public static function table(Table $table): Table
{
    return $table
        ->columns([
            // 1. Kolom Periode
            Tables\Columns\TextColumn::make('periodeRelasi.tahun')
                ->label('Periode')
                ->description(fn ($record) => $record->periodeRelasi?->jenis_periode)
                ->sortable(),

            // 2. Kolom Berkas SIPD
            Tables\Columns\IconColumn::make('file_sipd_lengkap')
                ->label('SIPD')
                ->boolean()
                ->trueIcon('heroicon-s-check-badge')
                ->falseIcon('heroicon-o-x-circle')
                ->color(fn ($state) => $state ? 'info' : 'gray'),
            
            // 3. Kolom Berkas BLUD
            Tables\Columns\IconColumn::make('file_blud_lengkap')
                ->boolean()
                ->label('BLUD Ready')
                ->trueIcon('heroicon-s-check-badge')
                ->falseIcon('heroicon-o-x-circle')
                ->color(fn ($state) => $state ? 'danger' : 'gray'),

            // 4. Status Validasi
            Tables\Columns\BadgeColumn::make('status_validasi')
                ->label('Status Validasi')
                ->colors([
                    'danger' => 'Gagal',
                    'warning' => 'Belum Dicek',
                    'success' => 'Valid',
                ])
                ->description(fn ($record) => $record->log_terakhir),

            // 5. Kolom Pasangan
            Tables\Columns\TextColumn::make('pasangan')
                ->label('Pasangan')
                ->state(function ($record) {
                    return ($record->file_sipd_lengkap && $record->file_blud_lengkap) 
                        ? 'Ready!' 
                        : 'Waiting..';
                })
                ->badge()
                ->color(fn ($state) => $state === 'Ready!' ? 'success' : 'gray'),
        ])
        // --- PERBAIKAN DI SINI: Bungkus dalam ->actions() ---
        ->actions([
            Tables\Actions\Action::make('cekData')
                ->label('Proses Validasi')
                ->icon('heroicon-o-magnifying-glass-circle')
                ->color('primary')
                ->requiresConfirmation()
                ->action(function ($record) {
                    // Ambil tahun dari periode
                    $tahunSistem = $record->periodeRelasi?->tahun; 
                    
                    // Logic sederhana: Cek apakah data SIPD & BLUD sudah di-import
                    if (!$record->file_sipd_lengkap || !$record->file_blud_lengkap) {
                        $record->update([
                            'status_validasi' => 'Gagal',
                            'log_terakhir' => 'Gagal: Berkas SIPD atau BLUD belum lengkap.',
                        ]);

                        return Notification::make()
                            ->title('Validasi Gagal')
                            ->danger()
                            ->send();
                    }

                    // Jika semua OK
                    $record->update([
                        'status_validasi' => 'Valid',
                        'log_terakhir' => 'Tervalidasi pada ' . now()->format('d/m/Y H:i'),
                    ]);

                    Notification::make()
                        ->title('Validasi Berhasil')
                        ->success()
                        ->send();
                }),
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
            'index' => Pages\ListValidasiLaporans::route('/'),
            'create' => Pages\CreateValidasiLaporan::route('/create'),
            'edit' => Pages\EditValidasiLaporan::route('/{record}/edit'),
        ];
    }

    //untuk menonaktifkan tombol create dan edit, karena validasi cukup via tombol action
    public static function canCreate(): bool
    {
        return false; // Menghilangkan tombol "New Validasi Laporan"
    }

    public static function canEdit($record): bool
    {
        return false; // Menghilangkan aksi Edit, karena validasi cukup via tombol Action
    }
}
