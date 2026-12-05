<script setup>
import { computed, ref } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    shops: { type: Array, default: () => [] },
});

const query = ref('');
const sortBy = ref('featured');

const filteredShops = computed(() => {
    const q = query.value.trim().toLowerCase();
    const list = props.shops.filter((b) =>
        `${b.name || ''} ${b.barber_name || ''} ${b.location || ''}`.toLowerCase().includes(q)
    );

    if (sortBy.value === 'rating') {
        return [...list].sort((a, b) => Number(b.rating || 4.9) - Number(a.rating || 4.9));
    }
    return list;
});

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
                <div class="cutly-eyebrow">DESCUBRE TU PRÓXIMO CORTE</div>
                <h1>Explora barberías</h1>
                <p>Selecciona una barbería para consultar servicios y horarios disponibles.</p>
            </div>
        </div>

        <div class="flex gap-2.5 mb-4 flex-wrap items-center">
            <div class="relative flex-1 min-w-[220px]">
                <i
                    class="fa-solid fa-magnifying-glass text-[#9ba494] text-xs pointer-events-none"
                    style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%);"
                ></i>
                <input
                    v-model="query"
                    type="text"
                    placeholder="Buscar por barbería o barbero..."
                    style="padding-left: 38px; padding-right: 14px;"
                    class="w-full py-3 border border-[var(--line)] rounded-[10px] bg-[var(--white)] text-[var(--ink)] outline-none text-xs focus:border-[#a5d95d]"
                />
            </div>

            <select
                v-model="sortBy"
                class="px-3.5 py-3 border border-[var(--line)] rounded-[10px] bg-[var(--white)] text-[var(--ink)] text-xs font-semibold outline-none"
            >
                <option value="featured">Recomendadas</option>
                <option value="rating">Mejor valoradas</option>
            </select>
        </div>

        <div
            v-if="filteredShops.length"
            class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5"
        >
            <article
                v-for="(shop, idx) in filteredShops"
                :key="shop.id"
                class="cutly-shop-card overflow-hidden flex flex-col justify-between"
            >
                <div>
                    <div
                        class="relative grid place-items-center text-[#c7f47c] text-[38px]"
                        style="height: 125px; background: linear-gradient(135deg, #242b20, #5a694b);"
                    >
                        <i class="fa-solid fa-scissors"></i>
                        <span
                            class="absolute bottom-2.5 left-3 bg-white/15 backdrop-blur-md border border-white/25 text-white px-2.5 py-1 rounded-full text-[10px] font-bold"
                        >
                            <i class="fa-solid fa-star text-[#f3c75b]"></i>
                            {{ idx === 0 ? '4.9 (48)' : idx === 1 ? '4.8 (32)' : '5.0 (12)' }}
                        </span>
                    </div>

                    <div class="p-3.5">
                        <div class="flex gap-2.5 items-center mb-3">
                            <div class="cutly-person">{{ initials(shop.name) }}</div>
                            <div class="min-w-0">
                                <h3 class="font-display font-extrabold text-[13px] text-[var(--ink)] truncate m-0">
                                    {{ shop.name }}
                                </h3>
                                <p class="text-[10px] text-[var(--muted)] truncate mt-1 m-0">
                                    <i class="fa-solid fa-location-dot"></i> {{ shop.location }}
                                </p>
                            </div>
                        </div>

                        <div class="flex justify-between text-[10px] text-[var(--muted)] mb-3">
                            <span>{{ shop.barber_name }}</span>
                            <span>{{ shop.services?.length || 3 }} servicios</span>
                        </div>
                    </div>
                </div>

                <div class="px-3.5 pb-3.5">
                    <Link :href="`/client/shops/${shop.id}`" class="cutly-btn primary w-full">
                        <span>Ver barbería</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </Link>
                </div>
            </article>
        </div>

        <div v-else class="cutly-panel text-center py-10 text-xs text-[var(--muted)]">
            No encontramos barberías.
        </div>
    </div>
</template>