<!-- resources/views/components/guest-footer.blade.php -->
<footer class="bg-[#0F524B] text-teal-50 py-16 mt-12">
    <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-4 gap-10 text-sm">
        <div class="space-y-3">
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 rounded-lg bg-[#F89622] flex items-center justify-center text-white font-heading font-bold">b</div>
                <span class="font-heading text-xl font-bold text-white">bugkos</span>
            </div>
            <p class="text-teal-200/80 text-xs leading-relaxed">
                An Organization Development Platform empowering student and community ecosystems to thrive together.
            </p>
        </div>
        <div>
            <h4 class="font-heading font-bold text-white mb-3 text-xs uppercase tracking-wider">Explore</h4>
            <ul class="space-y-2 text-xs text-teal-200/80">
                <li><a href="/#spheres" class="hover:text-white transition-colors">Tier 1–3 Ecosystems</a></li>
                <li><a href="/#events" class="hover:text-white transition-colors">Upcoming Events</a></li>
                <li><a href="{{ route('login') }}" wire:navigate class="hover:text-white transition-colors">Pagheras Rewards</a></li>
            </ul>
        </div>
        <div>
            <h4 class="font-heading font-bold text-white mb-3 text-xs uppercase tracking-wider">Governance</h4>
            <ul class="space-y-2 text-xs text-teal-200/80">
                <li><a href="#" class="hover:text-white transition-colors">Privacy Policy</a></li>
                <li><a href="#" class="hover:text-white transition-colors">Terms of Service</a></li>
                <li><a href="#" class="hover:text-white transition-colors">Security Safeguards</a></li>
            </ul>
        </div>
        <div>
            <h4 class="font-heading font-bold text-white mb-3 text-xs uppercase tracking-wider">Connect</h4>
            <p class="text-xs text-teal-200/80 hover:text-white cursor-pointer transition-colors">hello@bugkos.org</p>
        </div>
    </div>
</footer>
