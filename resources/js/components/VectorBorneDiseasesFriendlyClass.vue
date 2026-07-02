<template>
    <section
        dir="rtl"
        class="min-h-screen overflow-x-hidden scroll-smooth bg-[linear-gradient(180deg,#fffdf3_0%,#fffbea_100%)] px-4 py-[max(1rem,env(safe-area-inset-top))] pb-[max(1.2rem,env(safe-area-inset-bottom))] font-['Cairo',sans-serif] text-[#172B5D]"
        aria-labelledby="vector-borne-title"
    >
        <div class="mx-auto grid w-full max-w-[27rem] gap-3">
            <PageHeader @back="$emit('back')" />

            <article
                class="vector-card relative grid gap-4 overflow-hidden rounded-[2.35rem] border border-yellow-200 bg-[#FFFBEA]/95 px-4 pb-5 pt-4 text-center shadow-[0_1.15rem_2.7rem_rgba(255,217,74,0.2)] transition duration-300 ease-out sm:px-5"
            >
                <span class="pointer-events-none absolute inset-3 rounded-[2rem] border border-yellow-100/90" aria-hidden="true"></span>
                <span class="pointer-events-none absolute -right-10 top-20 h-28 w-28 rounded-full bg-[#EAF9DF]/65 blur-2xl" aria-hidden="true"></span>
                <span class="pointer-events-none absolute -left-10 bottom-24 h-24 w-24 rounded-full bg-yellow-100/55 blur-2xl" aria-hidden="true"></span>
                <span class="vb-spark vb-spark-one" aria-hidden="true">✦</span>
                <span class="vb-spark vb-spark-two" aria-hidden="true">✦</span>
                <span class="vb-drop vb-drop-one" aria-hidden="true"></span>
                <span class="vb-drop vb-drop-two" aria-hidden="true"></span>

                <header class="relative z-10 grid justify-items-center gap-2">
                    <ComingSoonBadge />

                    <div class="grid justify-items-center gap-1">
                        <h1
                            id="vector-borne-title"
                            class="flex items-center justify-center gap-2 text-[clamp(1.2rem,5.2vw,1.58rem)] font-black leading-tight text-[#2C8B26]"
                        >
                            <span class="grid h-10 w-10 place-items-center rounded-2xl bg-[#EAF9DF] text-2xl shadow-[inset_0_1px_0_rgba(255,255,255,0.9)]" aria-hidden="true">🦟</span>
                            <span>الأمراض المنقولة بالحشرات</span>
                        </h1>
                        <p class="m-0 text-[clamp(0.98rem,4.1vw,1.18rem)] font-extrabold leading-8 text-[#172B5D]">
                            نتعلم كيف نحمي أنفسنا من لدغات الحشرات
                        </p>
                    </div>
                </header>

                <VectorHero />

                <section class="relative z-10 grid gap-3" aria-labelledby="vector-content-title">
                    <div
                        id="vector-content-title"
                        class="mx-auto inline-flex items-center justify-center gap-2 rounded-full border border-yellow-200 bg-yellow-50 px-5 py-2 text-[clamp(1rem,4.3vw,1.25rem)] font-black text-[#2C8B26] shadow-[inset_0_1px_0_rgba(255,255,255,0.9)]"
                    >
                        <span class="vb-mini-leaf" aria-hidden="true"></span>
                        <span>عند التفعيل ستجد:</span>
                        <span class="vb-mini-leaf" aria-hidden="true"></span>
                    </div>

                    <div class="flex flex-wrap justify-center gap-3" aria-label="أقسام المحتوى القادم">
                        <ContentCategoryCard
                            v-for="category in contentCategories"
                            :key="category.title"
                            :category="category"
                            @blocked="showToast"
                        />
                    </div>
                </section>

                <p class="relative z-10 mx-auto mb-0 mt-1 max-w-[21rem] text-center text-[clamp(0.96rem,3.8vw,1.1rem)] font-bold leading-8 text-[#172B5D]">
                    <span class="text-yellow-500" aria-hidden="true">⌁</span>
                    تعرّف على طرق ذكية لتجنب الحشرات والبقاء آمنًا!
                    <span class="text-yellow-500" aria-hidden="true">⌁</span>
                </p>

                <DisabledActivationButton />
            </article>
        </div>

        <Transition name="vb-toast">
            <p
                v-if="toastVisible"
                class="fixed bottom-[max(1.1rem,env(safe-area-inset-bottom))] left-1/2 z-50 m-0 w-[min(92vw,21rem)] -translate-x-1/2 rounded-full border border-yellow-200 bg-white px-4 py-3 text-center text-sm font-extrabold text-[#2C8B26] shadow-[0_0.9rem_2rem_rgba(255,217,74,0.2)]"
                role="status"
            >
                هذا المحتوى سيكون متاحًا قريبًا
            </p>
        </Transition>
    </section>
