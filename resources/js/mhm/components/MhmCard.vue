<template>
    <section class="rounded-[1.7rem] bg-white p-4 shadow-[0_16px_38px_rgba(196,80,115,0.13)] sm:p-5">
        <div v-if="title || $slots.action" class="mb-4 flex items-center justify-between gap-3">
            <h2 v-if="title" class="text-xl font-black text-[#9f2f58]">{{ title }}</h2>
            <slot name="action"></slot>
        </div>
        <slot></slot>
    </section>
</template>

<script setup>
defineProps({
    title: {
        type: String,
        default: '',
    },
});
</script>
