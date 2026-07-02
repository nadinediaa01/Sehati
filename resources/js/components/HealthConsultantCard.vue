<template>
    <article class="sehatna-consultant-card" dir="rtl">
        <span class="home-card-glow" aria-hidden="true"></span>
        <span class="consultant-orb consultant-orb-primary" aria-hidden="true"></span>
        <span class="consultant-orb consultant-orb-soft" aria-hidden="true"></span>
        <div class="consultant-copy">
            <header class="consultant-card-head">
                <h2>المثقف الصحي</h2>
            </header>

            <div class="consultant-card-body">
                <p class="consultant-tagline">مساعدك الصحي في جيبك</p>
                <p class="consultant-description">
                    لديك استفسار صحي؟ أنا هنا للمساعدة.
                </p>
            </div>

            <button type="button" @click="$emit('ask')">
                <span>إسأل الآن</span>
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M21 15a4 4 0 0 1-4 4H8l-5 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4Z" />
                    <path d="M8 10h.01M12 10h.01M16 10h.01" />
                </svg>
            </button>
        </div>
    </article>
</template>
<script setup>
defineEmits(['ask']);
</script>
