<template>
    <article class="personal-hygiene-screen" dir="rtl">
        <header class="ph-header">
            <button type="button" class="ph-icon-button ph-back-button" aria-label="الرجوع" @click="$emit('back')">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M9 18 15 12 9 6"/>
                </svg>
            </button>

            <div class="ph-title-wrap">
                <span aria-label="الرسالة رقم 2">2</span>
                <h1>النظافة الشخصية</h1>
            </div>
        </header>

        <main class="ph-content">
            <section class="ph-hero-grid" aria-label="مقدمة النظافة الشخصية">
                <figure class="ph-illustration-card">
                    <img :src="'/assets/images/page2.jpeg'" alt="عائلة تغسل اليدين وتحافظ على النظافة الشخصية">
                </figure>

                <article class="ph-card ph-intro-card">
                    <div class="ph-card-title">
                        <span aria-hidden="true">🌿</span>
                        <h2>لماذا النظافة الشخصية مهمة؟</h2>
                    </div>
                    <p>
                        غسل اليدين والاستحمام وتنظيف الأسنان يساعد على حماية الجسم من الجراثيم والأمراض. وعندما نهتم بنظافتنا الشخصية نشعر بالنشاط والراحة كل يوم.
                    </p>
                    <div class="ph-reminder">
                        <span aria-hidden="true">🫧</span>
                        <strong>تذكّر: اغسل يديك جيداً قبل الأكل وبعد استخدام الحمام.</strong>
                    </div>
                </article>
            </section>

            <section class="ph-card ph-content-card" aria-labelledby="ph-content-title">
                <div class="ph-content-heading">
                    <span aria-hidden="true">📖</span>
                    <h2 id="ph-content-title">المحتوى</h2>
                    <p>تعرف أكثر على رسالة النظافة الشخصية</p>
                </div>

                <nav class="ph-tabs" aria-label="تبويبات المحتوى">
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

                <section class="ph-tab-panel">
                    <p v-if="activeTab === 'texts'">
                        النظافة الشخصية تعني الاهتمام بنظافة الجسم والملابس والأسنان واليدين. هذه العادات اليومية تقلّل انتقال الجراثيم، وتحافظ على الصحة، وتساعد الأطفال والكبار على عيش حياة أكثر راحة ونشاطاً.
                    </p>
                    <div v-else class="ph-placeholder-panel">
                        <span aria-hidden="true">{{ activeTabData.icon }}</span>
                        <strong>{{ activeTabData.empty }}</strong>
                    </div>
                    <div class="ph-dots" aria-hidden="true">
                        <span
                            v-for="tab in tabs"
                            :key="`${tab.key}-dot`"
                            :class="{ active: activeTab === tab.key }"
                        ></span>
                    </div>
                </section>
            </section>

            <section class="ph-action-grid" aria-label="الاختبارات والتحديات">
                <article class="ph-card ph-action-card">
                    <div class="ph-action-heading">
                        <span aria-hidden="true">✅</span>
                        <div>
                            <h2>اختبارات قصيرة</h2>
                            <p>اختبر معلوماتك حول النظافة الشخصية</p>
                        </div>
                    </div>

                    <div class="ph-list">
                        <button v-for="item in quizzes" :key="item.title" type="button" class="ph-list-item">
                            <span aria-hidden="true">{{ item.icon }}</span>
                            <div>
                                <strong>{{ item.title }}</strong>
                                <small>{{ item.description }}</small>
                            </div>
                            <i aria-hidden="true">›</i>
                        </button>
                    </div>

                    <button type="button" class="ph-outline-button">ابدأ الاختبار</button>
                </article>

                <article class="ph-card ph-action-card">
                    <div class="ph-action-heading">
                        <span aria-hidden="true">🏆</span>
                        <div>
                            <h2>التحديات</h2>
                            <p>شارك في تحديات ممتعة واجمع الشارات</p>
                        </div>
                    </div>

                    <div class="ph-list">
                        <button v-for="item in challenges" :key="item.title" type="button" class="ph-list-item">
                            <span aria-hidden="true">{{ item.icon }}</span>
                            <div>
                                <strong>{{ item.title }}</strong>
                                <small>{{ item.description }}</small>
                            </div>
                            <i aria-hidden="true">›</i>
                        </button>
                    </div>

                    <button type="button" class="ph-outline-button">عرض جميع التحديات</button>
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
        icon: '🫧',
        title: 'تحدي غسل اليدين',
        description: 'اغسل يديك في الأوقات المهمة لمدة 5 أيام',
    },
    {
        icon: '🦷',
        title: 'تحدي أسنان لامعة',
        description: 'نظّف أسنانك صباحاً ومساءً لمدة 7 أيام',
    },
];

