<template>
    <div v-if="open" class="fixed inset-0 z-40 grid place-items-center bg-[#583342]/35 p-4" @click.self="$emit('close')">
        <section class="w-full max-w-md rounded-[1.7rem] bg-white p-5 shadow-[0_24px_60px_rgba(88,51,66,0.22)]">
            <div class="mb-4 flex items-center justify-between gap-3">
                <h2 class="text-xl font-black text-[#9f2f58]">🔒 شرح الألوان</h2>
                <button type="button" class="h-10 w-10 rounded-full bg-[#fff2f4] text-lg font-black text-[#c85073]" aria-label="إغلاق" @click="$emit('close')">
                    ×
                </button>
            </div>

            <div class="grid gap-3">
                <div v-for="item in legendItems" :key="item.title" class="flex items-start gap-3 rounded-2xl bg-[#fff7f8] p-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-xl" :class="item.color">
                        {{ item.icon }}
                    </span>
                    <p class="text-sm font-bold leading-7 text-[#76535f]">
                        <strong class="text-[#9f2f58]">{{ item.title }}:</strong>
                        {{ item.description }}
                    </p>
                </div>
            </div>
        </section>
    </div>
</template>

<script setup>
import { legendItems } from '../data';

defineProps({
    open: {
        type: Boolean,
        required: true,
    },
});

defineEmits(['close']);
</script>
