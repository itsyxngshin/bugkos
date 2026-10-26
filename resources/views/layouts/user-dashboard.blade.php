<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>The Realm | Bugkos</title>
    @vite(['resources/css/app.css'])
</head>
<body class="font-sans antialiased bg-slate-50 overflow-hidden flex h-screen">

    <!-- Mica Sidebar -->
    <aside class="w-64 flex-shrink-0 bg-white/70 backdrop-blur-xl border-r border-slate-200/80 z-20 hidden md:flex flex-col shadow-[4px_0_24px_rgba(0,0,0,0.02)]">
        <div class="h-16 flex items-center px-6 border-b border-slate-200/60">
            <div class="w-8 h-8 bg-gradient-to-br from-[#28C4B5] to-[#1DAA97] rounded-md shadow-sm flex items-center justify-center mr-3">
                <span class="font-heading font-bold text-white text-lg">B</span>
            </div>
            <h1 class="font-heading text-xl font-bold text-slate-800 tracking-tight">Bugkos.</h1>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto custom-scrollbar">
            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-3 ml-2">The Realm</div>

            <a href="#" class="flex items-center gap-3 px-3 py-2 text-[#E68111] bg-[#F89622]/10 rounded-md font-semibold border border-[#F89622]/20 shadow-sm transition-colors text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Ecosystem Catalog
            </a>
            <a href="#" class="flex items-center gap-3 px-3 py-2 text-slate-600 hover:bg-slate-200/50 rounded-md font-medium transition-colors text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                Upcoming Events
            </a>
        </nav>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0 z-10 relative">

        <!-- Subtle Mesh Background for the Content Area -->
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-[#28C4B5]/10 rounded-full mix-blend-multiply filter blur-[100px] pointer-events-none -z-10"></div>

        <!-- Mica Top Navigation & Pagheras HUD -->
        <header class="h-16 flex-shrink-0 bg-white/70 backdrop-blur-xl border-b border-slate-200/80 px-8 flex justify-between items-center shadow-sm">
            <h2 class="font-heading text-xl font-semibold text-slate-800">Dashboard</h2>

            <div class="flex items-center gap-5">
                <!-- Pagheras HUD -->
                <div class="flex items-center gap-2.5 bg-white/80 border border-slate-200/80 px-3 py-1.5 rounded-md shadow-sm cursor-pointer hover:border-[#F89622]/50 transition-colors">
                    <div class="w-6 h-6 rounded bg-gradient-to-br from-[#F89622] to-[#FDB96A] flex items-center justify-center text-white font-bold text-xs shadow-inner">P</div>
                    <div class="flex flex-col justify-center">
                        <span class="text-[9px] font-bold text-slate-400 uppercase leading-none">Pagheras</span>
                        <span class="font-heading font-semibold text-slate-800 leading-none mt-0.5">1,240</span>
                    </div>
                </div>

                <!-- User Profile -->
                <button class="w-8 h-8 rounded-md bg-slate-200 border border-slate-300 overflow-hidden shadow-sm focus:ring-2 focus:ring-[#28C4B5]">
                    <img src="https://ui-avatars.com/api/?name=Student+User&background=28C4B5&color=fff" alt="Avatar">
                </button>
            </div>
        </header>

        <!-- Livewire Page Content -->
        <main class="flex-1 overflow-y-auto custom-scrollbar p-8">
            {{ $slot }}
        </main>
    </div>

    @livewireScripts
</body>
</html>
