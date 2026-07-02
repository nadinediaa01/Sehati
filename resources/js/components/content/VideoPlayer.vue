<template>
    <transition name="sw-video-viewer">
        <section
            v-if="video"
            class="sw-video-viewer"
            aria-label="مشغل الفيديو"
            @click.self="$emit('close')"
        >
            <article class="sw-video-viewer-card">
                <header>
                    <button type="button" @click="$emit('close')">رجوع</button>
                    <h2>{{ video.title }}</h2>
                </header>

                <video
                    v-if="video.src"
                    :src="video.src"
                    :poster="video.thumbnail"
                    controls
                    playsinline
                ></video>
            </article>
        </section>
    </transition>
</template>

<script setup>
defineProps({
    video: {
        type: Object,
        default: null,
    },
});

defineEmits(['close']);
</script>
