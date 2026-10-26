<?php

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] #[Title('Bugkos · Life’s better with your kind of people')] class extends Component
{
    public function with(): array
    {
        return [
            'stats' => [
                ['value' => '2,200+', 'label' => 'active Bicolano students & locals'],
                ['value' => '45+', 'label' => 'BU & community spheres'],
                ['value' => '120+', 'label' => 'monthly tambayans across Albay'],
                ['value' => '12', 'label' => 'ecosystems thriving in Region V'],
            ],
            'featuredSpheres' => [
                [
                    'tag' => 'ARTS & CULTURE · TIER 3',
                    'name' => 'The Creative Tambayan',
                    'description' => 'Zine making, acoustic nights, and collaborative murals for campus creatives around Legazpi and Daraga.',
                    'members' => '180 members',
                    'image' => 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=600&q=80',
                ],
                [
                    'tag' => 'OUTDOORS & WELLNESS · TIER 2',
                    'name' => 'Weekends Outside',
                    'description' => 'Trail hikes on Mayon, coastal cleanups in Pio Duran, and sunrise runs across the region.',
                    'members' => '340 members',
                    'image' => 'https://images.unsplash.com/photo-1551632811-561732d1e306?auto=format&fit=crop&w=600&q=80',
                ],
                [
                    'tag' => 'ACADEMIC & TECH · TIER 2',
                    'name' => 'Coffee & Conversations',
                    'description' => 'Casual peer mentorship, code reviews, and big ideas in small local cafes near Bicol University.',
                    'members' => '215 members',
                    'image' => 'https://images.unsplash.com/photo-1517486808906-6ca8b3f04846?auto=format&fit=crop&w=600&q=80',
                ],
            ],
            'upcomingEvents' => [
                [
                    'day' => '24',
                    'month' => 'OCT',
                    'org' => 'The Creative Tambayan · Tier 3',
                    'title' => 'Make something, meet someone: Clay & Zine Workshop',
                    'location' => 'BU Daraga Campus Courtyard',
                    'pagheras' => '+50 Pagheras',
                    'spots' => '14 spots left',
                ],
                [
                    'day' => '26',
                    'month' => 'OCT',
                    'org' => 'Weekends Outside · Tier 2',
                    'title' => 'A slow Sunday on the trail + Eco Check-in',
                    'location' => 'Pio Duran Coastal Port',
                    'pagheras' => '+100 Pagheras',
                    'spots' => 'few spots left',
                ],
                [
                    'day' => '29',
                    'month' => 'OCT',
                    'org' => 'CBEM Sphere · Tier 2',
                    'title' => 'Big ideas, small coffee shop: Social Enterprise Pitch',
                    'location' => 'Third Wave Roasters, Legazpi City',
                    'pagheras' => '+75 Pagheras',
                    'spots' => 'open to all',
                ],
            ],
            'faqs' => [
                [
                    'q' => 'What exactly is Bugkos?',
                    'a' => 'Bugkos is an organization development platform connecting Tier 1 university ecosystems like Bicol University, Tier 2 college spheres like BU CBEM, and Tier 3 local communities into one inclusive space where you can join events, check in digitally, and earn Pagheras rewards.',
                ],
                [
                    'q' => 'Is it free to join?',
                    'a' => 'Yes! Creating an individual or BU student account is completely free. Some specialized organization workshops may have material fees, but platform access is open to all Bicolanos.',
                ],
                [
                    'q' => 'How do Pagheras points work?',
                    'a' => 'Every time you attend an accredited event across Albay, complete a community task, or submit a post-event evaluation, you earn Pagheras points in your immutable digital ledger to unlock exclusive organization perks.',
                ],
                [
                    'q' => 'What if I’m shy or coming alone?',
                    'a' => 'Most members attend their first event solo! Look for events tagged "First-Timer Friendly"—officers from Legazpi to Pio Duran are trained to welcome you right at digital check-in.',
                ],
            ],
        ];
    }
}; ?>

