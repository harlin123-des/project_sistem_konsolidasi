<?php

namespace App\Filament\Resources\KodeRekeningResource\Pages;

use App\Filament\Resources\KodeRekeningResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Forms\Components\FileUpload;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\KodeRekeningExcelImport;
use Filament\Notifications\Notification;
use App\Filament\Resources\KodeRekeningResource\Pages\ImportLaporanPage;

class ListKodeRekenings extends ListRecords
{
    protected static string $resource = KodeRekeningResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
            Actions\Action::make('importExcel')
                ->label('Import Excel')
                ->color('success')
                ->icon('heroicon-o-document-arrow-up')
                ->form([
                    FileUpload::make('attachment')
                        ->label('Unggah Laporan Excel')
                        ->required()
                        ->acceptedFileTypes([
                            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                            'application/vnd.ms-excel',
                            'text/csv',
                        ]),
                ])
                ->action(function (array $data) {
                    // Tambahkan waktu eksekusi maksimal agar tidak timeout (beri waktu 10 menit)
                    ini_set('max_execution_time', 600);
                    // Sesuaikan juga memori limit agar tidak lelah membaca belasan ribu data
                    ini_set('memory_limit', '-1');

                    $file = storage_path('app/public/' . $data['attachment']);
                    
                    try {
                        Excel::import(new KodeRekeningExcelImport, $file);
                        Notification::make()
                            ->title('Import Berhasil')
                            ->success()
                            ->send();
                    } catch (\Exception $e) {
                        Notification::make()
                            ->title('Import Gagal')
                            ->body($e->getMessage())
                            ->danger()
                            ->send();
                    }
                }),
           // Actions\Action::make('importLaporan')
            //    ->label('Import Laporan')
              //  ->color('primary')
              //  ->icon('heroicon-o-document-arrow-up')
              //  ->url(ImportLaporanPage::getUrl()),
        ];
    }
}