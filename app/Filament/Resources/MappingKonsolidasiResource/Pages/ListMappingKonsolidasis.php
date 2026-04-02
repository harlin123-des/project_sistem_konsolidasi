<?php

namespace App\Filament\Resources\MappingKonsolidasiResource\Pages;

use App\Filament\Resources\MappingKonsolidasiResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMappingKonsolidasis extends ListRecords
{
    protected static string $resource = MappingKonsolidasiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Tambah Maping SBO')
                ->icon('heroicon-o-plus-circle'),
            Actions\Action::make('importData')
                ->label('Import Data')
                ->color('success')
                ->icon('heroicon-o-document-arrow-up')
                ->form([
                    \Filament\Forms\Components\FileUpload::make('attachment')
                        ->label('File Excel/CSV')
                        ->required()
                        ->disk('public')
                        ->acceptedFileTypes(['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-excel', 'text/csv']),
                    \Filament\Forms\Components\Toggle::make('truncate')
                        ->label('Hapus data lama sebelum import?')
                        ->default(false),
                ])
                ->action(function (array $data) {
                    $file = storage_path('app/public/' . $data['attachment']);
                    
                    try {
                        if ($data['truncate']) {
                            \App\Models\MappingKonsolidasi::query()->delete();
                        }

                        \Maatwebsite\Excel\Facades\Excel::import(new \App\Imports\MappingKonsolidasiImport, $file);
                        \Filament\Notifications\Notification::make()
                            ->title('Berhasil mengimpor data mapping')
                            ->success()
                            ->send();
                    } catch (\Exception $e) {
                        \Filament\Notifications\Notification::make()
                            ->title('Gagal mengimpor data: ' . $e->getMessage())
                            ->danger()
                            ->send();
                    }
                }),
        ];
    }
}
