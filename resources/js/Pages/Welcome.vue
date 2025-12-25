<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
});
</script>

<template>
    <Head title="Protocolos - Inicio" />

    <div class="landing-page">
        <nav class="custom-navbar">
            <div class="nav-container">
                <div class="logo-section">
                    <img src="../img/icon.png" alt="Logo" class="main-logo" />
                    <span class="brand-name">Protocolos</span>
                </div>
                <div class="nav-actions">
                    <Link :href="route('login')" class="btn-login">Iniciar sesión</Link>
                    <Link :href="route('register')" class="btn-register">Registrarse</Link>
                </div>
            </div>
        </nav>

        <main class="hero-section">
            <div class="hero-container">
                <div class="hero-content">
                    <h1 class="hero-title typewriter">
                        Protocolo de Difusión para <br />
                        <span class="highlight">Proyectos de Investigación</span>
                    </h1>
                    <p class="hero-description">
                        Este protocolo evalúa proyectos en seis dimensiones principales, 
                        analizando su nivel de innovación, viabilidad técnica y sostenibilidad. 
                        Además, permite identificar fortalezas y áreas de mejora, brindando 
                        una visión clara para la toma de decisiones.
                    </p>
                </div>
                <div class="hero-image-wrapper">
                    <div class="avatar-circle">
                        <img src="../img/path-to-avatar.png" alt="Investigador" class="avatar-img floating-avatar" />
                    </div>
                </div>
            </div>
        </main>
    </div>
</template>

<style scoped>
.landing-page {
    background-color: #ffffff;
    min-height: 100vh;
    font-family: 'Inter', sans-serif;
}

.custom-navbar {
    padding: 1rem 5%;
    border-bottom: 1px solid #f0f0f0;
}

.nav-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    max-width: 1400px;
    margin: 0 auto;
}

.logo-section {
    display: flex;
    align-items: center;
    gap: 12px;
}

.main-logo {
    width: 40px;
    height: 40px;
    object-fit: contain;
}

.brand-name {
    font-weight: 700;
    font-size: 1.25rem;
    color: #1a1c2d;
}

.nav-actions {
    display: flex;
    gap: 15px;
}

.btn-login {
    background-color: #4361ee;
    color: white;
    padding: 0.6rem 1.5rem;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    transition: 0.3s;
}

.btn-login:hover {
    opacity: 0.9;
}

.btn-register {
    background-color: #52b788;
    color: white;
    padding: 0.6rem 1.5rem;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    transition: 0.3s;
}

.btn-register:hover {
    opacity: 0.9;
}

/* Hero Section */
.hero-section {
    padding: 5rem 5%;
    min-height: calc(100vh - 80px); /* Ajuste para que ocupe bien la pantalla */
}

.hero-container {
    max-width: 1400px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 4rem;
    align-items: center;
}

.hero-content {
    max-width: 100%;
}

.hero-title {
    font-size: 3rem;
    font-weight: 800;
    color: #f6c23e;
    line-height: 1.2;
    margin-bottom: 1.5rem;
    overflow: hidden;
    white-space: nowrap;
    border-right: 4px solid #4361ee;
    width: 0;
}

.typewriter {
    animation: typing 3.5s steps(40, end) forwards, blink-caret .75s step-end infinite;
}

@keyframes typing {
    from { width: 0 }
    to { width: 100% }
}

@keyframes blink-caret {
    from, to { border-color: transparent }
    50% { border-color: #4361ee; }
}

.highlight {
    color: #f6c23e;
}

.hero-description {
    font-size: 1.15rem;
    color: #666;
    line-height: 1.6;
    max-width: 90%;
}

.hero-image-wrapper {
    display: flex;
    justify-content: center;
}

.avatar-circle {
    width: 450px;
    height: 450px;
    background-color: #e9f2ff;
    border-radius: 50%;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
}

.avatar-img {
    width: 90%;
    height: auto;
    object-fit: contain;
}

.floating-avatar {
    animation: float 3s ease-in-out infinite;
}

@keyframes float {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-20px); }
    100% { transform: translateY(0px); }
}

/* ================== RESPONSIVE ================== */

/* Tablets grandes y laptops pequeñas (≤1024px) */
@media (max-width: 1024px) {
    .hero-title {
        font-size: 2.6rem;
    }

    .hero-container {
        gap: 3rem;
    }

    .avatar-circle {
        width: 380px;
        height: 380px;
    }
}

/* Tablets (≤992px) */
@media (max-width: 992px) {
    .hero-container {
        grid-template-columns: 1fr;
        text-align: center;
        gap: 4rem;
    }

    .hero-content {
        order: 2;
    }

    .hero-image-wrapper {
        order: 1;
    }

    .hero-description {
        max-width: 100%;
        margin: 0 auto;
    }

    .hero-title {
        white-space: normal; /* Permite saltos de línea naturales en móvil */
        border-right: none; /* El cursor puede verse raro en móvil, opcional quitarlo */
        animation: typing-mobile 4s steps(50, end) forwards;
    }

    @keyframes typing-mobile {
        from { width: 0 }
        to { width: 100% }
    }
}

/* Móviles grandes (≤768px) */
@media (max-width: 768px) {
    .hero-section {
        padding: 4rem 5%;
    }

    .hero-title {
        font-size: 2.3rem;
    }

    .hero-description {
        font-size: 1.05rem;
    }

    .avatar-circle {
        width: 320px;
        height: 320px;
    }

    .nav-actions {
        gap: 10px;
    }

    .btn-login,
    .btn-register {
        padding: 0.6rem 1.2rem;
        font-size: 0.95rem;
    }
}

/* Móviles pequeños (≤480px) */
@media (max-width: 480px) {
    .custom-navbar {
        padding: 1rem 5%;
    }

    .nav-container {
        flex-direction: column;
        gap: 1rem;
    }

    .nav-actions {
        width: 100%;
        justify-content: center;
    }

    .btn-login,
    .btn-register {
        flex: 1;
        text-align: center;
        padding: 0.7rem 1rem;
        font-size: 1rem;
    }

    .hero-section {
        padding: 3rem 5%;
    }

    .hero-title {
        font-size: 2rem;
    }

    .hero-description {
        font-size: 1rem;
    }

    .avatar-circle {
        width: 280px;
        height: 280px;
    }
}

/* Móviles muy pequeños (≤360px) */
@media (max-width: 360px) {
    .hero-title {
        font-size: 1.8rem;
    }

    .avatar-circle {
        width: 250px;
        height: 250px;
    }
}
</style>