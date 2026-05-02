<?php

namespace App\Filament\Resources\ImportDataLaporanResource\Pages;

use App\Filament\Resources\ImportDataLaporanResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewImportDataLaporan extends ViewRecord
{
    protected static string $resource = ImportDataLaporanResource::class;

    protected static ?string $title = 'Menu Validasi & Konsolidasi';

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('revalidate')
                ->label('MULAI VALIDASI ULANG')
                ->icon('heroicon-o-magnifying-glass')
                ->color('warning')
                ->action(fn () => ImportDataLaporanResource::runValidation($this->getRecord())),

            Actions\Action::make('consolidate')
                ->label('SIAP KONSOLIDASI')
                ->icon('heroicon-o-document-duplicate')
                ->color('success')
                ->requiresConfirmation()
                ->action(function () {
                    $record = $this->getRecord();
                    $service = new \App\Services\ConsolidationService();
                    
                    // Kita konsolidasi untuk periode ini
                    $result = $service->consolidateFromImport($record->periode_id, 'all');

                    if ($result['success']) {
                        $record->update(['status' => 'Selesai']);
                        \Filament\Notifications\Notification::make()
                            ->title('Konsolidasi Berhasil')
                            ->body($result['message'])
                            ->success()
                            ->send();
                    } else {
                        \Filament\Notifications\Notification::make()
                            ->title('Gagal Konsolidasi')
                            ->body($result['message'])
                            ->danger()
                            ->send();
                    }
                })
                ->visible(fn () => $this->getRecord()->status === 'Siap Konsolidasi'),

            Actions\EditAction::make(),
        ];
    }
}
