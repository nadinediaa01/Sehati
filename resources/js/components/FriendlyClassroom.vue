<template>
    <section class="friendly-classroom-screen" dir="rtl" aria-labelledby="friendly-classroom-title">
        <div v-if="!selectedTopic" class="friendly-classroom-shell">
            <header class="fc-welcome">
                <div class="fc-avatar fc-avatar-boy">
                    <img :src="assets.boy" alt="طفل مبتسم">
                </div>

                <div class="fc-welcome-copy">
                    <i class="fc-spark fc-spark-yellow" aria-hidden="true"></i>
                    <i class="fc-spark fc-spark-purple" aria-hidden="true"></i>
                    <i class="fc-spark fc-spark-green" aria-hidden="true"></i>
                    <i class="fc-spark fc-spark-blue" aria-hidden="true"></i>
                    <h1 id="friendly-classroom-title">مرحباً يا <span>بطل</span></h1>
                    <p>مستكشف النظافة</p>
                </div>

                <div class="fc-avatar fc-avatar-girl">
                    <img :src="assets.girl" alt="طفلة مبتسمة">
                    <button type="button" aria-label="الرجوع إلى الصفحة الرئيسية" @click="$emit('back')">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M9 18 15 12 9 6"/>
                        </svg>
                    </button>
                </div>
            </header>

            <div class="fc-cloud-heading" aria-label="محطات الرسائل الصحية">
                <span>محطات الرسائل الصحية</span>
            </div>

            <section class="fc-topic-grid" aria-label="رسائل الصف الصديق">
                <button
                    v-for="(topic, index) in topics"
                    :key="topic.key"
                    type="button"
                    class="fc-topic-card"
                    :class="topic.className"
                    :style="{ '--fc-delay': `${index * 70}ms` }"
                    @click="openTopic(topic)"
                >
                    <span class="fc-card-number" aria-hidden="true">{{ index + 1 }}</span>
                    <span class="fc-card-figure">
                        <img :src="topic.image" :alt="topic.alt">
                    </span>
                    <span class="fc-card-title">
                        <strong>{{ topic.title }}</strong>
                    </span>
                </button>
            </section>

            <section class="fc-progress-card" aria-label="تقدم الطفل">
                <img :src="assets.star" alt="نجمة إنجاز صفراء">
                <div>
                    <strong>أنت رائع!</strong>
                    <span>3/4 مهام مكتملة</span>
                </div>
                <div class="fc-stars" aria-label="ثلاث نجوم مكتملة من أصل أربع">
                    <StarIcon v-for="index in 4" :key="index" :filled="index <= 3" />
                </div>
            </section>
        </div>

        <SafeWaterFriendClass
            v-else-if="selectedTopic.key === 'clean-water'"
            @back="selectedTopic = null"
        />

        <PersonalHygieneFriendlyClass
            v-else-if="selectedTopic.key === 'personal-hygiene'"
            @back="selectedTopic = null"
        />

        <ToiletUseFriendlyClass
            v-else-if="selectedTopic.key === 'toilet-use'"
            @back="selectedTopic = null"
        />

        <WasteDisposalFriendlyClass
            v-else-if="selectedTopic.key === 'waste-management'"
            @back="selectedTopic = null"
        />

        <WaterborneDiseasesFriendlyClass
            v-else-if="selectedTopic.key === 'waterborne-disease'"
            @back="selectedTopic = null"
        />

        <VectorBorneDiseasesFriendlyClass
            v-else-if="selectedTopic.key === 'insect-disease'"
            @back="selectedTopic = null"
        />

        <article v-else class="fc-topic-detail">
            <header>
                <button type="button" aria-label="الرجوع إلى الصف الصديق" @click="selectedTopic = null">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M9 18 15 12 9 6"/>
                    </svg>
                </button>
                <div>
                    <span>الصف الصديق</span>
                    <h2>{{ selectedTopic.title }}</h2>
                </div>
            </header>

            <section class="fc-detail-card" :class="selectedTopic.className">
                <img :src="selectedTopic.image" :alt="selectedTopic.alt">
                <p>{{ selectedTopic.message }}</p>
            </section>
        </article>
    </section>
</template>

