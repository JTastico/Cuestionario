<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { User, Mail, Lock, UserPlus } from 'lucide-vue-next';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <Head title="Registro de Usuario" />

    <div class="register-wrapper">
        <div class="register-container">
            <div class="register-visual">
                <div class="avatar-circle">
                    <img src="../../img/path-to-avatar.png" alt="Investigador" class="floating-avatar" />
                </div>
            </div>

            <div class="register-form-section">
                <div class="form-header">
                    <h2 class="form-title">Crear Cuenta</h2>
                    <p class="form-subtitle">Únete al protocolo de investigación</p>
                </div>

                <form @submit.prevent="submit" class="auth-form">
                    <div class="input-group">
                        <label for="name">Nombre Completo</label>
                        <div class="input-icon-wrapper">
                            <User class="input-icon" />
                            <input 
                                id="name" 
                                type="text" 
                                v-model="form.name" 
                                placeholder="Ingresa tu nombre" 
                                required 
                                autocomplete="name"
                            />
                        </div>
                        <span v-if="form.errors.name" class="error-msg">{{ form.errors.name }}</span>
                    </div>

                    <div class="input-group">
                        <label for="email">Correo Electrónico</label>
                        <div class="input-icon-wrapper">
                            <Mail class="input-icon" />
                            <input 
                                id="email" 
                                type="email" 
                                v-model="form.email" 
                                placeholder="ejemplo@correo.com" 
                                required 
                                autocomplete="username"
                            />
                        </div>
                        <span v-if="form.errors.email" class="error-msg">{{ form.errors.email }}</span>
                    </div>

                    <div class="input-group">
                        <label for="password">Contraseña</label>
                        <div class="input-icon-wrapper">
                            <Lock class="input-icon" />
                            <input 
                                id="password" 
                                type="password" 
                                v-model="form.password" 
                                placeholder="********" 
                                required 
                                autocomplete="new-password"
                            />
                        </div>
                        <span v-if="form.errors.password" class="error-msg">{{ form.errors.password }}</span>
                    </div>

                    <div class="input-group">
                        <label for="password_confirmation">Confirmar Contraseña</label>
                        <div class="input-icon-wrapper">
                            <Lock class="input-icon" />
                            <input 
                                id="password_confirmation" 
                                type="password" 
                                v-model="form.password_confirmation" 
                                placeholder="********" 
                                required 
                                autocomplete="new-password"
                            />
                        </div>
                    </div>

                    <div class="form-actions">
                        <button 
                            type="submit" 
                            class="btn-submit" 
                            :disabled="form.processing"
                            :class="{ 'opacity-70 cursor-not-allowed': form.processing }"
                        >
                            <UserPlus class="btn-icon" />
                            <span v-if="form.processing">Creando cuenta...</span>
                            <span v-else>Crear cuenta</span>
                        </button>
                        
                        <Link :href="route('login')" class="link-login">
                            ¿Ya tienes cuenta? Inicia sesión
                        </Link>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<style scoped>
/* CONTENEDOR PRINCIPAL */
.register-wrapper {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: #f8fafc;
    padding: 20px;
}

.register-container {
    background: white;
    width: 1000px;
    max-width: 100%;
    display: grid;
    grid-template-columns: 1fr 1fr;
    border-radius: 20px;
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
    overflow: hidden;
}

/* VISUAL IZQUIERDO */
.register-visual {
    background-color: #e9f2ff;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px;
}

.avatar-circle {
    width: 350px;
    height: 350px;
    background: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 10px 15px rgba(0,0,0,0.05);
}

.floating-avatar {
    width: 80%;
    height: auto;
    animation: float 3.5s ease-in-out infinite;
}

@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-30px); }
}

/* FORMULARIO DERECHO */
.register-form-section {
    padding: 50px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.form-header { 
    margin-bottom: 30px; 
    text-align: center;
}

.form-title { 
    font-size: 2rem; 
    font-weight: 800; 
    color: #1e293b; 
}

.form-subtitle { 
    color: #64748b; 
    margin-top: 8px;
    font-size: 1rem;
}

.input-group { 
    margin-bottom: 20px; 
}

.input-group label { 
    display: block; 
    margin-bottom: 8px; 
    font-weight: 600; 
    color: #475569; 
    font-size: 0.95rem;
}

.input-icon-wrapper { 
    position: relative; 
}

.input-icon { 
    position: absolute; 
    left: 16px; 
    top: 50%; 
    transform: translateY(-50%); 
    color: #94a3b8;
    width: 20px;
    height: 20px;
}

input {
    width: 100%;
    padding: 14px 14px 14px 50px;
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background-color: #f8fafc;
}

input:focus {
    border-color: #4361ee;
    outline: none;
    box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.15);
    background-color: white;
}

.btn-submit {
    width: 100%;
    background-color: #52b788;
    color: white;
    padding: 16px;
    border-radius: 12px;
    border: none;
    font-weight: 700;
    font-size: 1.05rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-top: 10px;
}

.btn-submit:hover { 
    background-color: #40916c; 
    transform: translateY(-2px);
}

.btn-submit:disabled {
    opacity: 0.7;
    cursor: not-allowed;
    transform: none;
}

.btn-icon {
    width: 22px;
    height: 22px;
}

.link-login {
    display: block;
    text-align: center;
    margin-top: 24px;
    color: #4361ee;
    font-weight: 600;
    text-decoration: none;
    font-size: 0.95rem;
    transition: color 0.3s;
}

.link-login:hover {
    color: #7209b7;
    text-decoration: underline;
}

.error-msg { 
    color: #ef4444; 
    font-size: 0.85rem; 
    margin-top: 6px; 
    display: block;
}

/* ================== RESPONSIVE ================== */

/* Tablets grandes (≤992px) */
@media (max-width: 992px) {
    .register-container {
        width: 800px;
    }
    
    .register-form-section {
        padding: 40px;
    }
    
    .avatar-circle {
        width: 300px;
        height: 300px;
    }
}

/* Tablets (≤850px) - Ocultamos la parte visual y centramos el formulario */
@media (max-width: 850px) {
    .register-container {
        grid-template-columns: 1fr;
        border-radius: 20px;
    }
    
    .register-visual {
        display: none;
    }
    
    .register-form-section {
        padding: 50px 40px;
    }
}

/* Móviles grandes (≤640px) */
@media (max-width: 640px) {
    .register-wrapper {
        padding: 16px;
    }
    
    .register-form-section {
        padding: 40px 24px;
    }
    
    .form-title {
        font-size: 1.8rem;
    }
    
    .form-subtitle {
        font-size: 0.95rem;
    }
    
    input {
        padding: 14px 14px 14px 48px;
        font-size: 0.95rem;
    }
    
    .btn-submit {
        padding: 15px;
        font-size: 1rem;
    }
}

/* Móviles pequeños (≤480px) */
@media (max-width: 480px) {
    .register-form-section {
        padding: 30px 20px;
    }
    
    .form-title {
        font-size: 1.6rem;
    }
    
    .input-group label {
        font-size: 0.9rem;
    }
    
    .link-login {
        font-size: 0.9rem;
    }
}
</style>