<template>
    <button
        type="button"
        class="sw-audio-waveform"
        :aria-label="`الانتقال داخل التسجيل إلى ${Math.round(progress)}%`"
        @click="handleSeek"
    >
        <span
            v-for="(bar, index) in bars"
            :key="`${bar}-${index}`"
            :style="{ height: `${bar}px` }"
            :class="{ active: index <= activeBarIndex }"
        ></span>
    </button>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    progress: {
        type: Number,
        default: 0,
    },
});

const emit = defineEmits(['seek']);

const bars = [8, 14, 10, 22, 16, 28, 34, 18, 30, 24, 36, 20, 14, 26, 18, 10, 22, 12, 8, 16, 24, 14, 10, 18, 12, 8];

const activeBarIndex = computed(() => Math.round((Math.min(100, Math.max(0, props.progress)) / 100) * (bars.length - 1)));

function handleSeek(event) {
    const bounds = event.currentTarget.getBoundingClientRect();
    const x = event.clientX - bounds.left;
    const ratio = Math.min(1, Math.max(0, x / bounds.width));

    emit('seek', ratio);
}
</script>
