<template>
    <article
        class="notification-card"
        :class="{ urgent: notification.category === 'urgent', unread: !notification.read }"
        dir="rtl"
        role="button"
        tabindex="0"
        @click="$emit('open', notification)"
        @keydown.enter.prevent="$emit('open', notification)"
        @keydown.space.prevent="$emit('open', notification)"
    >
        <i class="notification-accent" aria-hidden="true"></i>

        <div class="notification-copy">
            <h2>{{ notification.title }}</h2>
            <p>{{ notification.description }}</p>
            <footer class="notification-meta-row">
                <span class="notification-type-box">
                    {{ notification.type }}
                </span>
                <time :class="{ urgent: notification.category === 'urgent' }">{{ notification.time }}</time>
            </footer>
        </div>

        <span v-if="!notification.read" class="unread-dot" aria-label="غير مقروء"></span>
    </article>
</template>

<script setup>
defineProps({
    notification: {
        type: Object,
        required: true,
    },
});

defineEmits(['open']);
</script>

<style scoped>
.notification-card {
    position: relative;
    display: grid;
    min-height: 7.15rem;
    border: 1px solid rgba(22, 143, 228, 0.05);
    border-radius: 1.35rem;
    background: #ffffff;
    box-shadow: 0 0.95rem 2.2rem rgba(29, 78, 137, 0.075);
    cursor: pointer;
    outline: none;
    overflow: hidden;
    padding: 0.92rem 1rem 0.85rem;
    transition: box-shadow 160ms ease, transform 160ms ease;
}

.notification-card:active {
    transform: scale(0.985);
}

.notification-card:focus-visible {
    box-shadow: 0 0 0 3px rgba(22, 143, 228, 0.18), 0 0.95rem 2.2rem rgba(29, 78, 137, 0.075);
}

.notification-card.unread {
    background: linear-gradient(180deg, #ffffff 0%, #fbfdff 100%);
}

.notification-accent {
    position: absolute;
    top: 0.82rem;
    right: 0;
    bottom: 0.82rem;
    width: 0.18rem;
    border-radius: 999px 0 0 999px;
    background: #168fe4;
}

.notification-card.urgent .notification-accent {
    background: #e53845;
}

.notification-copy {
    min-width: 0;
}

.notification-card h2 {
    margin: 0;
    color: #071633;
    font-size: clamp(0.9rem, 4vw, 1.05rem);
    font-weight: 900;
    letter-spacing: 0;
    line-height: 1.45;
}

.notification-card p {
    margin: 0.28rem 0 0;
    color: #697789;
    font-size: 0.78rem;
    font-weight: 700;
    line-height: 1.65;
}

.notification-meta-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.65rem;
    margin-top: 0.7rem;
}

.notification-card time {
    color: #168fe4;
    font-size: 0.76rem;
    font-weight: 900;
    line-height: 1.4;
    white-space: nowrap;
}

.notification-card time.urgent {
    color: #e53845;
}

.notification-type-box {
    display: inline-flex;
    align-items: center;
    min-height: 1.75rem;
    border-radius: 999px;
    background: #eef7ff;
    color: #168fe4;
    font-size: 0.68rem;
    font-weight: 900;
    line-height: 1.35;
    padding: 0.22rem 0.62rem;
    text-align: center;
}

.notification-card.urgent .notification-type-box {
    background: #fff0f2;
    color: #e53845;
}

.unread-dot {
    position: absolute;
    top: 0.85rem;
    left: 0.85rem;
    width: 0.42rem;
    height: 0.42rem;
    border-radius: 999px;
    background: #168fe4;
    box-shadow: 0 0 0 0.24rem rgba(22, 143, 228, 0.12);
}

.notification-card.urgent .unread-dot {
    background: #e53845;
    box-shadow: 0 0 0 0.24rem rgba(229, 56, 69, 0.1);
}
</style>
