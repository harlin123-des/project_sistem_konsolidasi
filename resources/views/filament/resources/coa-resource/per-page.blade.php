<div class="flex items-center gap-x-3 px-3 py-2 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-sm">
    <label for="tableRecordsPerPage" class="text-sm font-medium text-gray-700 dark:text-gray-200 whitespace-nowrap">
        Per page
    </label>
    <input 
        type="number" 
        id="tableRecordsPerPage"
        wire:model.live="tableRecordsPerPage"
        class="block w-24 px-3 py-1.5 text-sm rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-primary-500 focus:ring-primary-500 shadow-sm transition duration-75"
        min="1"
    />
</div>
