<template>
    <article class="sw-water-image-card">
        <div class="sw-water-card-copy">
            <h3>{{ image.title }}</h3>
            <button type="button" class="sw-water-details-button" @click="$emit('details', image)">
                <span aria-hidden="true">‹</span>
                عرض التفاصيل
            </button>
        </div>
        <figure class="sw-water-card-figure">
            <img :src="image.src" :alt="image.title">
        </figure>
    </article>
</template>

<script setup>
defineProps({
    image: {
        type: Object,
        required: true,
    },
});

defineEmits(['details']);
</script>
