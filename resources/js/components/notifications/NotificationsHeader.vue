<template>
    <header class="notifications-header" dir="rtl">
        <div class="notifications-header-art" aria-hidden="true">
            <span class="leaf leaf-one"></span>
            <span class="leaf leaf-two"></span>
            <span class="plus plus-one">+</span>
            <span class="plus plus-two">+</span>
        </div>

        <button type="button" class="notifications-back-button" aria-label="الرجوع للصفحة السابقة" @click="$emit('back')">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M9 18 15 12 9 6"/>
            </svg>
        </button>

        <div class="notifications-title-wrap">
            <span class="notifications-bell" aria-hidden="true">
                <svg viewBox="0 0 24 24">
                    <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                    <path d="M10 21h4"/>
                </svg>
                <i></i>
            </span>
            <div>
                <h1>التنبيهات</h1>
                <p>آخر المستجدات الصحية</p>
            </div>
        </div>
    </header>
</template>

<script setup>
defineEmits(['back']);
</script>

<style scoped>
.notifications-header {
    position: relative;
    display: grid;
    place-items: center;
    min-height: 8.15rem;
    border-bottom: 1px solid rgba(23, 124, 201, 0.08);
    background: linear-gradient(180deg, #ffffff 0%, #f4f9ff 100%);
    padding: 1.2rem 4.35rem 1.15rem;
    overflow: hidden;
}

.notifications-back-button {
    position: absolute;
    top: 1.45rem;
    right: 1rem;
    z-index: 2;
    display: grid;
    width: 3.2rem;
    height: 3.2rem;
    place-items: center;
    border: 0;
    border-radius: 1.05rem;
    background: #ffffff;
    color: #071633;
    box-shadow: 0 0.85rem 1.8rem rgba(26, 93, 150, 0.12);
    cursor: pointer;
}

.notifications-back-button svg {
    width: 1.45rem;
    height: 1.45rem;
    fill: none;
    stroke: currentColor;
    stroke-linecap: round;
    stroke-linejoin: round;
    stroke-width: 2.7;
}

.notifications-title-wrap {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.65rem;
    text-align: center;
}

.notifications-title-wrap h1 {
    margin: 0;
    color: #071633;
    font-family: 'Cairo', 'Tajawal', sans-serif;
    font-size: clamp(1.45rem, 7vw, 1.9rem);
    font-weight: 900;
    letter-spacing: 0;
    line-height: 1.15;
}

.notifications-title-wrap p {
    margin: 0.32rem 0 0;
    color: #7a8798;
    font-family: 'Cairo', 'Tajawal', sans-serif;
    font-size: 0.9rem;
    font-weight: 700;
    line-height: 1.5;
}

.notifications-bell {
    position: relative;
    display: grid;
    width: 2.25rem;
    height: 2.25rem;
    place-items: center;
    color: #168fe4;
}

.notifications-bell svg {
    width: 2rem;
    height: 2rem;
    fill: none;
    stroke: currentColor;
    stroke-linecap: round;
    stroke-linejoin: round;
    stroke-width: 1.9;
}

.notifications-bell i {
    position: absolute;
    top: 0.22rem;
    left: 0.26rem;
    width: 0.43rem;
    height: 0.43rem;
    border: 2px solid #ffffff;
    border-radius: 999px;
    background: #e53845;
}

.notifications-header-art {
    position: absolute;
    left: 0.75rem;
    bottom: 0.65rem;
    z-index: 1;
    width: 5.2rem;
    height: 5.2rem;
    opacity: 0.82;
}

.leaf {
    position: absolute;
    bottom: 0.15rem;
    width: 2.1rem;
    height: 4.5rem;
    border-radius: 80% 20% 80% 20%;
    background: linear-gradient(160deg, rgba(151, 205, 255, 0.95), rgba(213, 234, 255, 0.12));
    box-shadow: inset 0.4rem 0.1rem 0.9rem rgba(255, 255, 255, 0.5);
}

.leaf-one {
    right: 1.7rem;
    transform: rotate(-22deg);
}

.leaf-two {
    right: 0.7rem;
    height: 3.65rem;
    transform: rotate(12deg);
}

.plus {
    position: absolute;
    color: #7ebaf4;
    font-size: 1.45rem;
    font-weight: 900;
    line-height: 1;
}

.plus-one {
    top: 1.45rem;
    left: 0.45rem;
}

.plus-two {
    bottom: 1.25rem;
    left: 2.95rem;
}

@media (max-width: 360px) {
    .notifications-header {
        padding-inline: 3.9rem 3.8rem;
    }

    .notifications-header-art {
        width: 4.2rem;
    }
}
</style>
