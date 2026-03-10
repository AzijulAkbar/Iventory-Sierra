<script setup>
import { ref } from 'vue';
import { useForm, Head } from '@inertiajs/vue3';

const showPassword = ref(false);

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post('/login');
};

const togglePassword = () => {
    showPassword.value = !showPassword.value;
};
</script>

<template>
    <Head title="Login - Sierra Inventory System" />
    
    <div class="min-h-screen flex items-center justify-center p-4 relative auth-bg">
        <!-- Logos -->
        <div class="absolute top-8 left-8 z-10">
            <img src="/images/MitrabhaktiLogo.png" alt="Mitrabhakti" class="h-16">
        </div>
        <div class="absolute top-8 right-8 z-10">
            <img src="/images/Logo_sierra.png" alt="Sierra" class="h-16">
        </div>

        <!-- Login Card -->
        <div class="relative z-10 w-full max-w-md">
            <div class="bg-white/95 backdrop-blur-xl rounded-3xl shadow-2xl p-10 border-2 border-blue-200">
                <div class="text-center mb-8">
                    <h1 class="text-3xl font-bold text-gray-800 mb-2">WELCOME BACK!</h1>
                    <p class="text-gray-500">Sierra Inventory System</p>
                </div>
                
                <div v-if="$page.props.errors.email" class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6">
                    <p class="text-sm">{{ $page.props.errors.email }}</p>
                </div>
                
                <form @submit.prevent="submit" class="space-y-5">
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                        <input type="email" v-model="form.email" required autofocus
                            class="w-full px-4 py-3 bg-gray-50 border-2 border-blue-200 rounded-xl focus:outline-none focus:border-blue-500 text-gray-700"
                            placeholder="Masukan Email Anda">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                        <div class="relative">
                            <input :type="showPassword ? 'text' : 'password'" v-model="form.password" required
                                class="w-full px-4 py-3 bg-gray-50 border-2 border-blue-200 rounded-xl focus:outline-none focus:border-blue-500 text-gray-700 pr-12"
                                placeholder="Masukan Password Anda">
                            <button type="button" @click="togglePassword" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                <svg v-if="!showPassword" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <label class="flex items-center">
                            <input type="checkbox" v-model="form.remember" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                            <span class="ml-2 text-sm text-gray-600">Ingatkan saya</span>
                        </label>
                        <a href="https://wa.me/6281562581530?text=Halo,%20saya%20lupa%20password%20akun%20Sierra%20Inventory%20System" 
                           target="_blank"
                           class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                            Forgot password?
                        </a>
                    </div>
                    
                    <button type="submit" 
                        class="w-full bg-gray-900 text-white py-3.5 rounded-xl font-semibold text-lg hover:bg-gray-800 transition-colors shadow-lg"
                        :disabled="form.processing">
                        {{ form.processing ? 'Sedang login...' : 'Login' }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</template>

<style scoped>
.auth-bg {
    background-image: url('/images/BG_buat_halamanLogin.jpg');
    background-size: cover;
    background-position: top center;
    background-repeat: no-repeat;
}
</style>