</template>

<script setup>
import { computed, defineComponent, h, ref } from 'vue';

defineEmits(['back']);

const toastVisible = ref(false);
let toastTimer;

const contentCategories = [
    { title: 'صوتيات', icon: 'headphones', image: '/assets/images/sound.png', type: 'blue', disabled: true },
    { title: 'فيديوهات', icon: 'play', image: '/assets/images/vid.png', type: 'green', disabled: true },
    { title: 'قصص', icon: 'book', image: '/assets/images/story.png', type: 'storybook', disabled: true },
    { title: 'تحديات', icon: 'trophy', image: '/assets/images/cup.png', type: 'gold', disabled: true },
    { title: 'ألعاب', icon: 'gamepad', image: '/assets/images/play.png', type: 'green', disabled: true },
];

function showToast() {
    window.clearTimeout(toastTimer);
    toastVisible.value = true;
    toastTimer = window.setTimeout(() => {
        toastVisible.value = false;
    }, 1800);
}

const IconSvg = defineComponent({
    props: {
        name: {
            type: String,
            required: true,
        },
    },
    setup(props) {
        const paths = computed(() => {
            const common = {
                fill: 'none',
                stroke: 'currentColor',
                'stroke-linecap': 'round',
                'stroke-linejoin': 'round',
                'stroke-width': 2.4,
            };

            const map = {
                back: [['path', { d: 'M9 18 15 12 9 6', ...common }]],
                headphones: [
                    ['path', { d: 'M5 15v-3a7 7 0 0 1 14 0v3', ...common }],
                    ['rect', { x: 3, y: 14, width: 4, height: 6, rx: 2, ...common }],
                    ['rect', { x: 17, y: 14, width: 4, height: 6, rx: 2, ...common }],
                ],
                play: [
                    ['rect', { x: 4, y: 4, width: 16, height: 16, rx: 5, ...common }],
                    ['path', { d: 'm10 8 7 4-7 4Z', fill: 'currentColor', stroke: 'none' }],
                ],
                book: [
                    ['path', { d: 'M5 5.5h5.5A3.5 3.5 0 0 1 14 9v10a3.5 3.5 0 0 0-3.5-3.5H5Z', ...common }],
                    ['path', { d: 'M19 5.5h-5.5A3.5 3.5 0 0 0 10 9v10a3.5 3.5 0 0 1 3.5-3.5H19Z', ...common }],
                    ['path', { d: 'm12 7.6.7 1.45 1.6.22-1.16 1.12.28 1.58L12 11.22l-1.42.75.28-1.58L9.7 9.27l1.6-.22Z', fill: '#facc15', stroke: 'none' }],
                ],
                trophy: [
                    ['path', { d: 'M8 5h8v4.5a4 4 0 0 1-8 0Z', ...common }],
                    ['path', { d: 'M8 7H5.4a2.2 2.2 0 0 0 2.2 3.8H8M16 7h2.6a2.2 2.2 0 0 1-2.2 3.8H16', ...common }],
                    ['path', { d: 'M12 13.5V17M9 20h6M10 17h4', ...common }],
                ],
                gamepad: [
                    ['path', { d: 'M7.2 9h9.6a4 4 0 0 1 3.8 2.8l1 3.1a2.5 2.5 0 0 1-4.2 2.5l-1.7-1.7H8.3l-1.7 1.7a2.5 2.5 0 0 1-4.2-2.5l1-3.1A4 4 0 0 1 7.2 9Z', ...common }],
                    ['path', { d: 'M8 12v3M6.5 13.5h3M16.8 13h.01M19 15h.01', ...common }],
                ],
                lock: [
                    ['rect', { x: 5, y: 10, width: 14, height: 10, rx: 3, ...common }],
                    ['path', { d: 'M8 10V7a4 4 0 0 1 8 0v3', ...common }],
                ],
            };

            return map[props.name] || [];
        });

        return () => h('svg', {
            viewBox: '0 0 24 24',
            'aria-hidden': 'true',
        }, paths.value.map(([tag, attrs]) => h(tag, attrs)));
    },
});

const PageHeader = defineComponent({
    emits: ['back'],
    setup(_, { emit }) {
        return () => h('header', {
            class: 'flex items-center justify-start',
        }, [
            h('button', {
                type: 'button',
                class: 'grid h-11 w-11 place-items-center rounded-full border border-yellow-200 bg-white text-[#2C8B26] shadow-[0_0.55rem_1.3rem_rgba(255,217,74,0.16)] transition active:scale-95',
                'aria-label': 'الرجوع إلى الصف الصديق',
                onClick: () => emit('back'),
            }, [
                h(IconSvg, { name: 'back', class: 'h-6 w-6' }),
            ]),
        ]);
    },
});

