<x-filament-panels::page>
<form wire:submit.prevent="save">
        {{ $this->form }}

        <div class="mt-6">
            <button type="submit" class="bg-primary-600 px-4 py-2 text-white rounded-lg hover:bg-primary-500 font-bold">
                Simpan Perubahan
            </button>
        </div>
    </form>
</x-filament-panels::page>
