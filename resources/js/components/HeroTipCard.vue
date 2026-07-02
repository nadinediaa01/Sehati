<template>
    <section
        class="sehatna-hero-tip"
        :class="`tip-theme-${activeTip.theme}`"
        :style="{ '--tip-image': `url(${activeTip.image})` }"
        dir="rtl"
        aria-labelledby="home-tip-title"
    >
        <button type="button" class="tip-add-button" aria-label="إضافة نصيحة" @click="emit('add-tip')">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M12 5v14M5 12h14" />
            </svg>
        </button>

        <div class="tip-content" :key="activeTip.id">
            <div v-if="activeTip.title || activeTip.description" class="tip-copy">
                <h2 v-if="activeTip.title">{{ activeTip.title }}</h2>
                <p v-if="activeTip.description">{{ activeTip.description }}</p>
            </div>

            <div class="tip-dots" aria-hidden="true">
                <span
                    v-for="(tip, index) in visibleTips"
                    :key="tip.id"
                    :class="{ active: index === activeIndex }"
                ></span>
            </div>
        </div>
    </section>
</template>

<script setup>
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';

const emit = defineEmits(['add-tip']);

const props = defineProps({
    isFemaleUser: {
        type: Boolean,
        default: false,
    },
});

const tips = [
    {
        id: 'safe-water-chain',
        title: 'سلسة المياه الأمنة',
        description: 'اجمع المياه من مصدر أمن، وانقلها في أوعية نظيفة ومغطاه، وخزنها واستخدمها بطريقة تمنع التلوث وتحافظ على سلامة الأسرة.',
        theme: 'water',
        image: '/assets/images/tip1.png',
    },
    {
        id: 'personal-hygiene',
        title: 'النظافة الشخصية',
        description: 'اغسل يديك بالماء والصابون بانتظام واعتنِ بنظافة جسمك لتقليل خطر العدوى وانتشار الأمراض.',
        theme: 'hands',
        image: '/assets/images/tip2.png',
    },
    {
        id: 'sanitation-facilities',
        title: 'إدارة المرافق الصحية',
        description: 'استخدم المرافق الصحية بشكل صحيح واحرص على نظافتها، فالممارسات الخاطئة تؤدي إلى تلوث بيئي وانتشار الأمراض.',
        theme: 'sanitation',
        image: '/assets/images/tip3.png',
    },
    {
        id: 'waste-management',
        title: 'إدارة النفايات',
        description: 'اجمع النفايات في أكياس أو حاويات مخصصة، وتخلص منها بإنتظام بعيداً عن أماكن السكن ومصادر المياه للحد من الحشرات والروائح وانتشار الأمراض.',
        theme: 'environment',
        image: '/assets/images/tip4.png',
    },
    {
        id: 'mhm',
        title: 'إدارة النظافة أثناء الدورة الشهرية',
        description: 'يجب استخدام مواد صحية نظيفة وتغييرها بانتظام والتخلص منها بأمان لضمان الصحة والكرامة والوقاية من الالتهابات.',
        theme: 'mhm',
        image: '/assets/images/tip5.png',
        femaleOnly: true,
    },
    {
        id: 'waterborne-diseases',
        title: 'الأمراض المنقولة بالماء',
        description: 'لا تستخدم مياه غير مأمونة للشرب أو الطبخ، فالمياه الملوثة سبب رئيسي لأمراض خطيرة مثل الكوليرا والإسهال.',
        theme: 'disease',
        image: '/assets/images/tip6.png',
    },
    {
        id: 'vector-borne-diseases',
        title: 'الأمراض المنقولة بالحشرات',
        description: 'تجنب تجمعات المياه والنفايات، واستخدم وسائل الوقاية لأن الحشرات تنقل أمراضًا قد تكون مهددة للحياة.',
        theme: 'insects',
        image: '/assets/images/tip7.png',
    },
    {
        id: 'handling-bodies',
        title: 'التعامل مع الجثث',
        description: 'التزم بإجراءات السلامة الصارمة عند التعامل مع الجثث واستخدم معدات الوقاية لتقليل خطر العدوى وحماية الصحة العامة.',
        theme: 'safety',
        image: '/assets/images/tip8.png',
    },
    {
        id: 'community',
        title: '',
        description: '',
        theme: 'community',
        image: '/assets/images/com.png',
    },
];

const activeIndex = ref(0);
const visibleTips = computed(() => tips.filter((tip) => !tip.femaleOnly || props.isFemaleUser));
const activeTip = computed(() => visibleTips.value[activeIndex.value] || visibleTips.value[0]);
let rotationTimer = null;

watch(visibleTips, (currentTips) => {
    if (activeIndex.value >= currentTips.length) {
        activeIndex.value = 0;
    }
});

onMounted(() => {
    rotationTimer = window.setInterval(() => {
        activeIndex.value = (activeIndex.value + 1) % visibleTips.value.length;
    }, 5000);
});

onBeforeUnmount(() => {
    window.clearInterval(rotationTimer);
});
</script>
