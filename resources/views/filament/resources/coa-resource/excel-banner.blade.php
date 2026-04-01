<div class="relative overflow-hidden bg-[#fdf6e3] rounded-2xl p-6 shadow-sm border border-[#e5e7eb]">
    <!-- Decorative background elements (simplified) -->
    <div class="absolute top-0 right-0 w-32 h-32 opacity-10 pointer-events-none">
        <svg viewBox="0 0 100 100" class="w-full h-full text-teal-800" fill="currentColor">
            <path d="M0,0 L100,0 L100,100 Z" />
        </svg>
    </div>

    <div class="flex flex-col md:flex-row items-center gap-6">
        <!-- Icon Group on Left (Using Generated Image) -->
        <div class="relative w-32 h-32 flex items-center justify-center shrink-0">
            <!-- Background circle -->
            <div class="absolute inset-0 bg-[#e8f4f8] rounded-full opacity-50 shadow-inner"></div>
            
            <!-- Generated Image Illustration -->
            <img src="{{ asset('assets/images/excel_import_illustration.png') }}" alt="Excel Import Illustration" class="relative z-10 w-28 h-28 object-contain">
        </div>

        <!-- Content Area -->
        <div class="flex-1 text-center md:text-left">
            <h2 class="text-2xl font-bold text-[#1e4b52] mb-1">Format Excel / CSV</h2>
            <p class="text-gray-600 mb-3">Pastikan file memiliki header wajib:</p>
            
            <div class="flex flex-col gap-2 mb-4">
                <div class="flex items-center gap-2">
                    <div class="bg-[#e8f4f8] p-1 rounded-md">
                        <svg class="w-4 h-4 text-teal-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M17.707 9.293a1 1 0 010 1.414l-7 7a1 1 0 01-1.414 0l-7-7A.997.997 0 012 10V5a3 3 0 013-3h5c.266 0 .52.105.707.293l7 7zM5 6a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <span class="font-bold bg-[#fde68a] px-1 rounded text-sm text-[#0f172a]">kode_akun</span>
                    <span class="text-sm text-gray-500">(Kode Rekening)</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="bg-[#e8f4f8] p-1 rounded-md">
                        <svg class="w-4 h-4 text-teal-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M17.707 9.293a1 1 0 010 1.414l-7 7a1 1 0 01-1.414 0l-7-7A.997.997 0 012 10V5a3 3 0 013-3h5c.266 0 .52.105.707.293l7 7zM5 6a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <span class="font-bold bg-[#fde68a] px-1 rounded text-sm text-[#0f172a]">nama_akun</span>
                    <span class="text-sm text-gray-500">(Nama Rekening)</span>
                </div>
            </div>

            <!-- Download Button -->
            <a href="/coa-template-download" target="_blank" class="inline-flex items-center px-4 py-2 bg-[#7aa2a9] hover:bg-[#1e4b52] text-white text-sm font-semibold rounded-lg shadow-sm transition-all duration-200 gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
                Download Template Excel/CSV
            </a>
        </div>
    </div>
</div>
