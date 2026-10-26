
<header
    x-data="{ mobileMenuOpen: false }"
    class="sticky top-0 z-50 bg-white/70 dark:bg-slate-900/70 backdrop-blur-lg border-b border-stone-200/50 dark:border-slate-700/50 transition-colors duration-500"
>
    <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
        <!-- Brand Logo -->
        <a href="/" wire:navigate class="flex items-center gap-2.5 group">
            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#F89622] to-[#FDB96A] flex items-center justify-center text-white font-heading font-bold text-xl shadow-sm group-hover:-rotate-3 transition-transform duration-300">
                b
            </div>
            <span class="font-heading text-2xl font-bold tracking-tight text-stone-900 dark:text-white transition-colors duration-500">bugkos</span>
        </a>

        <!-- Desktop Center Links -->
        <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-stone-600 dark:text-slate-300">
            <a href="/#about" class="hover:text-[#F89622] transition-colors">About</a>
            <a href="/#spheres" class="hover:text-[#F89622] transition-colors">Communities</a>
            <a href="/#events" class="hover:text-[#F89622] transition-colors">Events</a>
            <a href="/#faq" class="hover:text-[#F89622] transition-colors">FAQ</a>
        </nav>

        <!-- Desktop Auth CTAs -->
        <div class="hidden md:flex items-center gap-4">
            <a href="{{ route('login') }}" wire:navigate class="text-sm font-semibold text-stone-700 dark:text-slate-200 hover:text-[#F89622] dark:hover:text-[#F89622] px-3 py-2 transition-colors">
                Sign in
            </a>
            <a href="{{ route('register') }}" wire:navigate class="px-5 py-2.5 bg-gradient-to-r from-[#F89622] to-[#FDB96A] text-white font-heading font-semibold text-sm rounded-full shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all">
                Join a community
            </a>
        </div>

        <!-- Mobile Menu Toggle Button -->
        <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden p-2 text-stone-600 dark:text-slate-300 hover:text-stone-900 dark:hover:text-white transition-colors" aria-label="Toggle Menu">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-show="!mobileMenuOpen"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-show="mobileMenuOpen" style="display: none;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
    </div>

    <!-- Mobile Dropdown Menu (Alpine.js) -->
    <div
        x-show="mobileMenuOpen"
        @click.away="mobileMenuOpen = false"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        class="md:hidden absolute top-20 left-0 w-full bg-white/95 dark:bg-slate-900/95 backdrop-blur-md border-b border-stone-200/50 dark:border-slate-800 shadow-xl transition-colors duration-500"
        style="display: none;"
    >
        <div class="px-6 py-6 flex flex-col space-y-5">
            <a href="/#about" @click="mobileMenuOpen = false" class="text-sm font-bold text-stone-800 dark:text-slate-200 hover:text-[#F89622] transition-colors">About</a>
            <a href="/#spheres" @click="mobileMenuOpen = false" class="text-sm font-bold text-stone-800 dark:text-slate-200 hover:text-[#F89622] transition-colors">Communities</a>
            <a href="/#events" @click="mobileMenuOpen = false" class="text-sm font-bold text-stone-800 dark:text-slate-200 hover:text-[#F89622] transition-colors">Events</a>
            <a href="/#faq" @click="mobileMenuOpen = false" class="text-sm font-bold text-stone-800 dark:text-slate-200 hover:text-[#F89622] transition-colors">FAQ</a>

            <div class="h-px w-full bg-stone-100 dark:bg-slate-800 my-2 transition-colors duration-500"></div>

            <a href="{{ route('login') }}" wire:navigate class="text-sm font-bold text-stone-800 dark:text-slate-200 hover:text-[#F89622] transition-colors">Sign in</a>
            <a href="{{ route('register') }}" wire:navigate class="text-center px-5 py-3 bg-gradient-to-r from-[#F89622] to-[#FDB96A] text-white font-heading font-semibold text-sm rounded-full shadow-sm hover:shadow-md transition-all">
                Join a community
            </a>
        </div>
    </div>
</header>
