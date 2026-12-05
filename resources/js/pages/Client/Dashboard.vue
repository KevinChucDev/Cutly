<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const props = defineProps({
    shops: { type: Array, default: () => [] },
    appointments: { type: Array, default: () => [] },
    upcomingCount: { type: Number, default: 0 },
});

const page = usePage();
const firstName = computed(() => String(page.props.auth?.user?.name || 'Cliente').split(' ')[0]);

const activeAppointments = computed(() =>
    props.appointments
        .filter((a) => a.status !== 'cancelled')
        .sort((a, b) => `${a.date}${a.time}`.localeCompare(`${b.date}${b.time}`))
);

const nextAppointment = computed(() => activeAppointments.value[0] || null);

const completedCount = computed(
    () => props.appointments.filter((a) => a.status === 'completed').length
);

function prettyDate(dateStr) {
    if (!dateStr) return '';
    const d = new Date(`${String(dateStr).slice(0, 10)}T12:00:00`);
    if (Number.isNaN(d.getTime())) return dateStr;
    return d.toLocaleDateString('es-MX', {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
    });
}

function initials(name) {
    return String(name || '?')
        .split(' ')
        .filter(Boolean)
        .map((x) => x[0])
        .slice(0, 2)
        .join('')
        .toUpperCase();
}
</script>

<template>
    <div>
        <div class="cutly-pagehead">
            <div>
                <div class="cutly-eyebrow">TU ESTILO, A TU TIEMPO</div>
                <h1>Hola, {{ firstName }}</h1>
                <p>Encuentra tu barbería ideal y organiza tu próxima visita.</p>
            </div>

            <Link href="/client/explore" class="cutly-btn primary">
                <i class="fa-solid fa-plus"></i>
                <span>Reservar cita</span>
            </Link>
        </div>

        <!-- 4 Estadísticas -->
        <div class="cutly-stats">
            <div class="cutly-stat">
                <div class="cutly-statline">
                    <span>Próximas citas</span>
                    <span class="cutly-stat-icon"><i class="fa-solid fa-calendar-check"></i></span>
                </div>
                <strong>{{ upcomingCount }}</strong>
                <small>Reservaciones activas</small>
            </div>

            <div class="cutly-stat">
                <div class="cutly-statline">
                    <span>Barberías</span>
                    <span class="cutly-stat-icon"><i class="fa-solid fa-shop"></i></span>
                </div>
                <strong>{{ shops.length }}</strong>
                <small>Disponibles para ti</small>
            </div>

            <div class="cutly-stat">
                <div class="cutly-statline">
                    <span>Completadas</span>
                    <span class="cutly-stat-icon"><i class="fa-solid fa-check"></i></span>
                </div>
                <strong>{{ completedCount }}</strong>
                <small>Servicios realizados</small>
            </div>

            <div class="cutly-stat">
                <div class="cutly-statline">
                    <span>Notificaciones</span>
                    <span class="cutly-stat-icon"><i class="fa-solid fa-bell"></i></span>
                </div>
                <strong>{{ upcomingCount > 0 ? 1 : 0 }}</strong>
                <small>Avisos recibidos</small>
            </div>
        </div>

        <!-- Grid principal de 2 columnas -->
        <div class="cutly-grid2">
            <!-- Tu próxima cita -->
            <section class="cutly-panel">
                <div class="cutly-panelhead">
                    <h3>Tu próxima cita</h3>
                    <Link href="/client/appointments" class="cutly-btn light !py-2 !px-3 !text-[11px]">
                        Ver todas
                    </Link>
                </div>

                <template v-if="nextAppointment">
                    <div class="cutly-summary">
                        <span class="cutly-eyebrow">RESERVACIÓN PROGRAMADA</span>
                        <h2 style="font: 800 20px 'Manrope', sans-serif; margin: 8px 0">
                            {{ prettyDate(nextAppointment.date) }}
                        </h2>
                        <div>{{ nextAppointment.time }} · {{ nextAppointment.service_name }}</div>

                        <div class="flex items-center gap-2.5 mt-3">
                            <div class="cutly-person">
                                {{ initials(nextAppointment.shop?.barber_name) }}
                            </div>
                            <div class="min-w-0">
                                <b class="block text-xs text-[var(--ink)]">
                                    {{ nextAppointment.shop?.barber_name || 'Barbero' }}
                                </b>
                                <div class="text-[10px] text-[var(--muted)]">
                                    {{ nextAppointment.shop?.name || 'Barbería' }}
                                </div>
                            </div>
                            <b class="ml-auto text-sm text-[var(--ink)]">
                                ${{ Number(nextAppointment.price || 0).toFixed(0) }}
                            </b>
                        </div>
                    </div>

                    <Link href="/client/appointments" class="cutly-btn outline">
                        Administrar cita
                    </Link>
                </template>

                <div v-else class="text-center py-8 px-4 text-[var(--muted)] text-xs">
                    <i class="fa-regular fa-calendar text-2xl text-[#bdc9b0] block mb-2.5"></i>
                    <b class="block text-[var(--ink)] mb-1">Aún no tienes reservaciones</b>
                    Explora las barberías para agendar tu primera cita.<br /><br />
                    <Link href="/client/explore" class="cutly-btn primary">
                        Explorar barberías
                    </Link>
                </div>
            </section>

            <!-- Barberías destacadas -->
            <section class="cutly-panel">
                <div class="cutly-panelhead">
                    <h3>Barberías destacadas</h3>
                    <Link href="/client/explore" class="cutly-btn light !py-2 !px-3 !text-[11px]">
                        Explorar
                    </Link>
                </div>

                <div v-if="shops.length">
                    <Link
                        v-for="shop in shops.slice(0, 4)"
                        :key="shop.id"
                        :href="`/client/shops/${shop.id}`"
                        class="flex items-center gap-3 py-3 border-b border-[var(--line)] last:border-0 hover:opacity-85 transition"
                    >
                        <div class="cutly-person">{{ initials(shop.barber_name || shop.name) }}</div>
                        <div class="min-w-0">
                            <b class="block text-xs text-[var(--ink)] truncate">{{ shop.name }}</b>
                            <small class="block text-[10px] text-[var(--muted)] mt-0.5 truncate">
                                {{ shop.barber_name }}
                            </small>
                        </div>
                        <div class="ml-auto text-[11px] font-extrabold text-[var(--ink)] shrink-0">
                            <i class="fa-solid fa-star text-[#e9b84d]"></i> 4.9
                        </div>
                    </Link>
                </div>
                <p v-else class="text-xs text-[var(--muted)]">No hay barberías registradas aún.</p>
            </section>
        </div>
    </div>
</template>