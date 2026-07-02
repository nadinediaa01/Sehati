<template>
    <section dir="rtl" class="min-h-screen bg-[#fff2f4] pb-28 text-[#583342]">
        <div class="mx-auto grid w-full max-w-6xl gap-5 px-4 py-5 sm:px-6">
            <PageHeader title="خرافة أم حقيقة؟" @back="$emit('back')" />

            <div class="grid gap-4 lg:grid-cols-2">
                <MhmQuizCard v-for="(question, index) in quizQuestions" :key="question.question" :question="question" :index="index" />
            </div>
        </div>

        <MhmBottomNav @navigate="$emit('navigate', $event)" />
    </section>
</template>

<script setup>
import MhmBottomNav from './mhm/components/MhmBottomNav.vue';
import MhmQuizCard from './mhm/components/MhmQuizCard.vue';
import PageHeader from './mhm/components/PageHeader.vue';
import { quizQuestions } from './mhm/data';

defineEmits(['back', 'navigate']);
</script>
