<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KonsolidasiLaporanResource\Pages;
use App\Filament\Resources\KonsolidasiLaporanResource\RelationManagers;
use App\Models\KonsolidasiLaporan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class KonsolidasiLaporanResource extends Resource
{
    protected static ?string $model = KonsolidasiLaporan::class;
    // TAMBAHAN SUPAYA TIDAK ADA S DI NAMA MENU
    // Atur label sidebar
    protected static ?string $navigationLabel = 'Konsolidasi Laporan';

    // Atur label tunggal
    protected static ?string $label = 'Konsolidasi Laporan';

    // Atur label jamak (judul halaman list)
    protected static ?string $pluralLabel = 'Konsolidasi Laporan';

    // tambahan buat grup masterdata
    protected static ?string $navigationGroup = 'Data Proses';

    protected static ?string $navigationIcon = 'heroicon-o-briefcase';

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
               Tables\Columns\TextColumn::make('periode.tahun')
                ->label('Tahun')
                ->sortable(),
            Tables\Columns\TextColumn::make('periode.jenis_periode')
                ->label('Jenis'),
            Tables\Columns\TextColumn::make('periode.periode_ke')
                ->label('Ke-'),
            
            // Menampilkan siapa yang login & klik konsolidasi
            Tables\Columns\TextColumn::make('user.name')
                ->label('Disahkan Oleh')
                ->placeholder('Belum Disahkan')
                ->badge()
                ->color('info'),

            Tables\Columns\TextColumn::make('created_at')
                ->label('Waktu Sah')
                ->dateTime('d M Y H:i')
                ->toggleable(isToggledHiddenByDefault: true),
            ])
            
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\Action::make('sahKanLaporan')
                ->label('Sahkan')
                ->icon('heroicon-o-check-badge')
                ->color('success')
                ->requiresConfirmation()
                ->action(function ($record) {
                    // Pastikan penulisan Model benar (Huruf besar/kecil berpengaruh)
                    \App\Models\KonsolidasiLaporan::updateOrCreate(
                        ['periode_id' => $record->id], // Cari berdasarkan ID Periode
                        [
                            'user_id' => auth()->id(),
                            'status' => 'Sah'
                        ]
                    );
                })
                // Logika untuk menyembunyikan tombol jika sudah ada di tabel konsolidasi
                ->hidden(fn ($record) => $record->konsolidasiLaporan()->exists()), 

            Tables\Actions\Action::make('downloadLRA')
                ->label('Download LRA')
                ->icon('heroicon-o-arrow-down-tray')
                ->visible(fn ($record) => $record->konsolidasiLaporan()->exists()),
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
            'index' => Pages\ListKonsolidasiLaporans::route('/'),
            'create' => Pages\CreateKonsolidasiLaporan::route('/create'),
            'edit' => Pages\EditKonsolidasiLaporan::route('/{record}/edit'),
        ];
    }
}
