<script setup>
import { ref, computed, watch } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import { 
    ClipboardCheck, ChevronRight, ChevronLeft, 
    Save, AlertCircle, ArrowLeft, Info, CheckCircle2,
    Sparkles, Target, Eye, Lightbulb
} from 'lucide-vue-next';

const props = defineProps({
    programs: Array,
    questions: Array,
    sections: Array
});

const selectedProgramId = ref('');
const currentSectionIndex = ref(0);
const showErrorList = ref(false);
const hoveredScore = ref(null);
const showSectionTransition = ref(false);
const sectionCompleted = ref(false);
const celebrateAnswer = ref(null);

const form = useForm({
    program_id: '',
    answers: {}, 
});

// Iconos para cada sección (personaliza según tus secciones)
const sectionIcons = {
    0: Target,
    1: Eye,
    2: Lightbulb,
    3: ClipboardCheck,
    4: Sparkles,
    5: CheckCircle2
};

const missingQuestions = computed(() => {
    return props.questions
        .filter(q => form.answers[q.id] === undefined)
        .map(q => q.id);
});

const filteredQuestions = computed(() => {
    if (!props.sections.length || !props.sections[currentSectionIndex.value]) return [];
    const sectionId = props.sections[currentSectionIndex.value].id;
    return props.questions.filter(q => q.section_id === sectionId);
});

const progressWidth = computed(() => {
    return ((currentSectionIndex.value + 1) / props.sections.length) * 100;
});

const isSectionComplete = computed(() => {
    return filteredQuestions.value.every(q => form.answers[q.id] !== undefined);
});

const totalAnswered = computed(() => {
    return Object.keys(form.answers).length;
});

const totalQuestions = computed(() => {
    return props.questions.length;
});

const overallProgress = computed(() => {
    return (totalAnswered.value / totalQuestions.value) * 100;
});

// Watch para detectar cuando se completa una sección
watch(isSectionComplete, (newVal) => {
    if (newVal && !sectionCompleted.value) {
        sectionCompleted.value = true;
        setTimeout(() => {
            sectionCompleted.value = false;
        }, 3000);
    }
});

// Animación al responder
watch(() => form.answers, (newAnswers, oldAnswers) => {
    const newKeys = Object.keys(newAnswers);
    const oldKeys = Object.keys(oldAnswers || {});
    
    if (newKeys.length > oldKeys.length) {
        const answeredId = newKeys.find(k => !oldKeys.includes(k));
        if (answeredId) {
            celebrateAnswer.value = answeredId;
            setTimeout(() => {
                celebrateAnswer.value = null;
            }, 600);
        }
    }
}, { deep: true });

const nextSection = () => {
    if (currentSectionIndex.value < props.sections.length - 1) {
        showSectionTransition.value = true;
        setTimeout(() => {
            currentSectionIndex.value++;
            window.scrollTo({ top: 0, behavior: 'smooth' });
            showSectionTransition.value = false;
        }, 500);
    }
};

const prevSection = () => {
    if (currentSectionIndex.value > 0) {
        showSectionTransition.value = true;
        setTimeout(() => {
            currentSectionIndex.value--;
            window.scrollTo({ top: 0, behavior: 'smooth' });
            showSectionTransition.value = false;
        }, 500);
    }
};

const submitEvaluation = () => {
    if (missingQuestions.value.length > 0) {
        showErrorList.value = true;
        window.scrollTo({ top: document.body.scrollHeight, behavior: 'smooth' });
        return;
    }

    form.program_id = selectedProgramId.value;
    form.post(route('evaluations.store'), {
        onError: () => { showErrorList.value = true; }
    });
};

const getScoreLabel = (score) => {
    const labels = {
        1: 'Muy bajo',
        2: 'Bajo',
        3: 'Medio-bajo',
        4: 'Neutral',
        5: 'Medio-alto',
        6: 'Alto',
        7: 'Muy alto'
    };
    return labels[score] || '';
};

