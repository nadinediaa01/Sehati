<template>
    <section
        dir="rtl"
        class="min-h-screen overflow-x-hidden scroll-smooth bg-[linear-gradient(180deg,#fffdf8_0%,#fff9f0_100%)] px-4 py-[max(1rem,env(safe-area-inset-top))] pb-[max(1.2rem,env(safe-area-inset-bottom))] font-['Cairo',sans-serif] text-[#3C2415]"
        aria-labelledby="waste-disposal-title"
    >
        <div class="mx-auto grid w-full max-w-[27rem] gap-3">
            <PageHeader @back="$emit('back')" />

            <article
                class="waste-card relative grid gap-4 overflow-hidden rounded-[2.35rem] border border-[#F9D8AE] bg-[#FFF9F0]/95 px-4 pb-5 pt-4 text-center shadow-[0_1.15rem_2.7rem_rgba(242,138,26,0.13)] transition duration-300 ease-out sm:px-5"
            >
                <span class="pointer-events-none absolute inset-3 rounded-[2rem] border border-[#F9D8AE]/70" aria-hidden="true"></span>
                <span class="pointer-events-none absolute -right-10 top-20 h-28 w-28 rounded-full bg-[#F9D8AE]/45 blur-2xl" aria-hidden="true"></span>
                <span class="pointer-events-none absolute -left-10 bottom-24 h-24 w-24 rounded-full bg-[#E9F8DF]/60 blur-2xl" aria-hidden="true"></span>
                <span class="wd-spark wd-spark-one" aria-hidden="true">✦</span>
                <span class="wd-spark wd-spark-two" aria-hidden="true">✦</span>
                <span class="wd-leaf wd-leaf-one" aria-hidden="true"></span>
                <span class="wd-leaf wd-leaf-two" aria-hidden="true"></span>

                <header class="relative z-10 grid justify-items-center gap-2">
                    <ComingSoonBadge />

                    <div class="grid justify-items-center gap-1">
                        <h1
                            id="waste-disposal-title"
                            class="flex items-center justify-center gap-2 text-[clamp(1.32rem,5.7vw,1.72rem)] font-black leading-tight text-[#F28A1A]"
                        >
                            <span class="grid h-10 w-10 place-items-center rounded-2xl bg-[#E9F8DF] text-2xl shadow-[inset_0_1px_0_rgba(255,255,255,0.9)]" aria-hidden="true">♻️</span>
                            <span>التخلص من النفايات</span>
                        </h1>
                        <p class="m-0 text-[clamp(0.98rem,4.1vw,1.18rem)] font-extrabold leading-8 text-[#3C2415]">
                            نتعلم كيف نتخلص من النفايات بطريقة صحيحة
                        </p>
                    </div>
                </header>

                <WasteHero />

                <section class="relative z-10 grid gap-3" aria-labelledby="waste-content-title">
                    <div
                        id="waste-content-title"
                        class="mx-auto inline-flex items-center justify-center gap-2 rounded-full border border-[#F9D8AE] bg-white/88 px-5 py-2 text-[clamp(1rem,4.3vw,1.25rem)] font-black text-[#C96A12] shadow-[inset_0_1px_0_rgba(255,255,255,0.9)]"
                    >
                        <span class="wd-mini-leaf" aria-hidden="true"></span>
                        <span>عند التفعيل ستجد:</span>
                        <span class="wd-mini-leaf" aria-hidden="true"></span>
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

                <p class="relative z-10 mx-auto mb-0 mt-1 max-w-[21rem] text-center text-[clamp(0.96rem,3.8vw,1.1rem)] font-bold leading-8 text-[#3C2415]">
                    <span class="text-[#F28A1A]" aria-hidden="true">⌁</span>
                    رتّب مكانك، وارمِ النفايات في السلة الصحيحة كل يوم!
                    <span class="text-[#F28A1A]" aria-hidden="true">⌁</span>
                </p>

                <DisabledActivationButton />
            </article>
        </div>

        <Transition name="wd-toast">
            <p
                v-if="toastVisible"
                class="fixed bottom-[max(1.1rem,env(safe-area-inset-bottom))] left-1/2 z-50 m-0 w-[min(92vw,21rem)] -translate-x-1/2 rounded-full border border-[#F9D8AE] bg-white px-4 py-3 text-center text-sm font-extrabold text-[#C96A12] shadow-[0_0.9rem_2rem_rgba(242,138,26,0.14)]"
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
    { title: 'صوتيات', icon: 'headphones', image: '/assets/images/sound.png', type: 'purple', disabled: true },
    { title: 'فيديوهات', icon: 'play', image: '/assets/images/vid.png', type: 'orange', disabled: true },
    { title: 'قصص', icon: 'book', image: '/assets/images/story.png', type: 'storybook', disabled: true },
    { title: 'تحديات', icon: 'trophy', image: '/assets/images/cup.png', type: 'gold', disabled: true },
    { title: 'ألعاب', icon: 'gamepad', image: '/assets/images/play.png', type: 'blue', disabled: true },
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
                class: 'grid h-11 w-11 place-items-center rounded-full border border-[#F9D8AE] bg-white text-[#F28A1A] shadow-[0_0.55rem_1.3rem_rgba(242,138,26,0.12)] transition active:scale-95',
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
            class: 'wd-coming-soon inline-flex items-center gap-2 rounded-full border border-[#F9D8AE] bg-[#FFF3DE] px-5 py-1.5 text-lg font-black text-[#C96A12] shadow-[inset_0_1px_0_rgba(255,255,255,0.95)]',
        }, [
            h('span', { class: 'text-[#F2B35E]', 'aria-hidden': 'true' }, '✦'),
            h('span', null, 'قريبًا'),
            h('span', { class: 'text-[#F2B35E]', 'aria-hidden': 'true' }, '✦'),
        ]);
    },
});