<script setup>
import { defineComponent, h, ref } from 'vue';
import PersonalHygieneFriendlyClass from './PersonalHygieneFriendlyClass.vue';
import SafeWaterFriendClass from './SafeWaterFriendClass.vue';
import ToiletUseFriendlyClass from './ToiletUseFriendlyClass.vue';
import WasteDisposalFriendlyClass from './WasteDisposalFriendlyClass.vue';
import WaterborneDiseasesFriendlyClass from './WaterborneDiseasesFriendlyClass.vue';
import VectorBorneDiseasesFriendlyClass from './VectorBorneDiseasesFriendlyClass.vue';

defineEmits(['back']);

const basePath = '/assets/images/friendly-classroom';

const assets = {
    boy: `${basePath}/classroom-boy-avatar.png`,
    girl: `${basePath}/classroom-girl-avatar.png`,
    star: '/assets/images/star.png',
};

const topics = [
    {
        key: 'clean-water',
        title: 'المياه النظيفة',
        image: '/assets/images/1fc.png',
        alt: 'كوب ماء نظيف كرتوني',
        className: 'fc-topic-blue',
        message: 'اشرب ماءً نظيفاً من مصدر آمن، واحفظه في وعاء مغطى ونظيف.',
    },
    {
        key: 'personal-hygiene',
        title: 'النظافة الشخصية',
        image: '/assets/images/2fc.png',
        alt: 'أدوات نظافة شخصية كرتونية',
        className: 'fc-topic-lavender',
        message: 'اغسل يديك بالماء والصابون، ونظف جسمك وأسنانك كل يوم.',
    },
    {
        key: 'toilet-use',
        title: 'استخدام المرحاض',
        image: '/assets/images/3fc.png',
        alt: 'مرحاض نظيف كرتوني',
        className: 'fc-topic-green',
        message: 'اترك المرحاض نظيفاً بعد الاستخدام، واغسل يديك جيداً.',
    },
    {
        key: 'waste-management',
        title: 'التخلص من النفايات',
        image: '/assets/images/4fc.png',
        alt: 'حاوية نفايات وإعادة تدوير كرتونية',
        className: 'fc-topic-cream',
        message: 'ضع النفايات في المكان الصحيح، وساعد في بقاء الصف والبيت نظيفين.',
    },
    {
        key: 'waterborne-disease',
        title: 'الأمراض المعدية\nوالمنقولة بالماء',
        image: '/assets/images/5fc.png',
        alt: 'درع طبي وقطرات ماء كرتونية',
        className: 'fc-topic-medical',
        message: 'الماء الملوث قد يسبب المرض، لذلك نختار الماء الآمن ونغسل أيدينا.',
    },
    {
        key: 'insect-disease',
        title: 'الأمراض المنقولة\nبالحشرات',
        image: '/assets/images/6fc.png',
        alt: 'علامة منع الحشرات وعبوة حماية كرتونية',
        className: 'fc-topic-yellow',
        message: 'أبعد المياه الراكدة والنفايات، واستخدم وسائل الحماية من الحشرات.',
    },
];

const selectedTopic = ref(null);

function openTopic(topic) {
    selectedTopic.value = topic;
}

const StarIcon = defineComponent({
    props: {
        filled: {
            type: Boolean,
            default: false,
        },
    },
    setup(props) {
        return () => h('svg', {
            class: ['fc-star-icon', { filled: props.filled }],
            viewBox: '0 0 24 24',
            'aria-hidden': 'true',
        }, [
            h('path', {
                d: 'M12 2.8 14.8 8.6l6.4.9-4.6 4.5 1.1 6.4L12 17.4l-5.7 3 1.1-6.4-4.6-4.5 6.4-.9L12 2.8Z',
            }),
        ]);
    },
});
</script>

<style scoped>
.friendly-classroom-screen {
    min-height: 100vh;
    overflow-x: hidden;
    background:
        linear-gradient(180deg, rgba(229, 249, 255, 0.12), rgba(229, 255, 224, 0.2)),
        url("/assets/images/friendlyclass.png") center top / cover no-repeat fixed;
    color: #0b3470;
    font-family: "Cairo", sans-serif;
}

.friendly-classroom-shell {
    width: min(100%, 31rem);
    margin: 0 auto;
    padding: max(1rem, env(safe-area-inset-top)) 1rem max(1.1rem, env(safe-area-inset-bottom));
    animation: fc-screen-in 420ms ease both;
}

