<template>
    <section class="notification-filters" aria-label="تصفية التنبيهات" dir="rtl">
        <button
            v-for="filter in filters"
            :key="filter.key"
            type="button"
            class="notification-filter"
            :class="{ active: activeFilter === filter.key, urgent: filter.key === 'urgent' }"
            @click="$emit('select', filter.key)"
        >
            <span class="filter-icon" aria-hidden="true">
                <svg v-if="filter.icon === 'megaphone'" viewBox="0 0 24 24">
                    <path d="M4 13h3l10 5V6L7 11H4v2Z"/>
                    <path d="M7 13v5"/>
                    <path d="M19 10a3 3 0 0 1 0 4"/>
                </svg>
                <svg v-else-if="filter.icon === 'alarm'" viewBox="0 0 24 24">
                    <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                    <path d="M10 21h4"/>
                    <path d="M4 4 2.5 2.5M20 4l1.5-1.5"/>
                </svg>
                <svg v-else viewBox="0 0 24 24">
                    <path d="M7 3h8l4 4v14H7V3Z"/>
                    <path d="M15 3v5h4"/>
                    <path d="M10 12h6M10 16h5"/>
                </svg>
            </span>
            <strong>{{ filter.label }}</strong>
            <small>{{ filter.count }}</small>
        </button>
    </section>
</template>

<script setup>
defineProps({
    filters: {
        type: Array,
        required: true,
    },
    activeFilter: {
        type: String,
        required: true,
    },
});

defineEmits(['select']);
</script>

<style scoped>
.notification-filters {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: clamp(0.48rem, 2.6vw, 0.7rem);
    padding: 1rem 1rem 1.15rem;
}

.notification-filter {
    display: grid;
    min-height: 5.85rem;
    align-content: center;
    justify-items: center;
    gap: 0.18rem;
    border: 1px solid rgba(19, 128, 212, 0.08);
    border-radius: 1.35rem;
    background: rgba(255, 255, 255, 0.86);
    box-shadow: 0 0.55rem 1.45rem rgba(29, 78, 137, 0.055);
    color: #168fe4;
    cursor: pointer;
    font: inherit;
    padding: 0.62rem 0.38rem;
    transition: background 160ms ease, border-color 160ms ease, box-shadow 160ms ease, transform 160ms ease;
}

.notification-filter.active {
    border-color: rgba(22, 143, 228, 0.28);
    background: #ffffff;
    box-shadow: 0 0.78rem 1.7rem rgba(22, 143, 228, 0.12);
    transform: translateY(-1px);
}

.notification-filter.urgent {
    color: #e53845;
}

.filter-icon {
    display: grid;
    width: 2.1rem;
    height: 2.1rem;
    place-items: center;
    border-radius: 999px;
    background: #eef7ff;
}

.notification-filter.urgent .filter-icon {
    background: #fff0f2;
}

.filter-icon svg {
    width: 1.22rem;
    height: 1.22rem;
    fill: none;
    stroke: currentColor;
    stroke-linecap: round;
    stroke-linejoin: round;
    stroke-width: 1.8;
}

.notification-filter strong {
    color: #34465c;
    font-size: clamp(0.69rem, 3.1vw, 0.8rem);
    font-weight: 850;
    line-height: 1.35;
    text-align: center;
}

.notification-filter small {
    display: grid;
    min-width: 1.65rem;
    height: 1.45rem;
    place-items: center;
    border-radius: 999px;
    background: #f3f9ff;
    color: currentColor;
    font-size: 0.95rem;
    font-weight: 900;
    line-height: 1.1;
    padding-inline: 0.35rem;
}

.notification-filter.urgent small {
    background: #fff4f5;
}

@media (max-width: 360px) {
    .notification-filter {
        min-height: 5.55rem;
        border-radius: 1.15rem;
    }
}
</style>
