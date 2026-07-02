<template>
    <section dir="rtl" class="min-h-screen bg-[#fff2f4] pb-28 text-[#583342]">
        <div class="mx-auto grid w-full max-w-6xl gap-5 px-4 py-5 sm:px-6">
            <PageHeader title="اعرفي جسمك" @back="$emit('back')" />

            <MhmCard title="معلومات تساعدك">
                <div class="grid gap-3">
                    <article v-for="card in infoCards" :key="card.title" class="rounded-3xl bg-[#fff7f8] p-5 shadow-[0_10px_24px_rgba(196,80,115,0.1)]">
                        <span class="text-4xl">{{ card.icon }}</span>
                        <h2 class="mt-4 text-lg font-black text-[#9f2f58]">{{ card.title }}</h2>
                        <p class="mt-3 text-sm font-semibold leading-7 text-[#76535f]">{{ card.description }}</p>
                    </article>
                </div>
            </MhmCard>
        </div>

        <MhmBottomNav @navigate="$emit('navigate', $event)" />
    </section>
</template>

<script setup>
import MhmBottomNav from './mhm/components/MhmBottomNav.vue';
import MhmCard from './mhm/components/MhmCard.vue';
import PageHeader from './mhm/components/PageHeader.vue';
import { infoCards } from './mhm/data';

defineEmits(['back', 'navigate']);
</script>
