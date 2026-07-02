<template>
    <nav class="sw-media-tabs" aria-label="تبويبات المحتوى">
        <button
            v-for="tab in tabs"
            :key="tab.key"
            type="button"
            :class="{ active: activeTab === tab.key }"
            @click="$emit('select', tab.key)"
        >
            <span aria-hidden="true">{{ tab.icon }}</span>
            {{ tab.label }}
        </button>
    </nav>
</template>

<script setup>
defineProps({
    tabs: {
        type: Array,
        required: true,
    },
    activeTab: {
        type: String,
        required: true,
    },
});

defineEmits(['select']);
</script>
