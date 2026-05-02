<?php

namespace App\Filament\Resources\KonsolidasiNeracaResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ConsolidatedNeracaRelationManager extends RelationManager
{
    protected static string $relationship = 'consolidatedNeraca';

    protected static ?string $title = 'Data Neraca Terkonsolidasi';

    public function form(Form $form): Form
    {
        return $form->schema([]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('nama_rekening')
            ->columns([
                Tables\Columns\TextColumn::make('nama_rekening')
                    ->label('Uraian')
                    ->searchable()
                    ->wrap(),
                
                // SIPD Group
                Tables\Columns\TextColumn::make('realisasi_sipd')
                    ->label('SIPD 2024')
                    ->numeric(decimalPlaces: 0)
                    ->toggleable(),
                Tables\Columns\TextColumn::make('anggaran_sipd')
                    ->label('SIPD 2023')
                    ->numeric(decimalPlaces: 0)
                    ->toggleable(),

                // BLUD Group
                Tables\Columns\TextColumn::make('realisasi_blud')
                    ->label('BLUD 2024')
                    ->numeric(decimalPlaces: 0)
                    ->toggleable(),
                Tables\Columns\TextColumn::make('anggaran_blud')
                    ->label('BLUD 2023')
                    ->numeric(decimalPlaces: 0)
                    ->toggleable(),

                // TOTAL Group
                Tables\Columns\TextColumn::make('realisasi_total')
                    ->label('Total 2024')
                    ->numeric(decimalPlaces: 0)
                    ->color('success')
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('anggaran_total')
                    ->label('Total 2023')
                    ->numeric(decimalPlaces: 0)
                    ->color('info'),
            ])
            ->filters([])
            ->headerActions([])
            ->actions([])
            ->bulkActions([])
            ->striped()
            ->paginated([50, 100, 200, 'all']);
    }
}