const ComingSoonBadge = defineComponent({
    setup() {
        return () => h('div', {
            class: 'vb-coming-soon inline-flex items-center gap-2 rounded-full border border-yellow-200 bg-yellow-50 px-5 py-1.5 text-lg font-black text-[#2C8B26] shadow-[inset_0_1px_0_rgba(255,255,255,0.95)]',
        }, [
            h('span', { class: 'text-yellow-400', 'aria-hidden': 'true' }, '✦'),
            h('span', null, 'قريبًا'),
            h('span', { class: 'text-yellow-400', 'aria-hidden': 'true' }, '✦'),
        ]);
    },
});

const VectorHero = defineComponent({
    setup() {
        return () => h('figure', {
            class: 'relative z-10 mx-auto my-0 grid w-full max-w-[22.5rem] place-items-center overflow-hidden rounded-[1.8rem] py-1',
            'aria-label': 'علامة منع للبعوض وعبوة حماية مبتسمة للأطفال',
        }, [
            h('span', { class: 'vb-cloud vb-cloud-right', 'aria-hidden': 'true' }),
            h('span', { class: 'vb-cloud vb-cloud-left', 'aria-hidden': 'true' }),
            h('span', { class: 'vb-hero-drop vb-hero-drop-one', 'aria-hidden': 'true' }),
            h('span', { class: 'vb-hero-drop vb-hero-drop-two', 'aria-hidden': 'true' }),
            h('img', {
                class: 'relative z-10 h-auto w-[min(94%,19.6rem)] drop-shadow-[0_1.15rem_1.2rem_rgba(44,139,38,0.13)]',
                src: '/assets/images/vector-borne-diseases-hero.png',
                alt: 'بعوضة داخل علامة منع وعبوة بخاخ حماية مبتسمة وسط نباتات',
            }),
            h('span', { class: 'vb-puddle', 'aria-hidden': 'true' }),
        ]);
    },
});

const ContentCategoryCard = defineComponent({
    props: {
        category: {
            type: Object,
            required: true,
        },
    },
    emits: ['blocked'],
    setup(props, { emit }) {
        return () => h('button', {
            type: 'button',
            class: [
                'grid min-h-[5.5rem] basis-[calc((100%_-_1.5rem)/3)] min-w-[6rem] max-w-[7.15rem] place-items-center gap-1.5 rounded-[1.35rem] border border-yellow-100 bg-white/95 px-2 py-3 text-center shadow-[0_0.5rem_1.25rem_rgba(255,217,74,0.13)] transition duration-150 active:scale-[0.98]',
                'opacity-[0.92]',
            ],
            'aria-disabled': props.category.disabled ? 'true' : 'false',
            onClick: () => emit('blocked'),
        }, [
            h('span', {
                class: [
                    'grid h-12 w-12 place-items-center rounded-2xl border text-[1.8rem] shadow-[inset_0_1px_0_rgba(255,255,255,0.9)]',
                    `vb-icon-${props.category.type}`,
                ],
            }, [
                props.category.image
                    ? h('img', {
                        class: 'h-10 w-10 object-contain',
                        src: props.category.image,
                        alt: '',
                    })
                    : h(IconSvg, { name: props.category.icon, class: 'h-7 w-7' }),
            ]),
            h('strong', {
                class: 'text-[1.02rem] font-black leading-6 text-[#172B5D]',
            }, props.category.title),
        ]);
    },
});

const DisabledActivationButton = defineComponent({
    setup() {
        return () => h('button', {
            type: 'button',
            disabled: true,
            class: 'relative z-10 mt-1 grid min-h-[4.2rem] w-full grid-cols-[1fr_auto] items-center rounded-[1.45rem] border-2 border-dashed border-gray-300 bg-[linear-gradient(180deg,#f7f7f7_0%,#eceef2_100%)] px-5 text-center text-[clamp(1.22rem,5vw,1.55rem)] font-black text-[#7b7f88] shadow-[inset_0_1px_0_rgba(255,255,255,0.9)]',
        }, [
            h('span', null, 'سيتم التفعيل قريبًا'),
            h('span', {
                class: 'grid h-11 w-11 place-items-center rounded-2xl bg-gray-100 text-[#7b7f88]',
                'aria-hidden': 'true',
            }, [
                h(IconSvg, { name: 'lock', class: 'h-7 w-7' }),
            ]),
        ]);
    },
});
</script>

