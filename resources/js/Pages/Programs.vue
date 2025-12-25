<script setup>
import { ref, computed } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { 
    Plus, X, Save, ClipboardList, User, 
    Calendar, DollarSign, Target, Activity, Globe, Eye,
    CheckCircle2, FileDown, Trash2
} from 'lucide-vue-next';

const props = defineProps({
    programs: Array,
    trls: Array,
    crls: Array,
    ocdes: Array,
    ods: Array
});

const page = usePage();
const currentUser = computed(() => page.props.auth?.user);
const isAdmin = computed(() => currentUser.value?.role === 'admin');

// Estados para control de Modales
const showModal = ref(false);
const showOdsModal = ref(false);
const selectedProjectOds = ref([]);

// Formulario para Nuevo Proyecto
const form = useForm({
    name: '',
    resolution: '',
    init_date: '',
    finish_date: '',
    designated_amount: '',
    realized_amount: '',
    status: '',
    trl_id: '',
    crl_id: '',
    ocde_id: '',
    ods_ids: [],
    principal_researcher: '',
});

const toggleOds = (id) => {
    const index = form.ods_ids.indexOf(id);
    if (index === -1) {
        form.ods_ids.push(id);
    } else {
        form.ods_ids.splice(index, 1);
    }
};

const openModal = () => { showModal.value = true; };
const closeModal = () => { showModal.value = false; form.reset(); };

const openOdsDetails = (odsList) => {
    selectedProjectOds.value = odsList;
    showOdsModal.value = true;
};

const submit = () => {
    form.post(route('programs.store'), {
        onSuccess: () => closeModal(),
    });
};

const formatMoney = (value) => {
    return new Intl.NumberFormat('es-PE', { style: 'currency', currency: 'PEN' }).format(value);
};
</script>

