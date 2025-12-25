<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { LogIn, Mail, Lock, Sparkles, UserPlus } from 'lucide-vue-next';

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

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
    <GuestLayout>
        <Head title="Iniciar Sesión" />

        <div class="relative">

            <div class="relative z-10">
                <div class="text-center mb-10">
                    <div class="inline-flex p-4 rounded-[2rem] bg-gradient-to-br from-[#4361ee] to-[#7209b7] text-white shadow-xl shadow-blue-200 mb-6">
                        <LogIn class="w-8 h-8" />
                    </div>
                    <h1 class="text-4xl font-black text-slate-800 tracking-tighter uppercase mb-2">Bienvenido</h1>
                    <p class="text-slate-400 font-bold text-xs uppercase tracking-[0.2em]">Protocolo de Difusión e Impacto</p>
                </div>

                <div v-if="status" class="mb-6 p-4 rounded-2xl bg-green-50 border border-green-100 text-sm font-black text-green-600 text-center uppercase tracking-widest">
                    {{ status }}
                </div>

                <form @submit.prevent="submit" class="space-y-6">
                    <div class="relative group">
                        <InputLabel for="email" value="Correo Electrónico" class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-4 mb-2" />
                        <div class="relative">
                            <Mail class="absolute left-5 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-300 group-focus-within:text-[#4361ee] transition-colors" />
                            <input
                                id="email"
                                type="email"
                                v-model="form.email"
                                required
                                autofocus
                                autocomplete="username"
                                placeholder="usuario@ejemplo.com"
                                class="w-full bg-slate-50 border-2 border-slate-100 focus:border-[#4361ee] focus:bg-white rounded-[1.5rem] pl-14 pr-6 py-4 font-bold text-slate-700 transition-all outline-none shadow-sm"
                            />
                        </div>
                        <InputError class="mt-2 ml-4" :message="form.errors.email" />
                    </div>

                    <div class="relative group">
                        <InputLabel for="password" value="Contraseña" class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-4 mb-2" />
                        <div class="relative">
                            <Lock class="absolute left-5 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-300 group-focus-within:text-[#4361ee] transition-colors" />
                            <input
                                id="password"
                                type="password"
                                v-model="form.password"
                                required
                                autocomplete="current-password"
                                placeholder="••••••••"
                                class="w-full bg-slate-50 border-2 border-slate-100 focus:border-[#4361ee] focus:bg-white rounded-[1.5rem] pl-14 pr-6 py-4 font-bold text-slate-700 transition-all outline-none shadow-sm"
                            />
                        </div>
                        <InputError class="mt-2 ml-4" :message="form.errors.password" />
                    </div>

                    <div class="flex items-center justify-between px-2">
                        <label class="flex items-center cursor-pointer group">
                            <Checkbox name="remember" v-model:checked="form.remember" class="rounded-lg text-[#4361ee] focus:ring-[#4361ee] border-slate-200" />
                            <span class="ms-2 text-xs font-black text-slate-400 uppercase tracking-widest group-hover:text-slate-600 transition-colors">Recordarme</span>
                        </label>

                        <Link
                            v-if="canResetPassword"
                            :href="route('password.request')"
                            class="text-xs font-black text-[#4361ee] uppercase tracking-widest hover:text-[#7209b7] transition-colors"
                        >
                            ¿Olvidaste tu contraseña?
                        </Link>
                    </div>

                    <div class="pt-4">
                        <button
                            class="w-full bg-slate-900 text-white py-5 rounded-[1.8rem] font-black uppercase text-xs tracking-[0.3em] flex items-center justify-center gap-3 shadow-2xl shadow-slate-200 hover:bg-[#4361ee] hover:shadow-blue-200 transition-all active:scale-95 disabled:opacity-50 overflow-hidden relative group"
                            :disabled="form.processing"
                        >
                            <span class="relative z-10 flex items-center gap-2">
                                Iniciar Sesión <Sparkles class="w-4 h-4" />
                            </span>
                            <div class="absolute inset-0 bg-gradient-to-r from-[#4361ee] to-[#7209b7] opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        </button>
                    </div>

                    <!-- Botón de Crear Cuenta añadido -->
                    <div class="pt-6 text-center">
                        <Link
                            :href="route('register')"
                            class="inline-flex items-center justify-center gap-3 w-full bg-gradient-to-br from-[#52b788] to-[#2d6a4f] text-white py-5 rounded-[1.8rem] font-black uppercase text-xs tracking-[0.3em] shadow-2xl shadow-green-200 hover:shadow-green-300 transition-all active:scale-95 overflow-hidden relative group"
                        >
                            <span class="relative z-10 flex items-center gap-2">
                                <UserPlus class="w-5 h-5" />
                                Crear Nueva Cuenta
                            </span>
                            <div class="absolute inset-0 bg-white opacity-0 group-hover:opacity-10 transition-opacity"></div>
                        </Link>
                    </div>
                </form>

            </div>
        </div>
    </GuestLayout>
</template>

<style scoped>
/* Animación suave para la entrada */
form {
    animation: slideUp 0.6s ease-out;
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Responsividad básica (centrado y espaciado en pantallas pequeñas) */
@media (max-width: 640px) {
    .relative.z-10 {
        padding: 1rem;
    }
}
</style>