const getQuestionProgress = (questionId) => {
    return form.answers[questionId] !== undefined;
};
</script>

<template>
    <Head title="Nuevo Protocolo" />

    <AuthenticatedLayout>
        <!-- Header fijo con progreso -->
        <div class="fixed top-0 left-0 right-0 bg-white/90 backdrop-blur-xl z-50 border-b border-slate-200 shadow-lg">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 py-4">
                <div class="flex items-center justify-between">
                    <Link :href="route('protocolos.index')" class="flex items-center gap-2 text-slate-500 hover:text-[#4361ee] font-bold text-xs uppercase tracking-widest transition-all hover:gap-3">
                        <ArrowLeft class="w-4 h-4" /> Volver
                    </Link>
                    
                    <div class="flex items-center gap-4">
                        <div class="text-right">
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block">Progreso Total</span>
                            <div class="flex items-center gap-3 mt-1">
                                <div class="w-28 sm:w-32 h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-gradient-to-r from-[#4361ee] to-[#7209b7] transition-all duration-700" :style="{ width: overallProgress + '%' }"></div>
                                </div>
                                <span class="text-xs font-black text-slate-600">{{ totalAnswered }}/{{ totalQuestions }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-5xl mx-auto px-4 sm:px-6 pb-24 pt-24 min-h-screen">
            <!-- Hero Section -->
            <div class="mb-12 sm:mb-16 text-center">
                <div class="inline-block mb-4">
                    <div class="bg-gradient-to-r from-[#4361ee] to-[#7209b7] text-white px-6 py-2 rounded-full text-xs font-black uppercase tracking-widest shadow-lg">
                        Evaluación de Impacto Social
                    </div>
                </div>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-slate-800 tracking-tighter uppercase mb-3">
                    Protocolo de Evaluación
                </h1>
                <p class="text-slate-500 font-semibold text-base sm:text-lg">Responde todas las preguntas usando la escala del 1 al 7</p>
            </div>

            <!-- Selector de Proyecto -->
            <div class="mb-12 sm:mb-16 relative group" :class="{'opacity-40 pointer-events-none': currentSectionIndex > 0}">
                <div class="relative bg-white p-8 sm:p-12 rounded-[2.5rem] sm:rounded-[3rem] shadow-xl border-2 border-slate-100 transition-all duration-500">
                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6">
                        <div class="bg-gradient-to-br from-[#4361ee] to-[#7209b7] p-4 sm:p-5 rounded-3xl text-white shadow-lg flex-shrink-0">
                            <ClipboardCheck class="w-7 h-7 sm:w-8 sm:h-8" />
                        </div>
                        <div class="flex-1 w-full">
                            <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-3 sm:mb-4">Selecciona tu proyecto</label>
                            <select v-model="selectedProgramId" class="w-full bg-gradient-to-br from-slate-50 to-slate-100 border-2 border-slate-200 focus:border-[#4361ee] focus:bg-white rounded-2xl px-5 sm:px-6 py-3.5 sm:py-4 font-bold text-slate-700 transition-all outline-none shadow-sm text-base sm:text-lg">
                                <option value="" disabled>🎯 Seleccione el proyecto que desea evaluar...</option>
                                <option v-for="p in programs" :key="p.id" :value="p.id">{{ p.name }}</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div v-if="selectedProgramId" class="space-y-8 sm:space-y-12">
                <!-- Indicador de Sección -->
                <div class="relative">
                    <div class="bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 text-white p-8 sm:p-12 rounded-[2.5rem] sm:rounded-[3rem] shadow-2xl overflow-hidden">
                        <div class="absolute inset-0 opacity-5">
                            <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxwYXRoIGQ9Ik0zNiAxOGMzLjMxNCAwIDYgMi42ODYgNiA2cy0yLjY4NiA2LTYgNi02LTIuNjg2LTYtNiAyLjY4Ni02IDYtNnoiIHN0cm9rZT0iI2ZmZiIgc3Ryb2tlLXdpZHRoPSIyIi8+PC9nPjwvc3ZnPg==')] animate-[scroll_20s_linear_infinite]"></div>
                        </div>
                        
                        <div class="relative flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
                            <div class="flex items-center gap-5 sm:gap-6">
                                <component :is="sectionIcons[currentSectionIndex] || ClipboardCheck" class="w-12 h-12 sm:w-16 sm:h-16 text-white/80 animate-pulse flex-shrink-0" />
                                <div class="text-left">
                                    <span class="text-xs font-black text-white/50 uppercase tracking-[0.2em] block mb-2">Dimensión {{ currentSectionIndex + 1 }} de {{ sections.length }}</span>
                                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black uppercase tracking-tight">{{ sections[currentSectionIndex]?.name }}</h2>
                                </div>
                            </div>
                            
                            <div class="text-left sm:text-right w-full sm:w-auto">
                                <div class="text-xs font-black text-white/50 uppercase tracking-widest mb-2">Avance</div>
                                <div class="flex items-center gap-3 justify-start sm:justify-end">
                                    <div class="w-20 sm:w-24 h-2 bg-white/10 rounded-full overflow-hidden">
                                        <div class="h-full bg-gradient-to-r from-[#52b788] to-[#2d6a4f] transition-all duration-700" :style="{ width: progressWidth + '%' }"></div>
                                    </div>
                                    <span class="text-xl sm:text-2xl font-black text-white">{{ Math.round(progressWidth) }}%</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Celebración -->
                    <Transition enter-active-class="transition-all duration-500" enter-from-class="opacity-0 scale-90" enter-to-class="opacity-100 scale-100">
                        <div v-if="sectionCompleted" class="absolute -top-4 left-1/2 -translate-x-1/2 bg-gradient-to-r from-[#52b788] to-[#2d6a4f] text-white px-6 sm:px-8 py-3 sm:py-4 rounded-full shadow-2xl flex items-center gap-3 z-10 text-sm">
                            <CheckCircle2 class="w-5 h-5 sm:w-6 sm:h-6 animate-bounce" />
                            <span class="font-black uppercase tracking-wide">¡Dimensión Completada!</span>
                            <Sparkles class="w-5 h-5 sm:w-6 sm:h-6 animate-spin" />
                        </div>
                    </Transition>
                </div>

                <!-- Preguntas -->
                <TransitionGroup name="question" tag="div" class="space-y-6 sm:space-y-8">
                    <div v-for="(q, index) in filteredQuestions" :key="`${currentSectionIndex}-${q.id}`" 
                        class="question-item bg-white rounded-[2.5rem] sm:rounded-[3rem] border-2 shadow-lg hover:shadow-2xl overflow-hidden"
                        :class="{ 
                            'border-slate-200': !form.answers[q.id],
                            'border-[#52b788] bg-gradient-to-br from-green-50/50 to-white': form.answers[q.id],
                            'scale-105 shadow-2xl': celebrateAnswer === q.id
                        }">
                        <div class="p-6 sm:p-10 relative">
                            <Transition enter-active-class="transition-all duration-500" enter-from-class="opacity-0 scale-0">
                                <div v-if="form.answers[q.id]" class="absolute top-4 right-4 sm:top-6 sm:right-6 bg-gradient-to-br from-[#52b788] to-[#2d6a4f] text-white p-2.5 sm:p-3 rounded-2xl shadow-lg">
                                    <CheckCircle2 class="w-5 h-5 sm:w-6 sm:h-6" />
                                </div>
                            </Transition>

                            <div class="flex flex-col sm:flex-row gap-6 sm:gap-8">
                                <div class="flex-shrink-0 self-start sm:self-center">
                                    <div class="relative">
                                        <div class="absolute inset-0 bg-gradient-to-br from-[#4361ee] to-[#7209b7] rounded-3xl opacity-10 blur-xl"></div>
                                        <div class="relative bg-gradient-to-br from-slate-100 to-slate-200 w-16 h-16 sm:w-20 sm:h-20 rounded-3xl flex items-center justify-center shadow-inner border-2 border-white">
                                            <span class="text-3xl sm:text-4xl font-black bg-gradient-to-br from-slate-700 to-slate-900 bg-clip-text text-transparent">{{ q.id }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex-1">
                                    <p class="text-lg sm:text-xl font-bold text-slate-800 leading-relaxed mb-6 sm:mb-8">
                                        {{ q.ask }}
                                    </p>

                                    <div class="bg-gradient-to-br from-slate-50 to-slate-100 p-6 sm:p-8 rounded-[2rem] border-2 border-slate-200 shadow-inner">
                                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
                                            <span class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] flex items-center gap-2">
                                                <span class="w-2 h-2 bg-red-400 rounded-full"></span>
                                                Nada
                                            </span>
                                            <span class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] flex items-center gap-2">
                                                Totalmente
                                                <span class="w-2 h-2 bg-green-400 rounded-full"></span>
                                            </span>
                                        </div>

                                        <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-3 sm:gap-4">
                                            <label v-for="score in 7" :key="score" class="relative cursor-pointer">
                                                <input type="radio" :name="'q'+q.id" :value="score" v-model="form.answers[q.id]" class="hidden peer" />
                                                
                                                <div class="relative h-14 sm:h-16 flex flex-col items-center justify-center rounded-2xl border-2 transition-all duration-300 shadow-sm peer-checked:scale-110"
                                                    :class="{
                                                        'border-white bg-white text-slate-400 hover:bg-slate-50': form.answers[q.id] != score,
                                                        'border-[#4361ee] bg-gradient-to-br from-[#4361ee] to-[#7209b7] text-white shadow-xl': form.answers[q.id] == score
                                                    }">
                                                    <span class="text-xl sm:text-2xl font-black">{{ score }}</span>
                                                    <span class="text-[8px] font-bold uppercase tracking-wider opacity-70 mt-1">{{ getScoreLabel(score).split('-')[0] }}</span>
                                                </div>
                                            </label>
                                        </div>

                                        <Transition enter-active-class="transition-all duration-500" enter-from-class="opacity-0">
                                            <div v-if="form.answers[q.id]" class="mt-6 text-center">
                                                <span class="inline-block bg-white px-4 py-2 rounded-full text-xs font-black text-[#4361ee] shadow-sm">
                                                    ✓ {{ getScoreLabel(form.answers[q.id]) }}
                                                </span>
                                            </div>
                                        </Transition>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </TransitionGroup>

                <!-- Panel de Errores -->
                <Transition enter-active-class="transition-all duration-500" enter-from-class="opacity-0 scale-95" enter-to-class="opacity-100 scale-100">
                    <div v-if="showErrorList && missingQuestions.length > 0" class="mt-12 p-6 sm:p-12 bg-white rounded-[2.5rem] sm:rounded-[3rem] border-2 border-red-200 shadow-2xl">
                        <div class="flex flex-col sm:flex-row items-start gap-6">
                            <div class="flex-shrink-0 bg-gradient-to-br from-red-500 to-orange-500 p-4 sm:p-5 rounded-3xl text-white shadow-xl animate-pulse">
                                <AlertCircle class="w-8 h-8 sm:w-10 sm:h-10" />
                            </div>
                            <div class="flex-1">
                                <h3 class="text-xl sm:text-2xl font-black text-red-800 uppercase tracking-tight mb-2">¡Atención Requerida!</h3>
                                <p class="text-red-600 font-semibold text-base sm:text-lg mb-6">
                                    Faltan <span class="font-black text-xl sm:text-2xl">{{ missingQuestions.length }}</span> preguntas por responder.
                                </p>
                                
                                <div class="bg-red-50 p-4 sm:p-6 rounded-2xl">
                                    <p class="text-xs font-black text-red-700 uppercase tracking-wide mb-3">Preguntas pendientes:</p>
                                    <div class="flex flex-wrap gap-2">
                                        <span v-for="id in missingQuestions" :key="id" class="bg-white border-2 border-red-300 text-red-700 px-3 sm:px-4 py-2 rounded-xl text-sm font-black shadow-sm">
                                            #{{ id }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </Transition>

                <!-- Navegación -->
                <div class="mt-12 sm:mt-16 flex flex-col sm:flex-row justify-between items-center gap-6 px-4">
                    <button @click="prevSection" 
                        :disabled="currentSectionIndex === 0" 
                        class="w-full sm:w-auto order-2 sm:order-1 group flex items-center justify-center gap-3 font-black uppercase text-xs tracking-wider px-8 py-4 rounded-2xl transition-all"
                        :class="currentSectionIndex === 0 ? 'invisible' : 'text-slate-500 hover:text-white hover:bg-slate-800 hover:shadow-xl'">
                        <ChevronLeft class="w-5 h-5" /> 
                        Dimensión Anterior
                    </button>

                    <div class="flex flex-col sm:flex-row gap-4 w-full sm:w-auto order-1 sm:order-2">
                        <button v-if="currentSectionIndex < sections.length - 1" 
                            @click="nextSection" 
                            :disabled="!isSectionComplete" 
                            class="w-full sm:w-auto px-10 sm:px-12 py-4 sm:py-5 rounded-2xl font-black uppercase text-xs tracking-wider transition-all"
                            :class="isSectionComplete ? 'bg-gradient-to-r from-[#4361ee] to-[#7209b7] text-white shadow-2xl hover:scale-105' : 'bg-slate-200 text-slate-400 cursor-not-allowed'">
                            Siguiente Dimensión
                            <ChevronRight class="inline w-5 h-5 ml-2" />
                        </button>

                        <button v-else 
                            @click="submitEvaluation" 
                            :disabled="form.processing || missingQuestions.length > 0" 
                            class="w-full px-12 sm:px-16 py-5 sm:py-6 rounded-2xl font-black uppercase text-xs tracking-wider transition-all"
                            :class="form.processing || missingQuestions.length > 0 ? 'bg-slate-300 text-slate-500' : 'bg-gradient-to-r from-[#52b788] to-[#2d6a4f] text-white shadow-2xl hover:scale-105'">
                            <Sparkles class="w-5 h-5 sm:w-6 sm:h-6 animate-pulse inline" />
                            Finalizar Evaluación
                            <Save class="w-5 h-5 sm:w-6 sm:h-6 inline ml-2" />
                        </button>
                    </div>
                </div>
            </div>

            <!-- Estado vacío -->
            <div v-else class="py-20 sm:py-32 text-center">
                <div class="inline-block p-8 sm:p-12 bg-gradient-to-br from-slate-100 to-slate-200 rounded-full mb-8">
                    <ClipboardCheck class="w-16 h-16 sm:w-20 sm:h-20 text-slate-400" />
                </div>
                <p class="text-slate-400 font-black uppercase tracking-[0.3em] text-base mb-2">Comienza tu evaluación</p>
                <p class="text-slate-500 font-medium text-sm sm:text-base">Selecciona un proyecto arriba para cargar el protocolo</p>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
/* Animaciones personalizadas */
@keyframes scroll {
    0% { transform: translateY(0); }
    100% { transform: translateY(60px); }
}

.question-item {
    animation: slideIn 0.5s ease-out;
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Transiciones para TransitionGroup */
.question-enter-active {
    transition: all 0.5s ease-out;
}

.question-leave-active {
    transition: all 0.3s ease-in;
    position: absolute;
}

.question-enter-from {
    opacity: 0;
    transform: translateX(-30px);
}

.question-leave-to {
    opacity: 0;
    transform: translateX(30px);
}

.question-move {
    transition: transform 0.5s ease;
}
</style>