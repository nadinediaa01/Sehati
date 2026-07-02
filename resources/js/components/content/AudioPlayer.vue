<template>
    <div class="sw-audio-player">
        <audio
            ref="audioElement"
            :src="audio.src"
            preload="metadata"
            @loadedmetadata="handleLoadedMetadata"
            @timeupdate="handleTimeUpdate"
            @ended="handleEnded"
        ></audio>

        <button type="button" class="sw-audio-play-button" :aria-label="isPlaying ? 'إيقاف التسجيل' : 'تشغيل التسجيل'" @click="togglePlayback">
            {{ isPlaying ? 'Ⅱ' : '▶' }}
        </button>

        <WaveformPlayer :progress="progress" @seek="seekTo" />

        <time>{{ formattedDuration }}</time>
    </div>
</template>

<script setup>
import { computed, ref, watch } from 'vue';
import WaveformPlayer from './WaveformPlayer.vue';

const props = defineProps({
    audio: {
        type: Object,
        required: true,
    },
    activeAudioId: {
        type: String,
        default: '',
    },
});

const emit = defineEmits(['play', 'pause']);

const audioElement = ref(null);
const currentTime = ref(0);
const duration = ref(0);
const isPlaying = ref(false);

const progress = computed(() => duration.value ? (currentTime.value / duration.value) * 100 : 0);
const formattedDuration = computed(() => formatTime(duration.value || props.audio.duration || 0));

watch(() => props.activeAudioId, (activeId) => {
    if (activeId !== props.audio.id && isPlaying.value) {
        pauseAudio();
    }
});

async function togglePlayback() {
    if (isPlaying.value) {
        pauseAudio();
        emit('pause', props.audio.id);
        return;
    }

    await playAudio();
}

async function playFromAction() {
    if (isPlaying.value) {
        return;
    }

    await playAudio();
}

async function playAudio() {
    emit('play', props.audio.id);

    try {
        await audioElement.value?.play();
        isPlaying.value = true;
    } catch {
        isPlaying.value = false;
    }
}

defineExpose({ playFromAction });

function pauseAudio() {
    audioElement.value?.pause();
    isPlaying.value = false;
}

function seekTo(ratio) {
    if (!audioElement.value || !duration.value) {
        return;
    }

    audioElement.value.currentTime = duration.value * ratio;
}

function handleLoadedMetadata() {
    duration.value = audioElement.value?.duration || 0;
}

function handleTimeUpdate() {
    currentTime.value = audioElement.value?.currentTime || 0;
}

function handleEnded() {
    isPlaying.value = false;
    currentTime.value = 0;
    emit('pause', props.audio.id);
}

function formatTime(seconds) {
    const safeSeconds = Number.isFinite(seconds) ? Math.max(0, Math.round(seconds)) : 0;
    const minutes = Math.floor(safeSeconds / 60);
    const remainingSeconds = String(safeSeconds % 60).padStart(2, '0');

    return `${minutes}:${remainingSeconds}`;
}
</script>