<style scoped>
.vector-card {
    animation: vb-card-in 360ms ease both;
}

.vb-coming-soon {
    animation: vb-soft-pulse 2.8s ease-in-out infinite;
}

.vb-spark {
    position: absolute;
    z-index: 1;
    color: #FFD94A;
    font-weight: 900;
    animation: vb-sparkle 2.8s ease-in-out infinite;
}

.vb-spark-one {
    top: 22%;
    left: 1.45rem;
}

.vb-spark-two {
    top: 35%;
    right: 1.2rem;
    color: #A9E98D;
    animation-delay: 0.9s;
}

.vb-drop,
.vb-hero-drop {
    border-radius: 999px 999px 999px 0;
    background: linear-gradient(145deg, #BCEEFF, #55C7FF);
    box-shadow: inset 0.16rem 0.16rem 0 rgba(255, 255, 255, 0.62);
    transform: rotate(-45deg);
}

.vb-drop {
    position: absolute;
    z-index: 1;
    animation: vb-float 8s ease-in-out infinite;
}

.vb-drop-one {
    top: 27%;
    left: 1.2rem;
    width: 0.82rem;
    height: 1.1rem;
}

.vb-drop-two {
    bottom: 32%;
    right: 1.4rem;
    width: 0.7rem;
    height: 0.95rem;
    animation-delay: 1.4s;
}

.vb-puddle {
    position: absolute;
    inset: auto 12% 0.35rem;
    z-index: 0;
    height: 2rem;
    border-radius: 999px;
    background: radial-gradient(ellipse at center, rgba(169, 233, 141, 0.3), rgba(255, 217, 74, 0.12) 58%, transparent 72%);
}

.vb-cloud {
    position: absolute;
    width: 3.55rem;
    height: 1.2rem;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.86);
    box-shadow:
        -0.9rem 0.15rem 0 0.08rem rgba(255, 255, 255, 0.7),
        0.82rem 0.12rem 0 0.05rem rgba(255, 255, 255, 0.68),
        0 0.35rem 0.9rem rgba(44, 139, 38, 0.08);
}

.vb-cloud-right {
    top: 21%;
    right: 2%;
}

.vb-cloud-left {
    top: 31%;
    left: 2%;
    transform: scale(0.82);
}

.vb-hero-drop {
    position: absolute;
    z-index: 2;
}

.vb-hero-drop-one {
    top: 29%;
    right: 8%;
    width: 0.85rem;
    height: 1.15rem;
}

.vb-hero-drop-two {
    bottom: 20%;
    left: 8%;
    width: 0.65rem;
    height: 0.9rem;
}

.vb-mini-leaf {
    display: inline-block;
    width: 0.85rem;
    height: 1.1rem;
    border-radius: 999px 0 999px 0;
    background: linear-gradient(145deg, #A9E98D, #56B93C);
}

.vb-icon-blue {
    border-color: #bae6fd;
    background: #e0f7ff;
    color: #0ea5e9;
}

.vb-icon-green {
    border-color: #bbf7d0;
    background: #EAF9DF;
    color: #2C8B26;
}

.vb-icon-storybook {
    border-color: #fde68a;
    background: linear-gradient(145deg, #fffbea, #fff8d6);
    color: #2C8B26;
}

.vb-icon-gold {
    border-color: #fde68a;
    background: #fff7d6;
    color: #f59e0b;
}

.vb-toast-enter-active,
.vb-toast-leave-active {
    transition: opacity 180ms ease, transform 180ms ease;
}

.vb-toast-enter-from,
.vb-toast-leave-to {
    opacity: 0;
    transform: translate(-50%, 0.5rem);
}

@keyframes vb-card-in {
    from {
        opacity: 0;
        transform: translateY(0.8rem);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes vb-soft-pulse {
    0%, 100% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.025);
    }
}

@keyframes vb-sparkle {
    0%, 100% {
        opacity: 0.5;
        transform: scale(0.92);
    }
    50% {
        opacity: 1;
        transform: scale(1.08);
    }
}

@keyframes vb-float {
    0%, 100% {
        opacity: 0.42;
        transform: translateY(0) rotate(-45deg);
    }
    50% {
        opacity: 0.82;
        transform: translateY(-0.75rem) rotate(-45deg);
    }
}

@media (prefers-reduced-motion: reduce) {
    .vector-card,
    .vb-coming-soon,
    .vb-spark,
    .vb-drop {
        animation: none;
    }
}

@media (max-width: 374px) {
    .vb-cloud {
        transform: scale(0.78);
    }
}
</style>
