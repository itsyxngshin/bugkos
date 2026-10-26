<?php

use App\Models\College;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public bool $isLogin = true;
    public bool $showQrScanner = false;
    public string $accountType = 'bu_student';

    // Login Form State
    public string $login_email = '';
    public string $login_password = '';
    public bool $remember = false;

    // Registration Form State
    public string $first_name = '';
    public string $last_name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public string $birthday = '';
    public ?string $college_id = '';
    public ?string $industry = '';
    public array $interests = [];

    // Metadata
    public $colleges = [];
    public array $interestOptions = [
        'Leadership',
        'Technology',
        'Arts & Culture',
        'Sports',
        'Volunteering',
        'Academics',
    ];

    public function mount(): void
    {
        $this->colleges = College::all();

        if (request()->routeIs('register')) {
            $this->isLogin = false;
        }
    }

    public function toggleState(): void
    {
        $this->isLogin = !$this->isLogin;
        $this->showQrScanner = false; // Reset scanner when switching tabs
        $this->resetErrorBag();
    }

    public function toggleQrScanner(): void
    {
        $this->showQrScanner = !$this->showQrScanner;
        $this->resetErrorBag();
    }

    public function loginViaQr($digitalIdToken)
    {
        $user = User::where('digital_id_token', $digitalIdToken)->first();

        if (!$user || $user->status !== 'active') {
            throw ValidationException::withMessages([
                'qr_error' => 'Invalid or deactivated Digital ID.',
            ]);
        }

        Auth::login($user, true);
        session()->regenerate();
        return redirect()->intended(route('dashboard'));
    }

    public function submitLogin()
    {
        $throttleKey = Str::transliterate(Str::lower($this->login_email) . '|' . request()->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            throw ValidationException::withMessages([
                'login_email' => trans('auth.throttle', [
                    'seconds' => $seconds,
                    'minutes' => ceil($seconds / 60),
                ]),
            ]);
        }

        $this->validate([
            'login_email' => ['required', 'string', 'email'],
            'login_password' => ['required', 'string'],
        ]);

        if (! Auth::attempt(['email' => $this->login_email, 'password' => $this->login_password], $this->remember)) {
            RateLimiter::hit($throttleKey);

            throw ValidationException::withMessages([
                'login_email' => trans('auth.failed'),
            ]);
        }

        RateLimiter::clear($throttleKey);
        session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function submitRegister()
    {
        $this->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'confirmed', Password::defaults()],
            'birthday' => ['required', 'date', 'before:today'],
            'account_type' => ['required', 'in:bu_student,individual'],
            'college_id' => ['required_if:account_type,bu_student', 'nullable', 'exists:colleges,id'],
            'industry' => ['required_if:account_type,individual', 'nullable', 'string', 'max:255'],
            'interests' => ['array'],
        ]);

        $user = DB::transaction(function () {
            $user = User::create([
                'role_id' => 4, // Default role 'Individual' / 'Student'
                'email' => $this->email,
                'password' => Hash::make($this->password),
                'digital_id_token' => hash('sha256', Str::random(40) . time()), // Unique QR identity
                'status' => 'active',
            ]);

            Profile::create([
                'user_id' => $user->id,
                'first_name' => $this->first_name,
                'last_name' => $this->last_name,
                'birthday' => $this->birthday,
                'account_type' => $this->account_type,
                'college_id' => $this->account_type === 'bu_student' ? $this->college_id : null,
                'industry' => $this->account_type === 'individual' ? $this->industry : null,
                'interests' => $this->interests,
            ]);

            return $user;
        });

        Auth::login($user);
        session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }
};
?>

