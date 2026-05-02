<?php

namespace App\Filament\Pages;

use App\Models\ImportDataLaporan;
use App\Models\Periode;
use App\Services\ConsolidationService;
use Filament\Pages\Page;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\DB;

class ValidasiLaporanDashboard extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';
    protected static ?string $navigationLabel = 'Validasi Laporan';
    protected static ?string $title = 'Validasi Laporan';
    protected static ?string $navigationGroup = 'Data Proses';
    protected static ?int $navigationSort = 3;

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    public function getBreadcrumbs(): array
    {
        return [
            '#' => 'Validasi Laporan',
            '' => 'Dashboard',
        ];
    }

    public static function canAccess(): bool
    {
        return auth()->user()?->role === 'akuntansi';
    }

    protected static string $view = 'filament.pages.validasi-laporan-dashboard';

    public $selectedPeriodeId = null;
    public $periodes = [];

    public function mount()
    {
        $this->periodes = Periode::orderBy('tahun', 'desc')->get();
        if ($this->periodes->isNotEmpty()) {
            $this->selectedPeriodeId = $this->periodes->first()->id;
        }
    }

    protected function getViewData(): array
    {
        $query = ImportDataLaporan::query();
        
        if ($this->selectedPeriodeId) {
            $query->where('periode_id', $this->selectedPeriodeId);
        }

        $allData = $query->where('status', '!=', 'Draft')->get();

        return [
            'lraData' => $allData->where('tipe_laporan', 'Laporan Realisasi Anggaran'),
            'loData' => $allData->where('tipe_laporan', 'Laporan Operasional'),
            'neracaData' => $allData->where('tipe_laporan', 'Neraca'),
            'periodeOptions' => $this->periodes,
        ];
    }

    public function runRevalidate($id)
    {
        $record = ImportDataLaporan::find($id);
        if ($record) {
            \App\Filament\Resources\ImportDataLaporanResource::runValidation($record);
            Notification::make()->title('Validasi Ulang Berhasil')->success()->send();
        }
    }

    public function runConsolidate($id, $type)
    {
        $record = ImportDataLaporan::find($id);
        if (!$record) return;

        $service = new ConsolidationService();
        $result = $service->consolidateFromImport($record->periode_id, 'all');

        if ($result['success']) {
            $record->update(['status' => 'Selesai']);
            Notification::make()->title('Konsolidasi Berhasil')->success()->send();
        } else {
            Notification::make()->title('Gagal Konsolidasi')->body($result['message'])->danger()->send();
        }
    }
    
    public function updatedSelectedPeriodeId()
    {
        // Livewire auto-refresh
    }
}
