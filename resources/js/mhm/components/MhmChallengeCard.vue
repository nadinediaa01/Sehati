<template>
    <article class="rounded-3xl border border-[#f7d4dd] bg-[#fffafb] p-4 shadow-[0_10px_24px_rgba(196,80,115,0.08)]">
        <div class="flex items-start justify-between gap-3">
            <span class="text-2xl">{{ challenge.icon }}</span>
            <label class="flex h-8 w-8 items-center justify-center rounded-full bg-[#e7fff4] text-sm font-black text-[#1f9d68]">
                <input v-model="checked" type="checkbox" class="sr-only">
                ✓
            </label>
        </div>
        <h3 class="mt-3 text-sm font-black leading-6 text-[#9f2f58]">{{ challenge.title }}</h3>
        <div class="mt-3 flex items-center justify-between gap-2">
            <p class="text-xs font-black text-[#d56a88]">+{{ challenge.points }} نقاط</p>
            <span v-if="checked" class="rounded-full bg-[#e7fff4] px-2 py-1 text-xs font-black text-[#1f9d68]">أحسنتِ</span>
        </div>
    </article>
</template>

<script setup>
import { ref } from 'vue';

const props = defineProps({
    challenge: {
        type: Object,
        required: true,
    },
});

const checked = ref(props.challenge.completed);
</script>
