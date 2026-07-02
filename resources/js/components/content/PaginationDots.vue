<template>
    <div class="sw-dots" aria-label="نقاط تمرير المحتوى">
        <button
            v-for="tab in tabs"
            :key="`${tab.key}-dot`"
            type="button"
            :class="{ active: activeTab === tab.key }"
            :aria-label="tab.label"
            @click="$emit('select', tab.key)"
        ></button>
    </div>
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
