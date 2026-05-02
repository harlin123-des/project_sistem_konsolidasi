<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KonsolidasiLraResource\Pages;
use App\Models\ImportDataLaporan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ConsolidatedLraExport;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\KonsolidasiLraResource\RelationManagers;
use Filament\Infolists;
use Filament\Infolists\Infolist;

class KonsolidasiLraResource extends Resource
{
    protected static ?string $model = ImportDataLaporan::class;

    protected static ?string $navigationLabel = 'Konsolidasi LRA';
    protected static ?string $label = 'Laporan LRA Konsolidasi';
    protected static ?string $pluralLabel = 'Daftar LRA Konsolidasi';
    protected static ?string $navigationIcon = 'heroicon-o-document-chart-bar';
    protected static ?string $navigationGroup = 'Konsolidasi Laporan';
    protected static ?int $navigationSort = 3;

    public static function canCreate(): bool { return false; }
    public static function canEdit($record): bool { return false; }

    public static function getEloquentQuery(): Builder
    {
        // Hanya yang statusnya Selesai (Sudah Dikonsolidasi)
        return parent::getEloquentQuery()->where('status', 'Selesai');
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Informasi Laporan')
                    ->schema([
                        Infolists\Components\TextEntry::make('judul')
                            ->label('Judul Laporan')
                            ->default('LRA Konsolidasi Utama (Ringkasan)')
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
                Tables\Columns\TextColumn::make('judul_laporan')
                    ->label('Judul Laporan')
                    ->getStateUsing(fn ($record) => "LRA Konsolidasi Utama (Ringkasan)")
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
                    ->label('Lihat')
                    ->icon('heroicon-o-eye')
                    ->color('info')
                    ->tooltip('Pratinjau Detail Perhitungan LRA Konsolidasi Utama'),
                
                Action::make('download_pdf')
                    ->label('PDF')
                    ->icon('heroicon-o-document-text')
                    ->color('danger')
                    ->url(fn ($record) => route('reports.consolidated-lra', ['id' => $record->periode_id]))
                    ->openUrlInNewTab(),

                Action::make('download_excel')
                    ->label('XLS')
                    ->icon('heroicon-o-table-cells')
                    ->color('success')
                    ->action(fn ($record) => Excel::download(
                        new ConsolidatedLraExport($record->periode_id), 
                        "LRA_Konsolidasi_{$record->periodeRelasi?->tahun}.xlsx"
                    )),
            ])
            ->bulkActions([]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\ConsolidatedLraRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListConsolidatedLras::route('/'),
            'view' => Pages\ViewConsolidatedLra::route('/{record}'),
        ];
    }
}
