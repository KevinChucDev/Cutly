<script setup>
import { computed, ref } from 'vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';

const props = defineProps({
    shop: { type: Object, required: true },
    bookedSlots: { type: Object, default: () => ({}) },
    suggestions: { type: Array, default: () => [] },
});

const page = usePage();
const user = computed(() => page.props.auth?.user || { name: 'Cliente' });

const showModal = ref(false);
const bookStep = ref(1);

const services = computed(() =>
    props.shop.services?.length
        ? props.shop.services
        : [
              { name: 'Corte clásico', price: 150, duration: 40 },
              { name: 'Fade', price: 180, duration: 50 },
              { name: 'Corte + barba', price: 250, duration: 60 },
          ]
);

const next7Days = computed(() => {
    const out = [];
    for (let i = 1; i <= 7; i++) {
        const d = new Date();
        d.setDate(d.getDate() + i);
        const iso = `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
        out.push({
            iso,
            weekday: d.toLocaleDateString('es-MX', { weekday: 'short' }).replace('.', ''),
            day: d.getDate(),
        });
    }
    return out;
});

const form = useForm({
    shop_id: props.shop.id,
    service_name: services.value[0]?.name || 'Corte clásico',
    date: next7Days.value[0]?.iso || '',
    time: '',
    client_name: user.value.name || '',
    note: '',
});

const selectedService = computed(
    () => services.value.find((s) => s.name === form.service_name) || services.value[0]
);

const baseSlots = ['09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00', '17:00'];

const occupiedForDate = computed(() => props.bookedSlots?.[form.date] || []);

const weekDays = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'];

function prettyDate(isoStr) {
    if (!isoStr) return '';
    return new Date(`${isoStr}T12:00:00`).toLocaleDateString('es-MX', {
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

function openBooking() {
    bookStep.value = 1;
    form.time = '';
    form.clearErrors();
    showModal.value = true;
}

function nextStep() {
    if (!form.time) return;
    bookStep.value = 2;
}

function submitBooking() {
    form.post('/client/appointments', {
        preserveScroll: true,
        onSuccess: () => {
            bookStep.value = 3;
        },
    });
}
</script>

<template>
    <div>
        <Link href="/client/explore" class="cutly-btn light">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Volver a explorar</span>
        </Link>

        <!-- Hero de la barbería -->
        <section class="bg-[var(--white)] border border-[var(--line)] rounded-[20px] overflow-hidden shadow-[var(--shadow)] my-4">
            <div
                class="h-[clamp(150px,20vw,240px)]"
                style="background: linear-gradient(135deg, #20271d, #536747)"
            ></div>

            <div class="flex items-start gap-4 px-5 sm:px-8 pb-6 flex-wrap">
                <div
                    class="w-[96px] h-[96px] rounded-[26px] border-4 border-[var(--white)] bg-[#eaf0e2] text-[#5d7a3a] grid place-items-center font-display font-extrabold text-2xl -mt-12 shrink-0 shadow-md"
                >
                    {{ initials(shop.barber_name || shop.name) }}
                </div>

                <div class="flex-1 min-w-[220px] pt-3">
                    <div class="cutly-eyebrow">BARBERÍA</div>
                    <h1 class="font-display font-extrabold text-2xl sm:text-3xl tracking-tight text-[var(--ink)] my-1.5">
                        {{ shop.name }}
                    </h1>
                    <div class="text-xs text-[var(--muted)] flex gap-x-4 gap-y-2 flex-wrap items-center">
                        <span><i class="fa-solid fa-location-dot"></i> {{ shop.location }}</span>
                        <span><i class="fa-solid fa-user"></i> {{ shop.barber_name }}</span>
                        <span class="inline-flex items-center gap-1.5 bg-[#fff6dc] text-[#8f6a14] rounded-full px-3 py-1 font-extrabold text-[11px]">
                            <i class="fa-solid fa-star text-[#e9b84d]"></i> 4.9 <span class="font-semibold">(48 calificaciones)</span>
                        </span>
                    </div>
                </div>

                <div class="pt-3 w-full sm:w-auto">
                    <button type="button" class="cutly-btn primary w-full sm:w-auto" @click="openBooking">
                        <i class="fa-regular fa-calendar-plus"></i>
                        <span>Realizar cita</span>
                    </button>
                </div>
            </div>
        </section>

        <!-- Detalles: Sobre la barbería + Servicios y Horario -->
        <div class="grid md:grid-cols-[1.2fr_0.8fr] gap-4">
            <section class="cutly-panel">
                <div class="cutly-panelhead">
                    <h3>Sobre la barbería</h3>
                </div>
                <p class="text-xs text-[var(--muted)] leading-relaxed m-0">
                    {{ shop.bio || `Atendido por ${shop.barber_name}. Consulta los servicios y el horario de atención antes de reservar.` }}
                </p>

                <div class="cutly-panelhead mt-6">
                    <h3>Servicios disponibles</h3>
                </div>
                <div>
                    <div
                        v-for="srv in services"
                        :key="srv.name"
                        class="flex justify-between items-center py-3 border-b border-[var(--line)] last:border-0"
                    >
                        <div>
                            <b class="text-xs text-[var(--ink)] block">{{ srv.name }}</b>
                            <small class="text-[10px] text-[var(--muted)]">{{ srv.duration }} minutos</small>
                        </div>
                        <b class="text-xs text-[var(--ink)]">${{ srv.price }}</b>
                    </div>
                </div>
            </section>

            <section class="cutly-panel">
                <div class="cutly-panelhead">
                    <h3>Horario de atención</h3>
                </div>
                <div
                    v-for="(day, idx) in weekDays"
                    :key="day"
                    class="flex justify-between items-center py-2.5 border-b border-[var(--line)] last:border-0"
                >
                    <b class="text-xs text-[var(--ink)]">{{ day }}</b>
                    <small class="text-[11px] text-[var(--muted)]">
                        {{ idx < 6 ? '09:00 – 18:00' : 'Cerrado' }}
                    </small>
                </div>
            </section>
        </div>

        <!-- Sugerencias -->
        <div v-if="suggestions.length" class="mt-8">
            <div class="mb-3.5">
                <div class="cutly-eyebrow">TAMBIÉN TE PUEDE INTERESAR</div>
                <h2 class="font-display font-extrabold text-xl text-[var(--ink)] mt-1">
                    Otras barberías para ti
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
                <article
                    v-for="other in suggestions"
                    :key="other.id"
                    class="cutly-shop-card overflow-hidden flex flex-col justify-between"
                >
                    <div>
                        <div
                            class="h-[110px] relative grid place-items-center text-[#c7f47c] text-3xl"
                            style="background: linear-gradient(135deg, #242b20, #5a694b)"
                        >
                            <i class="fa-solid fa-scissors"></i>
                        </div>
                        <div class="p-3.5">
                            <h3 class="font-display font-extrabold text-[13px] text-[var(--ink)] m-0">
                                {{ other.name }}
                            </h3>
                            <p class="text-[10px] text-[var(--muted)] mt-1">
                                <i class="fa-solid fa-location-dot"></i> {{ other.location }}
                            </p>
                        </div>
                    </div>
                    <div class="px-3.5 pb-3.5">
                        <Link :href="`/client/shops/${other.id}`" class="cutly-btn primary w-full">
                            <span>Ver barbería</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </Link>
                    </div>
                </article>
            </div>
        </div>

        <!-- Modal de reserva paso a paso (3 pasos del prototipo) -->
        <div
            v-if="showModal"
            class="fixed inset-0 bg-[#141c10]/40 backdrop-blur-sm z-50 flex items-center justify-center p-4"
            @click.self="showModal = false"
        >
            <div class="w-full max-w-[540px] max-h-[92vh] overflow-auto bg-[var(--white)] border border-[var(--line)] rounded-[20px] p-5 sm:p-6 shadow-2xl">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <div class="cutly-eyebrow">NUEVA RESERVACIÓN</div>
                        <h2 class="font-display font-extrabold text-lg text-[var(--ink)] mt-1">
                            {{ bookStep === 3 ? 'Cita confirmada' : 'Reserva tu cita' }}
                        </h2>
                    </div>
                    <button
                        type="button"
                        class="w-8 h-8 rounded-full bg-[var(--soft)] text-[var(--ink)] grid place-items-center cursor-pointer"
                        @click="showModal = false"
                    >
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <!-- Barra de progreso de 3 pasos -->
                <div class="flex gap-1.5 mb-4">
                    <span class="h-1 flex-1 rounded-full bg-[#a8df5a]"></span>
                    <span class="h-1 flex-1 rounded-full" :class="bookStep >= 2 ? 'bg-[#a8df5a]' : 'bg-[var(--line)]'"></span>
                    <span class="h-1 flex-1 rounded-full" :class="bookStep >= 3 ? 'bg-[#a8df5a]' : 'bg-[var(--line)]'"></span>
                </div>

                <!-- Paso 1 -->
                <template v-if="bookStep === 1">
                    <div class="mb-3.5">
                        <label class="block text-[11px] font-extrabold text-[var(--ink)] mb-1.5">Servicio</label>
                        <select
                            v-model="form.service_name"
                            class="w-full p-3 border border-[var(--line)] rounded-[11px] bg-[var(--white)] text-[var(--ink)] text-xs outline-none"
                        >
                            <option v-for="srv in services" :key="srv.name" :value="srv.name">
                                {{ srv.name }}
                            </option>
                        </select>
                    </div>

                    <div class="cutly-summary">
                        <b>{{ shop.name }}</b><br />
                        {{ shop.barber_name }} · <i class="fa-solid fa-star text-[#e9b84d]"></i> 4.9<br />
                        {{ selectedService?.duration || 40 }} minutos · <b>${{ selectedService?.price || 150 }}</b>
                    </div>

                    <div class="mb-4">
                        <label class="block text-[11px] font-extrabold text-[var(--ink)] mb-1.5">Elige una fecha</label>
                        <div class="grid grid-cols-7 gap-1.5">
                            <button
                                v-for="d in next7Days"
                                :key="d.iso"
                                type="button"
                                :class="
                                    form.date === d.iso
                                        ? 'bg-[var(--dark)] text-white border-[var(--dark)]'
                                        : 'bg-[var(--white)] text-[var(--muted)] border-[var(--line)]'
                                "
                                class="border rounded-[10px] py-2 px-1 text-center cursor-pointer transition"
                                @click="form.date = d.iso; form.time = ''"
                            >
                                <small class="block text-[9px] uppercase mb-1">{{ d.weekday }}</small>
                                <b class="text-xs">{{ d.day }}</b>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-extrabold text-[var(--ink)] mb-1.5">
                            Horarios disponibles · {{ prettyDate(form.date) }}
                        </label>
                        <div class="grid grid-cols-3 sm:grid-cols-4 gap-2">
                            <button
                                v-for="slot in baseSlots"
                                :key="slot"
                                type="button"
                                :disabled="occupiedForDate.includes(slot)"
                                :class="
                                    occupiedForDate.includes(slot)
                                        ? 'bg-[var(--soft)] text-[var(--muted)]/45 line-through cursor-not-allowed border-[var(--line)]'
                                        : form.time === slot
                                          ? 'bg-[#eff9e3] dark:bg-[#2b3a22] border-[#a7dc61] text-[#4f711f] dark:text-[#d5f5a9]'
                                          : 'bg-[var(--white)] border-[var(--line)] text-[var(--ink)] cursor-pointer'
                                "
                                class="py-2.5 px-1 border rounded-[9px] text-[11px] font-extrabold transition"
                                @click="form.time = slot"
                            >
                                {{ slot }}
                            </button>
                        </div>
                    </div>
                </template>

                <!-- Paso 2 -->
                <template v-else-if="bookStep === 2">
                    <div class="cutly-summary">
                        <b>Resumen de tu reservación</b><br />
                        {{ shop.name }} · {{ shop.barber_name }}<br />
                        {{ form.service_name }}<br />
                        {{ prettyDate(form.date) }} · {{ form.time }}<br />
                        <b>Total: ${{ selectedService?.price || 150 }}</b>
                    </div>

                    <div class="mb-3">
                        <label class="block text-[11px] font-extrabold text-[var(--ink)] mb-1.5">Nombre del cliente</label>
                        <input
                            v-model="form.client_name"
                            type="text"
                            class="w-full p-3 border border-[var(--line)] rounded-[11px] bg-[var(--white)] text-[var(--ink)] text-xs outline-none"
                        />
                    </div>

                    <div class="mb-2">
                        <label class="block text-[11px] font-extrabold text-[var(--ink)] mb-1.5">Nota para el barbero (opcional)</label>
                        <textarea
                            v-model="form.note"
                            rows="2"
                            placeholder="¿Hay algo que deba saber el barbero?"
                            class="w-full p-3 border border-[var(--line)] rounded-[11px] bg-[var(--white)] text-[var(--ink)] text-xs outline-none"
                        ></textarea>
                    </div>
                    <p v-if="form.errors.time" class="text-xs text-[var(--red)] mt-1">{{ form.errors.time }}</p>
                </template>

                <!-- Paso 3 -->
                <template v-else>
                    <div class="text-center py-6 text-xs text-[var(--muted)]">
                        <i class="fa-solid fa-circle-check text-3xl text-[#83b832] block mb-2.5"></i>
                        <b class="block text-sm text-[var(--ink)] mb-1">¡Reservación confirmada!</b>
                        Tu cita ya aparece en Mis reservaciones.
                    </div>
                    <div class="cutly-summary">
                        <b>{{ shop.name }}</b><br />
                        {{ form.service_name }} · {{ prettyDate(form.date) }} · {{ form.time }}
                    </div>
                </template>

                <!-- Acciones del modal -->
                <div class="flex justify-end gap-2 mt-5">
                    <template v-if="bookStep === 3">
                        <Link href="/client/appointments" class="cutly-btn primary">
                            Ver mis reservaciones
                        </Link>
                    </template>
                    <template v-else>
                        <button
                            type="button"
                            class="cutly-btn light"
                            @click="bookStep === 1 ? (showModal = false) : (bookStep = 1)"
                        >
                            {{ bookStep === 1 ? 'Cancelar' : 'Atrás' }}
                        </button>
                        <button
                            type="button"
                            class="cutly-btn primary"
                            :disabled="(bookStep === 1 && !form.time) || form.processing"
                            @click="bookStep === 1 ? nextStep() : submitBooking()"
                        >
                            <span>{{ bookStep === 1 ? 'Continuar' : form.processing ? 'Guardando...' : 'Confirmar reservación' }}</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </button>
                    </template>
                </div>
            </div>
        </div>
    </div>
</template>