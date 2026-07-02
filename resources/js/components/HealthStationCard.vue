<template>
    <button
        type="button"
        class="sehatna-station-card"
        :class="[`station-tone-${station.tone}`, `station-icon-${station.icon}`, { 'station-has-image-icon': station.imageIcon }]"
        :aria-label="station.title"
        @click="$emit('select')"
    >
        <span class="station-badge">{{ station.number }}</span>
        <span class="station-icon" aria-hidden="true">
            <img v-if="station.imageIcon" :src="station.imageIcon" alt="">
            <svg v-else viewBox="0 0 48 48">
                <template v-if="station.icon === 'water'">
                    <path d="M24 5C16.6 15.6 12 22.4 12 30a12 12 0 0 0 24 0C36 22.4 31.4 15.6 24 5Z" />
                    <path d="M18.5 31.5c1.4 3.2 3.8 4.8 7.2 4.8" />
                </template>
                <template v-else-if="station.icon === 'hands'">
                    <path d="M13 26V13a3 3 0 0 1 6 0v10" />
                    <path d="M19 23V10a3 3 0 0 1 6 0v13" />
                    <path d="M25 24V14a3 3 0 0 1 6 0v13" />
                    <path d="M13 26c-3-2-6-1-7 2 4 8 10 13 18 13 7 0 12-5 12-12v-5a3 3 0 0 0-6 0" />
                </template>
                <template v-else-if="station.icon === 'toilet'">
                    <rect x="15" y="7" width="17" height="13" rx="3" />
                    <path d="M13 22h24v6a12 12 0 0 1-24 0Z" />
                    <path d="M18 41h15M21 35v6M30 35v6" />
                </template>
                <template v-else-if="station.icon === 'waste'">
                    <path d="M16 15h18l-2 26H18Z" />
                    <path d="M13 15h24M19 15v-5h12v5" />
                    <path d="M21 28h8M24 23l-4 5 4 5M29 23l4 5-4 5" />
                </template>
                <template v-else-if="station.icon === 'mhm'">
                    <rect x="11" y="11" width="26" height="28" rx="5" />
                    <path d="M17 7v8M31 7v8M11 20h26" />
                    <path d="M24 25c-3.2 4.4-5 7-5 10a5 5 0 0 0 10 0c0-3-1.8-5.6-5-10Z" />
                </template>
                <template v-else-if="station.icon === 'shield'">
                    <path d="M22 6c-5.6 8-9 13.2-9 19a11 11 0 0 0 22 0c0-5.8-7.4-15.8-13-19Z" />
                    <circle cx="29" cy="16" r="2.2" />
                    <circle cx="34" cy="23" r="2" />
                    <circle cx="26" cy="31" r="2.1" />
                    <path d="M31 16h4M29 13V9M34 20l3-3M26 31h-4M26 34v4" />
                </template>
                <template v-else-if="station.icon === 'insects'">
                    <ellipse cx="24" cy="24" rx="4.6" ry="8.2" />
                    <path d="M24 16V9M20 18l-7-6M28 18l7-6M19 24H9M29 24h10M21 31l-7 7M27 31l7 7M24 32v7" />
                    <path d="M21 14c-3-4-7-5-11-3M27 14c3-4 7-5 11-3" />
                </template>
                <template v-else>
                    <path d="M13 21c2-7 8-11 11-11s9 4 11 11" />
                    <path d="M12 22h24v7a12 12 0 0 1-24 0Z" />
                    <path d="M18 27h12M17 36c4 4 10 4 14 0" />
                    <path d="M10 40h28" />
                </template>
            </svg>
        </span>
        <strong>{{ station.title }}</strong>
    </button>
</template>

<script setup>
defineProps({
    station: {
        type: Object,
        required: true,
    },
});

defineEmits(['select']);
</script>
