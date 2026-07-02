<template>
    <section dir="rtl" class="min-h-screen bg-[#fff2f4] pb-28 text-[#583342]">
        <div class="mx-auto grid w-full max-w-6xl gap-5 px-4 py-5 sm:px-6">
            <PageHeader title="تحديات الأسبوع" @back="$emit('back')" />

            <MhmCard title="اختاري تحدياتك">
                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
                    <MhmChallengeCard v-for="challenge in challenges" :key="challenge.title" :challenge="challenge" />
                </div>

                <article class="mt-4 rounded-3xl bg-[#fff2f4] p-5 text-center">
                    <p class="text-base font-black text-[#9f2f58]">إجمالي نقاطك هذا الأسبوع: 50 نقطة</p>
                    <span class="mt-3 inline-flex rounded-full bg-white px-4 py-2 text-sm font-black text-[#c85073] shadow-sm">⭐ أحسنتِ</span>
                </article>
            </MhmCard>
        </div>

        <MhmBottomNav @navigate="$emit('navigate', $event)" />
    </section>
</template>

<script setup>
import MhmBottomNav from './mhm/components/MhmBottomNav.vue';
import MhmCard from './mhm/components/MhmCard.vue';
import MhmChallengeCard from './mhm/components/MhmChallengeCard.vue';
import PageHeader from './mhm/components/PageHeader.vue';
import { challenges } from './mhm/data';

defineEmits(['back', 'navigate']);
</script>
