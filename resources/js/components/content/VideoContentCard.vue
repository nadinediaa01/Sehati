<template>
    <article class="sw-video-card">
        <button type="button" class="sw-video-thumb" @click="$emit('watch', video)">
            <img :src="video.thumbnail" :alt="video.title">
            <span class="sw-video-play" aria-hidden="true">▶</span>
            <time v-if="video.duration">{{ video.duration }}</time>
        </button>

        <div class="sw-video-copy">
            <span class="sw-video-icon" aria-hidden="true">▷</span>
            <h3>{{ video.title }}</h3>
            <p v-if="video.description">{{ video.description }}</p>
            <button type="button" class="sw-video-action" @click="$emit('watch', video)">
                <span aria-hidden="true">‹</span>
                مشاهدة الفيديو
            </button>
        </div>
    </article>
</template>

<script setup>
defineProps({
    video: {
        type: Object,
        required: true,
    },
});

defineEmits(['watch']);
</script>
