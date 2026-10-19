<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <Head title="Log In" />

    <div class="min-h-screen flex items-center justify-center bg-slate-50 font-sans p-6">
        <div class="max-w-5xl w-full bg-white rounded-3xl shadow-2xl overflow-hidden flex flex-col md:flex-row">

            <!-- Left Side: Upbeat Floating UI[cite: 5] -->
            <div class="hidden md:flex md:w-1/2 bg-gradient-to-br from-orange-500 to-red-500 p-12 relative overflow-hidden items-center justify-center">
                <!-- Abstract Floating Cards matching the reference design[cite: 5] -->
                <div class="absolute top-10 -left-10 w-64 h-32 bg-white/90 backdrop-blur-md rounded-2xl shadow-xl transform rotate-[-5deg] p-4 animate-[bounce_4s_infinite]">
                    <div class="h-4 w-1/2 bg-green-400 rounded-full mb-3"></div>
                    <div class="h-8 w-3/4 bg-slate-200 rounded-lg"></div>
                </div>
                <div class="absolute bottom-20 -right-5 w-72 h-48 bg-white/90 backdrop-blur-md rounded-2xl shadow-xl transform rotate-[3deg] p-6 animate-[bounce_5s_infinite_reverse]">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-12 h-12 bg-orange-100 text-orange-500 rounded-xl flex items-center justify-center font-bold text-xl">B</div>
                        <div class="h-4 w-1/3 bg-slate-200 rounded-full"></div>
                    </div>
                    <div class="h-12 w-full bg-slate-100 rounded-xl"></div>
                </div>
                <h2 class="relative z-10 font-clash text-5xl font-semibold text-white leading-tight drop-shadow-lg text-center mt-20">
                    Cultivate<br>Community.
                </h2>
            </div>

            <!-- Right Side: The Form[cite: 5] -->
            <div class="w-full md:w-1/2 p-10 lg:p-16 bg-white flex flex-col justify-center">
                <h3 class="font-clash text-3xl font-semibold text-slate-900 mb-8 text-center">Sign in to Bugkos</h3>

                <form @submit.prevent="submit" class="space-y-5">
                    <div>
                        <input v-model="form.email" type="email" required class="w-full px-4 py-3.5 rounded-xl border-none bg-slate-100 focus:bg-slate-200 focus:ring-0 transition-colors" placeholder="Email">
                        <div v-if="form.errors.email" class="text-red-500 text-sm mt-1">{{ form.errors.email }}</div>
                    </div>

                    <div class="relative">
                        <input v-model="form.password" type="password" required class="w-full px-4 py-3.5 rounded-xl border-none bg-slate-100 focus:bg-slate-200 focus:ring-0 transition-colors" placeholder="Password">
                    </div>

                    <div class="flex items-center justify-between mt-2">
                        <label class="flex items-center text-sm text-slate-600 cursor-pointer">
                            <input v-model="form.remember" type="checkbox" class="rounded border-slate-300 text-orange-500 focus:ring-orange-500">
                            <span class="ml-2 font-medium">Remember me</span>
                        </label>
                        <Link :href="route('password.request')" class="text-sm font-semibold text-slate-500 hover:text-orange-500 transition-colors">
                            Forgot Password?
                        </Link>
                    </div>

                    <button type="submit" :disabled="form.processing" class="w-full py-4 mt-2 bg-orange-600 text-white font-bold rounded-xl shadow-lg shadow-orange-500/30 hover:bg-orange-700 transition-all disabled:opacity-50 text-lg">
                        Sign In
                    </button>

                    <!-- OAuth Divider[cite: 5] -->
                    <div class="relative flex items-center py-4">
                        <div class="flex-grow border-t border-slate-200"></div>
                        <span class="flex-shrink-0 mx-4 text-slate-400 text-sm">Or login with</span>
                        <div class="flex-grow border-t border-slate-200"></div>
                    </div>

                    <!-- Google OAuth Button[cite: 5] -->
                    <a :href="route('auth.google')" class="w-full flex items-center justify-center gap-3 py-3.5 bg-white border border-slate-200 rounded-xl hover:bg-slate-50 transition-colors font-medium text-slate-700">
                        <svg class="w-5 h-5" viewBox="0 0 24 24"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>
                        Google
                    </a>
                </form>

                <p class="text-center text-sm text-slate-500 mt-8">
                    Don't have an account? <Link :href="route('register')" class="font-bold text-orange-600 hover:underline">Sign Up now</Link>
                </p>

                <!-- Legal Links -->
                <div class="mt-6 flex justify-center gap-4 text-xs text-slate-400">
                    <Link href="/terms" class="hover:text-slate-600">Terms of Service</Link>
                    <span>&bull;</span>
                    <Link href="/privacy" class="hover:text-slate-600">Privacy Policy</Link>
                </div>
            </div>
        </div>
    </div>
</template>
