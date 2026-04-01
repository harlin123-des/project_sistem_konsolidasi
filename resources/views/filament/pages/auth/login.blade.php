<div class="fi-simple-layout fixed inset-0 z-[100] grid place-items-center overflow-auto p-4 md:p-8">
    <!-- Background Layer -->
    <div class="fixed inset-0 z-0 bg-cover bg-center bg-no-repeat" style="background-image: url('https://images.unsplash.com/photo-1518066000714-5d58d99d3d4b?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80');"></div>
    <div class="fixed inset-0 z-10 bg-slate-900/40 backdrop-blur-sm"></div>

    <!-- Login Card -->
    <div class="relative z-20 w-full max-w-[450px]">
        <div class="bg-white p-8 sm:p-10 rounded-3xl shadow-2xl border border-slate-200">
            <div class="flex justify-center mb-10">
                <div class="w-20 h-20 bg-gradient-to-br from-blue-500 to-blue-700 rounded-2xl flex items-center justify-center p-4 shadow-xl">
                    <svg class="w-full h-full text-white" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2L4 5V11C4 16.19 7.41 21.05 12 22.5C16.59 21.05 20.19 16.19 20.19 11V5L12 2Z"/>
                        <circle cx="15" cy="8" r="2" fill="#FEF3C7"/>
                        <path d="M6 18l4-4 3 3 5-5v6H6z" fill="#E0F2FE"/>
                    </svg>
                </div>
            </div>

            <form wire:submit="authenticate" class="space-y-6">
                {{ $this->form }}

                <div class="flex items-center gap-2">
                    <input type="checkbox" wire:model="remember" id="remember" class="w-4 h-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500 cursor-pointer">
                    <label for="remember" class="text-sm font-medium text-slate-700 cursor-pointer">Remember Me</label>
                </div>

                <x-filament::button type="submit" size="lg" class="w-full bg-blue-600 hover:bg-blue-700 shadow-lg font-bold text-white py-3 rounded-xl transition-all active:scale-[0.98]">
                    Log In
                </x-filament::button>
            </form>

            <div class="mt-8 text-center space-y-4">
                <a href="#" class="text-sm font-semibold text-slate-500 hover:text-blue-600 transition-colors">Lost your password?</a>
                <div class="text-sm text-slate-400">
                    &larr; <a href="/" class="hover:text-blue-600 transition-colors">Go to Born To Be Wild</a>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Aggressively override Filament Simple Layout */
        body {
            margin: 0 !important;
            padding: 0 !important;
            overflow: hidden !important;
        }
        .fi-simple-layout {
            display: grid !important;
            background: none !important;
            padding: 1rem !important;
        }
        .fi-simple-main {
            display: contents !important;
        }
        .fi-simple-main > div {
            display: contents !important;
        }
        /* Hide default Filament wrappers that might cause full-screen behavior */
        .fi-simple-page {
            display: contents !important;
        }
        main {
            padding: 0 !important;
        }
        /* Custom form style for cleaner look */
        .fi-fo-text-input input {
            padding-top: 0.75rem !important;
            padding-bottom: 0.75rem !important;
        }
    </style>
</div>
