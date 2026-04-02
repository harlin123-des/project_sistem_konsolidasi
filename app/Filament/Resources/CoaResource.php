<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CoaResource\Pages;
use App\Filament\Resources\CoaResource\RelationManagers;
use App\Models\Coa;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CoaResource extends Resource
{
    protected static ?string $model = Coa::class;

    protected static ?string $navigationLabel = 'Kode Rekening';
    protected static ?string $pluralLabel = 'Kode Rekening';
    protected static ?string $slug = 'kode-rekening';

    protected static ?string $navigationGroup = 'Master Data';

    protected static ?string $navigationIcon = 'heroicon-o-document-duplicate';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('kode_akun')
                    ->label('Kode Rekening')
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make('nama_akun')
                    ->label('Nama Rekening')
                    ->required()
                    ->maxLength(255),

                Forms\Components\Select::make('status')
                    ->options([
                        'Aktif' => 'Aktif',
                        'Draft' => 'Draft',
                    ])
                    ->default('Aktif')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('kode_akun')
                    ->label('Kode Rekening')
                    ->searchable()
                    ->sortable()
                    ->extraHeaderAttributes(['style' => 'background-color: #3b7a85 !important; color: white !important; position: sticky; top: 0; z-index: 10;']),

                Tables\Columns\TextColumn::make('nama_akun')
                    ->label('Nama Rekening')
                    ->searchable()
                    ->sortable()
                    ->extraHeaderAttributes(['style' => 'background-color: #3b7a85 !important; color: white !important; position: sticky; top: 0; z-index: 10;']),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Aktif' => 'success',
                        'Draft' => 'warning',
                        default => 'gray',
                    })
                    ->extraHeaderAttributes(['style' => 'background-color: #3b7a85 !important; color: white !important; position: sticky; top: 0; z-index: 10;']),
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
                // Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultPaginationPageOption(50)
            ->paginationPageOptions([10, 25, 50, 100]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getWidgets(): array
    {
        return [
            CoaResource\Widgets\CoaStylesWidget::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCoas::route('/'),
        ];
    }
}
