<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MappingKonsolidasiResource\Pages;
use App\Filament\Resources\MappingKonsolidasiResource\RelationManagers;
use App\Models\MappingKonsolidasi;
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

    protected static ?string $navigationLabel = 'Mapping Konsolidasi';
    protected static ?string $pluralLabel = 'Mapping Konsolidasi';
    protected static ?string $slug = 'mapping-konsolidasi';

    protected static ?string $navigationGroup = 'Master Data';

    protected static ?string $navigationIcon = 'heroicon-o-arrows-right-left';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Tambah Mapping Konsolidasi')
                    ->schema([
                        Forms\Components\Select::make('coa_id')
                            ->relationship('coa', 'kode_akun')
                            ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->kode_akun} - {$record->nama_akun}")
                            ->label('Kode Rekening')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->columnSpanFull(),
                        
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('kode_sipd')
                                    ->label('Kode SIPD')
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('nama_sipd')
                                    ->label('Nama SIPD')
                                    ->maxLength(255),
                                
                                Forms\Components\TextInput::make('kode_blud')
                                    ->label('Kode BLUD')
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('nama_blud')
                                    ->label('Nama BLUD')
                                    ->maxLength(255),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('coa.kode_akun')
                    ->label('Kode Rekening')
                    ->sortable()
                    ->searchable()
                    ->extraHeaderAttributes(['style' => 'background-color: #d1e9ff !important;']),
                Tables\Columns\TextColumn::make('coa.nama_akun')
                    ->label('Nama Rekening')
                    ->sortable()
                    ->searchable()
                    ->extraHeaderAttributes(['style' => 'background-color: #d1e9ff !important;']),
                Tables\Columns\TextColumn::make('kode_sipd')
                    ->label('Kode SIPD')
                    ->searchable()
                    ->extraHeaderAttributes(['style' => 'background-color: #d1e9ff !important;']),
                Tables\Columns\TextColumn::make('nama_sipd')
                    ->label('Nama SIPD')
                    ->searchable()
                    ->extraHeaderAttributes(['style' => 'background-color: #d1e9ff !important;']),
                Tables\Columns\TextColumn::make('kode_blud')
                    ->label('Kode BLUD')
                    ->searchable()
                    ->extraHeaderAttributes(['style' => 'background-color: #d1e9ff !important;']),
                Tables\Columns\TextColumn::make('nama_blud')
                    ->label('Nama BLUD')
                    ->searchable()
                    ->extraHeaderAttributes(['style' => 'background-color: #d1e9ff !important;']),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->label('')
                    ->tooltip('Lihat'),
                Tables\Actions\ReplicateAction::make()
                    ->label('')
                    ->tooltip('Duplikat')
                    ->color('gray'),
                Tables\Actions\EditAction::make()
                    ->label('')
                    ->tooltip('Edit'),
                Tables\Actions\DeleteAction::make()
                    ->label('')
                    ->tooltip('Hapus'),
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
        ];
    }
}
