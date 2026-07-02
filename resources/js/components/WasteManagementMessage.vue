<template>
    <article class="waste-screen" dir="rtl">
        <header class="wm-header">
            <button type="button" class="wm-icon-button wm-back-button" aria-label="الرجوع" @click="$emit('back')">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M9 18 15 12 9 6"/>
                </svg>
            </button>

            <div class="wm-title-wrap">
                <span aria-label="الرسالة رقم 4">4</span>
                <h1>إدارة النفايات</h1>
            </div>
        </header>

        <main class="wm-content">
            <section class="wm-hero-grid" aria-label="مقدمة إدارة النفايات">
                <figure class="wm-illustration-card">
                    <img :src="'/assets/images/page4.jpeg'" alt="متطوعون يفرزون النفايات في حاويات مخصصة">
                </figure>

                <article class="wm-card wm-intro-card">
                    <div class="wm-card-title">
                        <span aria-hidden="true">🌿</span>
                        <h2>لماذا إدارة النفايات مهمة؟</h2>
                    </div>
                    <p>
                        جمع النفايات وفرزها والتخلص منها بطريقة صحيحة يساعد على حماية البيئة وتقليل الروائح والحشرات والأمراض.
                    </p>
                    <div class="wm-reminder">
                        <span aria-hidden="true">🗑️</span>
                        <strong>تذكّر: ضع النفايات في الحاوية المناسبة وأغلق الأكياس جيداً.</strong>
                    </div>
                </article>
            </section>

            <section class="wm-card wm-content-card" aria-labelledby="wm-content-title">
                <div class="wm-content-heading">
                    <span aria-hidden="true">📖</span>
                    <h2 id="wm-content-title">المحتوى</h2>
                    <p>تعرّف أكثر على رسالة إدارة النفايات</p>
                </div>

                <nav class="wm-tabs" aria-label="تبويبات المحتوى">
                    <button
                        v-for="tab in tabs"
                        :key="tab.key"
                        type="button"
                        :class="{ active: activeTab === tab.key }"
                        @click="activeTab = tab.key"
                    >
                        <span aria-hidden="true">{{ tab.icon }}</span>
                        {{ tab.label }}
                    </button>
                </nav>

                <section class="wm-tab-panel">
                    <p v-if="activeTab === 'texts'">
                        إدارة النفايات تعني جمع المخلفات وفرزها والتخلص منها بشكل آمن. هذه الممارسات تقلل التلوث، وتحافظ على نظافة المكان، وتحد من تكاثر الحشرات وانتشار الأمراض.
                    </p>
                    <div v-else class="wm-placeholder-panel">
                        <span aria-hidden="true">{{ activeTabData.icon }}</span>
                        <strong>{{ activeTabData.empty }}</strong>
                    </div>
                    <div class="wm-dots" aria-label="نقاط تمرير المحتوى">
                        <button
                            v-for="tab in tabs"
                            :key="`${tab.key}-dot`"
                            type="button"
                            :class="{ active: activeTab === tab.key }"
                            :aria-label="tab.label"
                            @click="activeTab = tab.key"
                        ></button>
                    </div>
                </section>
            </section>

            <section class="wm-action-grid" aria-label="الاختبارات والتحديات">
                <article class="wm-card wm-action-card">
                    <div class="wm-action-heading">
                        <span aria-hidden="true">✅</span>
                        <div>
                            <h2>اختبارات قصيرة</h2>
                            <p>اختبر معلوماتك حول إدارة النفايات</p>
                        </div>
                    </div>

                    <div class="wm-list">
                        <button v-for="item in quizzes" :key="item.title" type="button" class="wm-list-item">
                            <span aria-hidden="true">{{ item.icon }}</span>
                            <div>
                                <strong>{{ item.title }}</strong>
                                <small>{{ item.description }}</small>
                            </div>
                            <i aria-hidden="true">›</i>
                        </button>
                    </div>

                    <button type="button" class="wm-outline-button">ابدأ الاختبار</button>
                </article>

                <article class="wm-card wm-action-card">
                    <div class="wm-action-heading">
                        <span aria-hidden="true">🏆</span>
                        <div>
                            <h2>التحديات</h2>
                            <p>شارك في تحديات ممتعة واربح الشارات</p>
                        </div>
                    </div>

                    <div class="wm-list">
                        <button v-for="item in challenges" :key="item.title" type="button" class="wm-list-item">
                            <span aria-hidden="true">{{ item.icon }}</span>
                            <div>
                                <strong>{{ item.title }}</strong>
                                <small>{{ item.description }}</small>
                            </div>
                            <i aria-hidden="true">›</i>
                        </button>
                    </div>

                    <button type="button" class="wm-outline-button">عرض جميع التحديات</button>
                </article>
            </section>
        </main>
    </article>