const quizzes = [
    {
        icon: '📝',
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
    { key: 'images', label: 'صور', icon: '▧', empty: 'سيتم عرض صور النظافة الشخصية هنا.' },
    { key: 'videos', label: 'فيديوهات', icon: '▷', empty: 'سيتم عرض الفيديوهات التعليمية هنا.' },
    { key: 'audio', label: 'تسجيلات صوتية', icon: '◉', empty: 'سيتم عرض التسجيلات الصوتية هنا.' },
];

const activeTabData = computed(() => tabs.find((tab) => tab.key === activeTab.value) || tabs[0]);
</script>

<style>
.personal-hygiene-screen {
    width: min(100%, 58rem);
    margin-inline: auto;
    overflow-x: hidden;
    color: #243c34;
    font-family: 'Cairo', 'Tajawal', sans-serif;
}

.ph-header {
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
    background: rgba(250, 254, 251, 0.92);
    padding: 0.42rem 0.25rem 0.55rem;
    box-shadow: 0 0.65rem 1.4rem rgba(25, 112, 72, 0.06);
    backdrop-filter: blur(14px);
}

.ph-header::after {
    grid-area: spacer;
    width: 2.75rem;
    height: 2.75rem;
    content: "";
}

.ph-back-button {
    grid-area: back;
}

.ph-more-button {
    grid-area: more;
}

.ph-icon-button {
    display: grid;
    width: 2.75rem;
    height: 2.75rem;
    place-items: center;
    border: 0;
    border-radius: 1rem;
    background: #ffffff;
    color: #13834f;
    cursor: pointer;
    box-shadow: 0 0.55rem 1.15rem rgba(30, 87, 59, 0.1);
}

.ph-icon-button svg {
    width: 1.28rem;
    height: 1.28rem;
}

.ph-icon-button path {
    fill: none;
    stroke: currentColor;
    stroke-linecap: round;
    stroke-linejoin: round;
    stroke-width: 2.55;
}

.ph-more-button {
    gap: 0.13rem;
}

.ph-more-button i {
    width: 0.3rem;
    height: 0.3rem;
    border-radius: 999px;
    background: currentColor;
}

.ph-title-wrap {
    grid-area: title;
    display: flex;
    min-width: 0;
    align-items: center;
    justify-content: center;
    direction: rtl;
    gap: 0.45rem;
}

.ph-title-wrap h1 {
    overflow: hidden;
    color: #12683f;
    font-size: 18px;
    font-weight: 900;
    line-height: 1.25;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.ph-title-wrap span {
    display: grid;
    width: 2.15rem;
    height: 2.15rem;
    flex: 0 0 auto;
    place-items: center;
    border-radius: 999px;
    background: linear-gradient(145deg, #32b767, #10884c);
    color: #ffffff;
    font-size: 1rem;
    font-weight: 900;
    box-shadow: 0 0.5rem 1rem rgba(16, 136, 76, 0.18);
}

.ph-content {
    display: grid;
    gap: 0.9rem;
}

.ph-card,
.ph-illustration-card {
    border: 1px solid rgba(31, 142, 83, 0.08);
    border-radius: 24px;
    background: #ffffff;
    box-shadow: 0 0.8rem 1.7rem rgba(23, 94, 60, 0.08);
}

.ph-hero-grid,
.ph-action-grid {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    gap: 0.9rem;
}

.ph-intro-card {
    display: grid;
    gap: 0.75rem;
    padding: 1rem;
}

.ph-card-title,
.ph-action-heading,
.ph-content-heading {
    display: grid;
    gap: 0.22rem;
    justify-items: center;
    text-align: center;
}

.ph-card-title {
    grid-template-columns: 1.8rem minmax(0, 1fr);
    align-items: center;
    justify-items: start;
    text-align: start;
}

.ph-card-title span,
.ph-action-heading > span,
.ph-content-heading > span {
    display: grid;
    width: 2.75rem;
    height: 2.75rem;
    place-items: center;
    border-radius: 999px;
    background: radial-gradient(circle at 30% 25%, #ffffff, #dff6e7 54%, #35b96d);
    color: #12824b;
    font-size: 1.35rem;
    box-shadow: 0 0.55rem 1rem rgba(16, 136, 76, 0.13);
}

.ph-card-title h2,
.ph-action-heading h2,
.ph-content-heading h2 {
    color: #137447;
    font-size: 18px;
    font-weight: 900;
    line-height: 1.35;
}

.ph-intro-card > p {
    color: #35465d;
    font-size: 15px;
    font-weight: 750;
    line-height: 2;
    text-align: center;
}

.ph-reminder {
    display: grid;
    grid-template-columns: 3.15rem minmax(0, 1fr);
    align-items: center;
    gap: 0.7rem;
    border: 1px solid rgba(31, 142, 83, 0.1);
    border-radius: 18px;
    background: #f1faf3;
    padding: 0.72rem;
}

.ph-reminder span {
    display: grid;
    width: 3rem;
    height: 3rem;
    place-items: center;
    border-radius: 999px;
    background: linear-gradient(145deg, #dff7e6, #28a960);
    font-size: 1.4rem;
}

.ph-reminder strong {
    color: #35465d;
    font-size: 14px;
    font-weight: 800;
    line-height: 1.8;
}

.ph-illustration-card {
    overflow: hidden;
    margin: 0;
}

.ph-illustration-card img {
    display: block;
    width: 100%;
    height: auto;
    max-height: 18rem;
    border-radius: 24px;
    object-fit: cover;
    object-position: center;
}

.ph-action-card {
    display: grid;
    gap: 0.78rem;
    padding: 0.95rem;
}

.ph-action-heading > span,
.ph-content-heading > span {
    margin-inline: auto;
}

.ph-action-heading p,
.ph-content-heading p {
    color: #435269;
    font-size: 13px;
    font-weight: 750;
    line-height: 1.6;
}

.ph-list {
    display: grid;
    gap: 0.55rem;
}

.ph-list-item {
    display: grid;
    grid-template-columns: 2.75rem minmax(0, 1fr) 1rem;
    align-items: center;
    gap: 0.62rem;
    min-height: 4.1rem;
    border: 1px solid rgba(31, 142, 83, 0.08);
    border-radius: 16px;
    background: #f4fbf5;
    color: #137447;
    cursor: pointer;
    font: inherit;
    padding: 0.55rem 0.65rem;
    text-align: start;
}

.ph-list-item > span {
    display: grid;
    width: 2.55rem;
    height: 2.55rem;
    place-items: center;
    border-radius: 999px;
    background: #e2f7e9;
    font-size: 1.16rem;
}

.ph-list-item strong {
    display: block;
    color: #137447;
    font-size: 14px;
    font-weight: 900;
    line-height: 1.45;
}

.ph-list-item small {
    display: block;
    color: #435269;
    font-size: 12px;
    font-weight: 750;
    line-height: 1.55;
}

.ph-list-item i {
    color: #159052;
    font-size: 1.45rem;
    font-style: normal;
    font-weight: 900;
}

.ph-outline-button {
    min-height: 2.75rem;
    border: 1px solid rgba(19, 116, 71, 0.45);
    border-radius: 999px;
    background: #ffffff;
    color: #137447;
    cursor: pointer;
    font: inherit;
    font-size: 15px;
    font-weight: 900;
}

.ph-content-card {
    display: grid;
    gap: 0.75rem;
    padding: 0.95rem;
}

.ph-tabs {
    display: flex;
    overflow-x: auto;
    border: 1px solid rgba(31, 142, 83, 0.08);
    border-radius: 16px 16px 0 0;
    background: #ffffff;
    scrollbar-width: none;
}

.ph-tabs::-webkit-scrollbar {
    display: none;
}

.ph-tabs button {
    position: relative;
    display: inline-flex;
    min-width: max-content;
    flex: 1 0 auto;
    align-items: center;
    justify-content: center;
    gap: 0.38rem;
    min-height: 2.8rem;
    border: 0;
    border-inline-start: 1px solid rgba(31, 142, 83, 0.08);
    background: transparent;
    color: #7a8793;
    cursor: pointer;
    font: inherit;
    font-size: 13px;
    font-weight: 850;
    padding: 0 0.75rem;
}

.ph-tabs button.active {
    color: #159052;
}

.ph-tabs button.active::after {
    content: "";
    position: absolute;
    inset-inline: 0.35rem;
    bottom: 0;
    height: 0.2rem;
    border-radius: 999px 999px 0 0;
    background: #159052;
}

.ph-tab-panel {
    display: grid;
    gap: 0.85rem;
    border: 1px solid rgba(31, 142, 83, 0.08);
    border-top: 0;
    border-radius: 0 0 18px 18px;
    min-height: 8.4rem;
    padding: 1rem 0.9rem;
    text-align: center;
}

.ph-tab-panel p {
    color: #35465d;
    font-size: 15px;
    font-weight: 760;
    line-height: 2;
}

.ph-placeholder-panel {
    display: grid;
    place-items: center;
    gap: 0.4rem;
    color: #435269;
    font-size: 13px;
    font-weight: 800;
}

.ph-placeholder-panel span {
    color: #159052;
    font-size: 1.75rem;
}

.ph-dots {
    display: flex;
    justify-content: center;
    gap: 0.75rem;
}

.ph-dots span {
    width: 0.62rem;
    height: 0.62rem;
    border-radius: 999px;
    background: #9aa6b2;
}

.ph-dots span.active {
    background: #159052;
}

@media (max-width: 520px) {
    .personal-hygiene-screen {
        width: min(100%, 390px);
    }
}

@media (min-width: 760px) {
    .ph-hero-grid,
    .ph-action-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .ph-illustration-card img {
        height: 100%;
        min-height: 20rem;
    }
}
</style>
