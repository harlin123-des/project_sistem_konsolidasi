<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ImportDataLaporanLoResource\Pages;
use App\Models\ImportDataLaporan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Enums\FiltersLayout;
use Illuminate\Database\Eloquent\Builder;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;

class ImportDataLaporanLoResource extends Resource
{
    protected static ?string $model = ImportDataLaporan::class;

    protected static ?string $navigationLabel = 'Import Data Laporan LO';

    protected static ?string $label = 'Import Data Laporan LO';

    protected static ?string $pluralLabel = 'Import Data Laporan LO';

    protected static ?string $navigationIcon = 'heroicon-o-cloud-arrow-up';

    protected static ?string $navigationGroup = 'Data Proses';

    protected static ?int $navigationSort = 2;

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
                Forms\Components\Section::make('Informasi Dasar')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('periode_id')
                            ->label('Periode Laporan')
                            ->options(fn () => \App\Models\Periode::all()->mapWithKeys(fn ($p) => [
                                $p->id => $p->tahun . ' - ' . $p->jenis_periode . ' (Ke-' . $p->periode_ke . ')'
                            ]))
                            ->required()
                            ->searchable()
                            ->placeholder('Pilih Tahun dan Tahapan Periode...'),

                        Forms\Components\TextInput::make('tipe_laporan')
                            ->default('lo')
                            ->dehydrated()
                            ->hidden(),

                        Forms\Components\TextInput::make('status')
                            ->label('Status Konsolidasi')
                            ->disabled()
                            ->default('Draft')
                            ->dehydrated(),
                    ]),

                Forms\Components\Grid::make(2)
                    ->schema([
                        Forms\Components\Section::make('Berkas SIPD (LO)')
                            ->description('Unggah Laporan Operasional dari sistem SIPD')
                            ->columnSpan(1)
                            ->schema([
                                FileUpload::make('file_lo_sipd')
                                    ->label('LO SIPD')
                                    ->disk('public')
                                    ->directory('imports')
                                    ->acceptedFileTypes(['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-excel']),

                                Forms\Components\Placeholder::make('status_sipd_view')
                                    ->label('Status Validasi SIPD')
                                    ->content(fn ($record) => $record?->status_sipd ?? 'Draft'),
                            ]),

                        Forms\Components\Section::make('Berkas BLUD (LO)')
                            ->description('Unggah Laporan Operasional dari sistem BLUD')
                            ->columnSpan(1)
                            ->schema([
                                FileUpload::make('file_lo_blud')
                                    ->label('LO BLUD')
                                    ->disk('public')
                                    ->directory('imports')
                                    ->acceptedFileTypes(['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-excel']),

                                Forms\Components\Placeholder::make('status_blud_view')
                                    ->label('Status Validasi BLUD')
                                    ->content(fn ($record) => $record?->status_blud ?? 'Draft'),
                            ]),
                    ]),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('tipe_laporan', 'lo')
            ->where('status', 'Draft');
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('periodeRelasi.tahun')
                    ->label('Periode')
                    ->description(fn ($record) => $record->periodeRelasi?->jenis_periode . ' Ke-' . $record->periodeRelasi?->periode_ke)
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Waktu Terakhir')
                    ->dateTime('d M Y, H:i')
                    ->description(fn ($record) => $record->updated_at->diffForHumans())
                    ->sortable()
                    ->color('gray'),

                Tables\Columns\TextColumn::make('tipe_laporan')
                    ->label('Jenis Laporan')
                    ->badge()
                    ->color('success')
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('file_lo_sipd')
                    ->label('File SIPD')
                    ->formatStateUsing(fn ($state) => $state ? basename($state) : '-')
                    ->icon(fn ($state) => $state ? 'heroicon-o-document-text' : null)
                    ->color('gray'),

                Tables\Columns\TextColumn::make('file_lo_blud')
                    ->label('File BLUD')
                    ->formatStateUsing(fn ($state) => $state ? basename($state) : '-')
                    ->icon(fn ($state) => $state ? 'heroicon-o-document-text' : null)
                    ->color('gray'),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->formatStateUsing(fn (string $state) => $state === 'Draft' ? 'Draft' : '')
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        'Draft' => 'gray',
                        default => 'success',
                    })
                    ->icon(fn (string $state) => match ($state) {
                        'Draft' => null,
                        default => 'heroicon-m-check-badge',
                    }),

                Tables\Columns\TextColumn::make('kelengkapan')
                    ->getStateUsing(function ($record) {
                        $count = 0;
                        if ($record->file_lo_sipd) $count++;
                        if ($record->file_lo_blud) $count++;
                        return $count . ' / 2 Berkas (LO)';
                    })
                    ->badge()
                    ->color(fn ($state) => str_contains($state, '2 / 2') ? 'success' : 'warning'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('periode_id')
                    ->label('Filter Periode')
                    ->relationship('periodeRelasi', 'tahun'),
            ])
            ->actions([
                Tables\Actions\Action::make('validate')
                    ->label('PROSES VALIDASI')
                    ->icon('heroicon-o-magnifying-glass')
                    ->color('warning')
                    ->action(function ($record) {
                        \App\Filament\Resources\ImportDataLaporanResource::runValidation($record);
                        return redirect()->to(\App\Filament\Resources\ValidasiLaporanResource::getUrl() . '?activeTab=lo');
                    }),
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListImportDataLaporanLos::route('/'),
            'create' => Pages\CreateImportDataLaporanLo::route('/create'),
            'edit' => Pages\EditImportDataLaporanLo::route('/{record}/edit'),
        ];
    }
}

