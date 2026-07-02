<template>
    <article class="db-screen" dir="rtl">
        <header class="db-header">
            <button type="button" class="db-icon-button db-back-button" aria-label="الرجوع" @click="$emit('back')">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M9 18 15 12 9 6"/>
                </svg>
            </button>

            <div class="db-title-wrap">
                <span aria-label="الرسالة رقم 8">8</span>
                <h1>التعامل مع الجثث المتحللة</h1>
            </div>
        </header>

        <main class="db-content">
            <section class="db-hero-grid" aria-label="مقدمة التعامل مع الجثث المتحللة">
                <figure class="db-illustration-card">
                    <img :src="'/assets/images/page8.jpeg'" alt="طاقم مختص يرتدي معدات الوقاية ويتبع إجراءات السلامة">
                </figure>

                <article class="db-card db-intro-card">
                    <div class="db-card-title">
                        <span aria-hidden="true">✚</span>
                        <h2>لماذا التعامل الآمن مع الجثث المتحللة؟</h2>
                    </div>
                    <p>
                        التعامل غير الآمن مع الجثث المتحللة قد يعرّض الأشخاص لمخاطر صحية ونفسية. لذلك يجب اتباع التعليمات، واستخدام وسائل الوقاية، والتعامل باحترام وحرص.
                    </p>
                    <div class="db-reminder">
                        <span aria-hidden="true">✚</span>
                        <strong>تذكّر: ارتدِ معدات الوقاية وبلّغ الجهات المختصة ولا تلمس الجثث دون تدريب.</strong>
                    </div>
                </article>
            </section>

            <section class="db-card db-content-card" aria-labelledby="db-content-title">
                <div class="db-content-heading">
                    <span aria-hidden="true">▤</span>
                    <h2 id="db-content-title">المحتوى</h2>
                    <p>تعرّف أكثر على رسالة التعامل مع الجثث المتحللة</p>
                </div>

                <nav class="db-tabs" aria-label="تبويبات المحتوى">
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

                <section class="db-tab-panel">
                    <p v-if="activeTab === 'texts'">
                        التعامل مع الجثث المتحللة يتطلب احتراماً شديداً واتباع إجراءات السلامة العامة. استخدام القفازات ووسائل الحماية، والالتزام بالتعليمات الرسمية، يساعد على تقليل المخاطر وحماية العاملين والمجتمع.
                    </p>
                    <div v-else class="db-placeholder-panel">
                        <span aria-hidden="true">{{ activeTabData.icon }}</span>
                        <strong>{{ activeTabData.empty }}</strong>
                    </div>

                    <div class="db-dots" aria-label="نقاط تمرير المحتوى">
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

            <section class="db-card db-action-card" aria-labelledby="db-quizzes-title">
                <div class="db-action-heading">
                    <span aria-hidden="true">☑</span>
                    <div>
                        <h2 id="db-quizzes-title">اختبارات قصيرة</h2>
                        <p>اختبر معلوماتك حول التعامل الآمن مع الجثث المتحللة</p>
                    </div>
                </div>

                <div class="db-list">
                    <button v-for="item in quizzes" :key="item.title" type="button" class="db-list-item">
                        <span aria-hidden="true">{{ item.icon }}</span>
                        <div>
                            <strong>{{ item.title }}</strong>
                            <small>{{ item.description }}</small>
                        </div>
                        <i aria-hidden="true">›</i>
                    </button>
                </div>

                <button type="button" class="db-outline-button">ابدأ الاختبار</button>
            </section>

            <section class="db-card db-action-card" aria-labelledby="db-challenges-title">
                <div class="db-action-heading">
                    <span aria-hidden="true">♕</span>
                    <div>
                        <h2 id="db-challenges-title">التحديات</h2>
                        <p>شارك في تحديات ممتعة واربح الشارات</p>
                    </div>
                </div>

                <div class="db-list">
                    <button v-for="item in challenges" :key="item.title" type="button" class="db-list-item">
                        <span aria-hidden="true">{{ item.icon }}</span>
                        <div>
                            <strong>{{ item.title }}</strong>
                            <small>{{ item.description }}</small>
                        </div>
                        <i aria-hidden="true">›</i>
                    </button>
                </div>

                <button type="button" class="db-outline-button">عرض جميع التحديات</button>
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
    { key: 'images', label: 'صور', icon: '▧', empty: 'سيتم عرض صور إجراءات الوقاية والسلامة هنا.' },
    { key: 'videos', label: 'فيديوهات', icon: '▷', empty: 'سيتم عرض الفيديوهات التعليمية هنا.' },
    { key: 'audio', label: 'تسجيلات صوتية', icon: '◉', empty: 'سيتم عرض التسجيلات الصوتية هنا.' },
];

