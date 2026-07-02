<template>
    <article class="rounded-[1.7rem] bg-white p-4 shadow-[0_16px_38px_rgba(196,80,115,0.13)]">
        <p class="text-sm font-bold text-[#a36b7c]">السؤال {{ index + 1 }}</p>
        <h2 class="mt-2 text-xl font-black leading-9 text-[#9f2f58]">{{ question.question }}</h2>

        <div class="mt-5 grid grid-cols-2 gap-3">
            <button
                v-for="option in question.options"
                :key="option"
                type="button"
                class="rounded-2xl bg-[#fff2f4] px-4 py-3 text-sm font-black text-[#c85073] shadow-sm transition hover:-translate-y-0.5 hover:bg-[#ffe3e8]"
                :class="{ 'ring-2 ring-[#c85073]': selected === option }"
                @click="selected = option"
            >
                {{ option }}
            </button>
        </div>

        <section v-if="selected" class="mt-4 rounded-3xl p-4" :class="isCorrect ? 'bg-[#effff7]' : 'bg-[#fff1f1]'">
            <h3 class="text-base font-black" :class="isCorrect ? 'text-[#178b57]' : 'text-[#c53030]'">
                {{ isCorrect ? '✅ صحيح! أحسنتِ' : '❌ هذه خرافة' }}
            </h3>
            <p class="mt-2 text-sm font-semibold leading-7 text-[#76535f]">{{ question.explanation }}</p>
        </section>
    </article>
</template>

<script setup>
import { computed, ref } from 'vue';

const props = defineProps({
    question: {
        type: Object,
        required: true,
    },
    index: {
        type: Number,
        required: true,
    },
});

const selected = ref('');
const isCorrect = computed(() => selected.value === props.question.correctAnswer);
</script>
