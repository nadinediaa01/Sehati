<template>
    <section dir="rtl" class="min-h-screen bg-[#fff2f4] pb-28 text-[#583342]">
        <div class="mx-auto grid w-full max-w-6xl gap-5 px-4 py-5 sm:px-6">
            <header>
                <button
                    type="button"
                    class="mb-4 inline-flex h-11 w-11 items-center justify-center rounded-full bg-white text-[#c85073] shadow-[0_12px_28px_rgba(196,80,115,0.16)] transition hover:-translate-y-0.5 hover:bg-[#fff7f8]"
                    aria-label="الرجوع للصفحة السابقة"
                    @click="$emit('back')"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 18 15 12 9 6" />
                    </svg>
                </button>

                <MhmHero />
            </header>

            <MhmCard title="اختاري وجهتك">
                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    <RouterLink
                        v-for="item in quickLinks"
                        :key="item.title"
                        :to="item.to"
                        class="rounded-3xl bg-[#fff7f8] p-4 shadow-[0_10px_24px_rgba(196,80,115,0.09)] transition hover:-translate-y-1 hover:bg-white"
                    >
                        <span class="text-3xl">{{ item.icon }}</span>
                        <h2 class="mt-3 text-base font-black text-[#9f2f58]">{{ item.title }}</h2>
                        <p class="mt-2 text-sm font-semibold leading-7 text-[#76535f]">{{ item.description }}</p>
                    </RouterLink>
                </div>
            </MhmCard>
        </div>

        <MhmBottomNav @navigate="$emit('navigate', $event)" />
    </section>
</template>

<script setup>
import MhmBottomNav from './mhm/components/MhmBottomNav.vue';
import MhmCard from './mhm/components/MhmCard.vue';
import MhmHero from './mhm/components/MhmHero.vue';
import { quickLinks } from './mhm/data';

defineEmits(['back', 'navigate']);
</script>
