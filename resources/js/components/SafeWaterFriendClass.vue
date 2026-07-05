<template>
    <section
        dir="rtl"
        class="min-h-screen overflow-x-hidden scroll-smooth bg-[linear-gradient(180deg,#f8fdff_0%,#eefaff_100%)] px-4 py-[max(1rem,env(safe-area-inset-top))] pb-[max(1.2rem,env(safe-area-inset-bottom))] font-['Cairo',sans-serif] text-[#123d73]"
        aria-labelledby="safe-water-friend-title"
    >
        <div class="mx-auto grid w-full max-w-[27rem] gap-3">
            <PageHeader @back="handleBack" />

            <article
                v-if="!selectedCategory"
                class="safe-water-friend-card relative grid gap-4 overflow-hidden rounded-[2.35rem] border border-sky-200/80 bg-white/92 px-4 pb-5 pt-4 text-center shadow-[0_1.15rem_2.7rem_rgba(32,126,184,0.13)] transition duration-300 ease-out sm:px-5"
            >
                <span class="pointer-events-none absolute -right-10 top-20 h-28 w-28 rounded-full bg-sky-100/45 blur-2xl" aria-hidden="true"></span>
                <span class="pointer-events-none absolute -left-10 bottom-24 h-24 w-24 rounded-full bg-cyan-100/45 blur-2xl" aria-hidden="true"></span>

                <header class="relative z-10 grid justify-items-center gap-2">
                    <ComingSoonBadge />

                    <div class="grid justify-items-center gap-1">
                        <h1
                            id="safe-water-friend-title"
                            class="flex items-center justify-center gap-2 text-[clamp(1.45rem,6.4vw,1.95rem)] font-black leading-tight text-[#0874df]"
                        >
                            <span aria-hidden="true">💧</span>
                            <span>المياه النظيفة</span>
                        </h1>
                        <p class="m-0 text-[clamp(1rem,4.2vw,1.25rem)] font-extrabold leading-8 text-[#163a6b]">
                            تعلّم كيف تختار وتشرب الماء النظيف
                        </p>
                    </div>
                </header>

                <SafeWaterHero />

                <section class="relative z-10 grid gap-3" aria-labelledby="safe-water-content-title">
                    <div
                        id="safe-water-content-title"
                        class="mx-auto inline-flex items-center justify-center gap-2 rounded-full border border-cyan-200 bg-sky-50 px-5 py-2 text-[clamp(1rem,4.3vw,1.28rem)] font-black text-[#0874df] shadow-[inset_0_1px_0_rgba(255,255,255,0.9)]"
                    >
                        <span aria-hidden="true">💧</span>
                        <span>اختر طريقة التعلّم</span>
                        <span aria-hidden="true">💧</span>
                    </div>

                    <div class="flex flex-wrap justify-center gap-3" aria-label="أقسام المحتوى">
                        <ContentCategoryCard
                            v-for="category in contentCategoryCards"
                            :key="category.title"
                            :category="category"
                            @select="openCategory"
                        />
                    </div>
                </section>

                <p class="relative z-10 mx-auto mb-0 mt-1 max-w-[21rem] text-center text-[clamp(0.98rem,3.9vw,1.15rem)] font-extrabold leading-8 text-[#163a6b]">
                    <span class="text-sky-400" aria-hidden="true">⌁</span>
                    اختر الماء الآمن، واكتشف كيف تحافظ على صحتك كل يوم!
                    <span class="text-sky-400" aria-hidden="true">⌁</span>
                </p>

            </article>

            <CategoryContentView
                v-else
                :category="selectedCategory"
                :items="selectedCategoryItems"
            />
        </div>

        <Transition name="safe-water-toast">
            <p
                v-if="toastVisible"
                class="fixed bottom-[max(1.1rem,env(safe-area-inset-bottom))] left-1/2 z-50 m-0 w-[min(92vw,21rem)] -translate-x-1/2 rounded-full border border-sky-200 bg-white px-4 py-3 text-center text-sm font-extrabold text-[#1263ad] shadow-[0_0.9rem_2rem_rgba(18,99,173,0.16)]"
                role="status"
            >
                اختر قسماً وابدأ التعلّم
            </p>
        </Transition>
    </section>
</template>

<script setup>
import { computed, defineComponent, h, ref } from 'vue';

const emit = defineEmits(['back']);

