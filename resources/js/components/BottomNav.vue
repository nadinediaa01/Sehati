<template>
    <nav class="sehatna-bottom-nav" dir="rtl" aria-label="التنقل الرئيسي">
        <button
            v-for="item in navItems"
            :key="item.key"
            type="button"
            class="bottom-nav-item"
            :class="{ active: isActive(item), report: item.key === 'report' }"
            @click="handleClick(item)"
        >
            <span class="nav-icon" aria-hidden="true">
                <img :src="item.iconPath" alt="">
            </span>
            <span v-if="item.label" class="nav-label">{{ item.label }}</span>
        </button>
    </nav>
</template>

<script setup>
const props = defineProps({
    activeView: {
        type: String,
        default: 'home',
    },
});

const emit = defineEmits(['navigate', 'report']);

const navItems = [
    { key: 'home', label: 'الرئيسية', iconPath: '/assets/icons/home.svg', view: 'home' },
    { key: 'community', label: 'شارك', iconPath: '/assets/icons/networks.svg', view: 'community' },
    { key: 'report', label: '', iconPath: '/assets/icons/alert.svg' },
    { key: 'health-guide', label: 'دليلي الصحي', iconPath: '/assets/icons/location.svg', view: 'health-guide' },
    { key: 'profile', label: 'حسابي', iconPath: '/assets/icons/account.svg', view: 'profile' },
];

function handleClick(item) {
    if (item.key === 'report') {
        emit('report');
        return;
    }

    emit('navigate', item.view);
}

function isActive(item) {
    if (item.view === 'health-guide') {
        return ['health-guide', 'map'].includes(props.activeView);
    }

    return item.view === props.activeView;
}
</script>
