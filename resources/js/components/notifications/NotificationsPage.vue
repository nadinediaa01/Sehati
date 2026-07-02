<template>
    <main class="notifications-screen" dir="rtl">
        <NotificationsHeader @back="$emit('back')" />

        <NotificationFilters
            :filters="filters"
            :active-filter="activeFilter"
            @select="activeFilter = $event"
        />

        <section class="notifications-list" aria-label="قائمة التنبيهات">
            <NotificationCard
                v-for="notification in visibleNotifications"
                :key="notification.id"
                :notification="notification"
                @open="openNotification"
            />
        </section>

        <NotificationDetailsModal
            :notification="selectedNotification"
            @close="selectedNotification = null"
        />
    </main>
</template>

<script setup>
import { computed, ref } from 'vue';
import NotificationCard from './NotificationCard.vue';
import NotificationDetailsModal from './NotificationDetailsModal.vue';
import NotificationFilters from './NotificationFilters.vue';
import NotificationsHeader from './NotificationsHeader.vue';

defineEmits(['back']);

const activeFilter = ref('all');
const selectedNotification = ref(null);
const notifications = ref([
    {
        id: 1,
        category: 'urgent',
        type: 'عاجل',
        icon: 'warning',
        title: 'انتبهي لمصادر المياه غير الآمنة',
        description: 'استخدمي ماءً محفوظاً بطريقة سليمة وتجنبي المصادر المكشوفة.',
        time: 'منذ 10 دقائق',
        read: false,
    },
    {
        id: 2,
        category: 'updates',
        type: 'تحديث صحي',
        icon: 'clock',
        title: 'تم فتح تحدي غسل اليدين لهذا اليوم',
        description: 'يمكنك البدء الآن وكسب نقاط إضافية عند إكمال الخطوات.',
        time: 'منذ 3 ساعات',
        read: false,
    },
    {
        id: 3,
        category: 'updates',
        type: 'رد المستشار الصحي',
        icon: 'message',
        title: 'وصل رد جديد على استفسارك',
        description: 'راجعي رد المستشار الصحي لقراءة الإرشاد المرسل لك.',
        time: 'منذ 5 ساعات',
        read: true,
    },
]);

const filters = computed(() => [
    {
        key: 'all',
        icon: 'megaphone',
        label: 'كل الإشعارات',
        count: notifications.value.length,
    },
    {
        key: 'urgent',
        icon: 'alarm',
        label: 'عاجل',
        count: notifications.value.filter((notification) => notification.category === 'urgent').length,
    },
    {
        key: 'updates',
        icon: 'document',
        label: 'تحديثات',
        count: notifications.value.filter((notification) => notification.category === 'updates').length,
    },
]);

const visibleNotifications = computed(() => {
    if (activeFilter.value === 'all') {
        return notifications.value;
    }

    return notifications.value.filter((notification) => notification.category === activeFilter.value);
});

function openNotification(notification) {
    notification.read = true;
    selectedNotification.value = notification;
}
</script>

<style scoped>
.notifications-screen {
    min-height: 100vh;
    background: #f7f9fe;
    color: #071633;
    font-family: 'Cairo', 'Tajawal', sans-serif;
    overflow-x: hidden;
    padding-bottom: max(1.5rem, env(safe-area-inset-bottom));
}

.notifications-list {
    display: grid;
    gap: 1.05rem;
    padding: 0 1rem 1.5rem;
}

@media (min-width: 520px) {
    .notifications-screen {
        max-width: 30rem;
        margin-inline: auto;
        box-shadow: 0 0 0 1px rgba(22, 143, 228, 0.04);
    }
}
</style>
