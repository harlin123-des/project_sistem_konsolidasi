<?php

namespace App\Filament\Resources\KonsolidasiLraResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ConsolidatedLraRelationManager extends RelationManager
{
    protected static string $relationship = 'consolidatedLra';

    public function form(Form $form): Form
    {
        return $form->schema([]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('nama_rekening')
            ->columns([
                Tables\Columns\TextColumn::make('kode_rekening')
                    ->label('Kode')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('nama_rekening')
                    ->label('Nama Rekening')
                    ->searchable()
                    ->wrap(),
                
                // SIPD Group
                Tables\Columns\TextColumn::make('anggaran_sipd')
                    ->label('Anggaran (SIPD)')
                    ->numeric(decimalPlaces: 0)
                    ->toggleable(),
                Tables\Columns\TextColumn::make('realisasi_sipd')
                    ->label('Realisasi (SIPD)')
                    ->numeric(decimalPlaces: 0)
                    ->toggleable(),

                // BLUD Group
                Tables\Columns\TextColumn::make('anggaran_blud')
                    ->label('Anggaran (BLUD)')
                    ->numeric(decimalPlaces: 0)
                    ->toggleable(),
                Tables\Columns\TextColumn::make('realisasi_blud')
                    ->label('Realisasi (BLUD)')
                    ->numeric(decimalPlaces: 0)
                    ->toggleable(),

                // TOTAL Group
                Tables\Columns\TextColumn::make('anggaran_total')
                    ->label('Anggaran Total')
                    ->numeric(decimalPlaces: 0)
                    ->color('primary')
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('realisasi_total')
                    ->label('Realisasi Total')
                    ->numeric(decimalPlaces: 0)
                    ->color('success')
                    ->weight('bold'),
                
                Tables\Columns\TextColumn::make('lebih_kurang')
                    ->label('Lebih/(Kurang)')
                    ->numeric(decimalPlaces: 0)
                    ->color(fn ($state) => $state < 0 ? 'danger' : 'success'),
                
                Tables\Columns\TextColumn::make('persentase')
                    ->label('%')
                    ->formatStateUsing(fn ($state) => number_format($state, 2) . '%')
                    ->badge()
                    ->color(fn ($state) => $state >= 100 ? 'success' : 'warning'),
            ])
            ->filters([])
            ->headerActions([])
            ->actions([])
            ->bulkActions([])
            ->striped()
            ->paginated([50, 100, 200, 'all']);
    }
}
