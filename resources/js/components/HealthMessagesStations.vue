<template>
    <section class="health-messages-section" dir="rtl" aria-labelledby="health-messages-title">
        <header class="health-messages-heading">
            <div class="health-messages-title-row">
                <span class="health-title-leaf" aria-hidden="true">
                    <img :src="rightLeafIcon" alt="">
                </span>
                <h2 id="health-messages-title">محطات الرسائل الصحية</h2>
                <span class="health-title-leaf is-soft" aria-hidden="true">
                    <img :src="leftLeafIcon" alt="">
                </span>
            </div>
        </header>

        <div class="health-messages-orbit" aria-label="محطات الرسائل الصحية">
            <div class="health-orbit-ring" aria-hidden="true"></div>
            <div class="health-orbit-paths" aria-hidden="true">
                <span
                    v-for="(_, index) in numberedStations"
                    :key="`path-${index}`"
                    :style="stationOrbitStyle(index)"
                ></span>
            </div>
            <div class="health-journey-card">
                <span class="health-journey-leaf-frame" aria-hidden="true">
                    <img class="health-journey-leaf" :src="centerLeafIcon" alt="">
                </span>
                <strong>
                    <span>رحلتك نحو</span>
                    <span>صحة أفضل</span>
                </strong>
            </div>
            <HealthStationCard
                v-for="(station, index) in numberedStations"
                :key="station.icon"
                :station="station"
                class="health-message-station health-orbit-station"
                :style="stationOrbitStyle(index)"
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

const rightLeafIcon = '/assets/images/right.png';
const leftLeafIcon = '/assets/images/left.png';
const centerLeafIcon = '/assets/images/leaf.png';

const numberedStations = computed(() => props.stations.map((station, index) => ({
    ...station,
    number: index + 1,
})));

const stationOrbitStyle = (index) => {
    const angle = index * (360 / Math.max(numberedStations.value.length, 1));

    return {
        '--orbit-angle': `${angle}deg`,
        '--orbit-angle-back': `${-angle}deg`,
    };
};
</script>
