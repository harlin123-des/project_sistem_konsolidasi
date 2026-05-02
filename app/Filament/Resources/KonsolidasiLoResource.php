<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KonsolidasiLoResource\Pages;
use App\Models\ImportDataLaporan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ConsolidatedLraExport;
use App\Exports\ConsolidatedLoExport;
use Illuminate\Database\Eloquent\Builder;
use Filament\Infolists;
use Filament\Infolists\Infolist;

class KonsolidasiLoResource extends Resource
{
    protected static ?string $model = ImportDataLaporan::class;

    protected static ?string $navigationLabel = 'Konsolidasi LO';
    protected static ?string $label = 'Laporan LO Konsolidasi';
    protected static ?string $pluralLabel = 'Daftar LO Konsolidasi';
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationGroup = 'Konsolidasi Laporan';
    protected static ?int $navigationSort = 4;

    public static function canCreate(): bool { return false; }
    public static function canEdit($record): bool { return false; }

    public static function getEloquentQuery(): Builder
    {
        // Hanya yang statusnya Selesai (Sudah Dikonsolidasi) dan tipe operasional (LO)
        return parent::getEloquentQuery()
            ->where('status', 'Selesai')
            ->where('tipe_laporan', 'operasional');
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Informasi Laporan')
                    ->schema([
                        Infolists\Components\TextEntry::make('tipe_laporan')
                            ->label('Jenis Laporan')
                            ->formatStateUsing(fn ($state) => 'LO - Laporan Operasional')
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
                    ->getStateUsing(fn () => "LO Konsolidasi")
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
                    ->url(fn ($record) => route('reports.consolidated-lo', ['id' => $record->periode_id]))
                    ->openUrlInNewTab(),

                Action::make('download_excel')
                    ->label('Excel')
                    ->icon('heroicon-o-table-cells')
                    ->color('success')
                    ->action(fn ($record) => Excel::download(
                        new ConsolidatedLoExport($record->periode_id), 
                        "LO_Konsolidasi_{$record->periodeRelasi?->tahun}.xlsx"
                    )),
            ])
            ->bulkActions([]);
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
            'index' => Pages\ListKonsolidasiLo::route('/'),
        ];
    }
}

