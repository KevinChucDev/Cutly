<script setup>
import { ref } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';

const showPassword = ref(false);

const form = useForm({
    email: 'cliente@cutly.mx',
    password: '',
    remember: true,
});

function selectDemoUser(email, password) {
    form.email = email;
    form.password = password;
    form.clearErrors();
}

function submit() {
    form.post('/login', {
        onFinish: () => form.reset('password'),
    });
}
</script>

<template>
    <div class="space-y-5">
        <div>
            <div class="text-[10px] font-black tracking-[1.5px] uppercase text-[#82946d] dark:text-[#b9f36a]">
                BIENVENIDO DE NUEVO
            </div>
            <h1 class="font-display font-extrabold text-3xl tracking-tight text-foreground mt-1">
                Inicia sesión
            </h1>
            <p class="text-xs text-muted-foreground mt-1">
                Ingresa a tu cuenta para gestionar tus reservaciones.
            </p>
        </div>

        <!-- Tabs de navegación -->
        <div class="grid grid-cols-2 p-1 rounded-xl bg-muted border border-border">
            <span class="py-2 text-center rounded-lg bg-card text-foreground font-bold text-xs shadow-xs">
                Iniciar sesión
            </span>
            <Link
                href="/register"
                class="py-2 text-center rounded-lg text-muted-foreground hover:text-foreground font-semibold text-xs transition"
            >
                Crear cuenta
            </Link>
        </div>

        <form @submit.prevent="submit" class="space-y-4">
            <div>
                <label for="email" class="block text-xs font-bold text-foreground mb-1.5">
                    Correo electrónico
                </label>
                <div class="relative">
                    <i class="bi bi-envelope absolute left-3.5 top-1/2 -translate-y-1/2 text-muted-foreground text-sm"></i>
                    <input
                        id="email"
                        v-model="form.email"
                        type="email"
                        required
                        autocomplete="email"
                        placeholder="correo@ejemplo.com"
                        class="w-full pl-10 pr-3.5 py-2.5 rounded-xl bg-card border border-input text-sm text-foreground outline-none focus:border-[#a5d95d] focus:ring-2 focus:ring-[#b9f36a]/30 transition"
                    />
                </div>
                <p v-if="form.errors.email" class="text-xs text-destructive mt-1">
                    {{ form.errors.email }}
                </p>
            </div>

            <div>
                <label for="password" class="block text-xs font-bold text-foreground mb-1.5">
                    Contraseña
                </label>
                <div class="relative">
                    <i class="bi bi-lock absolute left-3.5 top-1/2 -translate-y-1/2 text-muted-foreground text-sm"></i>
                    <input
                        id="password"
                        v-model="form.password"
                        :type="showPassword ? 'text' : 'password'"
                        required
                        autocomplete="current-password"
                        placeholder="••••••"
                        class="w-full pl-10 pr-10 py-2.5 rounded-xl bg-card border border-input text-sm text-foreground outline-none focus:border-[#a5d95d] focus:ring-2 focus:ring-[#b9f36a]/30 transition"
                    />
                    <button
                        type="button"
                        @click="showPassword = !showPassword"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-muted-foreground hover:text-foreground cursor-pointer"
                        :aria-label="showPassword ? 'Ocultar contraseña' : 'Mostrar contraseña'"
                    >
                        <i :class="showPassword ? 'bi bi-eye-slash' : 'bi bi-eye'"></i>
                    </button>
                </div>
                <p v-if="form.errors.password" class="text-xs text-destructive mt-1">
                    {{ form.errors.password }}
                </p>
            </div>

            <button
                type="submit"
                :disabled="form.processing"
                class="w-full py-3 px-4 rounded-xl bg-[#b9f36a] hover:bg-[#a6e64d] text-[#25311a] font-extrabold text-xs inline-flex items-center justify-center gap-2 transition disabled:opacity-60 cursor-pointer"
            >
                <span>{{ form.processing ? 'Entrando...' : 'Entrar a Cutly' }}</span>
                <i class="bi bi-arrow-right"></i>
            </button>
        </form>

        <!-- Accesos rápidos por rol -->
        <div class="p-3.5 rounded-xl bg-secondary/70 border border-border space-y-2.5">
            <div class="text-[10px] font-black tracking-wider uppercase text-muted-foreground">
                ACCESOS RÁPIDOS · ROLES
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                <button
                    type="button"
                    @click="selectDemoUser('cliente@cutly.mx', '123456')"
                    class="p-2.5 rounded-xl bg-card border border-border hover:border-[#a5d95d] text-left transition cursor-pointer"
                >
                    <div class="text-xs font-bold text-foreground flex items-center gap-1.5">
                        <i class="bi bi-person text-[#5e842d] dark:text-[#b9f36a]"></i>
                        <span>Cliente</span>
                    </div>
                    <div class="text-[11px] text-muted-foreground truncate mt-0.5">
                        cliente@cutly.mx
                    </div>
                </button>

                <button
                    type="button"
                    @click="selectDemoUser('barbero@cutly.mx', '123456')"
                    class="p-2.5 rounded-xl bg-card border border-border hover:border-[#a5d95d] text-left transition cursor-pointer"
                >
                    <div class="text-xs font-bold text-foreground flex items-center gap-1.5">
                        <i class="bi bi-scissors text-[#5e842d] dark:text-[#b9f36a]"></i>
                        <span>Barbero · Admin</span>
                    </div>
                    <div class="text-[11px] text-muted-foreground truncate mt-0.5">
                        barbero@cutly.mx
                    </div>
                </button>
            </div>
            <p class="text-[11px] text-muted-foreground">
                Contraseña de prueba: <strong class="text-foreground">123456</strong>
            </p>
        </div>

        <p class="text-center text-xs text-muted-foreground">
            ¿Aún no tienes cuenta?
            <Link href="/register" class="text-[#5e842d] dark:text-[#b9f36a] font-bold hover:underline">
                Regístrate
            </Link>
        </p>
    </div>
</template>