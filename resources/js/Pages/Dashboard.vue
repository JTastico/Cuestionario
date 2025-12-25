<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <div class="dashboard-hero">
            <div class="hero-text">
                <h1 class="typewriter">
                    Protocolo de Difusión para <br />
                    <span class="highlight">Proyectos de Investigación</span>
                </h1>
                <p class="description">
                    Este protocolo evalúa proyectos en seis dimensiones principales, 
                    analizando su nivel de innovación, viabilidad técnica y sostenibilidad. 
                    Además, permite identificar fortalezas y áreas de mejora.
                </p>
            </div>

            <div class="hero-visual">
                <div class="avatar-circle">
                    <img src="../img/path-to-avatar.png" alt="Avatar" class="floating-avatar" />
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
.dashboard-hero {
    display: grid;
    grid-template-columns: 1.2fr 0.8fr;
    align-items: center;
    gap: 40px;
    min-height: calc(100vh - 80px);
    padding: 2rem 0;
}

/* EFECTO TYPEWRITER */
.typewriter {
    font-size: 3rem;
    font-weight: 800;
    line-height: 1.2;
    color: #f6c23e;
    overflow: hidden;
    white-space: nowrap;
    border-right: 4px solid #4361ee;
    width: 0;
    animation: typing 3.5s steps(40, end) forwards, blink 0.8s infinite;
    margin-bottom: 20px;
}

.highlight { color: #f6c23e; }
.description { 
    font-size: 1.1rem; 
    color: #64748b; 
    line-height: 1.6; 
    max-width: 500px; 
}

/* AVATAR FLOTANTE */
.avatar-circle {
    width: 400px;
    height: 400px;
    background: #eef2ff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
}

.floating-avatar {
    width: 85%;
    animation: float 4s ease-in-out infinite;
}

/* ANIMACIONES */
@keyframes typing { from { width: 0 } to { width: 100% } }
@keyframes blink { 50% { border-color: transparent } }
@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-25px); }
}

/* ================= RESPONSIVE ================= */
@media (max-width: 1024px) {
    .dashboard-hero { 
        grid-template-columns: 1fr; 
        text-align: center; 
        gap: 3rem;
        padding: 1.5rem 1rem;
    }
    
    .typewriter { 
        margin: 0 auto 1.5rem; 
        font-size: 2.5rem;
        white-space: normal;
        border-right: none;
        animation: typing 3.5s steps(40, end) forwards;
    }
    
    .description { 
        margin: 0 auto; 
        max-width: 100%;
        padding: 0 1rem;
    }
    
    .avatar-circle {
        width: 320px;
        height: 320px;
    }
}

@media (max-width: 768px) {
    .typewriter { 
        font-size: 2rem; 
    }
    
    .description { 
        font-size: 1rem; 
    }
    
    .avatar-circle {
        width: 280px;
        height: 280px;
    }
}

@media (max-width: 480px) {
    .dashboard-hero { 
        padding: 1rem 0.5rem;
        gap: 2rem;
    }
    
    .typewriter { 
        font-size: 1.8rem; 
    }
    
    .avatar-circle {
        width: 240px;
        height: 240px;
    }
}
</style>