<template>
    <section dir="rtl" class="min-h-screen bg-[#fff2f4] pb-28 text-[#583342]">
        <div class="mx-auto grid w-full max-w-6xl gap-5 px-4 py-5 sm:px-6 lg:grid-cols-[0.85fr_1.15fr]">
            <PageHeader title="كيف أعتني بنفسي؟" @back="$emit('back')" />

            <MhmCard>
                <article class="rounded-3xl bg-gradient-to-l from-[#ffcad4] to-[#ffe8dc] p-5 shadow-[0_12px_28px_rgba(196,80,115,0.14)]">
                    <p class="text-sm font-black text-[#9f2f58]">نصيحة اليوم</p>
                    <p class="mt-2 text-base font-bold leading-8 text-[#583342]">
                        غيّري الفوطة بانتظام واغسلي يديكِ قبل وبعد التغيير.
                    </p>
                </article>
            </MhmCard>

            <MhmCard title="نصائح العناية">
                <div class="grid gap-3 sm:grid-cols-2">
                    <article v-for="tip in careTips" :key="tip.title" class="rounded-3xl bg-[#fff7f8] p-4">
                        <span class="text-3xl">{{ tip.icon }}</span>
                        <h2 class="mt-3 text-base font-black text-[#9f2f58]">{{ tip.title }}</h2>
                        <p class="mt-2 text-sm font-bold leading-7 text-[#76535f]">{{ tip.description }}</p>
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
import { careTips } from './mhm/data';

defineEmits(['back', 'navigate']);
</script>
