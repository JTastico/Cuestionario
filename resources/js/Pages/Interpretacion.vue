<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { 
    Award, CheckCircle, AlertCircle, 
    AlertTriangle, XCircle, BookOpen, Info 
} from 'lucide-vue-next';

const escalas = [
    {
        rango: "6.0 - 7.0",
        nivel: "Excelente",
        color: "text-emerald-600",
        bg: "bg-emerald-50",
        border: "border-emerald-100",
        icon: Award,
        descripcion: "La difusión del proyecto cumple o excede los estándares establecidos en todas las dimensiones. Los resultados indican un impacto amplio y efectivo en el público objetivo, con materiales de alta calidad, uso eficiente de recursos y plataformas, y resultados medibles."
    },
    {
        rango: "5.0 - 5.9",
        nivel: "Bueno",
        color: "text-blue-600",
        bg: "bg-blue-50",
        border: "border-blue-100",
        icon: CheckCircle,
        descripcion: "El proyecto logra una difusión adecuada, aunque puede haber áreas específicas (como alcance o eficiencia de recursos) que necesitan ajustes menores para optimizar el impacto."
    },
    {
        rango: "4.0 - 4.9",
        nivel: "Aceptable",
        color: "text-amber-600",
        bg: "bg-amber-50",
        border: "border-amber-100",
        icon: Info,
        descripcion: "El proyecto cumple parcialmente con los objetivos de difusión. Se identifican limitaciones significativas en una o más dimensiones que deben ser abordadas para mejorar la efectividad general."
    },
    {
        rango: "3.0 - 3.9",
        nivel: "Deficiente",
        color: "text-orange-600",
        bg: "bg-orange-50",
        border: "border-orange-100",
        icon: AlertTriangle,
        descripcion: "La difusión presenta múltiples debilidades, como baja visibilidad, materiales de calidad insuficiente o alcance limitado. Es necesario un rediseño estratégico en las actividades de difusión."
    },
    {
        rango: "1.0 - 2.9",
        nivel: "Muy Deficiente",
        color: "text-red-600",
        bg: "bg-red-50",
        border: "border-red-100",
        icon: XCircle,
        descripcion: "La difusión del proyecto es inadecuada o inexistente. El impacto es mínimo o nulo, y requiere acciones urgentes para mejorar."
    }
];
</script>

<template>
    <Head title="Interpretación de Puntuación" />

    <AuthenticatedLayout>
        <div class="max-w-5xl mx-auto">
            <div class="mb-12 flex items-center gap-6">
                <div class="bg-[#1e293b] p-4 rounded-3xl shadow-xl">
                    <BookOpen class="w-8 h-8 text-white" />
                </div>
                <div>
                    <h1 class="text-4xl font-black text-slate-800 tracking-tighter uppercase leading-none">Interpretación</h1>
                    <p class="text-slate-400 font-bold italic mt-2">Guía técnica de valoración de impacto.</p>
                </div>
            </div>

            <div class="grid gap-6">
                <div 
                    v-for="(item, index) in escalas" 
                    :key="item.nivel"
                    class="group relative bg-white border rounded-[2.5rem] p-8 transition-all duration-300 hover:shadow-2xl hover:shadow-slate-200/50"
                    :class="item.border"
                    :style="{ animationDelay: (index * 100) + 'ms' }"
                >
                    <div class="flex flex-col md:flex-row md:items-center gap-8 relative z-10">
                        <div 
                            class="flex-shrink-0 w-32 h-32 rounded-[2rem] flex flex-col items-center justify-center border-4 border-white shadow-sm"
                            :class="[item.bg, item.color]"
                        >
                            <component :is="item.icon" class="w-8 h-8 mb-2" />
                            <span class="text-lg font-black tracking-tighter">{{ item.rango }}</span>
                        </div>

                        <div class="flex-1">
                            <h2 class="text-2xl font-black uppercase tracking-tighter mb-3" :class="item.color">
                                {{ item.nivel }}
                            </h2>
                            <p class="text-slate-600 leading-relaxed font-medium text-sm md:text-base">
                                {{ item.descripcion }}
                            </p>
                        </div>
                    </div>
                    
                    <div class="absolute top-4 right-8 text-slate-50 font-black text-7xl select-none group-hover:text-slate-100 transition-colors z-0">
                        {{ item.nivel.charAt(0) }}
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
/* Animación de entrada para las tarjetas */
.grid > div {
    animation: slideUp 0.6s ease forwards;
    opacity: 0;
}

.grid > div:nth-child(1) { animation-delay: 0.1s; }
.grid > div:nth-child(2) { animation-delay: 0.2s; }
.grid > div:nth-child(3) { animation-delay: 0.3s; }
.grid > div:nth-child(4) { animation-delay: 0.4s; }
.grid > div:nth-child(5) { animation-delay: 0.5s; }

@keyframes slideUp {
    from { transform: translateY(20px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}
</style>