@props(['name', 'title' => ''])

<!-- Alpine.js handles the state[cite: 6] via window events -->
<div
    x-data="{ show: false }"
    x-show="show"
    @open-modal.window="if ($event.detail === '{{ $name }}') show = true"
    @close-modal.window="if ($event.detail === '{{ $name }}') show = false"
    @keydown.escape.window="show = false"
    style="display: none;"
    class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6"
>
    <!-- Background Overlay -->
    <div
        x-show="show"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-slate-900/20 backdrop-blur-sm transition-opacity"
        @click="show = false"
    ></div>

    <!-- Mica Glassmorphism Dialog Panel -->
    <div
        x-show="show"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
        class="relative w-full max-w-lg bg-white/80 backdrop-blur-2xl border border-white/60 rounded-md shadow-[0_8px_40px_rgb(0,0,0,0.12)] overflow-hidden"
    >
        <!-- Modal Header -->
        <div class="px-6 py-4 border-b border-slate-200/60 bg-white/50 flex justify-between items-center">
            <h3 class="font-heading text-lg font-semibold text-slate-900">{{ $title }}</h3>
            <button @click="show = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <!-- Modal Content Slot -->
        <div class="px-6 py-5">
            {{ $slot }}
        </div>
    </div>
</div>
