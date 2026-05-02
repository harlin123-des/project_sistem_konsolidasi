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
    protected static ?string $model = \App\Models\ImportDataLaporan::class;
    
    protected static ?string $navigationLabel = 'Validasi Laporan';
    protected static ?string $label = 'Validasi Laporan';
    protected static ?string $pluralLabel = 'Validasi Laporan';
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';
    protected static ?string $navigationGroup = 'Validasi Data';
    protected static ?int $navigationSort = 5;

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()?->role === 'akuntansi';
    }

    public static function canAccess(): bool
    {
        return auth()->user()?->role === 'akuntansi';
    }

    public static function getEloquentQuery(): Builder
    {
        // Hanya tampilkan data yang sudah diproses validasi (Bukan Draft)
        return parent::getEloquentQuery()
            ->where('status', '!=', 'Draft');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Readonly Info
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('periodeRelasi.tahun')
                    ->label('Periode')
                    ->description(fn ($record) => $record->periodeRelasi?->jenis_periode)
                    ->sortable(),

                Tables\Columns\TextColumn::make('sipd_laporan')
                    ->label('SIPD')
                    ->state(fn ($record) => $record->tipe_laporan)
                    ->formatStateUsing(fn ($record) => $record->file_lra_sipd ? basename($record->file_lra_sipd) : basename($record->file_lo_sipd ?? $record->file_neraca_sipd ?? '-') )
                    ->description(fn ($record) => ($record->error_sipd ?? 'OK') . ' • ' . $record->updated_at->diffForHumans())
                    ->icon('heroicon-o-server')
                    ->color(fn ($record) => ($record->status_sipd === 'Error') ? 'danger' : (($record->updated_at->diffInMinutes(now()) < 60) ? 'success' : 'warning')),

                Tables\Columns\TextColumn::make('blud_laporan')
                    ->label('BLUD')
                    ->state(fn ($record) => $record->tipe_laporan)
                    ->formatStateUsing(fn ($record) => $record->file_lra_blud ? basename($record->file_lra_blud) : basename($record->file_lo_blud ?? $record->file_neraca_blud ?? '-') )
                    ->description(fn ($record) => ($record->error_blud ?? 'OK') . ' • ' . $record->updated_at->diffForHumans())
                    ->icon('heroicon-o-banknotes')
                    ->color(fn ($record) => ($record->status_blud === 'Error') ? 'danger' : (($record->updated_at->diffInMinutes(now()) < 60) ? 'success' : 'warning')),

                Tables\Columns\TextColumn::make('status')
                    ->label('Hasil Validasi')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Selesai', 'Siap Konsolidasi' => 'success',
                        'Gagal Validasi' => 'danger',
                        'Draft' => 'gray',
                        default => 'warning',
                    })
                    ->icon(fn (string $state): string => match ($state) {
                        'Selesai', 'Siap Konsolidasi' => 'heroicon-m-check-badge',
                        'Gagal Validasi' => 'heroicon-m-x-circle',
                        default => 'heroicon-m-clock',
                    })
                    ->description(function ($record) {
                        $errors = [];
                        if ($record->status_sipd === 'Error') $errors[] = "SIPD: " . $record->error_sipd;
                        if ($record->status_blud === 'Error') $errors[] = "BLUD: " . $record->error_blud;
                        
                        return implode(' | ', $errors);
                    }),
            ])
            ->actions([
                Tables\Actions\Action::make('revalidate')
                    ->label('Cek Ulang')
                    ->icon('heroicon-o-arrow-path')
                    ->color('warning')
                    ->action(fn ($record) => \App\Filament\Resources\ImportDataLaporanResource::runValidation($record)),

                Tables\Actions\Action::make('validate')
                    ->label('PROSES VALIDASI')
                    ->icon('heroicon-o-magnifying-glass')
                    ->color('warning')
                    ->action(fn ($record) => \App\Filament\Resources\ImportDataLaporanResource::runValidation($record)),
                Tables\Actions\Action::make('consolidate')
                    ->label('SIAP KONSOLIDASI')
                    ->icon('heroicon-o-document-duplicate')
                    ->color('success')
                    ->size('lg')
                    ->requiresConfirmation()
                    ->modalHeading('Konfirmasi Konsolidasi')
                    ->modalDescription('Apakah Anda yakin ingin melakukan konsolidasi data untuk periode ini? Data yang sudah dikonsolidasi akan masuk ke laporan akhir.')
                    ->action(function ($record) {
                        $service = new \App\Services\ConsolidationService();
                        $result = $service->consolidateFromImport($record->periode_id, 'all');

                        if ($result['success']) {
                            $record->update(['status' => 'Selesai']);
                            Notification::make()->title('Konsolidasi Berhasil')->success()->send();
                        } else {
                            Notification::make()->title('Gagal Konsolidasi')->body($result['message'])->danger()->send();
                        }
                    })
                    ->visible(fn ($record) => $record->status === 'Siap Konsolidasi'),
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
