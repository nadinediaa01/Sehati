<template>
    <section dir="rtl" class="min-h-screen bg-[#fff2f4] pb-28 text-[#583342]">
        <div class="mx-auto grid w-full max-w-6xl gap-5 px-4 py-5 sm:px-6 lg:grid-cols-[1fr_0.9fr]">
            <PageHeader title="رحلتي الصحية" @back="$emit('back')" />

            <MhmCard title="تقدّمك">
                <div class="grid gap-3 sm:grid-cols-2">
                    <article v-for="stat in journeyStats" :key="stat.label" class="rounded-3xl bg-[#fff7f8] p-4">
                        <span class="text-3xl">{{ stat.icon }}</span>
                        <p class="mt-3 text-2xl font-black text-[#9f2f58]">{{ stat.value }}</p>
                        <p class="mt-1 text-sm font-bold text-[#76535f]">{{ stat.label }}</p>
                    </article>
                </div>
            </MhmCard>

            <MhmCard title="الأوسمة المكتسبة">
                <div class="grid gap-3">
                    <span v-for="badge in journeyBadges" :key="badge" class="rounded-3xl bg-[#fff7f8] p-4 text-base font-black text-[#9f2f58]">
                        {{ badge }}
                    </span>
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
import { journeyBadges, journeyStats } from './mhm/data';

defineEmits(['back', 'navigate']);
</script>
