<template>
    <section class="sehatna-stations-section" dir="rtl" aria-labelledby="health-stations-title">
        <div class="section-heading">
            <h2 id="health-stations-title">محطات الرسائل الصحية</h2>
            <p>8 رسائل لحياة صحية ونظيفة</p>
        </div>

        <div class="sehatna-stations-journey">
            <svg class="journey-path-lines" viewBox="0 0 620 620" aria-hidden="true">
                <line
                    v-for="station in positionedStations"
                    :key="`line-${station.number}`"
                    x1="310"
                    y1="310"
                    :x2="station.x"
                    :y2="station.y"
                />
            </svg>

            <div class="journey-center-card">
                <span class="journey-center-icon" aria-hidden="true">
                    <svg viewBox="0 0 48 48">
                        <path d="M24 41V23" />
                        <path d="M24 25c-8-1-13-6-14-15 9 1 14 6 14 15Z" />
                        <path d="M25 31c7-1 12-5 13-13-8 1-12 5-13 13Z" />
                    </svg>
                </span>
                <strong>رحلتك نحو صحة أفضل</strong>
            </div>

            <HealthStationCard
                v-for="station in positionedStations"
                :key="station.number"
                :station="station"
                class="journey-station-node"
                :style="{ '--node-left': `${station.left}%`, '--node-top': `${station.top}%` }"
                @select="$emit('select', station)"
            />
        </div>
    </section>
</template>

<script setup>
import { computed } from 'vue';
import HealthStationCard from './HealthStationCard.vue';

const props = defineProps({
    stations: {
        type: Array,
        required: true,
    },
});

defineEmits(['select']);

const positions = [
    { x: 310, y: 60 },
    { x: 487, y: 133 },
    { x: 560, y: 310 },
    { x: 487, y: 487 },
    { x: 310, y: 560 },
    { x: 133, y: 487 },
    { x: 60, y: 310 },
    { x: 133, y: 133 },
];

const positionedStations = computed(() => props.stations.map((station, index) => ({
    ...station,
    ...positions[index],
    left: (positions[index].x / 620) * 100,
    top: (positions[index].y / 620) * 100,
})));
</script>