</template>

<script setup>
import { computed, ref } from 'vue';

defineEmits(['back']);

const activeTab = ref('texts');

const challenges = [
    {
        icon: '♻️',
        title: 'تحدي الفرز الصحيح',
        description: 'افصل النفايات بطريقة صحيحة لمدة 5 أيام',
    },
    {
        icon: '🧹',
        title: 'تحدي الحي النظيف',
        description: 'تخلّص من النفايات يومياً دون رميها عشوائياً لمدة 7 أيام',
    },
];

const quizzes = [
    {
        icon: '▤',
        title: 'اختبار أساسي',
        description: '5 أسئلة سريعة',
    },
    {
        icon: '🏅',
        title: 'اختبار متقدم',
        description: '10 أسئلة تحدي',
    },
];

const tabs = [
    { key: 'texts', label: 'نصوص', icon: '▤', empty: '' },
    { key: 'images', label: 'صور', icon: '▧', empty: 'سيتم عرض صور إدارة النفايات هنا.' },
    { key: 'videos', label: 'فيديوهات', icon: '▷', empty: 'سيتم عرض الفيديوهات التعليمية هنا.' },
    { key: 'audio', label: 'تسجيلات صوتية', icon: '◉', empty: 'سيتم عرض التسجيلات الصوتية هنا.' },
];

const activeTabData = computed(() => tabs.find((tab) => tab.key === activeTab.value) || tabs[0]);
</script>

<style>
.waste-screen {
    width: min(100%, 58rem);
    margin-inline: auto;
    overflow-x: hidden;
    color: #422d1f;
    font-family: 'Cairo', 'Tajawal', sans-serif;
}

.wm-header {
    position: sticky;
    top: 0;
    z-index: 20;
    display: grid;
    grid-template-areas: "back title spacer";
    grid-template-columns: 3rem minmax(0, 1fr) 3rem;
    align-items: center;
    gap: 0.55rem;
    margin: -0.15rem -0.1rem 0.85rem;
    border-radius: 0 0 1.55rem 1.55rem;
    background: rgba(255, 253, 249, 0.94);
    padding: 0.42rem 0.25rem 0.55rem;
    box-shadow: 0 0.65rem 1.4rem rgba(201, 91, 17, 0.08);
    backdrop-filter: blur(14px);
}

.wm-header::after {
    grid-area: spacer;
    width: 2.75rem;
    height: 2.75rem;
    content: "";
}

.wm-back-button {
    grid-area: back;
}

.wm-icon-button {
    display: grid;
    width: 2.75rem;
    height: 2.75rem;
    place-items: center;
    border: 0;
    border-radius: 1rem;
    background: #ffffff;
    color: #f26a0a;
    cursor: pointer;
    box-shadow: 0 0.55rem 1.15rem rgba(201, 91, 17, 0.12);
}

.wm-icon-button svg {
    width: 1.28rem;
    height: 1.28rem;
}

.wm-icon-button path {
    fill: none;
    stroke: currentColor;
    stroke-linecap: round;
    stroke-linejoin: round;
    stroke-width: 2.55;
}

