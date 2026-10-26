<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Console | Bugkos</title>
    @vite(['resources/css/app.css'])
</head>
<body class="font-sans antialiased bg-slate-100 flex h-screen overflow-hidden">

    <!-- Solid Admin Sidebar -->
    <aside class="w-64 flex-shrink-0 bg-slate-900 text-slate-300 flex flex-col z-20">
        <div class="h-16 flex items-center px-6 border-b border-slate-700/50 bg-slate-950/50">
            <span class="font-heading font-bold text-white text-lg tracking-wide">Bugkos Admin</span>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-1">
            <div class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-3 ml-2">System</div>
            <a href="#" class="flex items-center gap-3 px-3 py-2 bg-[#28C4B5]/20 text-[#28C4B5] rounded-md font-semibold text-sm border border-[#28C4B5]/30">
                Organizations
            </a>
            <a href="#" class="flex items-center gap-3 px-3 py-2 hover:bg-slate-800 rounded-md font-medium transition-colors text-sm">
                User Directory
            </a>
            <a href="#" class="flex items-center gap-3 px-3 py-2 hover:bg-slate-800 rounded-md font-medium transition-colors text-sm">
                Pagheras Ledger
            </a>
        </nav>
    </aside>

    <!-- Content Area -->
    <div class="flex-1 flex flex-col min-w-0">
        <header class="h-16 flex-shrink-0 bg-white border-b border-slate-200 px-8 flex justify-between items-center">
            <h2 class="font-heading text-lg font-semibold text-slate-800">Organization Approvals</h2>
        </header>
        <main class="flex-1 overflow-y-auto p-8">
            {{ $slot }}
        </main>
    </div>

    @livewireScripts
</body>
</html>
