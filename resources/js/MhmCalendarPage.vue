<template>
    <section dir="rtl" class="min-h-screen bg-[#fff2f4] pb-28 text-[#583342]">
        <div class="mx-auto grid w-full max-w-6xl gap-5 px-4 py-5 sm:px-6 lg:grid-cols-[1.1fr_0.9fr]">
            <PageHeader title="تقويم الدورة" @back="$emit('back')" />

            <MhmCard class="lg:col-span-1" title="تقويم الدورة">
                <template #action>
                    <button type="button" class="rounded-full bg-[#fff2f4] px-4 py-2 text-xs font-black text-[#c85073]" @click="showLegend = true">
                        شرح الألوان
                    </button>
                </template>
                <MhmCalendar />
            </MhmCard>

            <div class="grid gap-5">
                <MhmCard title="مرحلتك الحالية">
                    <div class="rounded-3xl bg-gradient-to-l from-[#ffcad4] to-[#ffe8dc] p-5">
                        <p class="text-3xl">🌸</p>
                        <h2 class="mt-2 text-xl font-black text-[#9f2f58]">مرحلة التبويض</h2>
                        <p class="mt-2 text-sm font-bold leading-7 text-[#76535f]">
                            قد تلاحظين زيادة في الطاقة أو تغيرات بسيطة في الجسم.
                        </p>
                    </div>
                </MhmCard>

                <MhmCard title="ملخص سريع">
                    <div class="grid gap-3">
                        <p class="rounded-2xl bg-[#fff7f8] p-3 text-sm font-bold text-[#76535f]">اليوم الحالي: اليوم 12</p>
                        <p class="rounded-2xl bg-[#fff7f8] p-3 text-sm font-bold text-[#76535f]">أيام الدورة: 1-5 مايو</p>
                        <p class="rounded-2xl bg-[#fff7f8] p-3 text-sm font-bold text-[#76535f]">أيام ما قبل الدورة: 9-11 مايو</p>
                    </div>
                </MhmCard>
            </div>
        </div>

        <MhmLegendModal :open="showLegend" @close="showLegend = false" />
        <MhmBottomNav @navigate="$emit('navigate', $event)" />
    </section>
</template>

<script setup>
import { ref } from 'vue';
import MhmBottomNav from './mhm/components/MhmBottomNav.vue';
import MhmCalendar from './mhm/components/MhmCalendar.vue';
import MhmCard from './mhm/components/MhmCard.vue';
import MhmLegendModal from './mhm/components/MhmLegendModal.vue';
import PageHeader from './mhm/components/PageHeader.vue';

defineEmits(['back', 'navigate']);

const showLegend = ref(false);
</script>
