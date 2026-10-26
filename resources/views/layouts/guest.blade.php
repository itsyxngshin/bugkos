<!-- resources/views/layouts/guest.blade.php -->
<!DOCTYPE html>
<!-- 1. Move the state manager to the HTML tag so the whole app can access it -->
<html
    lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    x-data="{
        mode: localStorage.getItem('theme') || 'light',
        setTheme(newMode) {
            this.mode = newMode;
            localStorage.setItem('theme', newMode);
        }
    }"
    x-init="$watch('mode', val => localStorage.setItem('theme', val))"
    :class="{ 'dark': mode === 'dark', 'tropical': mode === 'tropical' }"
>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <title>{{ $title ?? 'Bugkos Portal' }}</title>

    @vite(['resources/css/app.css'])

    <!-- Theme Styles -->
    <style>
        .ambient-tropical { opacity: 0; transition: opacity 0.5s ease; }
        html.tropical .ambient-tropical { opacity: 1; }
        html.tropical body { background-color: #FAF7F2; }
    </style>
</head>
<body class="font-sans antialiased bg-[#FAF7F2] dark:bg-slate-900 text-stone-900 dark:text-slate-100 transition-colors duration-500 selection:bg-[#F89622] selection:text-white">

    <div class="relative min-h-screen overflow-hidden flex flex-col">
        <!-- Ambient Tropical Background (Only visible in Tropical Mode) -->
        <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none ambient-tropical">
            <div class="absolute top-[-10%] right-[-5%] w-[800px] h-[800px] bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-[#FFC570]/30 via-[#FAF7F2]/0 to-transparent animate-blob"></div>
            <div class="absolute top-[20%] left-[-10%] w-[600px] h-[600px] bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-[#C8F4ED]/40 via-[#FAF7F2]/0 to-transparent animate-blob" style="animation-delay: 2s;"></div>
            <svg class="absolute inset-0 w-full h-full text-[#28C4B5]/5" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="grid-bg" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
                        <path d="M0 40 L40 40 L40 0" stroke="currentColor" stroke-width="0.5" fill="none"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#grid-bg)" />
            </svg>
        </div>

        <!-- Livewire Component Injected Here -->
        <main class="relative z-10 flex-grow">
            {{ $slot }}
        </main>
    </div>

    @livewireScripts
</body>
</html>
