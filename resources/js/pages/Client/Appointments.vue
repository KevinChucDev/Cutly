<script setup>
import { computed, ref } from 'vue';
import { router } from '@inertiajs/vue3';

const props = defineProps({
    appointments: { type: Array, default: () => [] },
});

const query = ref('');
const statusFilter = ref('');
const detailAppt = ref(null);
const ratingAppt = ref(null);
const selectedStars = ref(0);
const ratingComment = ref('');
const ratedIds = ref([]);

const filteredAppointments = computed(() => {
    const q = query.value.trim().toLowerCase();
    return props.appointments.filter((a) => {
        const text = `${a.service_name || ''} ${a.shop?.name || ''} ${a.shop?.barber_name || ''}`.toLowerCase();
        const matchesQuery = !q || text.includes(q);
        const matchesStatus = !statusFilter.value || a.status === statusFilter.value;
        return matchesQuery && matchesStatus;
    });
});

function statusMeta(status) {
    switch (status) {
        case 'confirmed':
            return { label: 'Confirmada', cls: '' };
        case 'completed':
            return { label: 'Completada', cls: 'done' };
        case 'cancelled':
            return { label: 'Cancelada', cls: 'cancel' };
        default:
            return { label: 'Pendiente', cls: 'pending' };
    }
}

function prettyDate(dateStr) {
    if (!dateStr) return '';
    return new Date(`${String(dateStr).slice(0, 10)}T12:00:00`).toLocaleDateString('es-MX', {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
    });
}

function cancelAppointment(id) {
    if (!confirm('¿Deseas cancelar esta reservación?')) return;
    router.patch(`/client/appointments/${id}/cancel`, {}, { preserveScroll: true });
}

function openRating(appt) {
    ratingAppt.value = appt;
    selectedStars.value = 0;
    ratingComment.value = '';
}

function saveRating() {
    if (!selectedStars.value || !ratingAppt.value) return;
    ratedIds.value.push(ratingAppt.value.id);
    ratingAppt.value = null;
}
</script>

