<script setup>
import { onMounted, ref } from 'vue';

const isDark = ref(false);

onMounted(() => {
    isDark.value = localStorage.getItem('cutly_theme') === 'dark';
    document.body.classList.toggle('dark-mode', isDark.value);
});

function toggleTheme() {
    isDark.value = !isDark.value;
    localStorage.setItem('cutly_theme', isDark.value ? 'dark' : 'light');
    document.body.classList.toggle('dark-mode', isDark.value);
}
</script>

<template>
    <div class="min-h-screen grid lg:grid-cols-[1.05fr_0.95fr] bg-[var(--white)]">
        <aside class="hidden lg:flex flex-col justify-between bg-[#20271d] text-white p-12 relative overflow-hidden">
            <div class="flex items-center gap-3 font-display font-extrabold text-2xl tracking-tight">
                <span class="w-9 h-9 rounded-xl bg-[#b9f36a] text-[#24301b] grid place-items-center text-base">
                    <i class="fa-solid fa-scissors"></i>
                </span>
                <span>cutly<span class="text-[#b9f36a]">.</span></span>
            </div>

            <div class="max-w-lg my-auto space-y-6">
                <div class="text-[10px] font-black tracking-[1.5px] uppercase text-[#b9f36a]">
                    TU ESTILO, A TU TIEMPO
                </div>
                <h1 class="font-display font-extrabold text-5xl xl:text-6xl leading-[1.05] tracking-tight">
                    Un buen corte.<br>Sin esperas.
                </h1>
                <p class="text-[#c2cbbb] text-sm leading-relaxed max-w-md">
                    Descubre barberías, encuentra tu horario ideal y reserva en unos cuantos pasos. Todo organizado en un solo lugar.
                </p>
                <div class="flex items-center gap-3.5 text-xs text-[#dce5d4] pt-2">
                    <span class="w-10 h-10 rounded-xl bg-white/10 text-[#b9f36a] grid place-items-center shrink-0">
                        <i class="fa-regular fa-calendar-check"></i>
                    </span>
                    <span><strong class="block">Reserva cuando quieras</strong><small class="text-[#a4af9b]">Consulta disponibilidad en tiempo real.</small></span>
                </div>
            </div>

            <div class="text-[10px] text-[#899582]">
                © 2026 CUTLY · LARAVEL + VUE
            </div>
        </aside>

        <main class="relative flex items-center justify-center p-6 sm:p-10 bg-[var(--bg)]">
            <button
                type="button"
                @click="toggleTheme"
                class="absolute top-5 right-5 w-10 h-10 rounded-full bg-[var(--white)] border border-[var(--line)] text-[var(--ink)] grid place-items-center"
                title="Cambiar tema"
            >
                <i :class="isDark ? 'fa-solid fa-sun' : 'fa-solid fa-moon'"></i>
            </button>

            <div class="w-full max-w-[420px]">
                <slot />
            </div>
        </main>
    </div>
</template>