<style>
    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-8px); }
    }
    .animate-float-slow {
        animation: float 4s ease-in-out infinite;
    }

    @keyframes blob {
        0% { transform: translate(0px, 0px) scale(1); }
        33% { transform: translate(30px, -50px) scale(1.1); }
        66% { transform: translate(-20px, 20px) scale(0.9); }
        100% { transform: translate(0px, 0px) scale(1); }
    }
    .animate-blob {
        animation: blob 10s infinite;
    }

    /* Tropical mode ambient backgrounds */
    .ambient-tropical { opacity: 0; transition: opacity 0.5s ease; }
    html.tropical .ambient-tropical { opacity: 1; }
</style>

<!-- Main Container with Dark Mode support -->
<div class="min-h-screen bg-[#FAF7F2] dark:bg-slate-900 transition-colors duration-500 relative text-stone-900 dark:text-slate-100 font-sans antialiased selection:bg-[#F89622] selection:text-white">

    <!-- Theme Switcher (Alpine.js) with properly functioning class toggles -->
    <div class="fixed bottom-6 right-6 z-50 flex bg-white/80 dark:bg-slate-800/80 backdrop-blur-md border border-stone-200 dark:border-slate-700 p-1.5 rounded-full shadow-lg gap-1">

            <button @click="setTheme('light')" :class="mode === 'light' ? 'bg-[#28C4B5] text-white shadow-sm' : 'text-stone-500 dark:text-slate-400 hover:text-stone-700 dark:hover:text-slate-200'" class="p-2 rounded-full transition-all" title="Light Mode">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
            </button>
            <button @click="setTheme('dark')" :class="mode === 'dark' ? 'bg-slate-700 text-white shadow-sm' : 'text-stone-500 dark:text-slate-400 hover:text-stone-700 dark:hover:text-slate-200'" class="p-2 rounded-full transition-all" title="Dark Mode">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" /></svg>
            </button>
            <button @click="setTheme('tropical')" :class="mode === 'tropical' ? 'bg-[#F89622] text-white shadow-sm' : 'text-stone-500 dark:text-slate-400 hover:text-stone-700 dark:hover:text-slate-200'" class="p-2 rounded-full transition-all" title="Tropical Mode">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" /></svg>
            </button>
    </div>

    <!-- Ambient Tropical Background (Fluid Mesh) -->
    <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none ambient-tropical">
        <div class="absolute top-[-10%] right-[-5%] w-[800px] h-[800px] bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-[#FFC570]/30 via-[#FAF7F2]/0 to-transparent animate-blob"></div>
        <div class="absolute top-[20%] left-[-10%] w-[600px] h-[600px] bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-[#C8F4ED]/40 via-[#FAF7F2]/0 to-transparent animate-blob" style="animation-delay: 2s;"></div>
    </div>

    <!-- INJECT REUSABLE NAVBAR -->
    <div class="relative z-20">
        <x-guest-navbar />
    </div>

    <!-- HERO SECTION -->
    <section class="relative z-10 pt-12 pb-20 md:py-24 overflow-hidden">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

            <div class="lg:col-span-6 space-y-6">
                <!-- Static Glow Badge with Icon -->
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/60 dark:bg-slate-800/60 backdrop-blur-md border border-[#F89622]/20 text-[#D97706] dark:text-[#FFC570] text-xs font-bold uppercase tracking-wider shadow-sm">
                    <svg class="w-3.5 h-3.5 text-[#F89622]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                    A Community of Communities
                </div>

                <h1 class="font-heading text-5xl sm:text-6xl lg:text-[64px] font-bold tracking-tight text-stone-900 dark:text-white leading-[1.06]">
                    Bicol's student life <br />
                    is better with your <br />
                    kind of people.
                </h1>

                <p class="text-stone-600 dark:text-slate-400 text-lg leading-relaxed max-w-xl">
                    Find your college sphere at Bicol University, join local organizations in Pio Duran, and turn shared interests into real-life friendships across our thriving regional ecosystem.
                </p>

                <div class="pt-2 flex flex-wrap items-center gap-4">
                    <a href="{{ route('register') }}" wire:navigate class="px-7 py-3.5 bg-gradient-to-r from-[#F89622] to-[#FDB96A] text-white font-heading font-semibold rounded-full shadow-lg shadow-[#F89622]/30 hover:-translate-y-0.5 transition-all duration-300 flex items-center gap-2">
                        <span>Explore Albay communities</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                    <a href="#how-it-works" class="px-6 py-3.5 text-stone-700 dark:text-slate-300 hover:text-stone-900 dark:hover:text-white font-semibold text-sm flex items-center gap-1.5 transition-colors">
                        <span>How it works</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </a>
                </div>

                <div class="pt-4 flex items-center gap-4">
                    <div class="flex -space-x-2.5">
                        <img class="w-9 h-9 rounded-full border-2 border-[#FAF7F2] dark:border-slate-900 object-cover" src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=120&q=80" alt="Member">
                        <img class="w-9 h-9 rounded-full border-2 border-[#FAF7F2] dark:border-slate-900 object-cover" src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=120&q=80" alt="Member">
                        <img class="w-9 h-9 rounded-full border-2 border-[#FAF7F2] dark:border-slate-900 object-cover" src="https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=120&q=80" alt="Member">
                    </div>
                    <p class="text-xs text-stone-500 dark:text-slate-500 font-medium">
                        <strong class="text-stone-800 dark:text-slate-300">2,200+ students & locals</strong> already found their sphere
                    </p>
                </div>
            </div>

            <!-- Geometric & Photo Collage -->
            <div class="lg:col-span-6 relative">
                <div class="grid grid-cols-12 gap-4 items-center">
                    <div class="col-span-7 relative">
                        <div class="aspect-square rounded-full overflow-hidden border-4 border-white dark:border-slate-800 shadow-xl">
                            <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=700&q=80" alt="Students gathering" class="w-full h-full object-cover">
                        </div>
                        <div class="absolute -bottom-3 -right-4 z-20 bg-white/90 dark:bg-slate-800/90 backdrop-blur-md border border-[#F89622]/30 text-stone-800 dark:text-slate-200 px-4 py-2 rounded-full shadow-lg text-xs font-bold -rotate-3 flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-[#F89622]" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                            </svg>
                            You're welcome here!
                        </div>
                    </div>
                    <div class="col-span-5">
                        <div class="aspect-square rounded-3xl bg-gradient-to-br from-[#FFC570] to-[#F8991D] flex items-center justify-center p-6 shadow-lg">
                            <svg class="w-24 h-24 text-white/90" viewBox="0 0 100 100" fill="currentColor">
                                <polygon points="50,5 64,36 98,36 70,57 81,91 50,70 19,91 30,57 2,36 36,36" />
                            </svg>
                        </div>
                    </div>
                    <div class="col-span-5 flex justify-end">
                        <div class="w-4/5 aspect-square rounded-t-full bg-[#C8F4ED] dark:bg-[#C8F4ED]/80 flex items-center justify-center shadow-md">
                            <div class="w-1/2 aspect-square rounded-full bg-[#F89622] shadow-inner"></div>
                        </div>
                    </div>
                    <div class="col-span-7">
                        <div class="relative rounded-3xl overflow-hidden shadow-xl border-4 border-white dark:border-slate-800 aspect-4/3">
                            <img src="https://images.unsplash.com/photo-1544531586-fde5298cdd40?auto=format&fit=crop&w=700&q=80" alt="Creative workshop" class="w-full h-full object-cover">
                            <div class="absolute bottom-3 left-3 bg-white/90 dark:bg-slate-900/90 backdrop-blur-md px-3.5 py-1.5 rounded-full text-[11px] font-bold text-stone-800 dark:text-slate-200 flex items-center gap-1.5 shadow-xs">
                                <svg class="w-3.5 h-3.5 text-[#28C4B5]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                Happenings every week
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- 3. METRICS BAR -->
    <section class="relative z-10 border-y border-stone-200/50 dark:border-slate-800/50 bg-white/40 dark:bg-slate-900/40 backdrop-blur-sm">
        <div class="max-w-7xl mx-auto px-6 py-8 grid grid-cols-2 lg:grid-cols-5 gap-6 items-center">
            <div class="col-span-2 lg:col-span-1 text-sm font-semibold text-stone-700 dark:text-slate-300 leading-snug">
                Real connections toward a <span class="text-[#F89622] underline decoration-2 underline-offset-4">bigger sense of belonging.</span>
            </div>
            @foreach($stats as $stat)
                <div class="flex items-baseline gap-2.5 lg:justify-center">
                    <span class="font-heading text-3xl font-bold text-[#F89622]">{{ $stat['value'] }}</span>
                    <span class="text-xs text-stone-500 dark:text-slate-500 font-medium">{{ $stat['label'] }}</span>
                </div>
            @endforeach
        </div>
    </section>

    <!-- 4. ETYMOLOGY / MEANING CALLOUT -->
    <section id="about" class="relative z-10 py-20 max-w-7xl mx-auto px-6 border-t border-transparent">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-start">
            <div class="md:col-span-4">
                <span class="flex items-center gap-1 text-[11px] font-bold uppercase tracking-widest text-[#F89622]">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477-4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    The Oragon Spirit
                </span>
                <h2 class="font-heading text-4xl font-bold text-stone-900 dark:text-white mt-2">bug·kos</h2>
                <p class="text-xs italic text-stone-500 dark:text-slate-500 mt-1">/boog-kós/ · Bikol & Tagalog noun · bound together; unity</p>
            </div>
            <div class="md:col-span-8 space-y-4">

                <h3 class="font-heading text-3xl md:text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-[#F89622] to-[#28C4B5] dark:from-[#FFC570] dark:to-[#8CE9DF] tracking-tight drop-shadow-sm animate-float-slow pb-2">
                    Different stories. One beautiful thing in common.
                </h3>

                <p class="text-stone-600 dark:text-slate-400 leading-relaxed text-base">
                    Just like a bundle of fibers tied together for strength, Bugkos unites overarching university ecosystems (Tier 1), academic college spheres like BU CBEM (Tier 2), and grassroots interest communities in towns like Pio Duran (Tier 3). Whether you are organizing a region-wide summit or looking for a quiet afternoon sketch club in Legazpi, there is a space waiting for you.
                </p>
            </div>
        </div>
    </section>

    <!-- SPHERES / COMMUNITIES -->
    <section id="spheres" class="relative z-10 py-16 max-w-7xl mx-auto px-6">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-10 gap-4">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-widest text-[#F89622]">Communities</span>
                <h2 class="font-heading text-3xl sm:text-4xl font-bold text-stone-900 dark:text-white mt-1">Big interests. Good company.</h2>
            </div>
            <a href="{{ route('register') }}" wire:navigate class="text-sm font-bold text-stone-700 dark:text-slate-300 hover:text-[#F89622] dark:hover:text-[#F89622] flex items-center gap-1 transition-colors">
                <span>See all 45+ spheres</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
            @foreach($featuredSpheres as $sphere)
                <div class="group bg-white/80 dark:bg-slate-800/80 backdrop-blur-md rounded-3xl border border-stone-200/50 dark:border-slate-700/50 overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col">
                    <div class="aspect-16/10 overflow-hidden relative">
                        <img src="{{ $sphere['image'] }}" alt="{{ $sphere['name'] }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
                        <div>
                            <div class="flex items-center justify-between text-[10px] font-bold uppercase tracking-wider text-[#F89622]">
                                <span>{{ $sphere['tag'] }}</span>
                                <svg class="w-3.5 h-3.5 text-stone-400 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </div>
                            <h3 class="font-heading text-xl font-bold text-stone-900 dark:text-white mt-1.5">{{ $sphere['name'] }}</h3>
                            <p class="text-sm text-stone-600 dark:text-slate-400 mt-2 leading-relaxed">{{ $sphere['description'] }}</p>
                        </div>
                        <div class="pt-4 border-t border-stone-100 dark:border-slate-700/50 flex items-center justify-between text-xs text-stone-500 dark:text-slate-400 font-medium">
                            <span class="flex items-center gap-1.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                {{ $sphere['members'] }}
                            </span>
                            <span class="text-[#28C4B5] dark:text-[#8CE9DF] font-semibold">Active Sphere</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- 6. 3-STEP ONBOARDING STRIP -->
    <section id="how-it-works" class="relative z-10 py-20 bg-gradient-to-r from-[#FDECE6]/70 to-[#FAF7F2] dark:from-slate-800 dark:to-slate-900 border-y border-[#F89622]/10 dark:border-slate-800 my-12">
        <div class="max-w-7xl mx-auto px-6">
            <span class="text-[11px] font-bold uppercase tracking-widest text-[#F89622]">How It Works</span>
            <h2 class="font-heading text-3xl sm:text-4xl font-bold text-stone-900 dark:text-white mt-1 mb-12">Your people are a few steps away.</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <div class="space-y-3">
                    <div class="flex items-center justify-between border-b border-stone-300/70 dark:border-slate-700 pb-3">
                        <span class="w-8 h-8 rounded-lg bg-[#FFC570]/30 text-[#F8991D] flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </span>
                        <span class="font-heading text-2xl font-bold text-stone-400 dark:text-slate-500">01</span>
                    </div>
                    <h3 class="font-heading text-lg font-bold text-stone-900 dark:text-white pt-1">Follow your curiosity</h3>
                    <p class="text-sm text-stone-600 dark:text-slate-400 leading-relaxed">Create your BU student or individual profile, pick your academic college or industry, and tag the interests that excite you.</p>
                </div>

                <div class="space-y-3">
                    <div class="flex items-center justify-between border-b border-stone-300/70 dark:border-slate-700 pb-3">
                        <span class="w-8 h-8 rounded-lg bg-[#C8F4ED]/50 text-[#28C4B5] flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </span>
                        <span class="font-heading text-2xl font-bold text-stone-400 dark:text-slate-500">02</span>
                    </div>
                    <h3 class="font-heading text-lg font-bold text-stone-900 dark:text-white pt-1">Find your common ground</h3>
                    <p class="text-sm text-stone-600 dark:text-slate-400 leading-relaxed">Browse Tier 1 University Ecosystems, Tier 2 College Spheres, and Tier 3 Local Communities. Join groups and RSVP to upcoming events.</p>
                </div>

                <div class="space-y-3">
                    <div class="flex items-center justify-between border-b border-stone-300/70 dark:border-slate-700 pb-3">
                        <span class="w-8 h-8 rounded-lg bg-[#FFC570]/30 text-[#F8991D] flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <span class="font-heading text-2xl font-bold text-stone-400 dark:text-slate-500">03</span>
                    </div>
                    <h3 class="font-heading text-lg font-bold text-stone-900 dark:text-white pt-1">Show up & earn Pagheras</h3>
                    <p class="text-sm text-stone-600 dark:text-slate-400 leading-relaxed">Check in digitally at events across Albay, complete evaluations for automated certificates, and earn Pagheras points for member perks.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. UPCOMING EVENTS SCHEDULE -->
    <section id="events" class="relative z-10 py-16 max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">

            <div class="lg:col-span-4 space-y-4">
                <span class="text-[11px] font-bold uppercase tracking-widest text-[#F89622]">Calendar</span>
                <h2 class="font-heading text-3xl sm:text-4xl font-bold text-stone-900 dark:text-white leading-tight">
                    Good things happen when we show up.
                </h2>
                <p class="text-sm text-stone-600 dark:text-slate-400 leading-relaxed">
                    Every gathering is an opportunity to learn something new, check in with your sphere, and collect Pagheras points.
                </p>
                <div class="pt-2">
                    <a href="{{ route('register') }}" wire:navigate class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full border border-stone-300 dark:border-slate-700 hover:border-stone-800 dark:hover:border-slate-500 text-xs font-bold text-stone-800 dark:text-slate-200 transition-colors">
                        <span>View full calendar</span>
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-8 divide-y divide-stone-200 dark:divide-slate-700/50 border-y border-stone-200 dark:border-slate-700/50 bg-white/50 dark:bg-slate-800/50 backdrop-blur-sm rounded-3xl p-2 shadow-sm">
                @foreach($upcomingEvents as $event)
                    <div class="py-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-white/80 dark:hover:bg-slate-800 px-4 rounded-2xl transition-colors">
                        <div class="flex items-start sm:items-center gap-5">
                            <div class="w-14 text-center">
                                <span class="block text-[10px] font-bold uppercase text-[#F89622]">{{ $event['month'] }}</span>
                                <span class="font-heading text-2xl font-bold text-stone-900 dark:text-white">{{ $event['day'] }}</span>
                            </div>
                            <div>
                                <div class="flex items-center gap-2 text-xs text-stone-500 dark:text-slate-400 font-medium">
                                    <span>{{ $event['org'] }}</span>
                                    <span>•</span>
                                    <span class="text-[#28C4B5] dark:text-[#8CE9DF] font-bold">{{ $event['pagheras'] }}</span>
                                </div>
                                <h3 class="font-heading text-lg font-bold text-stone-900 dark:text-white mt-0.5">{{ $event['title'] }}</h3>
                                <p class="text-xs text-stone-500 dark:text-slate-400 mt-0.5 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    {{ $event['location'] }}
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 self-end sm:self-center">
                            <span class="px-3 py-1 rounded-full bg-[#C8F4ED]/50 dark:bg-slate-700 text-[#0F524B] dark:text-slate-300 border border-[#28C4B5]/30 dark:border-slate-600 text-[11px] font-semibold">
                                {{ $event['spots'] }}
                            </span>
                            <a href="{{ route('login') }}" wire:navigate class="w-8 h-8 rounded-full border border-stone-300 dark:border-slate-600 flex items-center justify-center text-stone-600 dark:text-slate-400 hover:bg-stone-900 dark:hover:bg-slate-700 hover:text-white transition-colors shadow-sm">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </section>

    <!-- 8. MINT VALUES BANNER -->
    <section class="relative z-10 bg-gradient-to-r from-[#C8F4ED] to-[#8CE9DF] dark:from-slate-800 dark:to-slate-800 text-teal-950 dark:text-white py-14 my-12 shadow-sm">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-4 gap-8 items-center">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-widest text-[#0F524B] dark:text-[#8CE9DF]">The Heart of Bugkos</span>
                <h2 class="font-heading text-2xl font-bold mt-1">Come as you are. Grow as we go.</h2>
            </div>
            <div class="space-y-2">
                <h3 class="font-heading font-bold text-sm flex items-center gap-2">
                    <svg class="w-4 h-4 text-[#0F524B] dark:text-[#8CE9DF]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    Everyone belongs
                </h3>
                <p class="text-xs text-teal-900/80 dark:text-slate-300 leading-relaxed">Whether you are a freshman or a community leader in Bicol, there is a seat at the table.</p>
            </div>
            <div class="space-y-2">
                <h3 class="font-heading font-bold text-sm flex items-center gap-2">
                    <svg class="w-4 h-4 text-[#0F524B] dark:text-[#8CE9DF]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Effortless governance
                </h3>
                <p class="text-xs text-teal-900/80 dark:text-slate-300 leading-relaxed">Digital check-ins, dynamic evaluations, and automated certificates in one place.</p>
            </div>
            <div class="space-y-2">
                <h3 class="font-heading font-bold text-sm flex items-center gap-2">
                    <svg class="w-4 h-4 text-[#0F524B] dark:text-[#8CE9DF]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Rewarded participation
                </h3>
                <p class="text-xs text-teal-900/80 dark:text-slate-300 leading-relaxed">Turn active community involvement into redeemable perks via Pagheras points.</p>
            </div>
        </div>
    </section>

    <!-- 9. INTERACTIVE FAQ -->
    <section id="faq" class="relative z-10 py-16 max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            <div class="lg:col-span-4">
                <span class="text-[11px] font-bold uppercase tracking-widest text-[#F89622]">FAQ</span>
                <h2 class="font-heading text-3xl sm:text-4xl font-bold text-stone-900 dark:text-white mt-1">
                    Curious? You’re in good company.
                </h2>
                <p class="text-sm text-stone-600 dark:text-slate-400 mt-3">
                    Everything you need to know about navigating spheres, events, and rewards on Bugkos.
                </p>
            </div>

            <div class="lg:col-span-8 divide-y divide-stone-200 dark:divide-slate-700/50 border-t border-b border-stone-200 dark:border-slate-700/50 bg-white/40 dark:bg-slate-800/40 backdrop-blur-sm rounded-3xl px-6 py-2" x-data="{ active: 0 }">
                @foreach($faqs as $index => $faq)
                    <div class="py-4">
                        <button
                            type="button"
                            @click="active = (active === {{ $index }} ? null : {{ $index }})"
                            class="w-full flex items-center justify-between text-left py-2 font-heading font-bold text-base text-stone-900 dark:text-white hover:text-[#F89622] dark:hover:text-[#F89622] transition-colors"
                        >
                            <span>{{ $faq['q'] }}</span>
                            <span class="ml-4 text-xl font-normal text-stone-400 dark:text-slate-500" x-text="active === {{ $index }} ? '−' : '+'"></span>
                        </button>
                        <div
                            x-show="active === {{ $index }}"
                            x-collapse
                            class="pt-2 pb-1 text-sm text-stone-600 dark:text-slate-400 leading-relaxed pr-8"
                        >
                            {{ $faq['a'] }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 10. BOTTOM ORANGE CTA CARD -->
    <section class="relative z-10 max-w-7xl mx-auto px-6 py-12">
        <div class="relative rounded-3xl bg-gradient-to-br from-[#FFC570] to-[#F89622] text-white p-10 md:p-16 overflow-hidden flex flex-col md:flex-row items-center justify-between gap-8 shadow-xl">
            <div class="max-w-xl space-y-4 relative z-10">
                <span class="text-[11px] font-bold uppercase tracking-widest text-white/80">Ready When You Are</span>
                <h2 class="font-heading text-3xl sm:text-5xl font-bold leading-tight drop-shadow-sm">
                    Somewhere in here, your people are waiting.
                </h2>
                <p class="text-white/90 text-sm sm:text-base">
                    Step into the Bugkos Realm, discover your college sphere, and start building meaningful campus traditions across the Bicol region.
                </p>
                <div class="pt-2">
                    <a href="{{ route('register') }}" wire:navigate class="inline-flex items-center gap-2 px-7 py-3.5 bg-white text-[#F89622] font-heading font-bold text-sm rounded-full shadow-md hover:bg-stone-50 transition-all">
                        <span>Find your people</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
            </div>

            <!-- Decorative Ambient Geometric Circles -->
            <div class="relative z-10 flex items-center -space-x-6 opacity-90">
                <div class="w-28 h-28 sm:w-36 sm:h-36 rounded-full bg-[#C8F4ED] mix-blend-overlay"></div>
                <div class="w-28 h-28 sm:w-36 sm:h-36 rounded-full bg-[#FAF7F2]/40 backdrop-blur-sm flex items-center justify-center border border-white/20">
                    <div class="w-12 h-12 rounded-full bg-white shadow-inner"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- 11. INJECT REUSABLE FOOTER -->
    <div class="relative z-20">
        <x-guest-footer />
    </div>

</div>