const selectedCategoryKey = ref('');
const toastVisible = ref(false);
let toastTimer;

const contentCategories = [
    {
        title: 'صوتيات',
        icon: 'headphones',
        image: '/assets/images/sound.png',
        color: 'purple',
        disabled: true,
        message: 'اختر قسماً وابدأ التعلّم',
    },
    {
        title: 'فيديوهات',
        icon: 'play',
        image: '/assets/images/vid.png',
        color: 'blue',
        disabled: true,
        message: 'اختر قسماً وابدأ التعلّم',
    },
    {
        title: 'قصص',
        icon: 'book',
        image: '/assets/images/story.png',
        color: 'storybook',
        disabled: true,
        message: 'اختر قسماً وابدأ التعلّم',
    },
    {
        title: 'تحديات',
        icon: 'trophy',
        image: '/assets/images/cup.png',
        color: 'gold',
        disabled: true,
        message: 'اختر قسماً وابدأ التعلّم',
    },
    {
        title: 'ألعاب',
        icon: 'gamepad',
        image: '/assets/images/play.png',
        color: 'blue',
        disabled: true,
        message: 'اختر قسماً وابدأ التعلّم',
    },
];

const categoryKeys = ['audio', 'videos', 'stories', 'challenges', 'games'];

const emptyMessagesByKey = {
    audio: 'لا توجد تسجيلات صوتية متاحة حالياً.',
    videos: 'لا توجد فيديوهات متاحة حالياً.',
    stories: 'لا توجد قصص متاحة حالياً.',
    challenges: 'لا توجد تحديات متاحة حالياً.',
    games: 'لا توجد ألعاب متاحة حالياً.',
};

const contentCategoryCards = computed(() => contentCategories.map((category, index) => ({
    ...category,
    key: categoryKeys[index],
    disabled: false,
    emptyMessage: emptyMessagesByKey[categoryKeys[index]],
})));

const storiesItems = [];
const videoItems = [];
const audioItems = [
    {
        id: 'safe-water-storage',
        type: 'audio',
        title: 'التخزين الآمن للمياه',
        description: 'استمع إلى إرشادات بسيطة عن حفظ مياه الشرب بطريقة سليمة.',
        src: '/assets/voices/التخزين الأمن للمياه.mpeg',
        image: '/assets/images/voice1.png',
    },
];
const gameItems = [];
const challengeItems = [];

const categoryItemsByKey = {
    stories: storiesItems,
    videos: videoItems,
    audio: audioItems,
    games: gameItems,
    challenges: challengeItems,
};

const selectedCategory = computed(() => contentCategoryCards.value.find((category) => category.key === selectedCategoryKey.value) || null);
const selectedCategoryItems = computed(() => categoryItemsByKey[selectedCategoryKey.value] || []);

function openCategory(category) {
    selectedCategoryKey.value = category.key;
}

function handleBack() {
    if (selectedCategoryKey.value) {
        selectedCategoryKey.value = '';
        return;
    }

    emit('back');
}

function showToast(message) {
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
                back: [
                    ['path', { d: 'M9 18 15 12 9 6', ...common }],
                ],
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
                class: 'grid h-11 w-11 place-items-center rounded-full border border-sky-100 bg-white text-[#0874df] shadow-[0_0.55rem_1.3rem_rgba(8,116,223,0.12)] transition active:scale-95',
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
            class: 'inline-flex items-center gap-2 rounded-full border border-sky-200 bg-sky-50 px-5 py-1.5 text-lg font-black text-[#0874df] shadow-[inset_0_1px_0_rgba(255,255,255,0.95)]',
        }, [
            h('span', { class: 'text-sky-300', 'aria-hidden': 'true' }, '✦'),
            h('span', null, 'هيا نتعلّم'),
            h('span', { class: 'text-sky-300', 'aria-hidden': 'true' }, '✦'),
        ]);
    },
});

