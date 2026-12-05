<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';

const page = usePage();
const user = computed(() => page.props.auth?.user || { name: 'Usuario', role: 'client' });
const isDark = ref(false);
const showNotifications = ref(false);
const popoverRef = ref(null);
const bellBtnRef = ref(null);

const notifications = ref([
    {
        id: 1,
        title: '¡Bienvenido a Cutly!',
        body: 'Explora barberías y reserva tu próxima cita.',
        date: 'Ahora',
        read: false,
    },
]);

const unreadCount = computed(() => notifications.value.filter((n) => !n.read).length);

function applyTheme(dark) {
    document.body.classList.toggle('dark-mode', dark);
    document.documentElement.classList.toggle('dark', dark);
}

function handleClickOutside(event) {
    if (!showNotifications.value) return;
    if (
        popoverRef.value &&
        !popoverRef.value.contains(event.target) &&
        bellBtnRef.value &&
        !bellBtnRef.value.contains(event.target)
    ) {
        showNotifications.value = false;
    }
}

onMounted(() => {
    isDark.value = localStorage.getItem('cutly_theme') === 'dark';
    applyTheme(isDark.value);
    document.addEventListener('click', handleClickOutside);
});

onBeforeUnmount(() => {
    document.removeEventListener('click', handleClickOutside);
});

function toggleTheme() {
    isDark.value = !isDark.value;
    localStorage.setItem('cutly_theme', isDark.value ? 'dark' : 'light');
    applyTheme(isDark.value);
}

function markNotificationsRead() {
    notifications.value.forEach((n) => {
        n.read = true;
    });
    showNotifications.value = false;
}

const navItems = computed(() => {
    if (user.value.role === 'barber') {
        return [
            { label: 'Resumen', mobile: 'Inicio', href: '/barber/dashboard', icon: 'fa-house' },
            { label: 'Reservaciones', mobile: 'Citas', href: '/barber/appointments', icon: 'fa-calendar-check' },
            { label: 'Mi perfil', mobile: 'Perfil', href: '/settings/profile', icon: 'fa-user' },
        ];
    }

    return [
        { label: 'Inicio', mobile: 'Inicio', href: '/client/dashboard', icon: 'fa-house' },
        { label: 'Explorar barberías', mobile: 'Explorar', href: '/client/explore', icon: 'fa-compass' },
        { label: 'Mis reservaciones', mobile: 'Reservas', href: '/client/appointments', icon: 'fa-calendar-check' },
        { label: 'Mi perfil', mobile: 'Perfil', href: '/client/profile', icon: 'fa-user' },
    ];
});

const firstName = computed(() => String(user.value.name || 'Usuario').split(' ')[0]);

const initials = computed(() =>
    String(user.value.name || 'U')
        .split(' ')
        .filter(Boolean)
        .slice(0, 2)
        .map((p) => p[0].toUpperCase())
        .join('')
);

function isActive(href) {
    if (href === '/client/explore' && page.url.startsWith('/client/shops')) {
        return true;
    }
    return page.url === href || page.url.startsWith(`${href}?`);
}

function logout() {
    router.post('/logout');
}
</script>

<template>
    <div class="min-h-screen">
        <!-- Topbar Liquid Glass -->
        <header class="cutly-topbar cutly-glass">
            <Link :href="user.role === 'barber' ? '/barber/dashboard' : '/client/dashboard'" class="cutly-brand">
                <span class="cutly-brand-mark">
                    <i class="fa-solid fa-scissors"></i>
                </span>
                <span>cutly<span style="color: #8fc93d">.</span></span>
            </Link>

            <div class="flex items-center gap-3">
                <span class="hidden sm:inline text-[11px] text-[var(--muted)]">
                    Hola, <strong class="text-[var(--ink)]">{{ firstName }}</strong>
                </span>

                <button
                    ref="bellBtnRef"
                    type="button"
                    class="cutly-topbtn cutly-glass"
                    title="Notificaciones"
                    @click="showNotifications = !showNotifications"
                >
                    <i class="fa-regular fa-bell"></i>
                    <span v-if="unreadCount > 0" class="cutly-badge-dot"></span>
                </button>

                <button
                    type="button"
                    class="cutly-topbtn cutly-glass"
                    title="Cambiar modo claro/oscuro"
                    @click="toggleTheme"
                >
                    <i :class="isDark ? 'fa-solid fa-sun' : 'fa-solid fa-moon'"></i>
                </button>

                <Link
                    :href="user.role === 'barber' ? '/settings/profile' : '/client/profile'"
                    class="cutly-avatar"
                    :title="user.name"
                >
                    {{ initials }}
                </Link>

                <button
                    type="button"
                    class="cutly-topbtn cutly-glass"
                    title="Cerrar sesión"
                    @click="logout"
                >
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                </button>
            </div>
        </header>

        <!-- Popover de notificaciones -->
        <div
            v-if="showNotifications"
            ref="popoverRef"
            class="cutly-glass fixed right-3 sm:right-24 top-16 w-[min(370px,calc(100vw-24px))] max-h-[70vh] overflow-auto rounded-2xl border p-4 z-40"
        >
            <div class="cutly-panelhead mb-2">
                <h3>Notificaciones</h3>
                <button type="button" class="cutly-btn light !py-1.5 !px-3 !text-[11px]" @click="markNotificationsRead">
                    Marcar leídas
                </button>
            </div>

            <div
                v-for="item in notifications"
                :key="item.id"
                class="flex items-start gap-3 py-3 border-b border-[var(--line)] last:border-0"
            >
                <div class="cutly-stat-icon shrink-0">
                    <i class="fa-regular fa-bell"></i>
                </div>
                <div class="min-w-0">
                    <b class="block text-xs text-[var(--ink)]">{{ item.title }}</b>
                    <small class="block text-[10px] text-[var(--muted)] mt-0.5">{{ item.body }}</small>
                    <small class="block text-[9px] text-[var(--muted)] mt-1">{{ item.date }}</small>
                </div>
            </div>
        </div>

        <!-- Contenedor principal -->
        <div class="cutly-layout">
            <aside class="cutly-sidebar">
                <div class="cutly-side-caption">MENÚ PRINCIPAL</div>

                <nav class="cutly-nav">
                    <Link
                        v-for="item in navItems"
                        :key="item.href"
                        :href="item.href"
                        :class="{ active: isActive(item.href) }"
                    >
                        <i :class="`fa-solid ${item.icon}`"></i>
                        <span>{{ item.label }}</span>
                    </Link>
                </nav>

                <div class="cutly-side-promo">
                    <i class="fa-solid fa-wand-magic-sparkles"></i>
                    <b>Tu próxima cita está cerca</b>
                    <span>Organiza tu tiempo y disfruta una experiencia sin esperas.</span>
                </div>

                
            </aside>

            <main class="cutly-main">
                <slot />
            </main>
        </div>

        <!-- Barra inferior flotante móvil -->
        <nav class="cutly-mobile-nav cutly-glass">
            <Link
                v-for="item in navItems"
                :key="item.href"
                :href="item.href"
                :class="{ active: isActive(item.href) }"
            >
                <i :class="`fa-solid ${item.icon}`"></i>
                <span>{{ item.mobile }}</span>
            </Link>
        </nav>
    </div>
</template>