<template>
    <Head title="Proyectos" />

    <AuthenticatedLayout>
        <div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-6">
            <div>
                <h1 class="text-3xl font-black text-slate-800 tracking-tight uppercase">Gestión de Proyectos</h1>
                <p class="text-slate-500 font-medium italic">Administración de registros autorizados.</p>
            </div>
            
            <div class="flex items-center gap-4 w-full sm:w-auto">
                <a 
                    v-if="isAdmin"
                    :href="route('reportes.general')" 
                    target="_blank"
                    class="group bg-red-50 hover:bg-red-500 p-4 rounded-2xl border-2 border-red-100 transition-all shadow-lg active:scale-90 flex-shrink-0"
                    title="Descargar Reporte Global"
                >
                    <FileDown class="w-6 h-6 text-red-500 group-hover:text-white transition-colors" />
                </a>

                <button @click="openModal" class="flex-1 sm:flex-initial bg-slate-900 hover:bg-slate-800 text-white px-8 py-3.5 rounded-2xl flex items-center justify-center gap-3 font-black text-xs uppercase tracking-widest transition-all shadow-xl active:scale-95">
                    <Plus class="w-5 h-5" /> Nuevo Proyecto
                </button>
            </div>
        </div>

        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left min-w-[900px]">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-400 uppercase text-[10px] font-black tracking-[0.2em]">
                        <tr>
                            <th class="px-6 py-6">Proyecto / Resolución</th>
                            <th class="px-4 py-6">Vigencia</th>
                            <th class="px-4 py-6">Presupuesto</th>
                            <th class="px-4 py-6 text-center">Estado</th>
                            <th class="px-4 py-6">Niveles</th>
                            <th class="px-4 py-6 text-center">ODS</th>
                            <th class="px-6 py-6 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr v-for="p in programs" :key="p.id" v-if="programs.length > 0" class="hover:bg-slate-50/50 transition-colors group">
                            <td class="px-6 py-6">
                                <div class="font-bold text-slate-800 leading-tight uppercase">{{ p.name }}</div>
                                <div class="text-[10px] text-blue-500 font-black mt-1">RES: {{ p.resolution }}</div>
                                <div class="text-[9px] text-slate-400 font-bold flex items-center gap-1 mt-2 uppercase">
                                    <User class="w-3 h-3" /> {{ p.principal_researcher }}
                                </div>
                            </td>
                            <td class="px-4 py-6 text-[11px] text-slate-600 font-medium">
                                <div> {{ p.init_date }}</div>
                                <div class="text-slate-300"> {{ p.finish_date }}</div>
                            </td>
                            <td class="px-4 py-6 whitespace-nowrap text-[10px] font-bold uppercase">
                                <p class="text-slate-400">Asignado: <span class="text-slate-900 font-black">{{ formatMoney(p.designated_amount) }}</span></p>
                                <p class="text-slate-400">Ejecutado: <span class="text-green-600 font-black">{{ formatMoney(p.realized_amount) }}</span></p>
                            </td>
                            <td class="px-4 py-6 text-center">
                                <span class="px-3 py-1.5 rounded-xl text-[9px] font-black uppercase tracking-tighter"
                                    :class="{
                                        'bg-green-100 text-green-700': p.status === 'En Ejecución',
                                        'bg-red-100 text-red-700': p.status === 'Cerrado',
                                        'bg-yellow-100 text-yellow-700': p.status === 'En proceso de cierre',
                                        'bg-slate-100 text-slate-600': p.status === 'Interrumpido'
                                    }">
                                    {{ p.status }}
                                </span>
                            </td>
                            <td class="px-4 py-6 text-[10px] font-black space-y-1">
                                <div class="bg-blue-50 text-blue-700 px-2 py-1 rounded border border-blue-100 w-fit">CRL: {{ p.crl?.name }}</div>
                                <div class="bg-indigo-50 text-indigo-700 px-2 py-1 rounded border border-indigo-100 w-fit">TRL: {{ p.trl?.name }}</div>
                            </td>
                            <td class="px-4 py-6 text-center">
                                <button @click="openOdsDetails(p.ods)" class="bg-slate-100 hover:bg-slate-800 hover:text-white p-2.5 rounded-xl transition-all border border-slate-200 shadow-sm">
                                    <Globe class="w-4 h-4" />
                                </button>
                            </td>
                            <td class="px-6 py-6 text-right">
                                <div class="flex justify-end items-center gap-3 group-hover:opacity-100 transition-opacity">
                                    <a 
                                        :href="route('reportes.individual', p.id)" 
                                        target="_blank"
                                        class="p-2.5 bg-red-50 text-red-500 hover:bg-red-500 hover:text-white rounded-xl transition-all shadow-sm"
                                        title="Descargar Reporte PDF"
                                    >
                                        <FileDown class="w-4 h-4" />
                                    </a>
                                    
                                    <button class="p-2.5 bg-slate-50 text-slate-400 hover:bg-slate-900 hover:text-white rounded-xl transition-all shadow-sm">
                                        <Trash2 class="w-4 h-4" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-else>
                            <td colspan="7" class="px-6 py-40 text-center text-slate-200 font-black uppercase tracking-[0.5em] text-sm italic">
                                Sin registros autorizados
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal ODS Details -->
        <div v-if="showOdsModal" class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-900/40 backdrop-blur-sm px-4">
            <div class="bg-[#f8fafc] rounded-[3rem] shadow-2xl w-full max-w-lg max-h-[90vh] overflow-hidden border border-white flex flex-col">
                <div class="p-8 text-center bg-white border-b border-slate-100">
                    <h3 class="text-lg font-black text-slate-800 uppercase tracking-widest">ODS Vinculados</h3>
                </div>
                <div class="p-8 flex-1 overflow-y-auto custom-scroll">
                    <div class="grid gap-4">
                        <div v-for="item in selectedProjectOds" :key="item.id" class="bg-white p-5 rounded-[1.5rem] border border-slate-100 shadow-sm">
                            <p class="text-xs font-black text-blue-600 uppercase tracking-widest mb-1">{{ item.name }}</p>
                            <p class="text-[11px] font-medium text-slate-500 leading-relaxed">{{ item.description }}</p>
                        </div>
                    </div>
                </div>
                <div class="p-8 flex justify-center bg-slate-50">
                    <button @click="showOdsModal = false" class="bg-slate-900 text-white px-12 py-3 rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all shadow-xl active:scale-95">
                        Cerrar Vista
                    </button>
                </div>
            </div>
        </div>

        <!-- Modal Nuevo Proyecto -->
        <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-md">
            <div class="bg-white rounded-[3rem] shadow-2xl w-full max-w-5xl max-h-[95vh] overflow-hidden flex flex-col border border-slate-100">
                <div class="p-8 sm:p-10 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                    <div>
                        <h2 class="text-2xl sm:text-3xl font-black text-slate-800 uppercase tracking-tighter">Nuevo Registro</h2>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mt-1">Complete los datos técnicos del proyecto</p>
                    </div>
                    <button @click="closeModal" class="p-3 bg-white hover:bg-red-50 rounded-2xl transition-colors shadow-sm group">
                        <X class="w-6 h-6 text-slate-300 group-hover:text-red-500 transition-colors" />
                    </button>
                </div>

                <form @submit.prevent="submit" class="overflow-y-auto p-8 sm:p-12 custom-scroll bg-white flex-1">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 sm:gap-10">
                        <div class="lg:col-span-3">
                            <label class="label-form">Nombre del Proyecto</label>
                            <input type="text" v-model="form.name" class="input-form" placeholder="Escriba el nombre completo..." required />
                        </div>
                        <div>
                            <label class="label-form">Nro de Resolución</label>
                            <input type="text" v-model="form.resolution" class="input-form" placeholder="RES-000-2025" required />
                        </div>
                        <div>
                            <label class="label-form">Estado Operativo</label>
                            <select v-model="form.status" class="input-form" required>
                                <option value="" disabled>Seleccione...</option>
                                <option>Cerrado</option>
                                <option>En Ejecución</option>
                                <option>En proceso de cierre</option>
                                <option>Interrumpido</option>
                            </select>
                        </div>
                        <div>
                            <label class="label-form">Investigador a Cargo</label>
                            <input type="text" v-model="form.principal_researcher" class="input-form" placeholder="Nombre completo" required />
                        </div>
                        <div>
                            <label class="label-form">Vigencia: Inicio</label>
                            <input type="date" v-model="form.init_date" class="input-form" required />
                        </div>
                        <div>
                            <label class="label-form">Vigencia: Fin</label>
                            <input type="date" v-model="form.finish_date" class="input-form" required />
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-slate-50 p-6 rounded-[2rem] border border-slate-100 lg:col-span-3">
                            <div>
                                <label class="label-form !text-[9px]">Monto Asignado</label>
                                <input type="number" step="0.10" v-model="form.designated_amount" class="input-form !bg-white" required />
                            </div>
                            <div>
                                <label class="label-form !text-[9px]">Monto Ejecutado</label>
                                <input type="number" step="0.10" v-model="form.realized_amount" class="input-form !bg-white" required />
                            </div>
                        </div>
                        <div>
                            <label class="label-form text-blue-600">Nivel CRL</label>
                            <select v-model="form.crl_id" class="input-form text-[11px] font-bold" required>
                                <option v-for="c in crls" :key="c.id" :value="c.id">{{ c.name }} - {{ c.description }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="label-form text-indigo-600">Nivel TRL</label>
                            <select v-model="form.trl_id" class="input-form text-[11px] font-bold" required>
                                <option v-for="t in trls" :key="t.id" :value="t.id">{{ t.name }} - {{ t.description }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="label-form">OCDE</label>
                            <select v-model="form.ocde_id" class="input-form" required>
                                <option v-for="o in ocdes" :key="o.id" :value="o.id">{{ o.name }}</option>
                            </select>
                        </div>
                        
                        <div class="lg:col-span-3">
                            <label class="label-form text-[#4361ee] mb-6 flex items-center gap-3">
                                <span class="bg-blue-100 p-2 rounded-lg"><Target class="w-4 h-4" /></span>
                                Objetivos de Desarrollo Sostenible (Click para seleccionar)
                            </label>
                            
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 max-h-96 overflow-y-auto p-6 bg-slate-50 rounded-[2.5rem] border-2 border-slate-100 custom-scroll shadow-inner">
                                <div 
                                    v-for="s in ods" 
                                    :key="s.id"
                                    @click="toggleOds(s.id)"
                                    class="group relative flex items-start gap-4 p-5 rounded-[1.8rem] border-2 transition-all cursor-pointer select-none"
                                    :class="form.ods_ids.includes(s.id) 
                                        ? 'bg-white border-[#4361ee] shadow-xl shadow-blue-100/50 scale-[1.02]' 
                                        : 'bg-white border-transparent hover:border-slate-200'"
                                >
                                    <div class="mt-1 flex-shrink-0">
                                        <div 
                                            class="w-6 h-6 rounded-xl border-2 flex items-center justify-center transition-all"
                                            :class="form.ods_ids.includes(s.id) ? 'bg-[#4361ee] border-[#4361ee] rotate-12' : 'border-slate-200'"
                                        >
                                            <CheckCircle2 v-if="form.ods_ids.includes(s.id)" class="w-4 h-4 text-white" />
                                        </div>
                                    </div>

                                    <div class="flex-1">
                                        <p class="text-[11px] font-black uppercase tracking-tight" :class="form.ods_ids.includes(s.id) ? 'text-[#4361ee]' : 'text-slate-700'">
                                            {{ s.name }}
                                        </p>
                                        <p class="text-[10px] font-bold text-slate-400 leading-snug mt-1 italic">
                                            {{ s.description }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-6 flex flex-col sm:flex-row justify-between items-center gap-4 px-4">
                                <p class="text-[9px] font-black text-slate-300 uppercase tracking-widest italic">* Selección múltiple activa</p>
                                <span class="bg-blue-600 text-white px-5 py-1.5 rounded-full text-[10px] font-black uppercase tracking-[0.2em] shadow-lg shadow-blue-200">
                                    {{ form.ods_ids.length }} Marcados
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-12 sm:mt-16 flex flex-col sm:flex-row justify-end gap-6 pt-10 border-t border-slate-50">
                        <button type="button" @click="closeModal" class="px-10 py-4 font-black text-slate-400 uppercase text-[10px] tracking-widest hover:text-slate-600 transition-colors order-2 sm:order-1">Cancelar</button>
                        <button type="submit" :disabled="form.processing" class="bg-blue-600 text-white px-16 py-5 rounded-[2rem] font-black uppercase text-[10px] tracking-[0.3em] shadow-2xl shadow-blue-200 hover:bg-blue-700 transition-all active:scale-95 disabled:opacity-50 order-1 sm:order-2">
                            {{ form.processing ? 'Procesando...' : 'Finalizar Registro' }}
                        </button>
                    </div>
                </form>

                
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
.label-form { 
    display: block; 
    font-size: 0.75rem; 
    font-weight: 900; 
    color: #64748b; 
    text-transform: uppercase; 
    margin-bottom: 12px; 
    letter-spacing: 0.1em; 
}
.input-form { 
    width: 100%; 
    background-color: #f1f5f9; 
    border: 2px solid transparent; 
    border-radius: 1.5rem; 
    padding: 16px 20px; 
    font-size: 0.85rem; 
    font-weight: 700; 
    transition: 0.4s cubic-bezier(0.16, 1, 0.3, 1); 
}
.input-form:focus { 
    outline: none; 
    border-color: #4361ee; 
    background-color: white; 
    box-shadow: 0 20px 40px -10px rgba(67, 97, 238, 0.15); 
    transform: translateY(-2px); 
}
.custom-scroll::-webkit-scrollbar { width: 5px; }
.custom-scroll::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
.custom-scroll::-webkit-scrollbar-thumb:hover { background: #cbd5e1; }

/* Mejoras responsive menores sin cambiar diseño */
@media (max-width: 640px) {
    .grid-cols-3 { grid-template-columns: 1fr; }
    .grid-cols-2 { grid-template-columns: 1fr; }
}
</style>