.fc-welcome {
    position: relative;
    display: flex;
    align-items: center;
    gap: 0.7rem;
    min-height: 5.2rem;
}

.fc-avatar {
    position: relative;
    display: grid;
    width: 4.15rem;
    aspect-ratio: 1;
    place-items: center;
    overflow: hidden;
    border: 3px solid #f5f9ff;
    border-radius: 999px;
    background: #ffffff;
    box-shadow: 0 0.7rem 1.45rem rgba(36, 72, 112, 0.14);
}

.fc-avatar-girl {
    width: 3.35rem;
    margin-inline-start: auto;
}

.fc-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.fc-avatar-girl button {
    position: absolute;
    inset: auto auto 0.02rem -0.18rem;
    display: grid;
    width: 1.75rem;
    aspect-ratio: 1;
    place-items: center;
    border: 0;
    border-radius: 999px;
    background: #ffffff;
    color: #178de7;
    box-shadow: 0 0.45rem 1rem rgba(38, 103, 159, 0.2);
}

.fc-avatar-girl svg,
.fc-topic-detail button svg {
    width: 1.35rem;
    height: 1.35rem;
    fill: none;
    stroke: currentColor;
    stroke-linecap: round;
    stroke-linejoin: round;
    stroke-width: 3.2;
}

.fc-avatar-girl svg {
    transform: scaleX(-1);
}

.fc-welcome-copy {
    position: relative;
    flex: 1 1 auto;
    min-width: 8.8rem;
    text-align: start;
}

.fc-welcome-copy h1 {
    margin: 0;
    color: #ffffff;
    font-size: clamp(1.28rem, 5.9vw, 1.55rem);
    font-weight: 900;
    line-height: 1.2;
}

.fc-welcome-copy h1 span {
    color: #ffd54f;
}

.fc-welcome-copy p {
    margin: 0.16rem 0 0;
    color: #ffe082;
    font-size: clamp(0.88rem, 3.8vw, 1rem);
    font-weight: 800;
}

.fc-spark {
    position: absolute;
    width: 0.75rem;
    height: 0.75rem;
    transform: rotate(45deg);
}

.fc-spark::before,
.fc-spark::after {
    position: absolute;
    inset: 0;
    margin: auto;
    content: "";
    border-radius: 999px;
    background: currentColor;
}

.fc-spark::before {
    width: 100%;
    height: 0.22rem;
}

.fc-spark::after {
    width: 0.22rem;
    height: 100%;
}