.wm-title-wrap {
    grid-area: title;
    display: flex;
    min-width: 0;
    align-items: center;
    justify-content: center;
    direction: rtl;
    gap: 0.42rem;
}

.wm-title-wrap h1 {
    overflow: hidden;
    color: #d95708;
    font-size: 18px;
    font-weight: 900;
    line-height: 1.25;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.wm-title-wrap > span {
    display: grid;
    width: 2.15rem;
    height: 2.15rem;
    flex: 0 0 auto;
    place-items: center;
    border-radius: 999px;
    background: linear-gradient(145deg, #ff8a2b, #f26a0a);
    color: #ffffff;
    font-size: 1rem;
    font-weight: 900;
    box-shadow: 0 0.5rem 1rem rgba(242, 106, 10, 0.2);
}

.wm-content {
    display: grid;
    gap: 0.9rem;
}

.wm-card,
.wm-illustration-card {
    border: 1px solid rgba(242, 106, 10, 0.09);
    border-radius: 24px;
    background: #ffffff;
    box-shadow: 0 0.8rem 1.7rem rgba(201, 91, 17, 0.08);
}

.wm-hero-grid,
.wm-action-grid {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    gap: 0.9rem;
}

.wm-intro-card {
    display: grid;
    gap: 0.75rem;
    padding: 1rem;
}

.wm-card-title,
.wm-action-heading,
.wm-content-heading {
    display: grid;
    gap: 0.22rem;
    justify-items: center;
    text-align: center;
}

.wm-card-title {
    grid-template-columns: 1.8rem minmax(0, 1fr);
    align-items: center;
    justify-items: start;
    text-align: start;
}

.wm-card-title span,
.wm-action-heading > span,
.wm-content-heading > span {
    display: grid;
    width: 2.75rem;
    height: 2.75rem;
    place-items: center;
    border-radius: 999px;
    background: radial-gradient(circle at 30% 25%, #ffffff, #fff0df 54%, #ff9a3d);
    color: #f26a0a;
    font-size: 1.35rem;
    box-shadow: 0 0.55rem 1rem rgba(242, 106, 10, 0.14);
}

.wm-card-title h2,
.wm-action-heading h2,
.wm-content-heading h2 {
    color: #d95708;
    font-size: 18px;
    font-weight: 900;
    line-height: 1.35;
}

.wm-intro-card > p {
    color: #3e495b;
    font-size: 15px;
    font-weight: 750;
    line-height: 2;
    text-align: center;
}

.wm-reminder {
    display: grid;
    grid-template-columns: 3.15rem minmax(0, 1fr);
    align-items: center;
    gap: 0.7rem;
    border: 1px solid rgba(242, 106, 10, 0.1);
    border-radius: 18px;
    background: #fff5e8;
    padding: 0.72rem;
}

.wm-reminder span {
    display: grid;
    width: 3rem;
    height: 3rem;
    place-items: center;
    border-radius: 999px;
    background: linear-gradient(145deg, #fff3dd, #ffac56);
    font-size: 1.4rem;
}

.wm-reminder strong {
    color: #3e495b;
    font-size: 14px;
    font-weight: 800;
    line-height: 1.8;
}

.wm-illustration-card {
    overflow: hidden;
    margin: 0;
}

.wm-illustration-card img {
    display: block;
    width: 100%;
    height: auto;
    max-height: 18rem;
    border-radius: 24px;
    object-fit: cover;
    object-position: center;
}

.wm-action-card {
    display: grid;
    gap: 0.78rem;
    padding: 0.95rem;
}

.wm-action-heading > span,
.wm-content-heading > span {
    margin-inline: auto;
}

.wm-action-heading p,
.wm-content-heading p {
    color: #4d5563;
    font-size: 13px;
    font-weight: 750;
    line-height: 1.6;
}

.wm-list {
    display: grid;
    gap: 0.55rem;
}

.wm-list-item {
    display: grid;
    grid-template-columns: 2.75rem minmax(0, 1fr) 1rem;
    align-items: center;
    gap: 0.62rem;
    min-height: 4.1rem;
    border: 1px solid rgba(242, 106, 10, 0.08);
    border-radius: 16px;
    background: #fff8ef;
    color: #d95708;
    cursor: pointer;
    font: inherit;
    padding: 0.55rem 0.65rem;
    text-align: start;
}

.wm-list-item > span {
    display: grid;
    width: 2.55rem;
    height: 2.55rem;
    place-items: center;
    border-radius: 999px;
    background: #fff0df;
    font-size: 1.16rem;
}

.wm-list-item strong {
    display: block;
    color: #b84a06;
    font-size: 14px;
    font-weight: 900;
    line-height: 1.45;
}

.wm-list-item small {
    display: block;
    color: #4d5563;
    font-size: 12px;
    font-weight: 750;
    line-height: 1.55;
}

.wm-list-item i {
    color: #f26a0a;
    font-size: 1.45rem;
    font-style: normal;
    font-weight: 900;
}

.wm-outline-button {
    min-height: 2.75rem;
    border: 1px solid rgba(242, 106, 10, 0.42);
    border-radius: 999px;
    background: #ffffff;
    color: #d95708;
    cursor: pointer;
    font: inherit;
    font-size: 15px;
    font-weight: 900;
}

.wm-content-card {
    display: grid;
    gap: 0.75rem;
    padding: 0.95rem;
}

.wm-tabs {
    display: flex;
    overflow-x: auto;
    border: 1px solid rgba(242, 106, 10, 0.08);
    border-radius: 16px 16px 0 0;
    background: #ffffff;
    scrollbar-width: none;
}

.wm-tabs::-webkit-scrollbar {
    display: none;
}

.wm-tabs button {
    position: relative;
    display: inline-flex;
    min-width: max-content;
    flex: 1 0 auto;
    align-items: center;
    justify-content: center;
    gap: 0.38rem;
    min-height: 2.8rem;
    border: 0;
    border-inline-start: 1px solid rgba(242, 106, 10, 0.08);
    background: transparent;
    color: #828791;
    cursor: pointer;
    font: inherit;
    font-size: 13px;
    font-weight: 850;
    padding: 0 0.75rem;
}

.wm-tabs button.active {
    color: #f26a0a;
}

.wm-tabs button.active::after {
    content: "";
    position: absolute;
    inset-inline: 0.35rem;
    bottom: 0;
    height: 0.2rem;
    border-radius: 999px 999px 0 0;
    background: #f26a0a;
}

.wm-tab-panel {
    display: grid;
    gap: 0.85rem;
    border: 1px solid rgba(242, 106, 10, 0.08);
    border-top: 0;
    border-radius: 0 0 18px 18px;
    min-height: 8.4rem;
    padding: 1rem 0.9rem;
    text-align: center;
}

.wm-tab-panel p {
    color: #3e495b;
    font-size: 15px;
    font-weight: 760;
    line-height: 2;
}

.wm-placeholder-panel {
    display: grid;
    place-items: center;
    gap: 0.4rem;
    color: #4d5563;
    font-size: 13px;
    font-weight: 800;
}

.wm-placeholder-panel span {
    color: #f26a0a;
    font-size: 1.75rem;
}

.wm-dots {
    display: flex;
    justify-content: center;
    gap: 0.72rem;
}

.wm-dots button {
    width: 0.62rem;
    height: 0.62rem;
    border: 0;
    border-radius: 999px;
    background: #d2c6bd;
    cursor: pointer;
    padding: 0;
    transition: width 0.18s ease, background 0.18s ease;
}

.wm-dots button.active {
    width: 1.45rem;
    background: #f26a0a;
}

@media (max-width: 520px) {
    .waste-screen {
        width: min(100%, 390px);
    }
}

@media (min-width: 760px) {
    .wm-hero-grid,
    .wm-action-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .wm-illustration-card img {
        height: 100%;
        min-height: 20rem;
    }
}
</style>
