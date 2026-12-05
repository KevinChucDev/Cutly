<script setup>
import { ref } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';

const showPassword = ref(false);
const showPasswordConfirm = ref(false);

const form = useForm({
    role: 'client',
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    shop_name: '',
    location: '',
});

function setRole(role) {
    form.role = role;
    if (role === 'client') {
        form.clearErrors('shop_name', 'location');
    }
}

function submit() {
    form.post('/register', {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
}
</script>

<template>
    <div class="space-y-4">
        <div>
            <div class="text-[10px] font-black tracking-[1.5px] uppercase text-[#82946d] dark:text-[#b9f36a]">
                ÚNETE A CUTLY
            </div>
            <h1 class="font-display font-extrabold text-3xl tracking-tight text-foreground mt-1">
                Crea tu cuenta
            </h1>
            <p class="text-xs text-muted-foreground mt-1">
                Selecciona tu perfil para comenzar a gestionar tus citas.
            </p>
        </div>

        <!-- Tabs Iniciar sesión / Crear cuenta -->
        <div class="grid grid-cols-2 p-1 rounded-xl bg-muted border border-border">
            <Link
                href="/login"
                class="py-2 text-center rounded-lg text-muted-foreground hover:text-foreground font-semibold text-xs transition"
            >
                Iniciar sesión
            </Link>
            <span class="py-2 text-center rounded-lg bg-card text-foreground font-bold text-xs shadow-xs">
                Crear cuenta
            </span>
        </div>

        <form @submit.prevent="submit" class="space-y-3.5">
            <!-- Selector de rol -->
            <div class="grid grid-cols-2 gap-2.5">
                <button
                    type="button"
                    @click="setRole('client')"
                    :class="
                        form.role === 'client'
                            ? 'border-[#a5d95d] bg-secondary text-foreground ring-2 ring-[#b9f36a]/25'
                            : 'border-border bg-card text-muted-foreground hover:text-foreground'
                    "
                    class="p-3 rounded-xl border text-left transition cursor-pointer"
                >
                    <div class="flex items-center justify-between mb-1">
                        <i class="bi bi-person text-base text-[#5e842d] dark:text-[#b9f36a]"></i>
                        <i
                            v-if="form.role === 'client'"
                            class="bi bi-check-circle-fill text-xs text-[#5e842d] dark:text-[#b9f36a]"
                        ></i>
                    </div>
                    <strong class="block text-xs font-bold text-foreground">Cliente</strong>
                    <span class="text-[11px] text-muted-foreground">Reservar mis cortes</span>
                </button>

                <button
                    type="button"
                    @click="setRole('barber')"
                    :class="
                        form.role === 'barber'
                            ? 'border-[#a5d95d] bg-secondary text-foreground ring-2 ring-[#b9f36a]/25'
                            : 'border-border bg-card text-muted-foreground hover:text-foreground'
                    "
                    class="p-3 rounded-xl border text-left transition cursor-pointer"
                >
                    <div class="flex items-center justify-between mb-1">
                        <i class="bi bi-scissors text-base text-[#5e842d] dark:text-[#b9f36a]"></i>
                        <i
                            v-if="form.role === 'barber'"
                            class="bi bi-check-circle-fill text-xs text-[#5e842d] dark:text-[#b9f36a]"
                        ></i>
                    </div>
                    <strong class="block text-xs font-bold text-foreground">Barbero · Admin</strong>
                    <span class="text-[11px] text-muted-foreground">Gestionar barbería</span>
                </button>
            </div>

            <!-- Nombre completo -->
            <div>
                <label for="name" class="block text-xs font-bold text-foreground mb-1">
                    Nombre completo
                </label>
                <div class="relative">
                    <i class="bi bi-person-badge absolute left-3.5 top-1/2 -translate-y-1/2 text-muted-foreground text-sm"></i>
                    <input
                        id="name"
                        v-model="form.name"
                        type="text"
                        required
                        autocomplete="name"
                        placeholder="Ej. Carlos Méndez"
                        class="w-full pl-10 pr-3.5 py-2.5 rounded-xl bg-card border border-input text-sm text-foreground outline-none focus:border-[#a5d95d] focus:ring-2 focus:ring-[#b9f36a]/30 transition"
                    />
                </div>
                <p v-if="form.errors.name" class="text-xs text-destructive mt-1">{{ form.errors.name }}</p>
            </div>

            <!-- Correo -->
            <div>
                <label for="email" class="block text-xs font-bold text-foreground mb-1">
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
                <p v-if="form.errors.email" class="text-xs text-destructive mt-1">{{ form.errors.email }}</p>
            </div>

            <!-- Contraseñas en 2 columnas en pantallas medianas+ -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                <div>
                    <label for="password" class="block text-xs font-bold text-foreground mb-1">
                        Contraseña
                    </label>
                    <div class="relative">
                        <input
                            id="password"
                            v-model="form.password"
                            :type="showPassword ? 'text' : 'password'"
                            required
                            minlength="6"
                            autocomplete="new-password"
                            placeholder="Mín. 6 caracteres"
                            class="w-full pl-3.5 pr-9 py-2.5 rounded-xl bg-card border border-input text-sm text-foreground outline-none focus:border-[#a5d95d] focus:ring-2 focus:ring-[#b9f36a]/30 transition"
                        />
                        <button
                            type="button"
                            @click="showPassword = !showPassword"
                            class="absolute right-2.5 top-1/2 -translate-y-1/2 text-muted-foreground hover:text-foreground cursor-pointer"
                        >
                            <i :class="showPassword ? 'bi bi-eye-slash' : 'bi bi-eye'"></i>
                        </button>
                    </div>
                    <p v-if="form.errors.password" class="text-xs text-destructive mt-1">{{ form.errors.password }}</p>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-bold text-foreground mb-1">
                        Confirmar contraseña
                    </label>
                    <div class="relative">
                        <input
                            id="password_confirmation"
                            v-model="form.password_confirmation"
                            :type="showPasswordConfirm ? 'text' : 'password'"
                            required
                            minlength="6"
                            autocomplete="new-password"
                            placeholder="Repite contraseña"
                            class="w-full pl-3.5 pr-9 py-2.5 rounded-xl bg-card border border-input text-sm text-foreground outline-none focus:border-[#a5d95d] focus:ring-2 focus:ring-[#b9f36a]/30 transition"
                        />
                        <button
                            type="button"
                            @click="showPasswordConfirm = !showPasswordConfirm"
                            class="absolute right-2.5 top-1/2 -translate-y-1/2 text-muted-foreground hover:text-foreground cursor-pointer"
                        >
                            <i :class="showPasswordConfirm ? 'bi bi-eye-slash' : 'bi bi-eye'"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Campos extra si elige Barbero / Admin -->
            <div v-if="form.role === 'barber'" class="space-y-3 pt-2 border-t border-border">
                <div>
                    <label for="shop_name" class="block text-xs font-bold text-foreground mb-1">
                        Nombre de la barbería
                    </label>
                    <div class="relative">
                        <i class="bi bi-shop absolute left-3.5 top-1/2 -translate-y-1/2 text-muted-foreground text-sm"></i>
                        <input
                            id="shop_name"
                            v-model="form.shop_name"
                            type="text"
                            required
                            placeholder="Ej. Distrito Barber"
                            class="w-full pl-10 pr-3.5 py-2.5 rounded-xl bg-card border border-input text-sm text-foreground outline-none focus:border-[#a5d95d] focus:ring-2 focus:ring-[#b9f36a]/30 transition"
                        />
                    </div>
                    <p v-if="form.errors.shop_name" class="text-xs text-destructive mt-1">{{ form.errors.shop_name }}</p>
                </div>

                <div>
                    <label for="location" class="block text-xs font-bold text-foreground mb-1">
                        Ubicación de la barbería
                    </label>
                    <div class="relative">
                        <i class="bi bi-geo-alt absolute left-3.5 top-1/2 -translate-y-1/2 text-muted-foreground text-sm"></i>
                        <input
                            id="location"
                            v-model="form.location"
                            type="text"
                            required
                            placeholder="Colonia, calle o referencia"
                            class="w-full pl-10 pr-3.5 py-2.5 rounded-xl bg-card border border-input text-sm text-foreground outline-none focus:border-[#a5d95d] focus:ring-2 focus:ring-[#b9f36a]/30 transition"
                        />
                    </div>
                    <p v-if="form.errors.location" class="text-xs text-destructive mt-1">{{ form.errors.location }}</p>
                </div>
            </div>

            <button
                type="submit"
                :disabled="form.processing"
                class="w-full py-3 px-4 rounded-xl bg-[#b9f36a] hover:bg-[#a6e64d] text-[#25311a] font-extrabold text-xs inline-flex items-center justify-center gap-2 transition disabled:opacity-60 cursor-pointer"
            >
                <span>{{ form.processing ? 'Creando cuenta...' : 'Crear mi cuenta' }}</span>
                <i class="bi bi-arrow-right"></i>
            </button>
        </form>

        <p class="text-center text-xs text-muted-foreground">
            ¿Ya tienes una cuenta?
            <Link href="/login" class="text-[#5e842d] dark:text-[#b9f36a] font-bold hover:underline">
                Inicia sesión
            </Link>
        </p>
    </div>
</template>