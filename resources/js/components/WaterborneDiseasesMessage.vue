<template>
    <article class="waterborne-screen" dir="rtl">
        <header class="wd-header">
            <button type="button" class="wd-icon-button wd-back-button" aria-label="الرجوع" @click="$emit('back')">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M9 18 15 12 9 6"/>
                </svg>
            </button>

            <div class="wd-title-wrap">
                <span aria-label="الرسالة رقم 6">6</span>
                <h1>الأمراض المنقولة بالماء</h1>
            </div>
        </header>

        <main class="wd-content">
            <section class="wd-hero-grid" aria-label="مقدمة الأمراض المنقولة بالماء">
                <figure class="wd-illustration-card">
                    <img :src="'/assets/images/page6.jpeg'" alt="أشخاص يستخدمون ماء آمناً ويغسلون الخضار في بيئة مخيم">
                </figure>

                <article class="wd-card wd-intro-card">
                    <div class="wd-card-title">
                        <span aria-hidden="true">🍃</span>
                        <h2>لماذا التوعية بالأمراض المنقولة بالماء مهمة؟</h2>
                    </div>
                    <p>
                        قد تنتقل بعض الأمراض عند شرب أو استخدام مياه ملوثة، لذلك يساعدنا الوعي على الوقاية واختيار مصادر مياه آمنة ونظيفة.
                    </p>
                    <div class="wd-reminder">
                        <span aria-hidden="true">🛡️</span>
                        <strong>اشرب ماءً مأموناً واغسل الخضار والفواكه بماء نظيف.</strong>
                    </div>
                </article>
            </section>

            <section class="wd-card wd-content-card" aria-labelledby="wd-content-title">
                <div class="wd-content-heading">
                    <span aria-hidden="true">📖</span>
                    <h2 id="wd-content-title">المحتوى</h2>
                    <p>تعرّف أكثر على رسالة الأمراض المنقولة بالماء</p>
                </div>

                <nav class="wd-tabs" aria-label="تبويبات المحتوى">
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

                <section class="wd-tab-panel">
                    <p v-if="activeTab === 'texts'">
                        الأمراض المنقولة بالماء قد تنتج عن شرب أو استخدام مياه ملوثة. لذلك فإن شرب الماء المأمون، وحفظه بطريقة نظيفة، والاهتمام بالنظافة الشخصية يساعد على تقليل خطر الإصابة بالإسهال والتهابات أخرى.
                    </p>
                    <div v-else class="wd-placeholder-panel">
                        <span aria-hidden="true">{{ activeTabData.icon }}</span>
                        <strong>{{ activeTabData.empty }}</strong>
                    </div>
                    <div class="wd-dots" aria-label="نقاط تمرير المحتوى">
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

            <section class="wd-action-grid" aria-label="الاختبارات والتحديات">
                <article class="wd-card wd-action-card">
                    <div class="wd-action-heading">
                        <span aria-hidden="true">✅</span>
                        <div>
                            <h2>اختبارات قصيرة</h2>
                            <p>اختبر معلوماتك حول الأمراض المنقولة بالماء</p>
                        </div>
                    </div>

                    <div class="wd-list">
                        <button v-for="item in quizzes" :key="item.title" type="button" class="wd-list-item">
                            <span aria-hidden="true">{{ item.icon }}</span>
                            <div>
                                <strong>{{ item.title }}</strong>
                                <small>{{ item.description }}</small>
                            </div>
                            <i aria-hidden="true">›</i>
                        </button>
                    </div>

                    <button type="button" class="wd-outline-button">ابدأ الاختبار</button>
                </article>

                <article class="wd-card wd-action-card">
                    <div class="wd-action-heading">
                        <span aria-hidden="true">🏆</span>
                        <div>
                            <h2>التحديات</h2>
                            <p>شارك في تحديات ممتعة واربح الشارات</p>
                        </div>
                    </div>

                    <div class="wd-list">
                        <button v-for="item in challenges" :key="item.title" type="button" class="wd-list-item">
                            <span aria-hidden="true">{{ item.icon }}</span>
                            <div>
                                <strong>{{ item.title }}</strong>
                                <small>{{ item.description }}</small>
                            </div>
                            <i aria-hidden="true">›</i>
                        </button>
                    </div>

                    <button type="button" class="wd-outline-button">عرض جميع التحديات</button>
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
        icon: '💧',
        title: 'تحدي الماء الآمن',
        description: 'اختر مصدر ماء موثوق يومياً لمدة 7 أيام',
    },
    {
        icon: '🛡️',
        title: 'تحدي الوقاية',
        description: 'شارك نصيحة عن الوقاية من تلوث الماء لمدة 3 أيام',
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
    { key: 'images', label: 'صور', icon: '▧', empty: 'سيتم عرض صور الأمراض المنقولة بالماء هنا.' },
    { key: 'videos', label: 'فيديوهات', icon: '▷', empty: 'سيتم عرض الفيديوهات التعليمية هنا.' },
    { key: 'audio', label: 'تسجيلات صوتية', icon: '◉', empty: 'سيتم عرض التسجيلات الصوتية هنا.' },
];

