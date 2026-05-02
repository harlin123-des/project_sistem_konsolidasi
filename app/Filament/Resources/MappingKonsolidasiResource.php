<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MappingKonsolidasiResource\Pages;
use App\Filament\Resources\MappingKonsolidasiResource\RelationManagers;
use App\Models\MappingKonsolidasi;
use App\Models\KodeRekening;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class MappingKonsolidasiResource extends Resource
{
    protected static ?string $model = MappingKonsolidasi::class;

    // TAMBAHAN SUPAYA TIDAK ADA S DI NAMA MENU
    // Atur label sidebar
    protected static ?string $navigationLabel = 'Mapping Konsolidasi';

    // Atur label tunggal
    protected static ?string $label = 'Mapping Konsolidasi';

    // Atur label jamak (judul halaman list)
    protected static ?string $pluralLabel = 'Mapping Konsolidasi';

    protected static ?string $navigationIcon = 'heroicon-o-arrows-right-left';

    // tambahan buat grup masterdata
    protected static ?string $navigationGroup = 'Masterdata';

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
                Forms\Components\Card::make()
                    ->schema([
                        Forms\Components\Select::make('sipd_kode_rekening')
                            ->label('Kode Rekening SIPD')
                            ->options(function () {
                                return KodeRekening::all()->mapWithKeys(function ($item) {
                                    return [$item->kode_rekening => "{$item->kode_rekening} - {$item->nama_rekening}"];
                                })->toArray();
                            })
                            ->searchable()
                            ->required()
                            ->placeholder('Pilih kode rekening SIPD...'),

                        Forms\Components\Select::make('blud_kode_rekening')
                            ->label('Kode Rekening BLUD')
                            ->options(function () {
                                return KodeRekening::all()->mapWithKeys(function ($item) {
                                    return [$item->kode_rekening => "{$item->kode_rekening} - {$item->nama_rekening}"];
                                })->toArray();
                            })
                            ->searchable()
                            ->required()
                            ->placeholder('Pilih kode rekening BLUD...'),

                        Forms\Components\TextInput::make('nama_konsolidasi')
                            ->label('Nama Rekening Konsolidasi')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Contoh: Pendapatan Asli Daerah'),

                        Forms\Components\Select::make('jenis_laporan')
                            ->label('Jenis Laporan')
                            ->options([
                                'LRA' => 'LRA',
                                'LO' => 'LO',
                                'LAK' => 'LAK',
                                'LPSAL' => 'LPSAL',
                                'Neraca' => 'Neraca',
                                'LPE' => 'LPE',
                                'CALK' => 'CALK',
                            ])
                            ->required()
                            ->default('LRA')
                            ->native(false),

                        Forms\Components\Textarea::make('keterangan')
                            ->label('Keterangan')
                            ->placeholder('Catatan tambahan (opsional)')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('sipd_kode_rekening')
                    ->label('Kode SIPD')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->color('primary'),

                Tables\Columns\TextColumn::make('blud_kode_rekening')
                    ->label('Kode BLUD')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->color('info'),

                Tables\Columns\TextColumn::make('nama_konsolidasi')
                    ->label('Nama Konsolidasi')
                    ->searchable()
                    ->limit(40),

                Tables\Columns\TextColumn::make('jenis_laporan')
                    ->label('Jenis Laporan')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'LRA' => 'success',
                        'LO' => 'info',
                        'LAK' => 'warning',
                        'LPSAL' => 'primary',
                        'Neraca' => 'danger',
                        'LPE' => 'gray',
                        'CALK' => 'warning',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('keterangan')
                    ->label('Keterangan')
                    ->limit(30)
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('jenis_laporan')
                    ->label('Filter Jenis Laporan')
                    ->options([
                        'LRA' => 'LRA',
                        'LO' => 'LO',
                        'LAK' => 'LAK',
                        'LPSAL' => 'LPSAL',
                        'Neraca' => 'Neraca',
                        'LPE' => 'LPE',
                        'CALK' => 'CALK',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListMappingKonsolidasis::route('/'),
            'create' => Pages\CreateMappingKonsolidasi::route('/create'),
            'edit' => Pages\EditMappingKonsolidasi::route('/{record}/edit'),
        ];
    }
}
