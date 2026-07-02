<template>
    <div>
        <div class="mb-4 flex items-center justify-between">
            <slot name="action"></slot>
            <h3 class="text-lg font-black text-[#9f2f58]">مايو 2024</h3>
        </div>

        <div class="grid grid-cols-7 gap-2 text-center">
            <span v-for="day in weekDays" :key="day" class="text-xs font-black text-[#a36b7c]">
                {{ day }}
            </span>
            <button
                v-for="day in calendarDays"
                :key="day.day"
                type="button"
                class="relative flex aspect-square items-center justify-center rounded-2xl text-sm font-black transition hover:-translate-y-0.5"
                :class="calendarClass(day)"
                :aria-label="`اليوم ${day.day}`"
            >
                <span>{{ day.day }}</span>
                <span v-if="day.type === 'period'" class="absolute bottom-1 text-[0.65rem]">🩸</span>
                <span v-if="day.type === 'pre'" class="absolute bottom-1 text-[0.65rem]">🌫️</span>
                <span v-if="day.type === 'ovulation'" class="absolute bottom-1 text-[0.65rem]">🌸</span>
            </button>
        </div>
    </div>
</template>

<script setup>
import { calendarDays, weekDays } from '../data';

function calendarClass(day) {
    const classes = [];

    if (day.type === 'period') classes.push('bg-[#ffc9d5] text-[#9f2f58] shadow-sm');
    if (day.type === 'pre') classes.push('bg-[#eceff2] text-[#697586]');
    if (day.type === 'ovulation') classes.push('bg-[#fff0f6] text-[#c85073] shadow-sm');
    if (day.type === 'normal') classes.push('bg-white text-[#76535f] ring-1 ring-[#f4d9df]');
    if (day.current) classes.push('ring-2 ring-[#c85073] ring-offset-2 ring-offset-white');

    return classes.join(' ');
}
</script>
