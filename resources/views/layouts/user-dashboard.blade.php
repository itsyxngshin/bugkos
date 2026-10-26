<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>The Realm | Bugkos</title>
    @vite(['resources/css/app.css'])
    <style>
        .ambient-tropical { opacity: 0; transition: opacity 0.5s ease; }
        html.tropical .ambient-tropical { opacity: 1; }
        html.tropical body { background-color: #FAF7F2; }
    </style>
</head>
<body class="font-sans antialiased bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 transition-colors duration-500 overflow-hidden flex h-screen">

    <!-- Subtle Mesh Background -->
    <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none ambient-tropical">
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-[#C8F4ED]/40 via-transparent to-transparent"></div>
    </div>

    <!-- Mica Sidebar -->
    <aside class="w-64 flex-shrink-0 bg-white/70 dark:bg-slate-900/70 backdrop-blur-xl border-r border-slate-200/80 dark:border-slate-800 z-20 hidden md:flex flex-col shadow-sm transition-colors duration-500">
        <div class="h-16 flex items-center px-6 border-b border-slate-200/60 dark:border-slate-800">
            <div class="w-8 h-8 bg-gradient-to-br from-[#28C4B5] to-[#1DAA97] rounded-md shadow-sm flex items-center justify-center mr-3">
                <span class="font-heading font-bold text-white text-lg">b</span>
            </div>
            <h1 class="font-heading text-xl font-bold tracking-tight">Bugkos.</h1>
        </div>
        <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-3 ml-2">The Realm</div>
            <!-- Links omitted for brevity, ensure they use dark: hover states -->
        </nav>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0 z-10 relative">
        <header class="h-16 flex-shrink-0 bg-white/70 dark:bg-slate-900/70 backdrop-blur-xl border-b border-slate-200/80 dark:border-slate-800 px-8 flex justify-between items-center shadow-sm transition-colors duration-500">
            <h2 class="font-heading text-xl font-semibold">Dashboard</h2>
            <div class="flex items-center gap-5">
                <!-- Pagheras HUD -->
                <div class="flex items-center gap-2.5 bg-white/80 dark:bg-slate-800/80 border border-slate-200/80 dark:border-slate-700 px-3 py-1.5 rounded-md shadow-sm">
                    <div class="w-6 h-6 rounded bg-gradient-to-br from-[#F89622] to-[#FDB96A] flex items-center justify-center text-white font-bold text-xs shadow-inner">P</div>
                    <div class="flex flex-col justify-center">
                        <span class="text-[9px] font-bold text-slate-400 uppercase leading-none">Pagheras</span>
                        <span class="font-heading font-semibold leading-none mt-0.5">1,240</span>
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-8">
            {{ $slot }}
        </main>
    </div>
    @livewireScripts
</body>
</html>
