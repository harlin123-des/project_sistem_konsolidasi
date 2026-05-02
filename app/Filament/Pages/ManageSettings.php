<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
//tambahan
use App\Settings\GeneralSettings;
use Filament\Forms;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Grid;
use Filament\Forms\Form;
use Filament\Forms\Components\FileUpload;

class ManageSettings extends Page
{
    // Gunakan ikon gear agar lebih cocok untuk menu pengaturan
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static string $view = 'filament.pages.manage-settings';

    // Hubungkan ke class Settings yang sudah kita buat sebelumnya
    protected static string $settings = GeneralSettings::class;

    // Masukkan ke grup agar rapi dan berikan urutan paling bawah
    protected static ?string $navigationGroup = 'KONFIGURASI';
    protected static ?int $navigationSort = 100;
    protected static ?string $navigationLabel = 'Pengaturan';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
            FileUpload::make('site_logo')
                ->label('Logo Kop Surat')
                ->image() // Memastikan yang diupload adalah gambar
                ->directory('logos') // Folder penyimpanan di storage/app/public/logos
                ->visibility('public')
                ->maxSize(1024), // Maksimal 1MB

                Section::make('Informasi Instansi')
                    ->description('Sesuaikan identitas kantor untuk Kop Surat laporan.')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('site_name')
                                    ->label('Nama Satker / UPTD')
                                    ->required(),
                                TextInput::make('site_address')
                                    ->label('Alamat Kantor')
                                    ->required(),
                            ]),
                    ]),

                Section::make('Pejabat Penandatangan')
                    ->description('Data ini akan muncul otomatis di bagian tanda tangan laporan.')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextInput::make('chief_name')
                                    ->label('Nama Kepala')
                                    ->required(),
                                TextInput::make('chief_nip')
                                    ->label('NIP Kepala')
                                    ->required(),
                                TextInput::make('chief_position')
                                    ->label('Jabatan')
                                    ->required(),
                            ]),
                        Grid::make(2)
                            ->schema([
                                TextInput::make('treasurer_name')
                                    ->label('Nama Bendahara')
                                    ->required(),
                                TextInput::make('treasurer_nip')
                                    ->label('NIP Bendahara')
                                    ->required(),
                            ]),
                    ]),
            ]);
    }
}
