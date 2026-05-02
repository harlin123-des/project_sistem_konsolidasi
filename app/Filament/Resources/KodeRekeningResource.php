<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KodeRekeningResource\Pages;
use App\Filament\Resources\KodeRekeningResource\RelationManagers;
use App\Models\KodeRekening;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class KodeRekeningResource extends Resource
{
    protected static ?string $model = KodeRekening::class;

    // TAMBAHAN SUPAYA TIDAK ADA S DI NAMA MENU
    // Atur label sidebar
    protected static ?string $navigationLabel = 'Kode Rekening';

    // Atur label tunggal
    protected static ?string $label = 'Kode Rekening';

    // Atur label jamak (judul halaman list)
    protected static ?string $pluralLabel = 'Kode Rekening';

    protected static ?string $navigationIcon = 'heroicon-o-circle-stack';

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
                    ////Forms\Components\Select::make('parent_id')
                       // ->relationship('parent', 'nama_rekening')
                       // ->searchable()
                        //->placeholder('Pilih Induk (Opsional)'),
                        
                    Forms\Components\TextInput::make('kode_rekening')
                        ->label('Kode Rekening')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->placeholder('Contoh: 5.1.1.01'),

                    Forms\Components\TextInput::make('header_rekening')
                        ->label('Header Rekening')
                        ->required()
                        ->placeholder('Contoh: 5'),

                    Forms\Components\TextInput::make('nama_rekening')
                        ->label('Nama Rekening')
                        ->required()
                        ->maxLength(255)
                        ->placeholder('Contoh: Belanja Gaji dan Tunjangan'),
                ])
                ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('kode_rekening')
                ->label('Kode Rekening')
                ->sortable()
                ->searchable(),

            Tables\Columns\TextColumn::make('header_rekening')
                ->label('Header Rekening')
                ->sortable()
                ->searchable(),

            Tables\Columns\TextColumn::make('nama_rekening')
                ->label('Nama Rekening')
                ->sortable()
                ->searchable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('header_rekening')
                ->label('Filter Header')
                ->options(function () {
                    try {
                        // Mengambil data unik dari kolom header_rekening
                        $options = \App\Models\KodeRekening::query()
                            ->distinct()
                            ->pluck('header_rekening', 'header_rekening')
                            ->toArray();
                        return !empty($options) ? $options : [];
                    } catch (\Exception $e) {
                        // Defensive: return empty if table/query issues
                        return [];
                    }
                }),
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
            'index' => Pages\ListKodeRekenings::route('/'),
            'create' => Pages\CreateKodeRekening::route('/create'),
            'edit' => Pages\EditKodeRekening::route('/{record}/edit'),
        ];
    }
}