<div class="relative min-h-screen flex items-center justify-center p-4 md:p-8">

    <!-- Windows Explorer / Mica Window Shell -->
    <div class="relative z-10 w-full max-w-6xl h-[88vh] bg-white/75 backdrop-blur-2xl border border-slate-300 rounded-lg shadow-2xl overflow-hidden flex flex-col md:flex-row">

        <!-- Mobile Segmented Tab Switcher (Small Screens Only) -->
        <div class="md:hidden flex p-2 bg-slate-200/60 border-b border-slate-300">
            <button wire:click="$set('isLogin', true)" class="flex-1 py-2 text-xs font-bold rounded-md transition-all {{ $isLogin ? 'bg-white shadow text-slate-800' : 'text-slate-500' }}">
                Sign In
            </button>
            <button wire:click="$set('isLogin', false)" class="flex-1 py-2 text-xs font-bold rounded-md transition-all {{ !$isLogin ? 'bg-white shadow text-slate-800' : 'text-slate-500' }}">
                Create Account
            </button>
        </div>

        <!-- ========================================== -->
        <!-- PANE A: REGISTRATION (Positioned on Left)  -->
        <!-- ========================================== -->
        <div class="w-full md:w-1/2 h-full bg-white/40 p-6 md:p-10 lg:p-12 overflow-y-auto custom-scrollbar transition-all duration-700 ease-in-out {{ !$isLogin ? 'opacity-100 z-20 pointer-events-auto' : 'opacity-0 z-0 pointer-events-none hidden md:block' }}">
            <div class="max-w-md mx-auto pb-8">
                <div class="mb-6">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Portal Registration</span>
                    <h3 class="font-heading text-2xl font-bold text-slate-900 tracking-tight mt-1">Create your account</h3>
                </div>

                <!-- Explorer Segmented Type Selector -->
                <div class="flex bg-slate-200/60 p-1 rounded-md mb-5 border border-slate-300/70">
                    <button type="button" wire:click="$set('accountType', 'bu_student')" class="flex-1 py-1.5 rounded text-xs font-bold transition-all {{ $accountType === 'bu_student' ? 'bg-white text-slate-800 shadow-sm border border-slate-300' : 'text-slate-500 hover:text-slate-700' }}">
                        BU Student
                    </button>
                    <button type="button" wire:click="$set('accountType', 'individual')" class="flex-1 py-1.5 rounded text-xs font-bold transition-all {{ $accountType === 'individual' ? 'bg-white text-slate-800 shadow-sm border border-slate-300' : 'text-slate-500 hover:text-slate-700' }}">
                        Individual
                    </button>
                </div>

                <form wire:submit="submitRegister" class="space-y-4">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <input wire:model="first_name" type="text" required class="w-full px-3.5 py-2 rounded-md border border-slate-300 bg-white/80 focus:bg-white focus:border-[#28C4B5] focus:ring-1 focus:ring-[#28C4B5] transition-colors text-xs text-slate-800 placeholder:text-slate-400 outline-none shadow-sm" placeholder="First Name">
                            @error('first_name') <span class="text-red-500 text-[10px] mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <input wire:model="last_name" type="text" required class="w-full px-3.5 py-2 rounded-md border border-slate-300 bg-white/80 focus:bg-white focus:border-[#28C4B5] focus:ring-1 focus:ring-[#28C4B5] transition-colors text-xs text-slate-800 placeholder:text-slate-400 outline-none shadow-sm" placeholder="Last Name">
                            @error('last_name') <span class="text-red-500 text-[10px] mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <input wire:model="email" type="email" required class="w-full px-3.5 py-2 rounded-md border border-slate-300 bg-white/80 focus:bg-white focus:border-[#28C4B5] focus:ring-1 focus:ring-[#28C4B5] transition-colors text-xs text-slate-800 placeholder:text-slate-400 outline-none shadow-sm" placeholder="Email Address">
                        @error('email') <span class="text-red-500 text-[10px] mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <input wire:model="password" type="password" required class="w-full px-3.5 py-2 rounded-md border border-slate-300 bg-white/80 focus:bg-white focus:border-[#28C4B5] focus:ring-1 focus:ring-[#28C4B5] transition-colors text-xs text-slate-800 placeholder:text-slate-400 outline-none shadow-sm" placeholder="Password">
                            @error('password') <span class="text-red-500 text-[10px] mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <input wire:model="password_confirmation" type="password" required class="w-full px-3.5 py-2 rounded-md border border-slate-300 bg-white/80 focus:bg-white focus:border-[#28C4B5] focus:ring-1 focus:ring-[#28C4B5] transition-colors text-xs text-slate-800 placeholder:text-slate-400 outline-none shadow-sm" placeholder="Confirm Password">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1 ml-0.5">Birthday</label>
                        <input wire:model="birthday" type="date" required class="w-full px-3.5 py-2 rounded-md border border-slate-300 bg-white/80 focus:bg-white focus:border-[#28C4B5] focus:ring-1 focus:ring-[#28C4B5] transition-colors text-xs text-slate-700 outline-none shadow-sm">
                        @error('birthday') <span class="text-red-500 text-[10px] mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    @if($accountType === 'bu_student')
                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1 ml-0.5">College or Program</label>
                            <select wire:model="college_id" required class="w-full px-3.5 py-2 rounded-md border border-slate-300 bg-white/80 focus:bg-white focus:border-[#28C4B5] focus:ring-1 focus:ring-[#28C4B5] transition-colors text-xs text-slate-700 outline-none shadow-sm">
                                <option value="" disabled selected>Select College Unit...</option>
                                @foreach($colleges as $college)
                                    <option value="{{ $college->id }}">{{ $college->name }} ({{ $college->abbreviation }})</option>
                                @endforeach
                            </select>
                            @error('college_id') <span class="text-red-500 text-[10px] mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    @else
                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1 ml-0.5">Affiliation / Industry</label>
                            <input wire:model="industry" type="text" required class="w-full px-3.5 py-2 rounded-md border border-slate-300 bg-white/80 focus:bg-white focus:border-[#28C4B5] focus:ring-1 focus:ring-[#28C4B5] transition-colors text-xs text-slate-800 placeholder:text-slate-400 outline-none shadow-sm" placeholder="e.g. Software, Freelance, Non-Profit">
                            @error('industry') <span class="text-red-500 text-[10px] mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    @endif

                    <div class="pt-1">
                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2 ml-0.5">Select Interests</label>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach($interestOptions as $interest)
                                <label class="cursor-pointer">
                                    <input type="checkbox" value="{{ $interest }}" wire:model="interests" class="peer sr-only">
                                    <div class="px-2.5 py-1.5 rounded-md border border-slate-300 bg-white/70 text-slate-600 text-[11px] font-semibold peer-checked:border-[#28C4B5] peer-checked:bg-[#C6F1E7]/50 peer-checked:text-[#1DAA97] transition-colors shadow-sm">
                                        {{ $interest }}
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <button type="submit" wire:loading.attr="disabled" class="w-full py-3 mt-4 bg-gradient-to-r from-[#28C4B5] to-[#1DAA97] text-white font-heading font-semibold rounded-md shadow-sm hover:opacity-95 transition-all text-xs tracking-wider flex items-center justify-center gap-2">
                        <span wire:loading.remove wire:target="submitRegister">Complete Registration</span>
                        <span wire:loading wire:target="submitRegister">Provisioning Account...</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- PANE B: LOGIN & QR (Positioned on Right)   -->
        <!-- ========================================== -->
        <div class="w-full md:w-1/2 h-full bg-white/40 p-6 md:p-12 lg:p-16 flex flex-col justify-center transition-all duration-700 ease-in-out {{ $isLogin ? 'opacity-100 z-20 pointer-events-auto' : 'opacity-0 z-0 pointer-events-none hidden md:flex' }}">
            <div class="max-w-sm mx-auto w-full">

                <!-- Standard Email/Password View -->
                <div x-data x-show="!$wire.showQrScanner" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">
                    <div class="mb-6">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Authorized Access</span>
                        <h3 class="font-heading text-2xl font-bold text-slate-900 tracking-tight mt-1">Sign In to Bugkos</h3>
                        <p class="text-slate-500 text-xs mt-1">Manage ecosystems, organizations, and points.</p>
                    </div>

                    <form wire:submit="submitLogin" class="space-y-4">
                        <div>
                            <input wire:model="login_email" type="email" required class="w-full px-3.5 py-2.5 rounded-md border border-slate-300 bg-white/80 focus:bg-white focus:border-slate-500 focus:ring-1 focus:ring-slate-500 transition-colors text-xs text-slate-800 placeholder:text-slate-400 outline-none shadow-sm" placeholder="Registered Email">
                            @error('login_email') <span class="text-red-500 text-[10px] mt-1.5 block font-medium">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <input wire:model="login_password" type="password" required class="w-full px-3.5 py-2.5 rounded-md border border-slate-300 bg-white/80 focus:bg-white focus:border-slate-500 focus:ring-1 focus:ring-slate-500 transition-colors text-xs text-slate-800 placeholder:text-slate-400 outline-none shadow-sm" placeholder="Password">
                            @error('login_password') <span class="text-red-500 text-[10px] mt-1.5 block font-medium">{{ $message }}</span> @enderror
                        </div>

                        <div class="flex items-center justify-between text-xs pt-1">
                            <label class="flex items-center cursor-pointer">
                                <input wire:model="remember" type="checkbox" class="rounded border-slate-300 text-[#F89622] focus:ring-[#F89622] w-3.5 h-3.5 shadow-sm">
                                <span class="ml-2 font-medium text-slate-600 text-[11px]">Remember me</span>
                            </label>
                            <a href="{{ route('password.request') }}" class="font-bold text-[#E68111] hover:underline text-[11px]">Forgot credentials?</a>
                        </div>

                        <button type="submit" wire:loading.attr="disabled" class="w-full py-3 mt-2 bg-slate-900 text-white font-heading font-semibold rounded-md shadow-sm hover:bg-slate-800 transition-all text-xs tracking-wider flex items-center justify-center gap-2">
                            <span wire:loading.remove wire:target="submitLogin">Authenticate</span>
                            <span wire:loading wire:target="submitLogin">Verifying...</span>
                        </button>
                    </form>

                    <div class="relative flex items-center py-5">
                        <div class="flex-grow border-t border-slate-300"></div>
                        <span class="flex-shrink-0 mx-3 text-slate-400 text-[9px] font-bold uppercase tracking-widest">Or Access With</span>
                        <div class="flex-grow border-t border-slate-300"></div>
                    </div>

                    <div class="space-y-3">
                        <a href="{{ route('auth.google') }}" class="w-full flex items-center justify-center gap-2.5 py-2.5 bg-white border border-slate-300 rounded-md hover:bg-slate-50 transition-colors text-xs font-semibold text-slate-700 shadow-sm">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>
                            Google Workspace
                        </a>

                        <button type="button" wire:click="toggleQrScanner" class="w-full flex items-center justify-center gap-2.5 py-2.5 bg-[#C6F1E7]/30 border border-[#28C4B5]/40 rounded-md hover:bg-[#C6F1E7]/60 text-xs font-semibold text-[#0F524B] shadow-sm transition-colors">
                            <svg class="w-4 h-4 text-[#28C4B5]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm14 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                            Digital ID (QR Scanner)
                        </button>
                    </div>
                </div>

                <!-- QR Scanner Interface (Toggled View) -->
                <div x-data x-show="$wire.showQrScanner" style="display: none;" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" class="text-center w-full">
                    <h3 class="font-heading text-xl font-bold text-slate-900 mb-2">Scan Digital ID</h3>
                    <p class="text-xs text-slate-500 mb-6">Position your Bugkos QR code inside the frame.</p>

                    <div class="aspect-square bg-slate-900 rounded-xl mb-6 relative overflow-hidden flex items-center justify-center border-4 border-slate-200 shadow-inner">
                        <!-- Simulated Camera Scanner Placeholder -->
                        <div class="absolute inset-0 border-[3px] border-[#28C4B5]/60 m-8 rounded-lg animate-pulse"></div>
                        <div class="absolute inset-y-0 w-full h-[2px] bg-[#F89622]/80 animate-[bounce_3s_infinite_linear] shadow-[0_0_8px_#F89622]"></div>
                        <span class="text-white/50 text-xs font-semibold z-10 bg-slate-900/60 px-3 py-1 rounded">Camera Access Required</span>
                    </div>

                    @error('qr_error') <span class="text-red-500 text-[11px] font-medium block mb-4 bg-red-50 py-1.5 rounded-md border border-red-200">{{ $message }}</span> @enderror

                    <button type="button" wire:click="toggleQrScanner" class="text-xs font-bold text-slate-500 hover:text-slate-800 hover:underline transition-colors flex items-center justify-center w-full gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        Return to Email Login
                    </button>
                </div>

            </div>
        </div>

        <!-- ========================================== -->
        <!-- PANE C: SLIDING MICA OVERLAY (Desktop)     -->
        <!-- ========================================== -->
        <div class="hidden md:flex absolute top-0 left-0 w-1/2 h-full z-40 transition-transform duration-1000 ease-in-out transform flex-col justify-center items-center text-center p-12 border-l border-r border-white/20 overflow-hidden {{ $isLogin ? 'translate-x-0 bg-gradient-to-br from-[#F89622] via-[#FDB96A] to-[#F89622] text-white' : 'translate-x-full bg-gradient-to-br from-[#28C4B5] via-[#C6F1E7] to-[#1DAA97] text-teal-950' }}">

            <!-- Abstract Circular Geometric Animations -->
            <div class="absolute inset-0 z-0 pointer-events-none flex items-center justify-center opacity-60 mix-blend-overlay">
                <!-- Large Rotating Orbit -->
                <div class="absolute w-[140%] aspect-square rounded-full border-[1.5px] border-white/20 animate-[spin_25s_linear_infinite] border-t-white/60 border-l-transparent"></div>

                <!-- Inner Counter-Rotating Orbit -->
                <div class="absolute w-[100%] aspect-square rounded-full border border-white/10 animate-[spin_20s_linear_infinite_reverse] border-b-white/50 border-r-transparent"></div>

                <!-- Center Ripple Emitter -->
                <div class="absolute w-32 h-32 rounded-full border-2 border-white/30 animate-pulse"></div>
            </div>

            <!-- Floating Emblem Box -->
            <div class="relative z-10 w-16 h-16 rounded-xl border flex items-center justify-center font-heading font-bold text-3xl shadow-inner mb-8 transition-all duration-700 backdrop-blur-md {{ $isLogin ? 'bg-white/10 border-white/40 text-white rotate-0' : 'bg-white/30 border-teal-800/20 text-teal-900 -rotate-6' }}">
                b
            </div>

            <!-- Slide State 1: Login Active (Calls user to Register) -->
            <div class="relative z-10 w-full px-8 transition-all duration-700 ease-in-out {{ $isLogin ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8 pointer-events-none absolute' }}">
                <h2 class="font-heading text-4xl font-bold mb-4 drop-shadow-sm tracking-tight">Join the Realm</h2>
                <p class="mb-10 text-sm text-white/95 font-medium leading-relaxed max-w-sm mx-auto">
                    Create an account to join student organizations, participate in accredited events, and earn Pagheras points across the university ecosystem.
                </p>
                <button type="button" wire:click="toggleState" class="px-10 py-2.5 border-[1.5px] border-white rounded font-bold text-sm hover:bg-white hover:text-[#F89622] transition-colors shadow-sm uppercase tracking-wider bg-transparent">
                    Create Account
                </button>
            </div>

            <!-- Slide State 2: Register Active (Calls user to Sign In) -->
            <div class="relative z-10 w-full px-8 transition-all duration-700 ease-in-out {{ !$isLogin ? 'opacity-100 translate-y-0' : 'opacity-0 -translate-y-8 pointer-events-none absolute' }}">
                <h2 class="font-heading text-4xl font-bold mb-4 drop-shadow-sm text-teal-950 tracking-tight">Already Registered?</h2>
                <p class="mb-10 text-sm text-teal-900/90 font-medium leading-relaxed max-w-sm mx-auto">
                    Authenticate to access your organization dashboard, manage point balances, and review upcoming campus engagements.
                </p>
                <button type="button" wire:click="toggleState" class="px-10 py-2.5 border-[1.5px] border-teal-950 text-teal-950 rounded font-bold text-sm hover:bg-teal-950 hover:text-white transition-colors shadow-sm uppercase tracking-wider bg-transparent">
                    Sign In
                </button>
            </div>
        </div>

    </div>
</div>
