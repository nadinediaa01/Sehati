<template>
    <Teleport to="body">
        <Transition name="notification-modal">
            <section v-if="notification" class="notification-modal" dir="rtl" aria-label="تفاصيل التنبيه" @click.self="$emit('close')">
                <article class="notification-modal-card">
                    <button type="button" class="modal-close" aria-label="إغلاق التفاصيل" @click="$emit('close')">×</button>

                    <span class="modal-type" :class="{ urgent: notification.category === 'urgent' }">{{ notification.type }}</span>
                    <h2>{{ notification.title }}</h2>
                    <p>{{ notification.description }}</p>
                    <time :class="{ urgent: notification.category === 'urgent' }">{{ notification.time }}</time>
                </article>
            </section>
        </Transition>
    </Teleport>
</template>

<script setup>
defineProps({
    notification: {
        type: Object,
        default: null,
    },
});

defineEmits(['close']);
</script>

<style scoped>
.notification-modal {
    position: fixed;
    inset: 0;
    z-index: 1000;
    display: grid;
    place-items: end center;
    background: rgba(7, 22, 51, 0.28);
    padding: 1rem;
}

.notification-modal-card {
    position: relative;
    width: min(100%, 28rem);
    border-radius: 1.75rem;
    background: #ffffff;
    box-shadow: 0 1.5rem 4rem rgba(7, 22, 51, 0.2);
    padding: 1.25rem;
}

.modal-close {
    position: absolute;
    top: 0.9rem;
    left: 0.9rem;
    display: grid;
    width: 2.2rem;
    height: 2.2rem;
    place-items: center;
    border: 0;
    border-radius: 999px;
    background: #f1f6fc;
    color: #071633;
    cursor: pointer;
    font: inherit;
    font-size: 1.35rem;
    font-weight: 900;
}

.modal-type {
    display: inline-flex;
    min-height: 1.95rem;
    align-items: center;
    border-radius: 999px;
    background: #eef7ff;
    color: #168fe4;
    font-size: 0.8rem;
    font-weight: 900;
    padding: 0.28rem 0.75rem;
}

.modal-type.urgent {
    background: #fff0f2;
    color: #e53845;
}

.notification-modal-card h2 {
    margin: 1rem 0 0;
    color: #071633;
    font-size: 1.25rem;
    font-weight: 900;
    line-height: 1.65;
}

.notification-modal-card p {
    margin: 0.65rem 0 0;
    color: #596879;
    font-size: 0.94rem;
    font-weight: 750;
    line-height: 1.9;
}

.notification-modal-card time {
    display: block;
    margin-top: 1rem;
    color: #168fe4;
    font-size: 0.9rem;
    font-weight: 900;
}

.notification-modal-card time.urgent {
    color: #e53845;
}

.notification-modal-enter-active,
.notification-modal-leave-active {
    transition: opacity 180ms ease;
}

.notification-modal-enter-active .notification-modal-card,
.notification-modal-leave-active .notification-modal-card {
    transition: transform 180ms ease, opacity 180ms ease;
}

.notification-modal-enter-from,
.notification-modal-leave-to {
    opacity: 0;
}

.notification-modal-enter-from .notification-modal-card,
.notification-modal-leave-to .notification-modal-card {
    opacity: 0;
    transform: translateY(1rem);
}
</style>
