<script setup>
import { ref, computed } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { 
    Plus, FileText, Trash2, FileDown, Activity, 
    ClipboardCheck, LayoutGrid, Search, User
} from 'lucide-vue-next';

const props = defineProps({
    evaluations: Array
});


const page = usePage();
const currentUser = computed(() => page.props.auth?.user);
const isAdmin = computed(() => currentUser.value?.role === 'admin');

// Función para formatear los promedios a 2 decimales
const formatScore = (score) => {
    return score ? parseFloat(score).toFixed(2) : '0.00';
};
</script>

<template>
    <Head title="Evaluaciones" />

    <AuthenticatedLayout>
        <div class="mb-10 flex justify-between items-end">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <div class="bg-[#4361ee] p-2 rounded-lg shadow-lg shadow-blue-200">
                        <Activity class="w-5 h-5 text-white" />
                    </div>
                    <h1 class="text-3xl font-black text-slate-800 tracking-tight uppercase">Protocolos de Evaluación</h1>
                </div>
                <p class="text-slate-500 font-medium italic">
                    {{ isAdmin ? 'Panel administrativo: Visualizando todos los registros del sistema.' : 'Visualizando evaluaciones de su propiedad.' }}
                </p>
            </div>
            
            <div class="flex items-center gap-4">
                <a 
                    v-if="isAdmin"
                    :href="route('reportes.evaluaciones.general')" 
                    target="_blank"
                    class="group bg-red-50 hover:bg-red-500 p-4 rounded-2xl border-2 border-red-100 transition-all shadow-lg active:scale-90"
                    title="Exportar Consolidado PDF"
                >
                    <FileDown class="w-6 h-6 text-red-500 group-hover:text-white transition-colors" />
                </a>

                <Link 
                    :href="route('protocolos.create')" 
                    class="bg-slate-900 hover:bg-slate-800 text-white px-8 py-4 rounded-2xl flex items-center gap-3 font-black text-xs uppercase tracking-widest transition-all shadow-xl active:scale-95"
                >
                    <Plus class="w-5 h-5" /> Nueva Evaluación
                </Link>
            </div>
        </div>

        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-400 uppercase text-[10px] font-black tracking-[0.2em]">
                        <tr>
                            <th class="px-8 py-6 min-w-[300px]">Proyecto Evaluado</th>
                            <th class="px-4 py-6 text-center">D1</th>
                            <th class="px-4 py-6 text-center">D2</th>
                            <th class="px-4 py-6 text-center">D3</th>
                            <th class="px-4 py-6 text-center">D4</th>
                            <th class="px-4 py-6 text-center">D5</th>
                            <th class="px-4 py-6 text-center">D6</th>
                            <th class="px-4 py-6 text-center bg-blue-50/50 text-blue-600">Promedio</th>
                            <th class="px-8 py-6 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-[11px]">
                        <tr v-for="ev in evaluations" :key="ev.id" class="hover:bg-slate-50/50 transition-colors group">
                            <td class="px-8 py-6">
                                <div class="font-black text-slate-800 leading-snug uppercase mb-1">{{ ev.project_name }}</div>
                                <div v-if="isAdmin" class="flex items-center gap-2 text-[9px] text-blue-400 font-bold uppercase tracking-wider">
                                    <User class="w-3 h-3" /> Evaluador: {{ ev.user_name || 'Desconocido' }}
                                </div>
                                <div v-else class="flex items-center gap-2 text-[9px] text-green-500 font-bold uppercase tracking-wider">
                                    <ClipboardCheck class="w-3 h-3" /> Registro Propio
                                </div>
                            </td>
                            
                            <td v-for="n in 6" :key="n" class="px-4 py-6 text-center font-black text-slate-500">
                                <span class="bg-slate-50 px-2 py-1 rounded-md border border-slate-100">
                                    {{ formatScore(ev['d'+n]) }}
                                </span>
                            </td>

                            <td class="px-4 py-6 text-center font-black bg-blue-50/30">
                                <div class="inline-flex items-center justify-center w-12 h-8 bg-white border-2 border-blue-100 text-[#4361ee] rounded-xl shadow-sm text-xs">
                                    {{ formatScore(ev.general) }}
                                </div>
                            </td>

                            <td class="px-8 py-6 text-right">
                                <div class="flex justify-end items-center gap-3 group-hover:opacity-100 transition-opacity">
                                    <a 
                                        :href="route('reportes.evaluaciones.individual', ev.id)" 
                                        target="_blank"
                                        class="p-2.5 bg-red-50 text-red-500 hover:bg-red-500 hover:text-white rounded-xl transition-all shadow-sm"
                                    >
                                        <FileDown class="w-4 h-4" />
                                    </a>
                                    
                                    <button class="p-2.5 bg-slate-50 text-slate-400 hover:bg-slate-900 hover:text-white rounded-xl transition-all shadow-sm">
                                        <Trash2 class="w-4 h-4" />
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <tr v-if="evaluations.length === 0">
                            <td colspan="9" class="px-6 py-40 text-center text-slate-200 font-black uppercase tracking-[0.5em] text-sm italic">
                                <LayoutGrid class="w-12 h-12 mx-auto mb-4 opacity-20" />
                                Sin evaluaciones disponibles
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
/* Scroll estilo Programs */
.overflow-x-auto::-webkit-scrollbar { height: 5px; }
.overflow-x-auto::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }

/* Animación de filas */
tr { animation: fadeIn 0.5s ease forwards; opacity: 0; }
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(5px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>