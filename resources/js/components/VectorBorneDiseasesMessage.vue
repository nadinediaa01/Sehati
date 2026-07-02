<template>
    <article class="vb-screen" dir="rtl">
        <header class="vb-header">
            <button type="button" class="vb-icon-button vb-back-button" aria-label="الرجوع" @click="$emit('back')">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M9 18 15 12 9 6"/>
                </svg>
            </button>

            <div class="vb-title-wrap">
                <span aria-label="الرسالة رقم 7">7</span>
                <h1>الأمراض المنقولة بالحشرات</h1>
            </div>
        </header>

        <main class="vb-content">
            <section class="vb-hero-grid" aria-label="مقدمة الأمراض المنقولة بالحشرات">
                <figure class="vb-illustration-card">
                    <img :src="'/assets/images/page7.jpeg'" alt="أشخاص يتبعون إجراءات الوقاية من الحشرات في بيئة مخيم">
                </figure>

                <article class="vb-card vb-intro-card">
                    <div class="vb-card-title">
                        <span aria-hidden="true">◆</span>
                        <h2>لماذا التوعية بالأمراض المنقولة بالحشرات مهمة؟</h2>
                    </div>
                    <p>
                        بعض الحشرات مثل البعوض والذباب قد تنقل الأمراض. لذلك يساعدنا التعرف على طرق الوقاية في حماية أنفسنا ومجتمعنا.
                    </p>
                    <div class="vb-reminder">
                        <span aria-hidden="true">✚</span>
                        <strong>تذكّر: تخلّص من المياه الراكدة وغطِّ الطعام واستخدم وسائل الحماية.</strong>
                    </div>
                </article>
            </section>

            <section class="vb-card vb-content-card" aria-labelledby="vb-content-title">
                <div class="vb-content-heading">
                    <span aria-hidden="true">▤</span>
                    <h2 id="vb-content-title">المحتوى</h2>
                    <p>تعرّف أكثر على رسالة الأمراض المنقولة بالحشرات</p>
                </div>

                <nav class="vb-tabs" aria-label="تبويبات المحتوى">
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

                <section class="vb-tab-panel">
                    <p v-if="activeTab === 'texts'">
                        قد تنقل بعض الحشرات أمراضاً مختلفة عندما تتكاثر في بيئات غير نظيفة. التخلّص من المياه الراكدة، وتنظيف المكان، واستخدام وسائل الحماية يساهم في تقليل خطر انتشار هذه الأمراض.
                    </p>
                    <div v-else class="vb-placeholder-panel">
                        <span aria-hidden="true">{{ activeTabData.icon }}</span>
                        <strong>{{ activeTabData.empty }}</strong>
                    </div>

                    <div class="vb-dots" aria-label="نقاط تمرير المحتوى">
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

            <section class="vb-card vb-action-card" aria-labelledby="vb-quizzes-title">
                <div class="vb-action-heading">
                    <span aria-hidden="true">☑</span>
                    <div>
                        <h2 id="vb-quizzes-title">اختبارات قصيرة</h2>
                        <p>اختبر معلوماتك حول الأمراض المنقولة بالحشرات</p>
                    </div>
                </div>

                <div class="vb-list">
                    <button v-for="item in quizzes" :key="item.title" type="button" class="vb-list-item">
                        <span aria-hidden="true">{{ item.icon }}</span>
                        <div>
                            <strong>{{ item.title }}</strong>
                            <small>{{ item.description }}</small>
                        </div>
                        <i aria-hidden="true">›</i>
                    </button>
                </div>

                <button type="button" class="vb-outline-button">ابدأ الاختبار</button>
            </section>

            <section class="vb-card vb-action-card" aria-labelledby="vb-challenges-title">
                <div class="vb-action-heading">
                    <span aria-hidden="true">♕</span>
                    <div>
                        <h2 id="vb-challenges-title">التحديات</h2>
                        <p>شارك في تحديات ممتعة واربح الشارات</p>
                    </div>
                </div>

                <div class="vb-list">
                    <button v-for="item in challenges" :key="item.title" type="button" class="vb-list-item">
                        <span aria-hidden="true">{{ item.icon }}</span>
                        <div>
                            <strong>{{ item.title }}</strong>
                            <small>{{ item.description }}</small>
                        </div>
                        <i aria-hidden="true">›</i>
                    </button>
                </div>

                <button type="button" class="vb-outline-button">عرض جميع التحديات</button>
            </section>
        </main>
    </article>
</template>

<script setup>
import { computed, ref } from 'vue';

defineEmits(['back']);

const activeTab = ref('texts');

const tabs = [
    { key: 'texts', label: 'نصوص', icon: '▤', empty: '' },
    { key: 'images', label: 'صور', icon: '▧', empty: 'سيتم عرض صور الوقاية من الأمراض المنقولة بالحشرات هنا.' },
    { key: 'videos', label: 'فيديوهات', icon: '▷', empty: 'سيتم عرض الفيديوهات التعليمية هنا.' },
    { key: 'audio', label: 'تسجيلات صوتية', icon: '◉', empty: 'سيتم عرض التسجيلات الصوتية هنا.' },
];

