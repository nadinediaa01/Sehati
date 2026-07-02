<template>
    <section class="overflow-hidden rounded-[2rem] bg-gradient-to-br from-[#ffe3e8] via-[#fff7f8] to-[#ffe9dd] p-5 text-center shadow-[0_18px_45px_rgba(196,80,115,0.18)] sm:p-7">
        <div class="mx-auto max-w-2xl">
            <h1 class="mt-2 text-3xl font-black leading-tight text-[#9f2f58] sm:text-4xl">
                دورة صحية – أنا أفهم جسمي
            </h1>
            <p class="mx-auto mt-3 max-w-xl text-sm font-semibold leading-7 text-[#76535f] sm:text-base">
                مساحة آمنة لفهم الدورة الشهرية والعناية بالجسم بطريقة بسيطة وصحية
            </p>
        </div>

        <div class="relative mx-auto mt-6 grid max-w-3xl place-items-center">
            <div class="flex h-56 w-56 items-center justify-center overflow-hidden rounded-full bg-[#fffafb] shadow-[inset_0_0_0_14px_rgba(255,255,255,0.72),0_18px_38px_rgba(196,80,115,0.16)] sm:h-64 sm:w-64">
                <img class="h-full w-full object-cover" :src="imagePath" alt="فتاة هادئة تحمل مشروباً دافئاً">
            </div>

            <span
                v-for="phase in phases"
                :key="phase.label"
                class="absolute rounded-full bg-white/95 px-3 py-2 text-xs font-black text-[#9f2f58] shadow-[0_12px_28px_rgba(196,80,115,0.16)] sm:text-sm"
                :class="phase.position"
            >
                {{ phase.icon }} {{ phase.label }}
            </span>
        </div>

        <article class="mx-auto mt-6 max-w-md rounded-3xl bg-white p-4 text-center shadow-[0_14px_34px_rgba(196,80,115,0.14)]">
            <p class="text-sm font-bold text-[#76535f]">اليوم من دورتك: اليوم 12</p>
            <h2 class="mt-1 text-lg font-black text-[#c85073]">🌸 أنتِ الآن في مرحلة التبويض</h2>
        </article>
    </section>
</template>

<script setup>
import { mhmImagePath, phases } from '../data';

const imagePath = mhmImagePath;
</script>
