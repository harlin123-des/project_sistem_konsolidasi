<?php

namespace App\Filament\Resources\MappingKonsolidasiResource\Pages;

use App\Filament\Resources\MappingKonsolidasiResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use App\Imports\MappingKonsolidasiImport;
use App\Exports\MappingTemplateExport;
use Maatwebsite\Excel\Facades\Excel;
use Filament\Notifications\Notification;
use Filament\Forms\Components\FileUpload;

class ListMappingKonsolidasis extends ListRecords
{
    protected static string $resource = MappingKonsolidasiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('downloadTemplate')
                ->label('1. Unduh Rekomendasi Mapping')
                ->icon('heroicon-o-document-arrow-down')
                ->color('info')
                ->action(fn () => Excel::download(new MappingTemplateExport, 'rekomendasi_mapping.xlsx')),

            Actions\Action::make('importExcel')
                ->label('2. Import Excel Mapping')
                ->icon('heroicon-o-document-plus')
                ->color('success')
                ->form([
                    FileUpload::make('attachment')
                        ->label('File Excel Mapping')
                        ->disk('public')
                        ->directory('temp-imports')
                        ->required(),
                ])
                ->action(function (array $data) {
                    $file = storage_path('app/public/' . $data['attachment']);
                    Excel::import(new MappingKonsolidasiImport, $file);
                    
                    Notification::make()
                        ->title('Import Mapping Berhasil')
                        ->success()
                        ->send();
                }),

            Actions\CreateAction::make()
                ->label('Tambah Manual'),
        ];
    }
}
