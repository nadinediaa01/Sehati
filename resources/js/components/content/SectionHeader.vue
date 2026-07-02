<template>
    <div class="sw-content-heading">
        <span aria-hidden="true">{{ icon }}</span>
        <h2 :id="titleId">{{ title }}</h2>
        <p>{{ subtitle }}</p>
    </div>
</template>

<script setup>
defineProps({
    icon: {
        type: String,
        required: true,
    },
    title: {
        type: String,
        required: true,
    },
    titleId: {
        type: String,
        default: undefined,
    },
    subtitle: {
        type: String,
        required: true,
    },
});
</script>
