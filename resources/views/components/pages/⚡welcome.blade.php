<?php

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] #[Title('Bugkos · Life’s better with your kind of people')] class extends Component
{
    /**
     * Learning Context: Using Computed/Method data in Volt keeps the initial
     * Livewire state payload lightweight and prevents public property tampering.
     */
    public function with(): array
    {
        return [
            'stats' => [
                ['value' => '2,200+', 'label' => 'active community members'],
                ['value' => '45+', 'label' => 'student & local spheres'],
                ['value' => '120+', 'label' => 'monthly tambayans & events'],
                ['value' => '12', 'label' => 'ecosystems thriving'],
            ],
            'featuredSpheres' => [
                [
                    'tag' => 'ARTS & CULTURE · TIER 3',
                    'name' => 'The Creative Tambayan',
                    'description' => 'Zine making, acoustic nights, and collaborative murals for campus creatives.',
                    'members' => '180 members',
                    'image' => 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=600&q=80',
                ],
                [
                    'tag' => 'OUTDOORS & WELLNESS · TIER 2',
                    'name' => 'Weekends Outside',
                    'description' => 'Trail hikes, coastal cleanups, and sunrise runs across the region.',
                    'members' => '340 members',
                    'image' => 'https://images.unsplash.com/photo-1551632811-561732d1e306?auto=format&fit=crop&w=600&q=80',
                ],
                [
                    'tag' => 'ACADEMIC & TECH · TIER 2',
                    'name' => 'Coffee & Conversations',
                    'description' => 'Casual peer mentorship, code reviews, and big ideas in small local cafes.',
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
                    'location' => 'Student Union Courtyard',
                    'pagheras' => '+50 Pagheras',
                    'spots' => '14 spots left',
                ],
                [
                    'day' => '26',
                    'month' => 'OCT',
                    'org' => 'Weekends Outside · Tier 2',
                    'title' => 'A slow Sunday on the trail + Eco Check-in',
                    'location' => 'Mount Mayon Base Trail',
                    'pagheras' => '+100 Pagheras',
                    'spots' => 'few spots left',
                ],
                [
                    'day' => '29',
                    'month' => 'OCT',
                    'org' => 'CBEM Sphere · Tier 2',
                    'title' => 'Big ideas, small coffee shop: Social Enterprise Pitch',
                    'location' => 'Third Wave Roasters',
                    'pagheras' => '+75 Pagheras',
                    'spots' => 'open to all',
                ],
            ],
            'faqs' => [
                [
                    'q' => 'What exactly is Bugkos?',
                    'a' => 'Bugkos is an organization development platform connecting Tier 1 university ecosystems, Tier 2 college spheres, and Tier 3 local communities into one inclusive space where you can join events, check in digitally, and earn Pagheras rewards.',
                ],
                [
                    'q' => 'Is it free to join?',
                    'a' => 'Yes! Creating an individual or BU student account is completely free. Some specialized organization workshops may have material fees, but platform access is open to all.',
                ],
                [
                    'q' => 'How do Pagheras points work?',
                    'a' => 'Every time you attend an accredited event, complete a community task, or submit a post-event evaluation, you earn Pagheras points in your immutable digital ledger to unlock exclusive organization perks.',
                ],
                [
                    'q' => 'What if I’m shy or coming alone?',
                    'a' => 'Most members attend their first event solo! Look for events tagged "First-Timer Friendly"—officers are trained to welcome you right at digital check-in.',
                ],
            ],
        ];
    }
}; ?>

