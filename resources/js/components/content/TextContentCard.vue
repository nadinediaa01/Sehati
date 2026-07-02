<template>
    <button type="button" class="sw-text-card" @click="$emit('open', article)">
        <h3>{{ article.title }}</h3>
        <p>{{ excerpt }}</p>
        <span class="sw-text-read-more">
            <span aria-hidden="true">‹</span>
            اضغط لقراءة المزيد
        </span>
    </button>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    article: {
        type: Object,
        required: true,
    },
});

defineEmits(['open']);

const excerpt = computed(() => props.article.content.split(/\s+/).slice(0, 24).join(' '));
</script>
