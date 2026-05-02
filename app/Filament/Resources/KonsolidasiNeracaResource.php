<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KonsolidasiNeracaResource\Pages;
use App\Filament\Resources\KonsolidasiNeracaResource\RelationManagers;
use App\Models\ImportDataLaporan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Database\Eloquent\Builder;
use Filament\Infolists;
use Filament\Infolists\Infolist;

class KonsolidasiNeracaResource extends Resource
{
    protected static ?string $model = ImportDataLaporan::class;

    protected static ?string $navigationLabel = 'Konsolidasi Neraca';
    protected static ?string $label = 'Laporan Neraca Konsolidasi';
    protected static ?string $pluralLabel = 'Daftar Neraca Konsolidasi';
    protected static ?string $navigationIcon = 'heroicon-o-document-duplicate';
    protected static ?string $navigationGroup = 'Konsolidasi Laporan';
    protected static ?int $navigationSort = 5;

    public static function canCreate(): bool { return false; }
    public static function canEdit($record): bool { return false; }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('status', 'Selesai')
            ->where('tipe_laporan', 'neraca');
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Informasi Laporan')
                    ->schema([
                        Infolists\Components\TextEntry::make('tipe_laporan')
                            ->label('Jenis Laporan')
                            ->formatStateUsing(fn ($state) => 'Neraca - Laporan Posisi Keuangan')
                            ->badge()
                            ->color('info')
                            ->weight('bold'),
                        Infolists\Components\TextEntry::make('periodeRelasi.tahun')
                            ->label('Tahun')
                            ->inlineLabel(),
                        Infolists\Components\TextEntry::make('periodeRelasi.jenis_periode')
                            ->label('Tahapan')
                            ->inlineLabel(),
                        Infolists\Components\TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->color('success'),
                    ])->columns(2)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('tipe_laporan')
                    ->label('Jenis Laporan')
                    ->getStateUsing(fn () => "Neraca Konsolidasi")
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Waktu Proses')
                    ->dateTime('d M Y, H:i')
                    ->description(fn ($record) => $record->updated_at->diffForHumans())
                    ->sortable()
                    ->color('gray'),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color('success')
                    ->icon('heroicon-m-check-badge')
                    ->formatStateUsing(fn ($state) => "✅ $state"),

                Tables\Columns\TextColumn::make('periodeRelasi.tahun')
                    ->label('Periode')
                    ->formatStateUsing(fn ($record) => $record->periodeRelasi?->tahun . " (" . $record->periodeRelasi?->jenis_periode . ")")
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->label('Lihat Detail')
                    ->icon('heroicon-o-eye')
                    ->color('info'),

                Action::make('download_pdf')
                    ->label('PDF')
                    ->icon('heroicon-o-document-text')
                    ->color('danger')
                    ->url(fn ($record) => route('reports.consolidated-neraca', ['id' => $record->periode_id]))
                    ->openUrlInNewTab(),

                Action::make('download_excel')
                    ->label('Excel')
                    ->icon('heroicon-o-table-cells')
                    ->color('success')
                    ->action(fn ($record) => Excel::download(
                        new \App\Exports\ConsolidatedNeracaExport($record->periode_id), 
                        "Neraca_Konsolidasi_{$record->periodeRelasi?->tahun}.xlsx"
                    )),
            ])
            ->bulkActions([]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\ConsolidatedNeracaRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKonsolidasiNeraca::route('/'),
            'view' => Pages\ViewKonsolidasiNeraca::route('/{record}'),
        ];
    }
}
