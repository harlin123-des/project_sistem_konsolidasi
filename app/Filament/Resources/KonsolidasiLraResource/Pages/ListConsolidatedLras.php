<?php

namespace App\Filament\Resources\KonsolidasiLraResource\Pages;

use App\Filament\Resources\KonsolidasiLraResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Actions;
use Filament\Notifications\Notification;

class ListConsolidatedLras extends ListRecords
{
    protected static string $resource = KonsolidasiLraResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('export_masal')
                ->label('Export Excel')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('success')
                ->action(function (array $data, $livewire) {
                    $periodeId = $livewire->tableFilters['periode_id']['value'] ?? null;
                    if (!$periodeId) {
                        Notification::make()->title('Pilih Periode Terlebih Dahulu')->warning()->send();
                        return;
                    }
                    return \Maatwebsite\Excel\Facades\Excel::download(
                        new \App\Exports\ConsolidatedLraExport($periodeId), 
                        'LRA_Konsolidasi_Masal.xlsx'
                    );
                }),

            Actions\Action::make('print_masal')
                ->label('Cetak Laporan (PDF)')
                ->icon('heroicon-o-printer')
                ->color('danger')
                ->url(function ($livewire) {
                    $periodeId = $livewire->tableFilters['periode_id']['value'] ?? null;
                    return $periodeId ? route('reports.consolidated-lra', ['id' => $periodeId]) : null;
                })
                ->openUrlInNewTab()
                ->disabled(fn ($livewire) => !($livewire->tableFilters['periode_id']['value'] ?? null)),
        ];
    }
}
