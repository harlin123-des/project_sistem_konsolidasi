<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PeriodeResource\Pages;
use App\Filament\Resources\PeriodeResource\RelationManagers;
use App\Models\Periode;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

//tambahan 
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;             
use Illuminate\Database\Eloquent\Builder; 
use Filament\Tables\Enums\FiltersLayout; // Tambahan untuk mengatur layout filter
use Filament\Tables\Actions\CreateAction;  // Tambahan untuk tombol "New" di header


class PeriodeResource extends Resource
{
    protected static ?string $model = Periode::class;
    // TAMBAHAN SUPAYA TIDAK ADA S DI NAMA MENU
    // Atur label sidebar
    protected static ?string $navigationLabel = 'Periode';

    // Atur label tunggal
    protected static ?string $label = 'Periode';

    // Atur label jamak (judul halaman list)
    protected static ?string $pluralLabel = 'Periode';

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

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
                        TextInput::make('tahun')
                            ->numeric()
                            ->required()
                            ->default(date('Y')),
                        
                        Select::make('jenis_periode')
                            ->options([
                                'Triwulan' => 'Triwulan',
                                'Semester' => 'Semester',
                                'Tahunan' => 'Tahunan',
                            ])
                            ->required()
                            ->native(false),

                        TextInput::make('periode_ke')
                            ->numeric()
                            ->required()
                            ->label('Periode Ke (1, 2, dst)'),

                    ])->columns(2)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
        // 1. Memindahkan tombol "New" ke kiri atas (Header) dengan warna kuning
        ->headerActions([
            CreateAction::make()
                ->label('Tambah Periode')
                ->color('primary'), // Warna kuning sesuai mockup
        ])
            ->columns([
                TextColumn::make('id')->label('ID')->sortable(),
                
                TextColumn::make('tahun')
                    ->sortable()
                    ->searchable(),

                //ingin membuat warna  badge dikolom biar lebih hidup
                TextColumn::make('jenis_periode')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                    'Triwulan' => 'success',
                    'Semester' => 'warning',
                    'Tahunan' => 'primary',
                }),

                TextColumn::make('periode_ke')
                    ->label('Ke-')
                    ->alignCenter(),

            ])
            ->filters([
                Tables\Filters\SelectFilter::make('tahun')
                    ->options([
                        '2024' => '2024',
                        '2025' => '2025',
                        '2026' => '2026',
                    ]),      
                Tables\Filters\SelectFilter::make('jenis_periode')
                    ->options([
                        'Triwulan' => 'Triwulan',
                        'Semester' => 'Semester',
                        'Tahunan' => 'Tahunan',
                    ]),
            ])
        // 2. Kunci utama: Mengatur Layout filter agar tampil di atas konten
        ->filtersLayout(FiltersLayout::AboveContent) 
        // 3. Mengatur kolom filter agar sejajar (Tombol + Tahun + Status)
        ->filtersFormColumns(3)
            ->actions([
                Tables\Actions\EditAction::make()
                    ->hidden(fn (Periode $record) => $record->sudahFinal()),

                Tables\Actions\DeleteAction::make()
                    ->hidden(fn (Periode $record) => $record->sudahFinal()),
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
            'index' => Pages\ListPeriodes::route('/'),
            'create' => Pages\CreatePeriode::route('/create'),
            'edit' => Pages\EditPeriode::route('/{record}/edit'),
        ];
    }
    public static function getWidgets(): array
    {
        return [
            PeriodeResource\Widgets\PeriodeStats::class,
        ];
    }
}