<template>
    <div>
        <div class="cutly-pagehead">
            <div>
                <div class="cutly-eyebrow">TU ACTIVIDAD</div>
                <h1>Mis reservaciones</h1>
                <p>Consulta la información y el estado de tus reservaciones.</p>
            </div>
        </div>

        <section class="cutly-panel">
            <div class="flex gap-2.5 mb-4 flex-wrap">
                <div class="relative flex-1 min-w-[190px]">
                    <i class="fa-solid fa-magnifying-glass text-[#9ba494] absolute left-3.5 top-3.5 text-xs"></i>
                    <input
                        v-model="query"
                        type="text"
                        placeholder="Buscar servicio o barbero..."
                        class="w-full py-2.5 pr-3 pl-9 border border-[var(--line)] rounded-[10px] bg-[var(--white)] text-[var(--ink)] text-xs outline-none"
                    />
                </div>

                <select
                    v-model="statusFilter"
                    class="px-3 py-2.5 border border-[var(--line)] rounded-[10px] bg-[var(--white)] text-[var(--ink)] text-xs font-semibold outline-none"
                >
                    <option value="">Todos los estados</option>
                    <option value="pending">Pendiente</option>
                    <option value="confirmed">Confirmada</option>
                    <option value="completed">Completada</option>
                    <option value="cancelled">Cancelada</option>
                </select>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full border-collapse whitespace-nowrap">
                    <thead>
                        <tr>
                            <th class="text-left p-2.5 text-[#929b8b] text-[10px] tracking-wider uppercase border-b border-[var(--line)]">Barbero</th>
                            <th class="text-left p-2.5 text-[#929b8b] text-[10px] tracking-wider uppercase border-b border-[var(--line)]">Servicio</th>
                            <th class="text-left p-2.5 text-[#929b8b] text-[10px] tracking-wider uppercase border-b border-[var(--line)]">Fecha y hora</th>
                            <th class="text-left p-2.5 text-[#929b8b] text-[10px] tracking-wider uppercase border-b border-[var(--line)]">Precio</th>
                            <th class="text-left p-2.5 text-[#929b8b] text-[10px] tracking-wider uppercase border-b border-[var(--line)]">Estado</th>
                            <th class="text-left p-2.5 text-[#929b8b] text-[10px] tracking-wider uppercase border-b border-[var(--line)]">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="appt in filteredAppointments" :key="appt.id">
                            <td class="p-3 border-b border-[var(--line)] text-xs">
                                <b class="text-[var(--ink)]">{{ appt.shop?.barber_name || 'Barbero' }}</b>
                                <div class="text-[10px] text-[var(--muted)]">{{ appt.shop?.name || 'Barbería' }}</div>
                            </td>
                            <td class="p-3 border-b border-[var(--line)] text-xs text-[var(--ink)]">
                                {{ appt.service_name }}
                            </td>
                            <td class="p-3 border-b border-[var(--line)] text-xs text-[var(--ink)]">
                                {{ prettyDate(appt.date) }}
                                <div class="text-[10px] text-[var(--muted)]">{{ appt.time }}</div>
                            </td>
                            <td class="p-3 border-b border-[var(--line)] text-xs font-bold text-[var(--ink)]">
                                ${{ Number(appt.price || 0).toFixed(0) }}
                            </td>
                            <td class="p-3 border-b border-[var(--line)]">
                                <span :class="`cutly-status ${statusMeta(appt.status).cls}`">
                                    {{ statusMeta(appt.status).label }}
                                </span>
                            </td>
                            <td class="p-3 border-b border-[var(--line)]">
                                <div class="flex gap-1.5">
                                    <button
                                        v-if="['pending', 'confirmed'].includes(appt.status)"
                                        type="button"
                                        title="Cancelar cita"
                                        class="w-7 h-7 rounded-lg bg-[var(--soft)] text-[var(--ink)] grid place-items-center text-xs cursor-pointer"
                                        @click="cancelAppointment(appt.id)"
                                    >
                                        <i class="fa-solid fa-xmark"></i>
                                    </button>

                                    <button
                                        v-if="appt.status === 'completed' && !ratedIds.includes(appt.id)"
                                        type="button"
                                        title="Calificar servicio"
                                        class="w-7 h-7 rounded-lg bg-[var(--soft)] text-[#e9b84d] grid place-items-center text-xs cursor-pointer"
                                        @click="openRating(appt)"
                                    >
                                        <i class="fa-solid fa-star"></i>
                                    </button>

                                    <button
                                        type="button"
                                        title="Ver detalle"
                                        class="w-7 h-7 rounded-lg bg-[var(--soft)] text-[var(--ink)] grid place-items-center text-xs cursor-pointer"
                                        @click="detailAppt = appt"
                                    >
                                        <i class="fa-regular fa-eye"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <tr v-if="!filteredAppointments.length">
                            <td colspan="6" class="py-10 text-center text-xs text-[var(--muted)]">
                                No hay reservaciones para mostrar.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Modal detalle -->
        <div
            v-if="detailAppt"
            class="fixed inset-0 bg-[#141c10]/40 backdrop-blur-sm z-50 flex items-center justify-center p-4"
            @click.self="detailAppt = null"
        >
            <div class="w-full max-w-[460px] bg-[var(--white)] border border-[var(--line)] rounded-[20px] p-5 shadow-2xl">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="font-display font-extrabold text-lg text-[var(--ink)] m-0">Detalle de la reservación</h2>
                    <button
                        type="button"
                        class="w-8 h-8 rounded-full bg-[var(--soft)] text-[var(--ink)] grid place-items-center cursor-pointer"
                        @click="detailAppt = null"
                    >
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <div class="cutly-summary">
                    <b>{{ detailAppt.service_name }}</b><br />
                    {{ detailAppt.shop?.barber_name }} · {{ detailAppt.shop?.name }}<br />
                    {{ prettyDate(detailAppt.date) }} · {{ detailAppt.time }}<br />
                    Precio: ${{ Number(detailAppt.price || 0).toFixed(0) }}<br />
                    Estado: {{ statusMeta(detailAppt.status).label }}
                    <template v-if="detailAppt.note"><br />Nota: {{ detailAppt.note }}</template>
                </div>

                <button type="button" class="cutly-btn light w-full mt-3" @click="detailAppt = null">
                    Cerrar
                </button>
            </div>
        </div>

        <!-- Modal calificación -->
        <div
            v-if="ratingAppt"
            class="fixed inset-0 bg-[#141c10]/40 backdrop-blur-sm z-50 flex items-center justify-center p-4"
            @click.self="ratingAppt = null"
        >
            <div class="w-full max-w-[460px] bg-[var(--white)] border border-[var(--line)] rounded-[20px] p-5 shadow-2xl">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <div class="cutly-eyebrow">TU OPINIÓN CUENTA</div>
                        <h2 class="font-display font-extrabold text-lg text-[var(--ink)] mt-1 m-0">Califica tu experiencia</h2>
                    </div>
                    <button
                        type="button"
                        class="w-8 h-8 rounded-full bg-[var(--soft)] text-[var(--ink)] grid place-items-center cursor-pointer"
                        @click="ratingAppt = null"
                    >
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <div class="cutly-summary">
                    <b>{{ ratingAppt.shop?.name }}</b><br />
                    {{ ratingAppt.service_name }} · {{ prettyDate(ratingAppt.date) }}
                </div>

                <div class="flex gap-2 items-center my-3">
                    <button
                        v-for="n in 5"
                        :key="n"
                        type="button"
                        class="text-3xl bg-transparent border-0 cursor-pointer transition"
                        :class="n <= selectedStars ? 'text-[#e9b84d]' : 'text-[#d8ddcf]'"
                        @click="selectedStars = n"
                    >
                        ★
                    </button>
                </div>

                <textarea
                    v-model="ratingComment"
                    rows="3"
                    maxlength="300"
                    placeholder="Cuéntanos cómo fue tu experiencia..."
                    class="w-full p-3 border border-[var(--line)] rounded-[11px] bg-[var(--white)] text-[var(--ink)] text-xs outline-none"
                ></textarea>

                <div class="flex justify-end gap-2 mt-4">
                    <button type="button" class="cutly-btn light" @click="ratingAppt = null">Cancelar</button>
                    <button type="button" class="cutly-btn primary" :disabled="!selectedStars" @click="saveRating">
                        Enviar calificación
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>