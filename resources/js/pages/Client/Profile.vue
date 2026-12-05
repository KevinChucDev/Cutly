<script setup>
import { computed } from 'vue';
import { router, useForm } from '@inertiajs/vue3';

const props = defineProps({
    user: { type: Object, required: true },
});

const form = useForm({
    name: props.user?.name || '',
});

const initials = computed(() =>
    String(form.name || 'C')
        .split(' ')
        .filter(Boolean)
        .map((x) => x[0])
        .slice(0, 2)
        .join('')
        .toUpperCase()
);

function submit() {
    form.patch('/client/profile', { preserveScroll: true });
}

function logout() {
    router.post('/logout');
}
</script>

<template>
    <div>
        <div class="cutly-pagehead">
            <div>
                <div class="cutly-eyebrow">TU CUENTA</div>
                <h1>Mi perfil</h1>
                <p>Consulta la información de tu cuenta.</p>
            </div>
        </div>

        <section class="cutly-panel max-w-2xl">
            <div class="flex items-center gap-3.5 mb-5">
                <div class="cutly-avatar !w-[55px] !h-[55px] !text-base">
                    {{ initials }}
                </div>
                <div>
                    <h3 class="font-display font-extrabold text-base text-[var(--ink)] m-0">
                        {{ form.name }}
                    </h3>
                    <span class="text-[11px] text-[var(--muted)]">Cliente · Cuenta Cutly</span>
                </div>
            </div>

            <form @submit.prevent="submit">
                <div class="grid sm:grid-cols-2 gap-3 mb-4">
                    <div>
                        <label class="block text-[11px] font-extrabold text-[var(--ink)] mb-1.5">
                            Nombre completo
                        </label>
                        <input
                            v-model="form.name"
                            type="text"
                            class="w-full p-3 border border-[var(--line)] rounded-[11px] bg-[var(--white)] text-[var(--ink)] text-xs outline-none focus:border-[#a5d95d]"
                        />
                        <p v-if="form.errors.name" class="text-xs text-[var(--red)] mt-1">{{ form.errors.name }}</p>
                    </div>

                    <div>
                        <label class="block text-[11px] font-extrabold text-[var(--ink)] mb-1.5">
                            Correo electrónico
                        </label>
                        <input
                            :value="user.email"
                            type="email"
                            disabled
                            class="w-full p-3 border border-[var(--line)] rounded-[11px] bg-[var(--soft)] text-[var(--muted)] text-xs"
                        />
                    </div>
                </div>

                <button type="submit" class="cutly-btn primary" :disabled="form.processing">
                    {{ form.processing ? 'Guardando...' : 'Guardar cambios' }}
                </button>
            </form>

            <div class="border-t border-[var(--line)] mt-5 pt-4">
                <button type="button" class="cutly-btn danger" @click="logout">
                    Cerrar sesión
                </button>
            </div>
        </section>
    </div>
</template>