<script setup>
import { Link } from '@inertiajs/vue3';
import { Home } from 'lucide-vue-next';
</script>

<template>
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-[#f8fafc] relative overflow-hidden">
        
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none">
            <div class="absolute -top-[10%] -left-[10%] w-[40%] h-[40%] bg-blue-50 rounded-full blur-[120px] opacity-60"></div>
            <div class="absolute -bottom-[10%] -right-[10%] w-[40%] h-[40%] bg-indigo-50 rounded-full blur-[120px] opacity-60"></div>
        </div>

        <div class="w-full sm:max-w-md mt-6 px-10 py-12 bg-white shadow-[0_20px_50px_rgba(0,0,0,0.05)] overflow-hidden sm:rounded-[3rem] border border-slate-100 relative z-10">
            <slot />
        </div>
        
        <div class="mt-8 relative z-10">
            <p class="text-[10px] font-black text-slate-300 uppercase tracking-[0.3em]">
                Secure Access • 2025
            </p>
        </div>
    </div>
</template>

<style scoped>
/* Animación de entrada suave para la tarjeta */
div.bg-white {
    animation: cardEnter 0.8s cubic-bezier(0.16, 1, 0.3, 1);
}

@keyframes cardEnter {
    from {
        opacity: 0;
        transform: translateY(30px) scale(0.95);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}
</style>