const quizzes = [
    { icon: '▤', title: 'اختبار أساسي', description: '5 أسئلة سريعة' },
    { icon: '★', title: 'اختبار متقدم', description: '10 أسئلة تحدي' },
];

const challenges = [
    { icon: '⊘', title: 'تحدي بدون بعوض', description: 'افحص محيطك وتخلّص من المياه الراكدة لمدة 5 أيام' },
    { icon: '♢', title: 'تحدي الحماية', description: 'استخدم وسائل الوقاية المناسبة لمدة 7 أيام' },
];

const activeTabData = computed(() => tabs.find((tab) => tab.key === activeTab.value) || tabs[0]);
</script>

<style>
.vb-screen {
    width: min(100%, 58rem);
    margin-inline: auto;
    overflow-x: hidden;
    color: #4a3215;
    font-family: 'Cairo', 'Tajawal', sans-serif;
}

.vb-header {
    position: sticky;
    top: 0;
    z-index: 20;
    display: grid;
    grid-template-areas: "spacer title back";
    grid-template-columns: 3rem minmax(0, 1fr) 3rem;
    align-items: center;
    gap: 0.55rem;
    direction: ltr;
    margin: -0.15rem -0.1rem 0.85rem;
    border-radius: 0 0 1.55rem 1.55rem;
    background: rgba(255, 253, 245, 0.95);
    padding: 0.42rem 0.25rem 0.55rem;
    box-shadow: 0 0.65rem 1.4rem rgba(160, 111, 15, 0.09);
    backdrop-filter: blur(14px);
}

.vb-header::after {
    grid-area: spacer;
    width: 2.75rem;
    height: 2.75rem;
    content: "";
}

.vb-back-button {
    grid-area: back;
}

.vb-icon-button {
    display: grid;
    width: 2.75rem;
    height: 2.75rem;
    place-items: center;
    border: 0;
    border-radius: 1rem;
    background: #ffffff;
    color: #8a5a00;
    cursor: pointer;
    box-shadow: 0 0.55rem 1.15rem rgba(160, 111, 15, 0.14);
}

.vb-icon-button svg {
    width: 1.28rem;
    height: 1.28rem;
}

.vb-icon-button path {
    fill: none;
    stroke: currentColor;
    stroke-linecap: round;
    stroke-linejoin: round;
    stroke-width: 2.55;
}

.vb-title-wrap {
    grid-area: title;
    display: flex;
    min-width: 0;
    align-items: center;
    justify-content: center;
    direction: rtl;
    gap: 0.45rem;
}

