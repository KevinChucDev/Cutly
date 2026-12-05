<!-- resources/js/Pages/Barber/Dashboard.vue -->
<script setup>
defineProps({
    shop: { type: Object, default: null },
    todayCount: { type: Number, default: 0 },
    pendingCount: { type: Number, default: 0 },
});
</script>

<template>
    <div>
        <div class="text-[10px] font-black tracking-[1.5px] uppercase text-[#5e842d] dark:text-[#b9f36a]">
            PANEL DEL BARBERO
        </div>
        <h1 class="font-display font-extrabold text-2xl sm:text-3xl tracking-tight text-foreground mt-1 mb-5">
            {{ shop?.name || 'Mi barbería' }}
        </h1>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <div class="bg-card border border-border rounded-2xl p-4">
                <span class="text-[11px] font-bold text-muted-foreground">Citas de hoy</span>
                <strong class="block font-display font-extrabold text-2xl text-foreground mt-2">
                    {{ todayCount }}
                </strong>
            </div>

            <div class="bg-card border border-border rounded-2xl p-4">
                <span class="text-[11px] font-bold text-muted-foreground">Pendientes</span>
                <strong class="block font-display font-extrabold text-2xl text-foreground mt-2">
                    {{ pendingCount }}
                </strong>
            </div>
        </div>
    </div>
</template>