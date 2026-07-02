<template>
    <article
        dir="rtl"
        class="relative grid min-h-[212px] grid-cols-[minmax(0,1fr)_minmax(104px,0.82fr)] items-center overflow-hidden rounded-[28px] border border-[#CCFBF1] bg-gradient-to-br from-[#E8FBF5] via-[#F0FDFA] to-[#EEFCFF] p-4 shadow-[0_16px_38px_rgba(11,31,77,0.08)]"
    >
        <div class="relative z-10 grid gap-3">
            <h2 class="text-[22px] font-black leading-tight text-[#12BFA5]">
                تحدي اليوم
                <span class="inline-grid h-6 w-6 place-items-center rounded-full border-2 border-[#12BFA5] text-sm" aria-hidden="true">◎</span>
            </h2>
            <p class="text-[17px] font-black leading-8 text-[#0B1F4D]">
                اشرب 6 أكواب<br>
                من الماء اليوم
            </p>

            <div class="grid max-w-[172px] grid-cols-6 gap-1" aria-label="4 أكواب ممتلئة من أصل 6">
                <span
                    v-for="cup in challengeProgress"
                    :key="cup.id"
                    class="block h-8 rounded-b-xl rounded-t-md border-2"
                    :class="cup.filled ? 'border-[#0EA5E9] bg-gradient-to-b from-[#A7F3FF_0_32%] to-[#0EA5E9_33%_100%]' : 'border-[#D1D5DB] bg-[#F3F4F6]'"
                ></span>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <span class="mx-auto text-sm font-black text-[#6B7280]">
                    +50 نقطة
                    <b class="inline-grid h-5 w-5 place-items-center rounded-full bg-gradient-to-br from-[#FDE68A] to-[#F59E0B] text-xs text-white" aria-hidden="true">✹</b>
                </span>
                <button
                    type="button"
                    class="min-h-12 rounded-full bg-[#12BFA5] px-6 text-sm font-black text-white shadow-[0_12px_24px_rgba(18,191,165,0.24)] transition active:scale-95"
                    @click="$emit('start')"
                >
                    ابدأ التحدي
                </button>
            </div>
        </div>

        <!-- Expected production asset when available: /assets/images/home/water-drop-bottle-3d.png -->
        <div class="relative z-10 h-[150px] w-[112px] justify-self-center" aria-hidden="true">
            <span class="absolute left-1/2 top-5 h-[92px] w-[68px] -translate-x-1/2 rotate-45 rounded-[54%] bg-gradient-to-br from-[#52D8FF] via-[#0EA5E9] to-[#0877C9] shadow-[0_16px_28px_rgba(14,165,233,0.22)]"></span>
            <span class="absolute left-1/2 top-[56px] z-10 h-1.5 w-8 -translate-x-1/2 -rotate-45 rounded-full border-x-[4px] border-[#08365F]"></span>
            <span class="absolute left-1/2 top-[72px] z-10 h-3 w-6 -translate-x-1/2 -rotate-45 rounded-b-full border-b-[4px] border-[#08365F]"></span>
            <span class="absolute left-1/2 top-2 z-20 h-5 w-16 -translate-x-1/2 -rotate-6 rounded-t-full rounded-b-md bg-gradient-to-br from-[#12BFA5] to-[#7EDDD0]"></span>
            <span class="absolute right-0 top-12 z-20 h-16 w-5 rounded-md border-2 border-white bg-gradient-to-b from-[#D8F8FF_0_30%] to-[#35C8F4_31%_100%] shadow-[0_8px_14px_rgba(14,165,233,0.18)]"></span>
            <span class="absolute left-1 top-4 h-3 w-2 rotate-[-24deg] rounded-full bg-[#35C8F4]/70"></span>
            <span class="absolute right-4 top-1 h-3 w-2 rotate-[28deg] rounded-full bg-[#35C8F4]/70"></span>
        </div>
    </article>
</template>

<script setup>
const challengeProgress = [
    { id: 1, filled: true },
    { id: 2, filled: true },
    { id: 3, filled: true },
    { id: 4, filled: true },
    { id: 5, filled: false },
    { id: 6, filled: false },
];

defineEmits(['start']);
</script>