.fc-spark-yellow { inset: -0.42rem auto auto 1.9rem; color: #ffc928; transform: rotate(45deg) scale(0.72); }
.fc-spark-purple { inset: 1.95rem auto auto -0.15rem; color: #a98cf5; transform: rotate(28deg) scale(0.55); }
.fc-spark-green { inset: 0.42rem 0.1rem auto auto; color: #35cc83; transform: rotate(48deg) scale(0.55); }
.fc-spark-blue { inset: 2.52rem 2.55rem auto auto; color: #22abe8; transform: rotate(22deg) scale(0.5); }

.fc-cloud-heading {
    position: relative;
    display: grid;
    place-items: center;
    justify-self: center;
    width: min(100%, 22rem);
    min-height: 4.1rem;
    margin-top: 0.7rem;
    padding: 0.55rem 1.2rem;
    color: #113f7e;
    text-align: center;
    filter: drop-shadow(0 0.55rem 0.95rem rgba(36, 72, 112, 0.13));
}

.fc-cloud-heading::before {
    content: '';
    position: absolute;
    inset: 0;
    border: 0.14rem dashed rgba(40, 139, 216, 0.2);
    border-radius: 999px;
    background: #ffffff;
    box-shadow:
        inset 0 0 0 0.18rem rgba(255, 255, 255, 0.9),
        0 0.35rem 1rem rgba(36, 72, 112, 0.08);
    clip-path: polygon(
        7% 50%, 10% 31%, 21% 28%, 27% 14%, 40% 16%,
        48% 7%, 62% 15%, 73% 12%, 82% 26%, 92% 29%,
        96% 49%, 92% 69%, 80% 72%, 73% 86%, 60% 84%,
        51% 93%, 39% 84%, 27% 87%, 20% 73%, 10% 70%
    );
}

.fc-cloud-heading span {
    position: relative;
    z-index: 1;
    color: #113f7e;
    font-size: clamp(1.15rem, 5vw, 1.62rem);
    font-weight: 900;
    line-height: 1.25;
}

.fc-topic-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 0.88rem;
    margin-top: 0.78rem;
}

.fc-topic-card {
    position: relative;
    display: grid;
    grid-template-rows: 1fr auto;
    align-items: end;
    justify-items: center;
    min-height: clamp(8.8rem, 38.8vw, 10.95rem);
    overflow: visible;
    border: 2px solid rgba(255, 255, 255, 0.78);
    border-radius: 1.25rem;
    color: #133a78;
    cursor: pointer;
    padding: 0.98rem 0.5rem 0.58rem;
    text-align: center;
    box-shadow: 0 0.75rem 1.35rem rgba(32, 99, 78, 0.14);
    animation: fc-card-in 360ms ease both;
    animation-delay: var(--fc-delay);
    transition: transform 150ms ease, box-shadow 150ms ease;
}

.fc-topic-card:active {
    transform: scale(0.965);
    box-shadow: 0 0.45rem 0.95rem rgba(32, 99, 78, 0.11);
}

.fc-topic-card:focus-visible {
    outline: 3px solid rgba(25, 118, 210, 0.25);
    outline-offset: 0.18rem;
}

.fc-card-number {
    position: absolute;
    inset: -0.85rem auto auto 50%;
    z-index: 2;
    display: grid;
    width: 1.9rem;
    aspect-ratio: 1;
    place-items: center;
    border: 0.16rem solid #ffffff;
    border-radius: 999px;
    background: var(--fc-number, linear-gradient(145deg, #54c4ed, #2f9fd5));
    color: #ffffff;
    font-size: 0.9rem;
    font-weight: 900;
    line-height: 1;
    transform: translateX(-50%);
    box-shadow: 0 0.32rem 0.8rem rgba(25, 82, 126, 0.18);
}

.fc-card-figure {
    display: grid;
    width: min(7rem, 92%);
    min-height: 6.25rem;
    place-items: center;
    overflow: hidden;
}

.fc-card-figure img {
    width: 100%;
    max-height: 6.75rem;
    object-fit: contain;
}

.fc-card-title {
    display: grid;
    align-items: center;
    min-height: 2.55rem;
    min-width: 0;
}

.fc-card-title strong {
    display: block;
    white-space: pre-line;
    color: var(--fc-title, #113f7e);
    font-size: clamp(0.78rem, 3.35vw, 0.92rem);
    font-weight: 900;
    line-height: 1.35;
    overflow-wrap: anywhere;
}

.fc-topic-card:nth-child(n + 5) .fc-card-title strong {
    font-size: clamp(0.7rem, 3vw, 0.84rem);
}

.fc-topic-blue {
    --fc-number: linear-gradient(145deg, #64c7ef, #2d9ed7);
    background: linear-gradient(180deg, #dff7ff, #c9efff);
}

.fc-topic-lavender {
    --fc-number: linear-gradient(145deg, #caa7f5, #9b78dd);
    background: linear-gradient(180deg, #f5e9ff, #ead9ff);
}

.fc-topic-green {
    --fc-title: #147241;
    --fc-number: linear-gradient(145deg, #75cf8d, #43ad68);
    background: linear-gradient(180deg, #edffd8, #dff7c8);
}

.fc-topic-cream {
    --fc-title: #94421f;
    --fc-number: linear-gradient(145deg, #f1d15d, #d8aa2e);
    background: linear-gradient(180deg, #fff2c8, #ffe5a3);
}

.fc-topic-medical {
    --fc-title: #b63d52;
    --fc-number: linear-gradient(145deg, #f49eaa, #da6778);
    background: linear-gradient(180deg, #ffd9df, #ffc2cc);
}

.fc-topic-yellow {
    --fc-title: #a76024;
    --fc-number: linear-gradient(145deg, #f0b46f, #d8863e);
    background: linear-gradient(180deg, #ffe7c7, #ffd4a3);
}

.fc-progress-card {
    display: grid;
    grid-template-columns: 4.2rem minmax(0, 1fr) auto;
    align-items: center;
    gap: 0.65rem;
    margin-top: clamp(2.4rem, 8vh, 4.8rem);
    border: 1px solid #e4ebf3;
    border-radius: 1.45rem;
    background: rgba(255, 255, 255, 0.96);
    padding: 0.72rem 0.8rem;
    box-shadow: 0 0.7rem 1.6rem rgba(42, 84, 126, 0.08);
}

.fc-progress-card img {
    width: 3.55rem;
    height: 3.55rem;
    object-fit: contain;
}

.fc-progress-card strong,
.fc-progress-card span {
    display: block;
}

.fc-progress-card strong {
    color: #173477;
    font-size: 1.08rem;
    font-weight: 900;
}

.fc-progress-card span {
    margin-top: 0.1rem;
    color: #39577d;
    font-size: 0.88rem;
    font-weight: 800;
}

.fc-stars {
    display: flex;
    gap: 0.24rem;
}

.fc-star-icon {
    width: 1.95rem;
    height: 1.95rem;
    fill: #dfe4ea;
    filter: drop-shadow(0 0.18rem 0.15rem rgba(84, 97, 117, 0.12));
}

.fc-star-icon.filled {
    fill: #ffc928;
}

.fc-topic-detail {
    width: min(100%, 31rem);
    min-height: 100vh;
    margin: 0 auto;
    padding: max(1rem, env(safe-area-inset-top)) 1rem 1.5rem;
    animation: fc-screen-in 300ms ease both;
}

.fc-topic-detail header {
    display: flex;
    align-items: center;
    gap: 0.85rem;
}

.fc-topic-detail button {
    display: grid;
    width: 3rem;
    aspect-ratio: 1;
    place-items: center;
    border: 0;
    border-radius: 999px;
    background: #ffffff;
    color: #1976d2;
    box-shadow: 0 0.5rem 1rem rgba(42, 84, 126, 0.12);
}

.fc-topic-detail header span {
    display: block;
    color: #f28c00;
    font-size: 0.9rem;
    font-weight: 900;
}

.fc-topic-detail h2 {
    margin: 0.1rem 0 0;
    white-space: pre-line;
    color: #173477;
    font-size: 1.14rem;
    font-weight: 900;
    line-height: 1.35;
}

.fc-detail-card {
    display: grid;
    gap: 1rem;
    margin-top: 1rem;
    border-radius: 1.7rem;
    padding: 1.2rem;
    text-align: center;
    box-shadow: 0 0.85rem 1.8rem rgba(42, 84, 126, 0.1);
}

.fc-detail-card img {
    justify-self: center;
    width: min(15rem, 76vw);
    max-height: 15rem;
    object-fit: contain;
}

.fc-detail-card p {
    margin: 0;
    color: #173477;
    font-size: 1.08rem;
    font-weight: 850;
    line-height: 1.9;
}

@keyframes fc-screen-in {
    from {
        opacity: 0;
        transform: translateY(0.8rem);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fc-card-in {
    from {
        opacity: 0;
        transform: translateY(0.6rem) scale(0.96);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

@media (max-width: 374px) {
    .friendly-classroom-shell,
    .fc-topic-detail {
        padding-inline: 0.75rem;
    }

    .fc-avatar {
        width: 3.85rem;
    }

    .fc-avatar-girl {
        width: 3.05rem;
    }

    .fc-welcome {
        gap: 0.55rem;
    }

    .fc-welcome-copy {
        min-width: 7.6rem;
    }

    .fc-welcome-copy h1 {
        font-size: 1.22rem;
    }

    .fc-welcome-copy p {
        font-size: 0.84rem;
    }

    .fc-topic-grid {
        gap: 0.72rem;
    }

    .fc-topic-card {
        min-height: 8.15rem;
        border-radius: 1.05rem;
        padding: 0.86rem 0.4rem 0.48rem;
    }

    .fc-card-number {
        width: 1.72rem;
        font-size: 0.82rem;
    }

    .fc-card-figure {
        width: min(6.05rem, 90%);
        min-height: 5.48rem;
    }

    .fc-card-figure img {
        max-height: 5.8rem;
    }

    .fc-card-title {
        min-height: 2.38rem;
    }

    .fc-card-title strong {
        font-size: 0.74rem;
    }

    .fc-topic-card:nth-child(n + 5) .fc-card-title strong {
        font-size: 0.66rem;
    }

    .fc-progress-card {
        grid-template-columns: 3.6rem minmax(0, 1fr);
    }

    .fc-stars {
        grid-column: 1 / -1;
        justify-content: center;
    }
}
</style>
