<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { Home, Folder, FileText, BarChart2, LogOut, Menu, X } from 'lucide-vue-next';

const page = usePage();

// Estado solo para móviles
const isMobileSidebarOpen = ref(false);
const isDesktop = ref(true); // true si ≥1024px

const user = computed(() => {
    const authUser = page.props.auth?.user || page.props.user;
    return {
        name: authUser?.name || 'Usuario',
        initial: (authUser?.name || 'U').charAt(0).toUpperCase()
    };
});

const toggleMobileSidebar = () => {
    isMobileSidebarOpen.value = !isMobileSidebarOpen.value;
};

const closeMobileSidebar = () => {
    isMobileSidebarOpen.value = false;
};

// Detectar si es desktop o móvil
const checkScreenSize = () => {
    isDesktop.value = window.innerWidth >= 1024;
};

onMounted(() => {
    checkScreenSize();
    window.addEventListener('resize', checkScreenSize);
});

onUnmounted(() => {
    window.removeEventListener('resize', checkScreenSize);
});
</script>

<template>
    <div class="flex min-h-screen bg-white">
        <!-- Sidebar -->
        <aside 
            class="fixed inset-y-0 left-0 z-50 bg-[#1e293b] text-white flex flex-col shadow-2xl h-full transition-transform duration-300 ease-in-out"
            :class="{
                // Desktop: siempre visible
                'w-64 translate-x-0': isDesktop,
                // Móvil: drawer que se abre/cierra
                'w-64 translate-x-0': !isDesktop && isMobileSidebarOpen,
                'w-64 -translate-x-full': !isDesktop && !isMobileSidebarOpen
            }"
        >
            <div class="p-6 flex items-center justify-between gap-3 border-b border-slate-700/50">
                <div class="flex items-center gap-3">
                    <div class="bg-blue-500 p-2 rounded-xl shadow-lg shadow-blue-500/20">
                        <img src="../img/icon.png" alt="Logo" class="w-6 h-6" />
                    </div>
                    <span class="text-xl font-black tracking-tighter uppercase">Protocolos</span>
                </div>
                <!-- Botón cerrar solo en móvil -->
                <button 
                    v-if="!isDesktop"
                    @click="toggleMobileSidebar"
                    class="p-1 rounded-lg hover:bg-white/10 transition-colors"
                >
                    <X class="w-5 h-5" />
                </button>
            </div>

            <nav class="flex-1 px-4 py-8 space-y-2 overflow-y-auto">
                <Link 
                    :href="route('dashboard')" 
                    class="nav-link" 
                    :class="{ 'active': $page.component === 'Dashboard' }"
                    @click="closeMobileSidebar"
                >
                    <Home class="w-5 h-5" /> <span>Inicio</span>
                </Link>
                
                <Link 
                    :href="route('programs.index')" 
                    class="nav-link" 
                    :class="{ 'active': $page.component === 'Programs' }"
                    @click="closeMobileSidebar"
                >
                    <Folder class="w-5 h-5" /> <span>Proyectos</span>
                </Link>
                
                <Link 
                    :href="route('protocolos.index')" 
                    class="nav-link" 
                    :class="{ 'active': $page.component === 'Protocolos' || $page.component === 'NuevoProtocolo' }"
                    @click="closeMobileSidebar"
                >
                    <FileText class="w-5 h-5" /> 
                    <span>Evaluaciones</span>
                </Link>
                
                <Link 
                    :href="route('interpretacion.index')" 
                    class="nav-link" 
                    :class="{ 'active': $page.component === 'Interpretacion' }"
                    @click="closeMobileSidebar"
                >
                    <BarChart2 class="w-5 h-5" /> 
                    <span>Interpretación</span>
                </Link>
            </nav>

            <div class="p-4 border-t border-slate-700/50 bg-[#1e293b]">
                <div class="bg-white rounded-[1.5rem] p-4 text-slate-900 shadow-xl border border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-gradient-to-br from-[#4361ee] to-[#7209b7] rounded-xl flex items-center justify-center text-white font-black shadow-lg">
                            {{ user.initial }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-black text-xs leading-tight text-slate-800 uppercase truncate">
                                {{ user.name }}
                            </p>
                            
                            <Link 
                                :href="route('logout')" 
                                method="post" 
                                as="button" 
                                class="flex items-center gap-1 text-red-500 text-[10px] font-bold hover:text-red-700 transition-colors mt-2 uppercase tracking-tighter"
                                @click="closeMobileSidebar"
                            >
                                <LogOut class="w-3 h-3" /> Cerrar sesión
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Overlay solo en móvil cuando el menú está abierto -->
        <div 
            v-if="!isDesktop && isMobileSidebarOpen"
            class="fixed inset-0 bg-black/50 z-40 transition-opacity duration-300"
            @click="closeMobileSidebar"
        ></div>

        <!-- Main content -->
        <main 
            class="flex-1 bg-slate-50/50 min-h-screen transition-all duration-300"
            :class="{
                'ml-64': isDesktop || isMobileSidebarOpen,
                'ml-0': !isDesktop && !isMobileSidebarOpen
            }"
        >
            <!-- Botón hamburguesa solo en móvil -->
            <div v-if="!isDesktop" class="bg-white/80 backdrop-blur-md border-b border-slate-200 p-4 sticky top-0 z-30">
                <button 
                    @click="toggleMobileSidebar"
                    class="flex items-center gap-2 p-3 rounded-2xl bg-slate-100 hover:bg-slate-200 transition-all"
                >
                    <Menu class="w-5 h-5" />
                    <span class="font-bold uppercase tracking-wider text-sm">Menú</span>
                </button>
            </div>

            <div class="p-10">
                <slot />
            </div>
        </main>
    </div>
</template>

<style scoped>
.nav-link {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 16px;
    border-radius: 12px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    color: #94a3b8;
    font-size: 0.8rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.nav-link:hover {
    background: rgba(255, 255, 255, 0.05);
    color: white;
    padding-left: 20px;
}

.nav-link.active {
    background: #4361ee;
    color: white;
    box-shadow: 0 10px 15px -3px rgba(67, 97, 238, 0.3);
}

.nav-link svg {
    transition: transform 0.3s;
    flex-shrink: 0;
}

.nav-link:hover svg {
    transform: scale(1.1);
}
</style>