const activeTabData = computed(() => tabs.find((tab) => tab.key === activeTab.value) || tabs[0]);
</script>

<style>
.waterborne-screen {
    width: min(100%, 58rem);
    margin-inline: auto;
    overflow-x: hidden;
    color: #302943;
    font-family: 'Cairo', 'Tajawal', sans-serif;
}

.wd-header {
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
    background: rgba(253, 251, 255, 0.94);
    padding: 0.42rem 0.25rem 0.55rem;
    box-shadow: 0 0.65rem 1.4rem rgba(98, 61, 160, 0.08);
    backdrop-filter: blur(14px);
}

.wd-header::after {
    grid-area: spacer;
    width: 2.75rem;
    height: 2.75rem;
    content: "";
}

.wd-back-button {
    grid-area: back;
}

.wd-icon-button {
    display: grid;
    width: 2.75rem;
    height: 2.75rem;
    place-items: center;
    border: 0;
    border-radius: 1rem;
    background: #ffffff;
    color: #6c3cc7;
    cursor: pointer;
    box-shadow: 0 0.55rem 1.15rem rgba(98, 61, 160, 0.12);
}

.wd-icon-button svg {
    width: 1.28rem;
    height: 1.28rem;
}

.wd-icon-button path {
    fill: none;
    stroke: currentColor;
    stroke-linecap: round;
    stroke-linejoin: round;
    stroke-width: 2.55;
}

.wd-title-wrap {
    grid-area: title;
    display: flex;
    min-width: 0;
    align-items: center;
    justify-content: center;
    direction: rtl;
    gap: 0.45rem;
}

