<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const accountType = ref('bu_student'); // 'bu_student' or 'individual'

const form = useForm({
    first_name: '',
    last_name: '',
    email: '',
    password: '',
    birthday: '',
    college: '',
    industry: '',
    interests: [],
    account_type: accountType.value,
});

const submit = () => {
    form.account_type = accountType.value;
    form.post(route('register'), {
        onFinish: () => form.reset('password'),
    });
};

const interestOptions = ['Leadership', 'Technology', 'Arts & Culture', 'Sports', 'Volunteering', 'Academics'];
</script>

<template>
    <Head title="Create Account" />

    <div class="min-h-screen flex items-center justify-center bg-slate-50 font-sans p-6 py-12">
        <div class="max-w-5xl w-full bg-white rounded-3xl shadow-2xl overflow-hidden flex flex-col md:flex-row-reverse">

            <!-- Right Side: Graphic Pane -->
            <div class="hidden md:flex md:w-5/12 bg-gradient-to-br from-teal-400 to-teal-600 p-12 relative overflow-hidden items-center justify-center">
                <h2 class="relative z-10 font-clash text-4xl font-semibold text-white leading-tight drop-shadow-lg text-center">
                    Join the<br>Ecosystem.
                </h2>
                <!-- Decorative Circles -->
                <div class="absolute top-[-20%] right-[-20%] w-96 h-96 bg-white/10 rounded-full blur-3xl"></div>
                <div class="absolute bottom-[-10%] left-[-20%] w-72 h-72 bg-orange-400/20 rounded-full blur-2xl"></div>
            </div>

            <!-- Left Side: Registration Form -->
            <div class="w-full md:w-7/12 p-8 lg:p-12 bg-white h-[85vh] overflow-y-auto custom-scrollbar">
                <h3 class="font-clash text-3xl font-semibold text-slate-900 mb-6">Create your account</h3>

                <!-- Account Type Toggle -->
                <div class="flex bg-slate-100 p-1 rounded-xl mb-8">
                    <button @click="accountType = 'bu_student'" type="button" :class="accountType === 'bu_student' ? 'bg-white shadow text-slate-900' : 'text-slate-500'" class="flex-1 py-2.5 rounded-lg font-semibold text-sm transition-all">
                        BU Student
                    </button>
                    <button @click="accountType = 'individual'" type="button" :class="accountType === 'individual' ? 'bg-white shadow text-slate-900' : 'text-slate-500'" class="flex-1 py-2.5 rounded-lg font-semibold text-sm transition-all">
                        Non-BU / Individual
                    </button>
                </div>

                <form @submit.prevent="submit" class="space-y-5">
                    <div class="grid grid-cols-2 gap-4">
                        <input v-model="form.first_name" type="text" required class="w-full px-4 py-3 rounded-xl border-none bg-slate-100 focus:bg-slate-200 transition-colors" placeholder="First Name">
                        <input v-model="form.last_name" type="text" required class="w-full px-4 py-3 rounded-xl border-none bg-slate-100 focus:bg-slate-200 transition-colors" placeholder="Last Name">
                    </div>

                    <input v-model="form.email" type="email" required class="w-full px-4 py-3 rounded-xl border-none bg-slate-100 focus:bg-slate-200 transition-colors" placeholder="Email Address">
                    <input v-model="form.password" type="password" required class="w-full px-4 py-3 rounded-xl border-none bg-slate-100 focus:bg-slate-200 transition-colors" placeholder="Create Password">

                    <!-- Date of Birth -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1 ml-1">Birthday</label>
                        <input v-model="form.birthday" type="date" required class="w-full px-4 py-3 rounded-xl border-none bg-slate-100 text-slate-700 focus:bg-slate-200 transition-colors">
                    </div>

                    <!-- Dynamic Fields based on Account Type -->
                    <div v-if="accountType === 'bu_student'" class="animate-fade-in-up">
                        <input v-model="form.college" type="text" required class="w-full px-4 py-3 rounded-xl border-none bg-slate-100 focus:bg-slate-200 transition-colors" placeholder="College or Program (e.g., CBEM)">
                    </div>

                    <div v-if="accountType === 'individual'" class="animate-fade-in-up">
                        <input v-model="form.industry" type="text" required class="w-full px-4 py-3 rounded-xl border-none bg-slate-100 focus:bg-slate-200 transition-colors" placeholder="Affiliation / Industry">
                    </div>

                    <!-- Multi-Select Interests -->
                    <div class="pt-2">
                        <label class="block text-xs font-semibold text-slate-500 mb-2 ml-1">Select your interests</label>
                        <div class="flex flex-wrap gap-2">
                            <label v-for="interest in interestOptions" :key="interest" class="cursor-pointer">
                                <input type="checkbox" :value="interest" v-model="form.interests" class="peer sr-only">
                                <div class="px-4 py-2 rounded-full border-2 border-slate-100 bg-white text-slate-600 text-sm font-medium peer-checked:border-teal-500 peer-checked:bg-teal-50 peer-checked:text-teal-700 transition-all hover:bg-slate-50">
                                    {{ interest }}
                                </div>
                            </label>
                        </div>
                    </div>

                    <button type="submit" :disabled="form.processing" class="w-full py-4 mt-6 bg-teal-600 text-white font-bold rounded-xl shadow-lg shadow-teal-500/30 hover:bg-teal-700 transition-all disabled:opacity-50 text-lg">
                        Create Account
                    </button>
                </form>

                <p class="text-center text-sm text-slate-500 mt-8">
                    Already have an account? <Link :href="route('login')" class="font-bold text-teal-600 hover:underline">Sign In</Link>
                </p>
            </div>
        </div>
    </div>
</template>

<style scoped>
.custom-scrollbar::-webkit-scrollbar { width: 6px; }
.custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
.custom-scrollbar::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 10px; }
</style>