const SafeWaterHero = defineComponent({
    setup() {
        return () => h('figure', {
            class: 'relative z-10 mx-auto my-0 grid w-full max-w-[22.5rem] place-items-center overflow-hidden rounded-[1.8rem] py-1',
            'aria-label': 'شخصية قطرة ماء مبتسمة بجانب كوب ماء آمن',
        }, [
            h('span', { class: 'safe-water-cloud safe-water-cloud-right', 'aria-hidden': 'true' }),
            h('span', { class: 'safe-water-cloud safe-water-cloud-left', 'aria-hidden': 'true' }),
            h('span', { class: 'safe-water-drop safe-water-drop-one', 'aria-hidden': 'true' }),
            h('span', { class: 'safe-water-drop safe-water-drop-two', 'aria-hidden': 'true' }),
            h('span', { class: 'safe-water-leaf safe-water-leaf-right', 'aria-hidden': 'true' }),
            h('span', { class: 'safe-water-leaf safe-water-leaf-left', 'aria-hidden': 'true' }),
            h('img', {
                class: 'relative z-10 h-auto w-[min(92%,18.8rem)] drop-shadow-[0_1.15rem_1.2rem_rgba(8,116,223,0.16)]',
                src: '/assets/images/safe-water-character.png',
                alt: 'قطرة ماء كرتونية مبتسمة بجانب كوب ماء نظيف',
            }),
            h('span', { class: 'safe-water-puddle', 'aria-hidden': 'true' }),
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
    emits: ['select'],
    setup(props, { emit }) {
        return () => h('button', {
            type: 'button',
            class: [
                'grid min-h-[5.5rem] w-[calc((100%-1.5rem)/3)] min-w-[6rem] max-w-[7.15rem] place-items-center gap-1.5 rounded-[1.35rem] border border-slate-200/80 bg-white/95 px-2 py-3 text-center shadow-[0_0.5rem_1.25rem_rgba(40,111,158,0.08)] transition duration-150 active:scale-[0.98]',
                'opacity-[0.88]',
            ],
            'aria-disabled': props.category.disabled ? 'true' : 'false',
            onClick: () => emit('select', props.category),
        }, [
            h('span', {
                class: [
                    'grid h-12 w-12 place-items-center rounded-2xl border text-[1.8rem]',
                    `safe-water-icon-${props.category.color}`,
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
                class: 'text-[1.02rem] font-black leading-6 text-[#163a6b]',
            }, props.category.title),
        ]);
    },
});

const CategoryContentView = defineComponent({
    props: {
        category: {
            type: Object,
            required: true,
        },
        items: {
            type: Array,
            required: true,
        },
    },
    setup(props) {
        const renderMedia = (item) => {
            if (item.type === 'audio') {
                return h('audio', {
                    class: 'w-full',
                    controls: true,
                    preload: 'metadata',
                    src: item.src,
                });
            }

            if (item.type === 'video') {
                return h('video', {
                    class: 'w-full rounded-2xl bg-sky-950',
                    controls: true,
                    preload: 'metadata',
                    poster: item.poster,
                    src: item.src,
                });
            }

            return null;
        };

        const renderItem = (item) => h('article', {
            key: item.id,
            class: 'grid gap-3 rounded-[1.35rem] border border-slate-200/80 bg-white/95 p-3 text-start shadow-[0_0.5rem_1.25rem_rgba(40,111,158,0.08)]',
        }, [
            item.image ? h('img', {
                class: 'h-28 w-full rounded-2xl object-cover',
                src: item.image,
                alt: item.alt || '',
            }) : null,
            h('div', { class: 'grid gap-1' }, [
                h('strong', { class: 'text-[1.05rem] font-black leading-7 text-[#163a6b]' }, item.title),
                item.description ? h('p', { class: 'm-0 text-[0.92rem] font-bold leading-7 text-[#426382]' }, item.description) : null,
            ]),
            renderMedia(item),
        ]);

        return () => h('article', {
            class: 'safe-water-friend-card relative grid gap-4 overflow-hidden rounded-[2.35rem] border border-sky-200/80 bg-white/92 px-4 pb-5 pt-4 text-center shadow-[0_1.15rem_2.7rem_rgba(32,126,184,0.13)] transition duration-300 ease-out sm:px-5',
        }, [
            h('span', { class: 'pointer-events-none absolute -right-10 top-20 h-28 w-28 rounded-full bg-sky-100/45 blur-2xl', 'aria-hidden': 'true' }),
            h('span', { class: 'pointer-events-none absolute -left-10 bottom-24 h-24 w-24 rounded-full bg-cyan-100/45 blur-2xl', 'aria-hidden': 'true' }),
            h('header', { class: 'relative z-10 grid justify-items-center gap-2' }, [
                h('span', {
                    class: [
                        'grid h-14 w-14 place-items-center rounded-2xl border text-[1.8rem]',
                        `safe-water-icon-${props.category.color}`,
                    ],
                }, [
                    props.category.image
                        ? h('img', {
                            class: 'h-11 w-11 object-contain',
                            src: props.category.image,
                            alt: '',
                        })
                        : h(IconSvg, { name: props.category.icon, class: 'h-8 w-8' }),
                ]),
                h('h2', { class: 'm-0 text-[clamp(1.35rem,5.8vw,1.8rem)] font-black leading-tight text-[#0874df]' }, props.category.title),
            ]),
            h('section', { class: 'relative z-10 grid gap-3', 'aria-label': props.category.title }, props.items.length
                ? props.items.map(renderItem)
                : [
                    h('p', {
                        class: 'm-0 rounded-[1.35rem] border border-sky-100 bg-sky-50/80 px-4 py-5 text-center text-[1rem] font-extrabold leading-8 text-[#426382]',
                    }, props.category.emptyMessage),
                ]),
        ]);
    },
});

</script>

<style scoped>
.safe-water-friend-card {
    animation: safe-water-card-in 360ms ease both;
}

.safe-water-puddle {
    position: absolute;
    inset: auto 12% 0.4rem;
    z-index: 0;
    height: 2.1rem;
    border-radius: 999px;
    background: radial-gradient(ellipse at center, rgba(16, 168, 232, 0.34), rgba(16, 168, 232, 0.1) 58%, transparent 72%);
}

.safe-water-cloud {
    position: absolute;
    width: 3.55rem;
    height: 1.2rem;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.9);
    box-shadow:
        -0.9rem 0.15rem 0 0.08rem rgba(255, 255, 255, 0.78),
        0.82rem 0.12rem 0 0.05rem rgba(255, 255, 255, 0.76),
        0 0.35rem 0.9rem rgba(75, 149, 202, 0.08);
}

.safe-water-cloud-right {
    top: 22%;
    right: 2%;
}

.safe-water-cloud-left {
    top: 30%;
    left: 2%;
    transform: scale(0.82);
}

.safe-water-drop,
.safe-water-leaf {
    position: absolute;
    z-index: 2;
}

.safe-water-drop {
    width: 1.1rem;
    height: 1.45rem;
    border-radius: 999px 999px 999px 0;
    background: linear-gradient(145deg, #b9f0ff, #28aeea);
    box-shadow: inset 0.18rem 0.18rem 0 rgba(255, 255, 255, 0.62);
    transform: rotate(-45deg);
}

.safe-water-drop-one {
    top: 41%;
    right: 4%;
}

.safe-water-drop-two {
    top: 33%;
    left: 6%;
    transform: rotate(-45deg) scale(0.78);
}

.safe-water-leaf {
    bottom: 8%;
    width: 1.4rem;
    height: 2.3rem;
    border-radius: 999px 0 999px 0;
    background: linear-gradient(145deg, #8ee063, #35b565);
    box-shadow: inset 0.2rem 0.2rem 0 rgba(255, 255, 255, 0.28);
}

.safe-water-leaf-right {
    right: 8%;
    transform: rotate(28deg);
}

.safe-water-leaf-left {
    left: 9%;
    transform: scaleX(-1) rotate(28deg);
}

.safe-water-icon-purple {
    border-color: #ddd6fe;
    background: #f3efff;
    color: #7c3aed;
}

.safe-water-icon-blue {
    border-color: #bae6fd;
    background: #e0f7ff;
    color: #0ea5e9;
}

.safe-water-icon-storybook {
    border-color: #ddd6fe;
    background: linear-gradient(145deg, #f6efff, #fff8d6);
    color: #8b5cf6;
}

.safe-water-icon-gold {
    border-color: #fde68a;
    background: #fff7d6;
    color: #f59e0b;
}

.safe-water-toast-enter-active,
.safe-water-toast-leave-active {
    transition: opacity 180ms ease, transform 180ms ease;
}

.safe-water-toast-enter-from,
.safe-water-toast-leave-to {
    opacity: 0;
    transform: translate(-50%, 0.5rem);
}

@keyframes safe-water-card-in {
    from {
        opacity: 0;
        transform: translateY(0.8rem);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@media (max-width: 374px) {
    .safe-water-cloud {
        transform: scale(0.78);
    }
}
</style>
