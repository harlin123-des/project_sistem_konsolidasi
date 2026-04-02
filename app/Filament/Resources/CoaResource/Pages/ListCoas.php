<?php

namespace App\Filament\Resources\CoaResource\Pages;

use App\Filament\Resources\CoaResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCoas extends ListRecords
{
    protected static string $resource = CoaResource::class;

    public function getBreadcrumbs(): array
    {
        return [
            url('/akuntansi') => 'Home',
            '' => 'Master Data',
            null => 'Kode Rekening',
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\Action::make('perPage')
                ->view('filament.resources.coa-resource.per-page'),
            Actions\Action::make('importExcel')
                ->label('Import Excel')
                ->icon(new \Illuminate\Support\HtmlString(view('filament.resources.coa-resource.excel-icon')->render()))
                ->color('success')
                ->extraAttributes([
                    'class' => 'import-excel-button',
                    'style' => 'background-color: #1e4b52 !important; border-radius: 12px !important; padding: 10px 20px !important; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06) !important; color: white !important; font-weight: 600 !important;',
                ])
                ->form([
                    \Filament\Forms\Components\Placeholder::make('banner')
                        ->hiddenLabel()
                        ->content(view('filament.resources.coa-resource.excel-banner')),
                    \Filament\Forms\Components\FileUpload::make('attachment')
                        ->label('File Excel/CSV')
                        ->required()
                        ->disk('public')
                        ->acceptedFileTypes(['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-excel', 'text/csv'])
                        ->extraAttributes([
                            'class' => 'custom-file-upload',
                            'style' => 'background-color: #fdf6e3 !important; border: 2px dashed #7aa2a9 !important; border-radius: 12px !important; padding: 20px !important;',
                        ]),
                    \Filament\Forms\Components\Toggle::make('truncate')
                        ->label('Hapus data lama sebelum import?')
                        ->default(false)
                        ->onColor('success')
                        ->offColor('danger')
                        ->onIcon('heroicon-m-trash')
                        ->offIcon('heroicon-m-x-mark')
                        ->extraAttributes([
                            'class' => 'custom-toggle-container',
                            'style' => 'border: 1px solid #e5e7eb !important; border-radius: 9999px !important; padding: 4px 16px !important; display: inline-flex !important; align-items: center !important; font-weight: 600 !important;',
                        ]),
                ])
                ->action(function (array $data) {
                    $file = storage_path('app/public/' . $data['attachment']);
                    
                    try {
                        if ($data['truncate']) {
                            // Use delete() instead of truncate() to be safe with foreign keys
                            \App\Models\Coa::query()->delete();
                        }

                        \Maatwebsite\Excel\Facades\Excel::import(new \App\Imports\CoaImport, $file);
                        \Filament\Notifications\Notification::make()
                            ->title('Berhasil mengimpor data rekening')
                            ->success()
                            ->send();
                    } catch (\Exception $e) {
                        \Filament\Notifications\Notification::make()
                            ->title('Gagal mengimpor data: ' . $e->getMessage())
                            ->danger()
                            ->send();
                    }
                })
                ->modalSubmitActionLabel('Submit')
                ->modalCancelActionLabel('Cancel')
                ->modalSubmitAction(fn ($action) => $action->color('success')->extraAttributes(['style' => 'background-color: #107c41 !important; border-radius: 8px !important; font-weight: 700 !important;']))
                ->modalCancelAction(fn ($action) => $action->color('gray')->extraAttributes(['style' => 'background-color: white !important; color: #374151 !important; border: 1px solid #d1d5db !important; border-radius: 8px !important; font-weight: 700 !important;']))
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            CoaResource\Widgets\CoaStylesWidget::class,
        ];
    }
}