const WasteHero = defineComponent({
    setup() {
        return () => h('figure', {
            class: 'relative z-10 mx-auto my-0 grid w-full max-w-[22.5rem] place-items-center overflow-hidden rounded-[1.8rem] py-1',
            'aria-label': 'سلة نفايات خضراء مبتسمة وكيس نفايات لطيف في بيئة نظيفة',
        }, [
            h('span', { class: 'wd-cloud wd-cloud-right', 'aria-hidden': 'true' }),
            h('span', { class: 'wd-cloud wd-cloud-left', 'aria-hidden': 'true' }),
            h('span', { class: 'wd-butterfly', 'aria-hidden': 'true' }, '🦋'),
            h('img', {
                class: 'relative z-10 h-auto w-[min(94%,19.6rem)] drop-shadow-[0_1.15rem_1.2rem_rgba(242,138,26,0.12)]',
                src: '/assets/images/waste-disposal-hero.png',
                alt: 'سلة نفايات خضراء مبتسمة وكيس نفايات لطيف وشجرة ولافتة بيئتنا أجمل',
            }),
            h('span', { class: 'wd-puddle', 'aria-hidden': 'true' }),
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
                'grid min-h-[5.5rem] basis-[calc((100%_-_1.5rem)/3)] min-w-[6rem] max-w-[7.15rem] place-items-center gap-1.5 rounded-[1.35rem] border border-[#F9D8AE] bg-white/95 px-2 py-3 text-center shadow-[0_0.5rem_1.25rem_rgba(242,138,26,0.08)] transition duration-150 active:scale-[0.98]',
                'opacity-[0.92]',
            ],
            'aria-disabled': props.category.disabled ? 'true' : 'false',
            onClick: () => emit('blocked'),
        }, [
            h('span', {
                class: [
                    'grid h-12 w-12 place-items-center rounded-2xl border text-[1.8rem] shadow-[inset_0_1px_0_rgba(255,255,255,0.9)]',
                    `wd-icon-${props.category.type}`,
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
                class: 'text-[1.02rem] font-black leading-6 text-[#3C2415]',
            }, props.category.title),
        ]);
    },
});

const DisabledActivationButton = defineComponent({
    setup() {
        return () => h('button', {
            type: 'button',
            disabled: true,
            class: 'relative z-10 mt-1 grid min-h-[4.2rem] w-full grid-cols-[1fr_auto] items-center rounded-[1.45rem] border-2 border-dashed border-[#F2B35E]/90 bg-[linear-gradient(180deg,#FFF3DE_0%,#F9D8AE_100%)] px-5 text-center text-[clamp(1.22rem,5vw,1.55rem)] font-black text-[#C7833F] shadow-[inset_0_1px_0_rgba(255,255,255,0.9)]',
        }, [
            h('span', null, 'سيتم التفعيل قريبًا'),
            h('span', {
                class: 'grid h-11 w-11 place-items-center rounded-2xl bg-[#FFF3DE] text-[#C7833F]',
                'aria-hidden': 'true',
            }, [
                h(IconSvg, { name: 'lock', class: 'h-7 w-7' }),
            ]),
        ]);
    },
});
</script>