<div class="min-h-screen bg-[#FAF7F2] text-[#1C1917] font-sans antialiased selection:bg-[#F89622] selection:text-white">

    <!-- ========================================== -->
    <!-- 1. INJECT REUSABLE NAVBAR                  -->
    <!-- ========================================== -->
    <x-guest-navbar />

    <!-- ========================================== -->
    <!-- 2. HERO SECTION (BENTO COLLAGE)            -->
    <!-- ========================================== -->
    <section class="relative pt-12 pb-20 md:py-24 overflow-hidden">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

            <!-- Left Column: Editorial Copy -->
            <div class="lg:col-span-6 space-y-6">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#FDECE6] border border-[#F89622]/20 text-[#D97706] text-xs font-bold uppercase tracking-wider">
                    <span class="w-2 h-2 rounded-full bg-[#F89622] animate-pulse"></span>
                    A Community of Communities
                </div>

                <h1 class="font-heading text-5xl sm:text-6xl lg:text-[64px] font-bold tracking-tight text-stone-900 leading-[1.06]">
                    Life’s better <br />
                    with your kind <br />
                    of people.
                </h1>

                <p class="text-stone-600 text-lg leading-relaxed max-w-xl">
                    Find your college sphere, join local student organizations, and turn shared interests into real-life friendships across a thriving ecosystem.
                </p>

                <!-- CTA Row -->
                <div class="pt-2 flex flex-wrap items-center gap-4">
                    <a href="{{ route('register') }}" wire:navigate class="px-7 py-3.5 bg-[#F89622] hover:bg-[#e08316] text-white font-heading font-semibold rounded-full shadow-md shadow-[#F89622]/20 flex items-center gap-2 hover:-translate-y-0.5 transition-all">
                        <span>Explore communities</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                    <a href="#how-it-works" class="px-6 py-3.5 text-stone-700 hover:text-stone-900 font-semibold text-sm flex items-center gap-1.5">
                        <span>How it works</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </a>
                </div>

                <!-- Social Proof Avatar Stack -->
                <div class="pt-4 flex items-center gap-4">
                    <div class="flex -space-x-2.5">
                        <img class="w-9 h-9 rounded-full border-2 border-[#FAF7F2] object-cover" src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=120&q=80" alt="Member">
                        <img class="w-9 h-9 rounded-full border-2 border-[#FAF7F2] object-cover" src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=120&q=80" alt="Member">
                        <img class="w-9 h-9 rounded-full border-2 border-[#FAF7F2] object-cover" src="https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=120&q=80" alt="Member">
                    </div>
                    <p class="text-xs text-stone-500 font-medium">
                        <strong class="text-stone-800">2,200+ students & locals</strong> already found their sphere
                    </p>
                </div>
            </div>

            <!-- Right Column: Geometric & Photo Collage -->
            <div class="lg:col-span-6 relative">
                <div class="grid grid-cols-12 gap-4 items-center">

                    <!-- Top Left Circular Community Photo -->
                    <div class="col-span-7 relative">
                        <div class="aspect-square rounded-full overflow-hidden border-4 border-white shadow-xl">
                            <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=700&q=80" alt="Students gathering" class="w-full h-full object-cover">
                        </div>
                        <!-- Floating Speech Pill -->
                        <div class="absolute -bottom-3 -right-4 z-20 bg-[#FDECE6] border border-[#F89622]/30 text-stone-800 px-4 py-2 rounded-full shadow-md text-xs font-bold -rotate-3">
                            ✨ You're welcome here!
                        </div>
                    </div>

                    <!-- Top Right Orange Starburst Block -->
                    <div class="col-span-5">
                        <div class="aspect-square rounded-3xl bg-[#F89622] flex items-center justify-center p-6 shadow-lg">
                            <svg class="w-24 h-24 text-[#8CE9DF] animate-spin-slow" viewBox="0 0 100 100" fill="currentColor">
                                <polygon points="50,5 64,36 98,36 70,57 81,91 50,70 19,91 30,57 2,36 36,36" />
                            </svg>
                        </div>
                    </div>

                    <!-- Bottom Left Mint Arch Block -->
                    <div class="col-span-5 flex justify-end">
                        <div class="w-4/5 aspect-square rounded-t-full bg-[#8CE9DF] flex items-center justify-center shadow-md">
                            <div class="w-1/2 aspect-square rounded-full bg-[#F89622]"></div>
                        </div>
                    </div>

                    <!-- Bottom Right Workshop Card -->
                    <div class="col-span-7">
                        <div class="relative rounded-3xl overflow-hidden shadow-xl border-4 border-white aspect-4/3">
                            <img src="https://images.unsplash.com/photo-1544531586-fde5298cdd40?auto=format&fit=crop&w=700&q=80" alt="Creative workshop" class="w-full h-full object-cover">
                            <div class="absolute bottom-3 left-3 bg-white/90 backdrop-blur-md px-3.5 py-1.5 rounded-full text-[11px] font-bold text-stone-800 flex items-center gap-1.5 shadow-xs">
                                <span class="w-2 h-2 rounded-full bg-teal-500"></span>
                                Happenings every week
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>

    <!-- ========================================== -->
    <!-- 3. METRICS BAR                             -->
    <!-- ========================================== -->
    <section class="border-y border-stone-200/80 bg-[#FAF7F2]">
        <div class="max-w-7xl mx-auto px-6 py-8 grid grid-cols-2 lg:grid-cols-5 gap-6 items-center">
            <div class="col-span-2 lg:col-span-1 text-sm font-semibold text-stone-700 leading-snug">
                Real connections toward a <span class="text-[#F89622] underline decoration-2 underline-offset-4">bigger sense of belonging.</span>
            </div>
            @foreach($stats as $stat)
                <div class="flex items-baseline gap-2.5 lg:justify-center">
                    <span class="font-heading text-3xl font-bold text-[#F89622]">{{ $stat['value'] }}</span>
                    <span class="text-xs text-stone-500 font-medium">{{ $stat['label'] }}</span>
                </div>
            @endforeach
        </div>
    </section>

    <!-- ========================================== -->
    <!-- 4. ETYMOLOGY / MEANING CALLOUT             -->
    <!-- ========================================== -->
    <section id="about" class="py-20 max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-start">
            <div class="md:col-span-4">
                <span class="text-[11px] font-bold uppercase tracking-widest text-[#F89622]">How It All Comes Together</span>
                <h2 class="font-heading text-4xl font-bold text-stone-900 mt-2">bug·kos</h2>
                <p class="text-xs italic text-stone-500 mt-1">/boog-kós/ · Bikol & Tagalog noun · bound together; unity</p>
            </div>
            <div class="md:col-span-8 space-y-3">
                <h3 class="font-heading text-2xl font-semibold text-stone-800">
                    Different stories. One beautiful thing in common.
                </h3>
                <p class="text-stone-600 leading-relaxed text-base">
                    Just like a bundle of fibers tied together for strength, Bugkos unites overarching university ecosystems (Tier 1), academic college spheres (Tier 2), and grassroots interest communities (Tier 3). Whether you are organizing a campus-wide summit or looking for a quiet afternoon sketch club, there is a space waiting for you.
                </p>
            </div>
        </div>
    </section>

    <!-- ========================================== -->
    <!-- 5. FEATURED COMMUNITIES (SPHERES)          -->
    <!-- ========================================== -->
    <section id="spheres" class="py-16 max-w-7xl mx-auto px-6">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-10 gap-4">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-widest text-[#F89622]">Communities</span>
                <h2 class="font-heading text-3xl sm:text-4xl font-bold text-stone-900 mt-1">Big interests. Good company.</h2>
            </div>
            <a href="{{ route('register') }}" wire:navigate class="text-sm font-bold text-stone-700 hover:text-[#F89622] flex items-center gap-1 transition-colors">
                <span>See all 45+ spheres</span>
                <span>→</span>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
            @foreach($featuredSpheres as $sphere)
                <div class="group bg-white rounded-3xl border border-stone-200/80 overflow-hidden shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col">
                    <div class="aspect-16/10 overflow-hidden relative">
                        <img src="{{ $sphere['image'] }}" alt="{{ $sphere['name'] }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
                        <div>
                            <div class="flex items-center justify-between text-[10px] font-bold uppercase tracking-wider text-[#F89622]">
                                <span>{{ $sphere['tag'] }}</span>
                                <span class="text-stone-400 group-hover:translate-x-1 transition-transform">↗</span>
                            </div>
                            <h3 class="font-heading text-xl font-bold text-stone-900 mt-1.5">{{ $sphere['name'] }}</h3>
                            <p class="text-sm text-stone-600 mt-2 leading-relaxed">{{ $sphere['description'] }}</p>
                        </div>
                        <div class="pt-4 border-t border-stone-100 flex items-center justify-between text-xs text-stone-500 font-medium">
                            <span>👥 {{ $sphere['members'] }}</span>
                            <span class="text-teal-600 font-semibold">Active Sphere</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- ========================================== -->
    <!-- 6. 3-STEP ONBOARDING STRIP (PEACH SURFACE) -->
    <!-- ========================================== -->
    <section id="how-it-works" class="py-20 bg-[#FDECE6]/70 border-y border-[#F89622]/10 my-12">
        <div class="max-w-7xl mx-auto px-6">
            <span class="text-[11px] font-bold uppercase tracking-widest text-[#F89622]">How It Works</span>
            <h2 class="font-heading text-3xl sm:text-4xl font-bold text-stone-900 mt-1 mb-12">Your people are a few steps away.</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <div class="space-y-3">
                    <div class="flex items-center justify-between border-b border-stone-300/70 pb-3">
                        <span class="w-8 h-8 rounded-lg bg-[#F89622]/15 text-[#F89622] flex items-center justify-center font-bold text-sm">✦</span>
                        <span class="font-heading text-2xl font-bold text-stone-400">01</span>
                    </div>
                    <h3 class="font-heading text-lg font-bold text-stone-900 pt-1">Follow your curiosity</h3>
                    <p class="text-sm text-stone-600 leading-relaxed">Create your student or individual profile, pick your academic college or industry, and tag the interests that excite you.</p>
                </div>

                <div class="space-y-3">
                    <div class="flex items-center justify-between border-b border-stone-300/70 pb-3">
                        <span class="w-8 h-8 rounded-lg bg-teal-500/15 text-teal-700 flex items-center justify-center font-bold text-sm">◎</span>
                        <span class="font-heading text-2xl font-bold text-stone-400">02</span>
                    </div>
                    <h3 class="font-heading text-lg font-bold text-stone-900 pt-1">Find your common ground</h3>
                    <p class="text-sm text-stone-600 leading-relaxed">Browse Tier 1 Ecosystems, Tier 2 Spheres, and Tier 3 Communities. Join groups and RSVP to upcoming campus or local events.</p>
                </div>

                <div class="space-y-3">
                    <div class="flex items-center justify-between border-b border-stone-300/70 pb-3">
                        <span class="w-8 h-8 rounded-lg bg-[#F89622]/15 text-[#F89622] flex items-center justify-center font-bold text-sm">♡</span>
                        <span class="font-heading text-2xl font-bold text-stone-400">03</span>
                    </div>
                    <h3 class="font-heading text-lg font-bold text-stone-900 pt-1">Show up & earn Pagheras</h3>
                    <p class="text-sm text-stone-600 leading-relaxed">Check in digitally at events, complete quick evaluations for automated certificates, and earn Pagheras points for member perks.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================== -->
    <!-- 7. UPCOMING EVENTS SCHEDULE                -->
    <!-- ========================================== -->
    <section id="events" class="py-16 max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">

            <div class="lg:col-span-4 space-y-4">
                <span class="text-[11px] font-bold uppercase tracking-widest text-[#F89622]">Calendar</span>
                <h2 class="font-heading text-3xl sm:text-4xl font-bold text-stone-900 leading-tight">
                    Good things happen when we show up.
                </h2>
                <p class="text-sm text-stone-600 leading-relaxed">
                    Every gathering is an opportunity to learn something new, check in with your sphere, and collect Pagheras points.
                </p>
                <div class="pt-2">
                    <a href="{{ route('register') }}" wire:navigate class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full border border-stone-300 hover:border-stone-800 text-xs font-bold text-stone-800 transition-colors">
                        <span>View full calendar</span>
                        <span>→</span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-8 divide-y divide-stone-200 border-y border-stone-200">
                @foreach($upcomingEvents as $event)
                    <div class="py-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-white/60 px-4 rounded-xl transition-colors">
                        <div class="flex items-start sm:items-center gap-5">
                            <div class="w-14 text-center">
                                <span class="block text-[10px] font-bold uppercase text-[#F89622]">{{ $event['month'] }}</span>
                                <span class="font-heading text-2xl font-bold text-stone-900">{{ $event['day'] }}</span>
                            </div>
                            <div>
                                <div class="flex items-center gap-2 text-xs text-stone-500 font-medium">
                                    <span>{{ $event['org'] }}</span>
                                    <span>•</span>
                                    <span class="text-teal-700 font-bold">{{ $event['pagheras'] }}</span>
                                </div>
                                <h3 class="font-heading text-lg font-bold text-stone-900 mt-0.5">{{ $event['title'] }}</h3>
                                <p class="text-xs text-stone-500 mt-0.5">📍 {{ $event['location'] }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 self-end sm:self-center">
                            <span class="px-3 py-1 rounded-full bg-teal-50 text-teal-800 border border-teal-200 text-[11px] font-semibold">
                                {{ $event['spots'] }}
                            </span>
                            <a href="{{ route('login') }}" wire:navigate class="w-8 h-8 rounded-full border border-stone-300 flex items-center justify-center text-stone-600 hover:bg-stone-900 hover:text-white transition-colors">
                                →
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </section>

    <!-- ========================================== -->
    <!-- 8. MINT VALUES BANNER                      -->
    <!-- ========================================== -->
    <section class="bg-[#8CE9DF] text-teal-950 py-14 my-12">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-4 gap-8 items-center">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-widest text-teal-800">The Heart of Bugkos</span>
                <h2 class="font-heading text-2xl font-bold mt-1">Come as you are. Grow as we go.</h2>
            </div>
            <div class="space-y-1">
                <h3 class="font-heading font-bold text-sm"> Everyone belongs</h3>
                <p class="text-xs text-teal-900/80 leading-relaxed">Whether you are a freshman or a community leader, there is a seat at the table.</p>
            </div>
            <div class="space-y-1">
                <h3 class="font-heading font-bold text-sm">⚡ Effortless governance</h3>
                <p class="text-xs text-teal-900/80 leading-relaxed">Digital check-ins, dynamic evaluations, and automated certificates in one place.</p>
            </div>
            <div class="space-y-1">
                <h3 class="font-heading font-bold text-sm">🎁 Rewarded participation</h3>
                <p class="text-xs text-teal-900/80 leading-relaxed">Turn active community involvement into redeemable perks via Pagheras points.</p>
            </div>
        </div>
    </section>

    <!-- ========================================== -->
    <!-- 9. INTERACTIVE FAQ (ALPINE.JS)             -->
    <!-- ========================================== -->
    <section id="faq" class="py-16 max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            <div class="lg:col-span-4">
                <span class="text-[11px] font-bold uppercase tracking-widest text-[#F89622]">FAQ</span>
                <h2 class="font-heading text-3xl sm:text-4xl font-bold text-stone-900 mt-1">
                    Curious? You’re in good company.
                </h2>
                <p class="text-sm text-stone-600 mt-3">
                    Everything you need to know about navigating spheres, events, and rewards on Bugkos.
                </p>
            </div>

            <div class="lg:col-span-8 divide-y divide-stone-200 border-t border-b border-stone-200" x-data="{ active: 0 }">
                @foreach($faqs as $index => $faq)
                    <div class="py-4">
                        <button
                            type="button"
                            @click="active = (active === {{ $index }} ? null : {{ $index }})"
                            class="w-full flex items-center justify-between text-left py-2 font-heading font-bold text-base text-stone-900 hover:text-[#F89622] transition-colors"
                        >
                            <span>{{ $faq['q'] }}</span>
                            <span class="ml-4 text-xl font-normal text-stone-400" x-text="active === {{ $index }} ? '−' : '+'"></span>
                        </button>
                        <div
                            x-show="active === {{ $index }}"
                            x-collapse
                            class="pt-2 pb-1 text-sm text-stone-600 leading-relaxed pr-8"
                        >
                            {{ $faq['a'] }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ========================================== -->
    <!-- 10. BOTTOM ORANGE CTA CARD                 -->
    <!-- ========================================== -->
    <section class="max-w-7xl mx-auto px-6 py-12">
        <div class="relative rounded-3xl bg-[#F89622] text-white p-10 md:p-16 overflow-hidden flex flex-col md:flex-row items-center justify-between gap-8 shadow-xl">
            <div class="max-w-xl space-y-4 relative z-10">
                <span class="text-[11px] font-bold uppercase tracking-widest text-white/80">Ready When You Are</span>
                <h2 class="font-heading text-3xl sm:text-5xl font-bold leading-tight">
                    Somewhere in here, your people are waiting.
                </h2>
                <p class="text-white/90 text-sm sm:text-base">
                    Step into the Bugkos Realm, discover your college sphere, and start building meaningful campus traditions.
                </p>
                <div class="pt-2">
                    <a href="{{ route('register') }}" wire:navigate class="inline-flex items-center gap-2 px-7 py-3.5 bg-white text-stone-900 font-heading font-bold text-sm rounded-full shadow-md hover:bg-stone-100 transition-all">
                        <span>Find your people</span>
                        <span>→</span>
                    </a>
                </div>
            </div>

            <!-- Decorative Geometric Circles -->
            <div class="relative z-10 flex items-center -space-x-6">
                <div class="w-28 h-28 sm:w-36 sm:h-36 rounded-full bg-[#8CE9DF]"></div>
                <div class="w-28 h-28 sm:w-36 sm:h-36 rounded-full bg-[#FDECE6] flex items-center justify-center">
                    <div class="w-12 h-12 rounded-full bg-[#F89622]"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================== -->
    <!-- 11. INJECT REUSABLE FOOTER                 -->
    <!-- ========================================== -->
    <x-guest-footer />

</div>
