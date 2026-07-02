<template>
    <article class="sw-audio-card">
        <div class="sw-audio-card-copy">
            <h3>{{ audio.title }}</h3>
            <p v-if="audio.description">{{ audio.description }}</p>
        </div>

        <figure class="sw-audio-card-figure">
            <img :src="audio.image || '/assets/images/voice1.png'" :alt="audio.title">
        </figure>

        <AudioPlayer
            ref="player"
            :audio="audio"
            :active-audio-id="activeAudioId"
            @play="$emit('play', $event)"
            @pause="$emit('pause', $event)"
        />

        <button v-if="showActionButton" type="button" class="sw-audio-action-button" @click="player?.playFromAction()">
            <span aria-hidden="true">‹</span>
            تشغيل التسجيل
        </button>
    </article>
</template>

<script setup>
import { ref } from 'vue';
import AudioPlayer from './AudioPlayer.vue';

const player = ref(null);

defineProps({
    audio: {
        type: Object,
        required: true,
    },
    activeAudioId: {
        type: String,
        default: '',
    },
    showActionButton: {
        type: Boolean,
        default: true,
    },
});

defineEmits(['play', 'pause']);
</script>