<style scoped>
.waste-card {
    animation: wd-card-in 360ms ease both;
}

.wd-coming-soon {
    animation: wd-soft-pulse 2.8s ease-in-out infinite;
}

.wd-spark {
    position: absolute;
    z-index: 1;
    font-weight: 900;
    animation: wd-sparkle 2.8s ease-in-out infinite;
}

.wd-spark-one {
    top: 22%;
    left: 1.4rem;
    color: #FACC15;
}

.wd-spark-two {
    top: 36%;
    right: 1.2rem;
    color: #56B93C;
    animation-delay: 0.9s;
}

.wd-leaf,
.wd-mini-leaf {
    border-radius: 999px 0 999px 0;
    background: linear-gradient(145deg, #A7E57A, #56B93C);
}

.wd-leaf {
    position: absolute;
    z-index: 1;
    width: 0.85rem;
    height: 1.25rem;
    animation: wd-float 8s ease-in-out infinite;
}

.wd-leaf-one {
    bottom: 30%;
    left: 1.25rem;
    transform: rotate(24deg);
}

.wd-leaf-two {
    top: 28%;
    right: 1.4rem;
    transform: rotate(-18deg);
    animation-delay: 1.1s;
}

.wd-mini-leaf {
    display: inline-block;
    width: 0.85rem;
    height: 1.1rem;
}

.wd-puddle {
    position: absolute;
    inset: auto 12% 0.35rem;
    z-index: 0;
    height: 2rem;
    border-radius: 999px;
    background: radial-gradient(ellipse at center, rgba(86, 185, 60, 0.22), rgba(242, 138, 26, 0.08) 58%, transparent 72%);
}

.wd-cloud {
    position: absolute;
    width: 3.55rem;
    height: 1.2rem;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.84);
    box-shadow:
        -0.9rem 0.15rem 0 0.08rem rgba(255, 255, 255, 0.68),
        0.82rem 0.12rem 0 0.05rem rgba(255, 255, 255, 0.66),
        0 0.35rem 0.9rem rgba(242, 138, 26, 0.08);
}

.wd-cloud-right {
    top: 21%;
    right: 2%;
}

.wd-cloud-left {
    top: 31%;
    left: 2%;
    transform: scale(0.82);
}

.wd-butterfly {
    position: absolute;
    top: 14%;
    left: 9%;
    z-index: 2;
    font-size: 1.35rem;
    animation: wd-float 4.8s ease-in-out infinite;
}

.wd-icon-purple {
    border-color: #ddd6fe;
    background: #f3efff;
    color: #7c3aed;
}

.wd-icon-orange {
    border-color: #F9D8AE;
    background: #FFF3DE;
    color: #F28A1A;
}

.wd-icon-storybook {
    border-color: #F9D8AE;
    background: linear-gradient(145deg, #fff7e8, #fff8d6);
    color: #8b5cf6;
}

.wd-icon-gold {
    border-color: #fde68a;
    background: #fff7d6;
    color: #f59e0b;
}

.wd-icon-blue {
    border-color: #bae6fd;
    background: #e0f7ff;
    color: #0ea5e9;
}

.wd-toast-enter-active,
.wd-toast-leave-active {
    transition: opacity 180ms ease, transform 180ms ease;
}

.wd-toast-enter-from,
.wd-toast-leave-to {
    opacity: 0;
    transform: translate(-50%, 0.5rem);
}

@keyframes wd-card-in {
    from {
        opacity: 0;
        transform: translateY(0.8rem);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes wd-soft-pulse {
    0%, 100% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.025);
    }
}

@keyframes wd-sparkle {
    0%, 100% {
        opacity: 0.5;
        transform: scale(0.92);
    }
    50% {
        opacity: 1;
        transform: scale(1.08);
    }
}

@keyframes wd-float {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-0.65rem);
    }
}

@media (prefers-reduced-motion: reduce) {
    .waste-card,
    .wd-coming-soon,
    .wd-spark,
    .wd-leaf,
    .wd-butterfly {
        animation: none;
    }
}

@media (max-width: 374px) {
    .wd-cloud {
        transform: scale(0.78);
    }
}
</style>
