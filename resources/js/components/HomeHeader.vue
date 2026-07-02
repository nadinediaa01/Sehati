<template>
    <header class="sehatna-home-header" dir="rtl">
        <div class="sehatna-profile-avatar" aria-label="صورة الحساب">
            <img :src="profileImage" :alt="profileAlt">
        </div>

        <div class="sehatna-home-greeting">
            <h1>أهلاً، {{ firstName }}</h1>
            <span class="title-pill">{{ title }}</span>
        </div>

        <div class="sehatna-header-actions">
            <button type="button" class="sehatna-icon-button" aria-label="الإشعارات" @click="$emit('alerts')">
                <img :src="notificationIcon" alt="" aria-hidden="true">
                <span class="notification-badge" aria-hidden="true">3</span>
            </button>

            <div class="contact-action-wrap">
                <button
                    type="button"
                    class="sehatna-icon-button"
                    :aria-expanded="showContactMenu"
                    aria-controls="home-contact-menu"
                    aria-label="تواصل معنا"
                    @click="toggleContactMenu"
                >
                    <img :src="messagesIcon" alt="" aria-hidden="true">
                </button>

                <div
                    v-if="showContactMenu"
                    id="home-contact-menu"
                    class="home-contact-menu"
                    dir="rtl"
                    role="menu"
                    aria-label="خيارات التواصل"
                >
                    <div class="home-contact-center" aria-hidden="true">
                        <strong>تواصل معنا</strong>
                    </div>

                    <button
                        v-for="item in contactItems"
                        :key="item.key"
                        type="button"
                        class="home-contact-item"
                        role="menuitem"
                        :aria-label="item.label"
                        :style="{ '--contact-angle': item.angle }"
                        @click="openContactItem(item)"
                    >
                        <img :src="item.icon" alt="" aria-hidden="true">
                        <span>{{ item.label }}</span>
                    </button>
                </div>
            </div>

            <button type="button" class="mini-avatar" aria-label="تفعيل عالم الطفل" @click="$emit('child-mode')">
                <img :src="boyAvatar" alt="" aria-hidden="true">
            </button>
        </div>
    </header>
</template>

<script setup>
import { computed, ref } from 'vue';

const props = defineProps({
    user: {
        type: Object,
        default: null,
    },
    title: {
        type: String,
        default: 'صديق الصحة',
    },
});

defineEmits(['alerts', 'messages', 'child-mode']);

const normalizedGender = computed(() => String(props.user?.gender || props.user?.sex || '').trim().toLowerCase());

const isMale = computed(() => ['male', 'm', 'ذكر'].includes(normalizedGender.value));

const firstName = computed(() => {
    const name = props.user?.name || 'نادين';
    return name.trim().split(/\s+/)[0] || 'نادين';
});

const profileImage = computed(() => (isMale.value ? '/assets/images/male.png' : '/assets/images/female.png'));

const profileAlt = computed(() => (isMale.value ? 'صورة حساب ذكر' : 'صورة حساب أنثى'));

const notificationIcon = '/assets/icons/notification.svg';

const messagesIcon = '/assets/icons/phonesms.svg';

const boyAvatar = '/assets/images/boy&girl.png';

const showContactMenu = ref(false);

const contactItems = [
    { key: 'whatsapp', label: 'واتساب', icon: '/assets/icons/whatsapp.svg', angle: '315deg' },
    { key: 'instagram', label: 'إنستغرام', icon: '/assets/icons/instagram.svg', angle: '45deg' },
    { key: 'facebook', label: 'فيسبوك', icon: '/assets/icons/facebook.svg', angle: '135deg' },
    { key: 'phone', label: 'اتصال', icon: '/assets/icons/phone.svg', angle: '225deg' },
];

function toggleContactMenu() {
    showContactMenu.value = !showContactMenu.value;
}

function openContactItem(item) {
    if (item.key === 'whatsapp') {
        window.open('https://wa.me/970595521236', '_blank', 'noopener');
        showContactMenu.value = false;
    }
}
</script>