.wd-title-wrap h1 {
    overflow: hidden;
    color: #4f2c91;
    font-size: 18px;
    font-weight: 900;
    line-height: 1.25;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.wd-title-wrap span {
    display: grid;
    width: 2.15rem;
    height: 2.15rem;
    flex: 0 0 auto;
    place-items: center;
    border-radius: 999px;
    background: linear-gradient(145deg, #8d5be4, #6c3cc7);
    color: #ffffff;
    font-size: 1rem;
    font-weight: 900;
    box-shadow: 0 0.5rem 1rem rgba(108, 60, 199, 0.2);
}

.wd-content {
    display: grid;
    gap: 0.9rem;
}

.wd-card,
.wd-illustration-card {
    border: 1px solid rgba(108, 60, 199, 0.09);
    border-radius: 24px;
    background: #ffffff;
    box-shadow: 0 0.8rem 1.7rem rgba(98, 61, 160, 0.08);
}

.wd-hero-grid,
.wd-action-grid {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    gap: 0.9rem;
}

.wd-intro-card {
    display: grid;
    gap: 0.75rem;
    padding: 1rem;
}

.wd-card-title,
.wd-action-heading,
.wd-content-heading {
    display: grid;
    gap: 0.22rem;
    justify-items: center;
    text-align: center;
}

.wd-card-title {
    grid-template-columns: 1.8rem minmax(0, 1fr);
    align-items: center;
    justify-items: start;
    text-align: start;
}

.wd-card-title span,
.wd-action-heading > span,
.wd-content-heading > span {
    display: grid;
    width: 2.75rem;
    height: 2.75rem;
    place-items: center;
    border-radius: 999px;
    background: radial-gradient(circle at 30% 25%, #ffffff, #f0e8ff 54%, #8d5be4);
    color: #6c3cc7;
    font-size: 1.35rem;
    box-shadow: 0 0.55rem 1rem rgba(108, 60, 199, 0.15);
}

.wd-card-title h2,
.wd-action-heading h2,
.wd-content-heading h2 {
    color: #5b35a6;
    font-size: 18px;
    font-weight: 900;
    line-height: 1.35;
}

.wd-intro-card > p {
    color: #39465f;
    font-size: 15px;
    font-weight: 750;
    line-height: 2;
    text-align: center;
}

.wd-reminder {
    display: grid;
    grid-template-columns: 3.15rem minmax(0, 1fr);
    align-items: center;
    gap: 0.7rem;
    border: 1px solid rgba(108, 60, 199, 0.1);
    border-radius: 18px;
    background: #f7f2ff;
    padding: 0.72rem;
}

.wd-reminder span {
    display: grid;
    width: 3rem;
    height: 3rem;
    place-items: center;
    border-radius: 999px;
    background: linear-gradient(145deg, #f2eaff, #8056d9);
    font-size: 1.4rem;
}

.wd-reminder strong {
    color: #39465f;
    font-size: 14px;
    font-weight: 800;
    line-height: 1.8;
}

.wd-illustration-card {
    overflow: hidden;
    margin: 0;
}

.wd-illustration-card img {
    display: block;
    width: 100%;
    height: auto;
    max-height: 18rem;
    border-radius: 24px;
    object-fit: cover;
    object-position: center;
}

.wd-action-card {
    display: grid;
    gap: 0.78rem;
    padding: 0.95rem;
}

.wd-action-heading > span,
.wd-content-heading > span {
    margin-inline: auto;
}

.wd-action-heading p,
.wd-content-heading p {
    color: #4a5264;
    font-size: 13px;
    font-weight: 750;
    line-height: 1.6;
}

.wd-list {
    display: grid;
    gap: 0.55rem;
}

.wd-list-item {
    display: grid;
    grid-template-columns: 2.75rem minmax(0, 1fr) 1rem;
    align-items: center;
    gap: 0.62rem;
    min-height: 4.1rem;
    border: 1px solid rgba(108, 60, 199, 0.08);
    border-radius: 16px;
    background: #f8f4ff;
    color: #5b35a6;
    cursor: pointer;
    font: inherit;
    padding: 0.55rem 0.65rem;
    text-align: start;
}

.wd-list-item > span {
    display: grid;
    width: 2.55rem;
    height: 2.55rem;
    place-items: center;
    border-radius: 999px;
    background: #efe7ff;
    font-size: 1.16rem;
}

.wd-list-item strong {
    display: block;
    color: #5b35a6;
    font-size: 14px;
    font-weight: 900;
    line-height: 1.45;
}

.wd-list-item small {
    display: block;
    color: #4a5264;
    font-size: 12px;
    font-weight: 750;
    line-height: 1.55;
}

.wd-list-item i {
    color: #7a4ed1;
    font-size: 1.45rem;
    font-style: normal;
    font-weight: 900;
}

.wd-outline-button {
    min-height: 2.75rem;
    border: 1px solid rgba(108, 60, 199, 0.42);
    border-radius: 999px;
    background: #ffffff;
    color: #5b35a6;
    cursor: pointer;
    font: inherit;
    font-size: 15px;
    font-weight: 900;
}

.wd-content-card {
    display: grid;
    gap: 0.75rem;
    padding: 0.95rem;
}

.wd-tabs {
    display: flex;
    overflow-x: auto;
    border: 1px solid rgba(108, 60, 199, 0.08);
    border-radius: 16px 16px 0 0;
    background: #ffffff;
    scrollbar-width: none;
}

.wd-tabs::-webkit-scrollbar {
    display: none;
}

.wd-tabs button {
    position: relative;
    display: inline-flex;
    min-width: max-content;
    flex: 1 0 auto;
    align-items: center;
    justify-content: center;
    gap: 0.38rem;
    min-height: 2.8rem;
    border: 0;
    border-inline-start: 1px solid rgba(108, 60, 199, 0.08);
    background: transparent;
    color: #818895;
    cursor: pointer;
    font: inherit;
    font-size: 13px;
    font-weight: 850;
    padding: 0 0.75rem;
}

.wd-tabs button.active {
    color: #6c3cc7;
}

.wd-tabs button.active::after {
    content: "";
    position: absolute;
    inset-inline: 0.35rem;
    bottom: 0;
    height: 0.2rem;
    border-radius: 999px 999px 0 0;
    background: #6c3cc7;
}

.wd-tab-panel {
    display: grid;
    gap: 0.85rem;
    border: 1px solid rgba(108, 60, 199, 0.08);
    border-top: 0;
    border-radius: 0 0 18px 18px;
    min-height: 8.4rem;
    padding: 1rem 0.9rem;
    text-align: center;
}

.wd-tab-panel p {
    color: #39465f;
    font-size: 15px;
    font-weight: 760;
    line-height: 2;
}

.wd-placeholder-panel {
    display: grid;
    place-items: center;
    gap: 0.4rem;
    color: #4a5264;
    font-size: 13px;
    font-weight: 800;
}

.wd-placeholder-panel span {
    color: #6c3cc7;
    font-size: 1.75rem;
}

.wd-dots {
    display: flex;
    justify-content: center;
    gap: 0.72rem;
}

.wd-dots button {
    width: 0.62rem;
    height: 0.62rem;
    border: 0;
    border-radius: 999px;
    background: #cfc7dc;
    cursor: pointer;
    padding: 0;
    transition: width 0.18s ease, background 0.18s ease;
}

.wd-dots button.active {
    width: 1.45rem;
    background: #6c3cc7;
}

@media (max-width: 520px) {
    .waterborne-screen {
        width: min(100%, 390px);
    }
}

@media (min-width: 760px) {
    .wd-hero-grid,
    .wd-action-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .wd-illustration-card img {
        height: 100%;
        min-height: 20rem;
    }
}
</style>