const quizzes = [
    { icon: '▤', title: 'اختبار أساسي', description: '5 أسئلة سريعة' },
    { icon: '★', title: 'اختبار متقدم', description: '10 أسئلة تحدي' },
];

const challenges = [
    { icon: '◒', title: 'تحدي معدات الوقاية', description: 'تعرّف على أدوات الوقاية الأساسية لمدة 3 أيام' },
    { icon: '✚', title: 'تحدي السلامة', description: 'راجع خطوات الإبلاغ والتعامل الآمن لمدة 5 أيام' },
];

const activeTabData = computed(() => tabs.find((tab) => tab.key === activeTab.value) || tabs[0]);
</script>

<style>
.db-screen {
    width: min(100%, 58rem);
    margin-inline: auto;
    overflow-x: hidden;
    color: #173f43;
    font-family: 'Cairo', 'Tajawal', sans-serif;
}

.db-header {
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
    background: rgba(244, 254, 254, 0.95);
    padding: 0.42rem 0.25rem 0.55rem;
    box-shadow: 0 0.65rem 1.4rem rgba(17, 181, 185, 0.09);
    backdrop-filter: blur(14px);
}

.db-header::after {
    grid-area: spacer;
    width: 2.75rem;
    height: 2.75rem;
    content: "";
}

.db-back-button {
    grid-area: back;
}

.db-icon-button {
    display: grid;
    width: 2.75rem;
    height: 2.75rem;
    place-items: center;
    border: 0;
    border-radius: 1rem;
    background: #ffffff;
    color: #078b91;
    cursor: pointer;
    box-shadow: 0 0.55rem 1.15rem rgba(17, 181, 185, 0.14);
}

.db-icon-button svg {
    width: 1.28rem;
    height: 1.28rem;
}

.db-icon-button path {
    fill: none;
    stroke: currentColor;
    stroke-linecap: round;
    stroke-linejoin: round;
    stroke-width: 2.55;
}

.db-title-wrap {
    grid-area: title;
    display: flex;
    min-width: 0;
    align-items: center;
    justify-content: center;
    direction: rtl;
    gap: 0.45rem;
}

