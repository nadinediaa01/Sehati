<template>
    <header class="lg:col-span-2">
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

        <div class="rounded-[1.7rem] bg-gradient-to-l from-[#ffe3e8] to-[#fff7f8] p-5 text-center shadow-[0_16px_38px_rgba(196,80,115,0.13)]">
            <h1 class="text-3xl font-black text-[#9f2f58]">{{ title }}</h1>
        </div>
    </header>
</template>

<script setup>
defineProps({
    title: {
        type: String,
        required: true,
    },
});

defineEmits(['back']);
</script>