.vb-title-wrap h1 {
    overflow: hidden;
    color: #6f4408;
    font-size: 18px;
    font-weight: 900;
    line-height: 1.25;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.vb-title-wrap span {
    display: grid;
    width: 2.15rem;
    height: 2.15rem;
    flex: 0 0 auto;
    place-items: center;
    border-radius: 999px;
    background: linear-gradient(145deg, #ffc933, #f4b400);
    color: #ffffff;
    font-size: 1rem;
    font-weight: 900;
    box-shadow: 0 0.5rem 1rem rgba(244, 180, 0, 0.24);
}

.vb-content {
    display: grid;
    gap: 0.9rem;
}

.vb-card,
.vb-illustration-card {
    border: 1px solid rgba(224, 168, 0, 0.12);
    border-radius: 24px;
    background: #ffffff;
    box-shadow: 0 0.8rem 1.7rem rgba(160, 111, 15, 0.08);
}

.vb-hero-grid {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    gap: 0.9rem;
}

.vb-illustration-card {
    overflow: hidden;
    margin: 0;
}

.vb-illustration-card img {
    display: block;
    width: 100%;
    height: auto;
    max-height: 20rem;
    border-radius: 24px;
    object-fit: cover;
    object-position: center;
}

.vb-intro-card,
.vb-content-card,
.vb-action-card {
    display: grid;
    gap: 0.78rem;
    padding: 0.95rem;
}

.vb-card-title,
.vb-action-heading,
.vb-content-heading {
    display: grid;
    gap: 0.22rem;
    justify-items: center;
    text-align: center;
}

.vb-card-title {
    grid-template-columns: 1.8rem minmax(0, 1fr);
    align-items: center;
    justify-items: start;
    text-align: start;
}

.vb-card-title span,
.vb-action-heading > span,
.vb-content-heading > span {
    display: grid;
    width: 2.75rem;
    height: 2.75rem;
    place-items: center;
    border-radius: 999px;
    background: radial-gradient(circle at 30% 25%, #ffffff, #fff4c8 55%, #f4b400);
    color: #d89500;
    font-size: 1.35rem;
    box-shadow: 0 0.55rem 1rem rgba(244, 180, 0, 0.16);
}

.vb-card-title h2,
.vb-action-heading h2,
.vb-content-heading h2 {
    color: #7a4b08;
    font-size: 18px;
    font-weight: 900;
    line-height: 1.35;
}

.vb-intro-card > p {
    color: #3e495b;
    font-size: 15px;
    font-weight: 750;
    line-height: 2;
    text-align: center;
}

.vb-reminder {
    display: grid;
    grid-template-columns: 3.15rem minmax(0, 1fr);
    align-items: center;
    gap: 0.7rem;
    border: 1px solid rgba(224, 168, 0, 0.16);
    border-radius: 18px;
    background: #fff9e8;
    padding: 0.72rem;
}

.vb-reminder span {
    display: grid;
    width: 3rem;
    height: 3rem;
    place-items: center;
    border-radius: 999px;
    background: linear-gradient(145deg, #fff3b8, #f4b400);
    color: #ffffff;
    font-size: 1.4rem;
}

.vb-reminder strong {
    color: #3e495b;
    font-size: 14px;
    font-weight: 800;
    line-height: 1.8;
}

.vb-action-heading > span,
.vb-content-heading > span {
    margin-inline: auto;
}

.vb-action-heading p,
.vb-content-heading p {
    color: #4d5563;
    font-size: 13px;
    font-weight: 750;
    line-height: 1.6;
}

.vb-tabs {
    display: flex;
    overflow-x: auto;
    border: 1px solid rgba(224, 168, 0, 0.1);
    border-radius: 16px 16px 0 0;
    background: #ffffff;
    scrollbar-width: none;
}

.vb-tabs::-webkit-scrollbar {
    display: none;
}

.vb-tabs button {
    position: relative;
    display: inline-flex;
    min-width: max-content;
    flex: 1 0 auto;
    align-items: center;
    justify-content: center;
    gap: 0.38rem;
    min-height: 2.8rem;
    border: 0;
    border-inline-start: 1px solid rgba(224, 168, 0, 0.1);
    background: transparent;
    color: #818895;
    cursor: pointer;
    font: inherit;
    font-size: 13px;
    font-weight: 850;
    padding: 0 0.75rem;
}

.vb-tabs button.active {
    color: #d89500;
}

.vb-tabs button.active::after {
    content: "";
    position: absolute;
    inset-inline: 0.35rem;
    bottom: 0;
    height: 0.2rem;
    border-radius: 999px 999px 0 0;
    background: #f4b400;
}

.vb-tab-panel {
    display: grid;
    gap: 0.85rem;
    min-height: 8.4rem;
    border: 1px solid rgba(224, 168, 0, 0.1);
    border-top: 0;
    border-radius: 0 0 18px 18px;
    padding: 1rem 0.9rem;
    text-align: center;
}

.vb-tab-panel p {
    color: #3e495b;
    font-size: 15px;
    font-weight: 760;
    line-height: 2;
}

.vb-placeholder-panel {
    display: grid;
    place-items: center;
    gap: 0.4rem;
    color: #4d5563;
    font-size: 13px;
    font-weight: 800;
}

.vb-placeholder-panel span {
    color: #d89500;
    font-size: 1.75rem;
}

.vb-dots {
    display: flex;
    justify-content: center;
    gap: 0.72rem;
}

.vb-dots button {
    width: 0.62rem;
    height: 0.62rem;
    border: 0;
    border-radius: 999px;
    background: #cfd3dc;
    cursor: pointer;
    padding: 0;
    transition: width 0.18s ease, background 0.18s ease;
}

.vb-dots button.active {
    width: 1.45rem;
    background: #f4b400;
}

.vb-list {
    display: grid;
    gap: 0.55rem;
}

.vb-list-item {
    display: grid;
    grid-template-columns: 2.75rem minmax(0, 1fr) 1rem;
    align-items: center;
    gap: 0.62rem;
    min-height: 4.1rem;
    border: 1px solid rgba(224, 168, 0, 0.1);
    border-radius: 16px;
    background: #fffdf5;
    color: #8a5a00;
    cursor: pointer;
    font: inherit;
    padding: 0.55rem 0.65rem;
    text-align: start;
}

.vb-list-item > span {
    display: grid;
    width: 2.55rem;
    height: 2.55rem;
    place-items: center;
    border-radius: 999px;
    background: #fff4c8;
    color: #d89500;
    font-size: 1.16rem;
}

.vb-list-item strong {
    display: block;
    color: #7a4b08;
    font-size: 14px;
    font-weight: 900;
    line-height: 1.45;
}

.vb-list-item small {
    display: block;
    color: #4d5563;
    font-size: 12px;
    font-weight: 750;
    line-height: 1.55;
}

.vb-list-item i {
    color: #f4b400;
    font-size: 1.45rem;
    font-style: normal;
    font-weight: 900;
}

.vb-outline-button {
    min-height: 2.75rem;
    border: 1px solid rgba(224, 168, 0, 0.48);
    border-radius: 999px;
    background: #ffffff;
    color: #d89500;
    cursor: pointer;
    font: inherit;
    font-size: 15px;
    font-weight: 900;
}

@media (max-width: 520px) {
    .vb-screen {
        width: min(100%, 390px);
    }
}

@media (min-width: 760px) {
    .vb-hero-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .vb-illustration-card {
        order: -1;
    }

    .vb-illustration-card img {
        height: 100%;
        min-height: 20rem;
    }
}
</style>