.db-title-wrap h1 {
    overflow: hidden;
    color: #0b7379;
    font-size: 18px;
    font-weight: 900;
    line-height: 1.25;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.db-title-wrap span {
    display: grid;
    width: 2.25rem;
    height: 2.25rem;
    flex: 0 0 auto;
    place-items: center;
    border: 2px solid rgba(255, 255, 255, 0.85);
    border-radius: 0.7rem 0.7rem 1.05rem 1.05rem;
    background: linear-gradient(145deg, #26cbd0, #079aa1);
    color: #ffffff;
    font-size: 1rem;
    font-weight: 900;
    box-shadow: 0 0.5rem 1rem rgba(17, 181, 185, 0.24);
}

.db-content {
    display: grid;
    gap: 0.9rem;
}

.db-card,
.db-illustration-card {
    border: 1px solid rgba(17, 181, 185, 0.12);
    border-radius: 24px;
    background: #ffffff;
    box-shadow: 0 0.8rem 1.7rem rgba(17, 181, 185, 0.08);
}

.db-hero-grid {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    gap: 0.9rem;
}

.db-illustration-card {
    overflow: hidden;
    margin: 0;
}

.db-illustration-card img {
    display: block;
    width: 100%;
    height: auto;
    max-height: 20rem;
    border-radius: 24px;
    object-fit: cover;
    object-position: center;
}

.db-intro-card,
.db-content-card,
.db-action-card {
    display: grid;
    gap: 0.78rem;
    padding: 0.95rem;
}

.db-card-title,
.db-action-heading,
.db-content-heading {
    display: grid;
    gap: 0.22rem;
    justify-items: center;
    text-align: center;
}

.db-card-title {
    grid-template-columns: 1.8rem minmax(0, 1fr);
    align-items: center;
    justify-items: start;
    text-align: start;
}

.db-card-title span,
.db-action-heading > span,
.db-content-heading > span {
    display: grid;
    width: 2.75rem;
    height: 2.75rem;
    place-items: center;
    border-radius: 999px;
    background: radial-gradient(circle at 30% 25%, #ffffff, #d9fafa 55%, #18aeb5);
    color: #079aa1;
    font-size: 1.35rem;
    box-shadow: 0 0.55rem 1rem rgba(17, 181, 185, 0.16);
}

.db-card-title h2,
.db-action-heading h2,
.db-content-heading h2 {
    color: #0b7379;
    font-size: 18px;
    font-weight: 900;
    line-height: 1.35;
}

.db-intro-card > p {
    color: #3e495b;
    font-size: 15px;
    font-weight: 750;
    line-height: 2;
    text-align: center;
}

.db-reminder {
    display: grid;
    grid-template-columns: 3.15rem minmax(0, 1fr);
    align-items: center;
    gap: 0.7rem;
    border: 1px solid rgba(17, 181, 185, 0.16);
    border-radius: 18px;
    background: #eafbfb;
    padding: 0.72rem;
}

.db-reminder span {
    display: grid;
    width: 3rem;
    height: 3rem;
    place-items: center;
    border-radius: 999px;
    background: linear-gradient(145deg, #d9fbfb, #18aeb5);
    color: #ffffff;
    font-size: 1.4rem;
}

.db-reminder strong {
    color: #3e495b;
    font-size: 14px;
    font-weight: 800;
    line-height: 1.8;
}

.db-action-heading > span,
.db-content-heading > span {
    margin-inline: auto;
}

.db-action-heading p,
.db-content-heading p {
    color: #4d5563;
    font-size: 13px;
    font-weight: 750;
    line-height: 1.6;
}

.db-tabs {
    display: flex;
    overflow-x: auto;
    border: 1px solid rgba(17, 181, 185, 0.1);
    border-radius: 16px 16px 0 0;
    background: #ffffff;
    scrollbar-width: none;
}

.db-tabs::-webkit-scrollbar {
    display: none;
}

.db-tabs button {
    position: relative;
    display: inline-flex;
    min-width: max-content;
    flex: 1 0 auto;
    align-items: center;
    justify-content: center;
    gap: 0.38rem;
    min-height: 2.8rem;
    border: 0;
    border-inline-start: 1px solid rgba(17, 181, 185, 0.1);
    background: transparent;
    color: #818895;
    cursor: pointer;
    font: inherit;
    font-size: 13px;
    font-weight: 850;
    padding: 0 0.75rem;
}

.db-tabs button.active {
    color: #079aa1;
}

.db-tabs button.active::after {
    content: "";
    position: absolute;
    inset-inline: 0.35rem;
    bottom: 0;
    height: 0.2rem;
    border-radius: 999px 999px 0 0;
    background: #18aeb5;
}

.db-tab-panel {
    display: grid;
    gap: 0.85rem;
    min-height: 8.4rem;
    border: 1px solid rgba(17, 181, 185, 0.1);
    border-top: 0;
    border-radius: 0 0 18px 18px;
    padding: 1rem 0.9rem;
    text-align: center;
}

.db-tab-panel p {
    color: #3e495b;
    font-size: 15px;
    font-weight: 760;
    line-height: 2;
}

.db-placeholder-panel {
    display: grid;
    place-items: center;
    gap: 0.4rem;
    color: #4d5563;
    font-size: 13px;
    font-weight: 800;
}

.db-placeholder-panel span {
    color: #079aa1;
    font-size: 1.75rem;
}

.db-dots {
    display: flex;
    justify-content: center;
    gap: 0.72rem;
}

.db-dots button {
    width: 0.62rem;
    height: 0.62rem;
    border: 0;
    border-radius: 999px;
    background: #cfd3dc;
    cursor: pointer;
    padding: 0;
    transition: width 0.18s ease, background 0.18s ease;
}

.db-dots button.active {
    width: 1.45rem;
    background: #18aeb5;
}

.db-list {
    display: grid;
    gap: 0.55rem;
}

.db-list-item {
    display: grid;
    grid-template-columns: 2.75rem minmax(0, 1fr) 1rem;
    align-items: center;
    gap: 0.62rem;
    min-height: 4.1rem;
    border: 1px solid rgba(17, 181, 185, 0.1);
    border-radius: 16px;
    background: #f4fefe;
    color: #078b91;
    cursor: pointer;
    font: inherit;
    padding: 0.55rem 0.65rem;
    text-align: start;
}

.db-list-item > span {
    display: grid;
    width: 2.55rem;
    height: 2.55rem;
    place-items: center;
    border-radius: 999px;
    background: #d9fafa;
    color: #079aa1;
    font-size: 1.16rem;
}

.db-list-item strong {
    display: block;
    color: #0b7379;
    font-size: 14px;
    font-weight: 900;
    line-height: 1.45;
}

.db-list-item small {
    display: block;
    color: #4d5563;
    font-size: 12px;
    font-weight: 750;
    line-height: 1.55;
}

.db-list-item i {
    color: #18aeb5;
    font-size: 1.45rem;
    font-style: normal;
    font-weight: 900;
}

.db-outline-button {
    min-height: 2.75rem;
    border: 1px solid rgba(17, 181, 185, 0.48);
    border-radius: 999px;
    background: #ffffff;
    color: #078b91;
    cursor: pointer;
    font: inherit;
    font-size: 15px;
    font-weight: 900;
}

@media (max-width: 520px) {
    .db-screen {
        width: min(100%, 390px);
    }
}

@media (min-width: 760px) {
    .db-hero-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .db-illustration-card {
        order: -1;
    }

    .db-illustration-card img {
        height: 100%;
        min-height: 20rem;
    }
}
</style>
