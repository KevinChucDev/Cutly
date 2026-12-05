<script setup>
import { computed } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';

defineProps({
    isDark: {
        type: Boolean,
        default: false,
    },
    upcomingCount: {
        type: Number,
        default: 0,
    },
});

const emit = defineEmits(['toggle-theme']);

const page = usePage();
const user = computed(() => page.props.auth?.user || { name: 'Usuario', role: 'client' });

const navItems = computed(() => {
    if (user.value.role === 'barber') {
        return [
            { label: 'Resumen', href: '/barber/dashboard', icon: 'bi-house-door-fill' },
            { label: 'Explorar barberías', href: '/client/book', icon: 'bi-compass' },
        ];
    }

    return [
        { label: 'Inicio', href: '/client/dashboard', icon: 'bi-house-door-fill' },
        { label: 'Explorar barberías', href: '/client/book', icon: 'bi-compass' },
        { label: 'Mis reservaciones', href: '/client/dashboard#appointments', icon: 'bi-calendar-check' },
        { label: 'Mi perfil', href: '/settings/profile', icon: 'bi-person' },
    ];
});

function isActive(href) {
    const cleanHref = href.split('#')[0];
    return page.url === cleanHref;
}

function logout() {
    router.post('/logout');
}
</script>

<template>
    <aside class="hidden md:flex flex-col justify-between w-60 shrink-0 bg-[#eef6e4] dark:bg-[#141a12] border-r border-border/50 p-4 select-none">
        <div class="space-y-5">
            <div>
                <div class="text-[10px] font-black tracking-[1.6px] uppercase text-muted-foreground px-3 mb-2">
                    MENÚ PRINCIPAL
                </div>

                <nav class="flex flex-col gap-1" aria-label="Navegación principal">
                    <Link
                        v-for="item in navItems"
                        :key="item.href"
                        :href="item.href"
                        :class="
                            isActive(item.href)
                                ? 'bg-[#e1efd0] dark:bg-[#24321c] text-[#1f2e12] dark:text-[#b9f36a] font-extrabold'
                                : 'text-muted-foreground hover:bg-white/60 dark:hover:bg-[#1c2419] hover:text-foreground font-semibold'
                        "
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs transition"
                    >
                        <i :class="`bi ${item.icon} text-sm`"></i>
                        <span>{{ item.label }}</span>
                    </Link>
                </nav>
            </div>

            <!-- Tarjeta oscura inferior del sidebar -->
            <div class="rounded-2xl bg-[#181f15] dark:bg-[#0e120c] text-white p-4 space-y-2 shadow-xs">
                <div class="w-7 h-7 rounded-lg bg-[#27351e] text-[#b9f36a] grid place-items-center text-sm">
                    <i class="bi bi-stars"></i>
                </div>
                <div class="font-display font-extrabold text-xs leading-snug">
                    {{ upcomingCount > 0 ? 'Tu próxima cita está cerca' : 'Agenda tu próximo corte' }}
                </div>
                <p class="text-[11px] text-neutral-300 leading-relaxed">
                    Organiza tu tiempo y disfruta una experiencia sin esperas.
                </p>
            </div>
        </div>

        <div class="pt-4 border-t border-border/40 flex items-center gap-2">
            <button
                type="button"
                @click="emit('toggle-theme')"
                class="flex-1 flex items-center justify-center gap-1.5 py-2 px-2.5 rounded-xl bg-white/80 dark:bg-[#1e271b] hover:bg-white text-foreground text-[11px] font-bold transition cursor-pointer"
                :title="isDark ? 'Cambiar a modo claro' : 'Cambiar a modo oscuro'"
            >
                <i :class="isDark ? 'bi bi-sun-fill text-amber-400' : 'bi bi-moon-fill'"></i>
                <span>{{ isDark ? 'Claro' : 'Oscuro' }}</span>
            </button>

            <button
                type="button"
                @click="logout"
                class="flex items-center justify-center gap-1.5 py-2 px-3 rounded-xl bg-white/80 dark:bg-[#1e271b] hover:text-destructive text-foreground text-[11px] font-bold transition cursor-pointer"
                title="Cerrar sesión"
            >
                <i class="bi bi-box-arrow-right"></i>
            </button>
        </div>
    </aside>
</template>