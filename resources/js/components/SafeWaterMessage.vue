<template>
    <article class="safe-water-flow" dir="rtl">
        <header class="sw-header">
            <button type="button" class="sw-icon-button" aria-label="الرجوع" @click="handleBack">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M9 18 15 12 9 6"/>
                </svg>
            </button>

            <div class="sw-title-block">
                <span v-if="screen === 'main'" class="sw-number-badge">1</span>
                <h1>{{ screenTitle }}</h1>
                <span v-if="screen !== 'main'" class="sw-header-symbol" aria-hidden="true">{{ screenIcon }}</span>
            </div>
        </header>

        <Transition name="sw-page" mode="out-in">
            <section v-if="screen === 'main'" key="main" class="sw-main-page">
                <section class="sw-hero-grid" aria-label="مقدمة المياه الآمنة">
                    <article class="sw-illustration-card" aria-label="رسم توضيحي للمياه الآمنة">
                        <img :src="'/assets/images/page1.jpeg'" alt="عائلة تعبئ المياه النظيفة من صنبور آمن">
                    </article>

                    <article class="sw-info-stack">
                        <div class="sw-card sw-info-card">
                            <div class="sw-card-title">
                                <span aria-hidden="true">💧</span>
                                <h2>لماذا المياه الآمنة مهمة؟</h2>
                            </div>
                            <p>
                                شرب المياه النظيفة يساعد جسمك
                                <br>
                                على العمل بشكل صحيح، ويحميك من الأمراض.
                                <br>
                                فلنحرص على شرب مياه نظيفة وآمنة كل يوم.
                            </p>
                        </div>

                        <div class="sw-reminder">
                            <span aria-hidden="true">
                                <img :src="'/assets/images/waterglass.png'" alt="">
                            </span>
                            <strong>تذكّر: اشرب ماءً نظيفاً كل يوم وتجنب المياه الملوثة.</strong>
                        </div>
                    </article>
                </section>

                <section class="sw-card sw-content-card" aria-labelledby="sw-content-title">
                    <SectionHeader
                        icon="📖"
                        title="المحتوى"
                        title-id="sw-content-title"
                        subtitle="تعرف أكثر على رسالة المياه الآمنة"
                    />

                    <ContentTabs
                        :tabs="mediaTabs"
                        :active-tab="activeMediaTab"
                        @select="setActiveMediaTab"
                    />

                    <section
                        ref="mediaSlider"
                        class="sw-tab-slider"
                        aria-label="محتوى رسالة المياه الآمنة"
                        @scroll.passive="handleMediaScroll"
                    >
                        <article class="sw-tab-panel">
                            <div class="sw-audio-list" aria-label="التسجيلات الصوتية عن المياه الآمنة">
                                <AudioContentCard
                                    v-for="audio in safeWaterAudios"
                                    :key="audio.id"
                                    :audio="audio"
                                    :active-audio-id="activeAudioId"
                                    :show-action-button="false"
                                    @play="activeAudioId = $event"
                                    @pause="handleAudioPause"
                                />
                            </div>
                        </article>

                        <article class="sw-tab-panel">
                            <div v-if="safeWaterVideos.length" class="sw-video-list" aria-label="فيديوهات تعليمية عن المياه الآمنة">
                                <article v-for="video in safeWaterVideos" :key="video.id" class="sw-video-card">
                                    <button type="button" class="sw-video-thumb" :aria-label="`مشاهدة ${video.title}`" @click="selectedVideo = video">
                                        <video
                                            :src="video.src"
                                            preload="metadata"
                                            muted
                                            playsinline
                                        ></video>
                                        <span class="sw-video-play" aria-hidden="true">▶</span>
                                        <time v-if="video.duration">{{ video.duration }}</time>
                                    </button>

                                    <div class="sw-video-copy">
                                        <h3>{{ video.title }}</h3>
                                        <p v-if="video.description">{{ video.description }}</p>
                                        <button type="button" class="sw-video-action" @click="selectedVideo = video">
                                            <span aria-hidden="true">‹</span>
                                            مشاهدة الفيديو
                                        </button>
                                    </div>
                                </article>
                            </div>
                            <div v-else class="sw-video-empty" aria-label="لا توجد فيديوهات متاحة حالياً">
                                <div class="sw-video-empty-previews" aria-hidden="true">
                                    <img :src="'/assets/images/vid1.png'" alt="">
                                    <img :src="'/assets/images/vid2.png'" alt="">
                                </div>
                                <strong>{{ mediaTabs[2].empty }}</strong>
                            </div>
                        </article>

                        <article class="sw-tab-panel">
                            <div class="sw-water-gallery" aria-label="صور توعوية عن المياه الآمنة">
                                <ImageContentCard
                                    v-for="image in safeWaterImages"
                                    :key="image.src"
                                    :image="image"
                                    @details="selectedSafeWaterImage = $event"
                                />
                            </div>
                        </article>

                        <article class="sw-tab-panel">
                            <div class="sw-text-list" aria-label="النصوص التعليمية عن المياه الآمنة">
                                <TextContentCard
                                    v-for="article in safeWaterArticles"
                                    :key="article.id"
                                    :article="article"
                                    @open="selectedTextArticle = $event"
                                />
                            </div>
                        </article>
                    </section>

                    <PaginationDots
                        :tabs="mediaTabs"
                        :active-tab="activeMediaTab"
                        @select="setActiveMediaTab"
                    />
                </section>

                <section class="sw-action-grid" aria-label="الاختبارات والتحديات">
                    <article class="sw-card sw-action-card">
                        <div class="sw-action-heading">
                            <span aria-hidden="true">✅</span>
                            <div>
                                <h2>اختبارات قصيرة</h2>
                                <p>اختبر معلوماتك حول المياه الآمنة</p>
                            </div>
                        </div>

                        <div class="sw-action-list">
                            <button v-for="item in quizPreview" :key="item.key" type="button" class="sw-action-item green" @click="startQuiz(item.key)">
                                <span aria-hidden="true">{{ item.icon }}</span>
                                <div>
                                    <strong>{{ item.title }}</strong>
                                    <small>{{ item.description }}</small>
                                </div>
                                <i aria-hidden="true">‹</i>
                            </button>
                        </div>

                        <button type="button" class="sw-outline-button" @click="startQuiz('basic')">ابدأ الاختبار</button>
                    </article>

                    <article class="sw-card sw-action-card sw-challenge-theme">
                        <div class="sw-action-heading">
                            <span aria-hidden="true">🏆</span>
                            <div>
                                <h2>التحديات</h2>
                                <p>شارك في تحديات ممتعة واربح الشارات</p>
                            </div>
                        </div>

                        <div class="sw-action-list">
                            <button v-for="item in challengePreview" :key="item.key" type="button" class="sw-action-item" @click="openChallenge(item)">
                                <span aria-hidden="true">{{ item.icon }}</span>
                                <div>
                                    <strong>{{ item.title }}</strong>
                                    <small>{{ item.description }}</small>
                                </div>
                                <i aria-hidden="true">‹</i>
                            </button>
                        </div>

                        <button type="button" class="sw-outline-button purple" @click="openChallenges">عرض جميع التحديات</button>
                    </article>
                </section>
            </section>

            <section v-else-if="screen === 'challenges'" key="challenges" class="sw-sub-page">
                <nav class="sw-tabs" aria-label="تبويبات التحديات">
                    <button :class="{ active: challengeTab === 'active' }" @click="challengeTab = 'active'">جارية</button>
                    <button :class="{ active: challengeTab === 'done' }" @click="challengeTab = 'done'">منجزة</button>
                </nav>
                <div v-if="visibleChallenges.length" class="sw-card-list">
                    <button v-for="challenge in visibleChallenges" :key="challenge.key" type="button" class="sw-detail-list-card" @click="openChallenge(challenge)">
                        <span aria-hidden="true">{{ challenge.icon }}</span>
                        <div>
                            <strong>{{ challenge.title }}</strong>
                            <p>{{ challenge.description }}</p>
                            <div class="sw-progress-track"><i :style="{ width: `${challengeProgressPercent(challenge)}%` }"></i></div>
                            <small>{{ challengeProgressLabel(challenge) }}</small>
                        </div>
                    </button>
                </div>
                <article v-else class="sw-card sw-empty-card">
                    <strong>{{ challengeTab === 'done' ? 'لا توجد تحديات منجزة بعد' : 'كل التحديات منجزة' }}</strong>
                    <span>{{ challengeTab === 'done' ? 'ابدأ تحدياً من القائمة الجارية ثم سجل تقدمك اليومي.' : 'رائع، يمكنك مراجعة التحديات المنجزة من التبويب الآخر.' }}</span>
                </article>
                <article class="sw-motivation-card">
                    <strong>أكمل التحدي واربح الشارات</strong>
                    <span>نصنع أثراً معاً</span>
                </article>
            </section>

            <section v-else-if="screen === 'challenge-detail' && selectedChallenge" key="challenge-detail" class="sw-sub-page">
                <article class="sw-card sw-detail-hero">
                    <span aria-hidden="true">{{ selectedChallenge.icon }}</span>
                    <h2>{{ selectedChallenge.title }}</h2>
                    <p>{{ selectedChallenge.description }}</p>
                </article>
                <article class="sw-card sw-detail-section">
                    <h2>عن التحدي</h2>
                    <p>{{ selectedChallenge.about }}</p>
                </article>
                <article class="sw-card sw-detail-section">
                    <div class="sw-section-row">
                        <h2>تقدمك</h2>
                        <strong>{{ challengeProgressLabel(selectedChallenge) }}</strong>
                    </div>
                    <div class="sw-progress-track"><i :style="{ width: `${challengeProgressPercent(selectedChallenge)}%` }"></i></div>
                    <div class="sw-day-row">
                        <span
                            v-for="day in selectedChallenge.totalDays"
                            :key="day"
                            :class="{ done: day <= selectedChallenge.completedDays, active: day === selectedChallenge.completedDays + 1 && !isChallengeDone(selectedChallenge) }"
                        >
                            {{ day }}
                        </span>
                    </div>
                </article>
                <article class="sw-card sw-detail-section">
                    <div class="sw-section-row">
                        <h2>مهام اليوم</h2>
                        <strong>{{ completedTaskCount(selectedChallenge) }} / {{ selectedChallenge.tasks.length }}</strong>
                    </div>
                    <div class="sw-task-list">
                        <button
                            v-for="task in selectedChallenge.tasks"
                            :key="task.id"
                            type="button"
                            class="sw-task-item"
                            :class="{ done: task.done }"
                            @click="toggleChallengeTask(task)"
                        >
                            <span aria-hidden="true">{{ task.done ? '✓' : '+' }}</span>
                            <strong>{{ task.text }}</strong>
                        </button>
                    </div>
                </article>
                <article class="sw-card sw-reward-card">
                    <span aria-hidden="true">🏆</span>
                    <div>
                        <strong>المكافأة</strong>
                        <p>{{ selectedChallenge.reward }}</p>
                    </div>
                </article>
                <button type="button" class="sw-primary-button" :disabled="isChallengeDone(selectedChallenge)" @click="completeChallengeDay">
                    {{ isChallengeDone(selectedChallenge) ? 'تم إنجاز التحدي' : 'سجل إنجاز اليوم' }}
                </button>
            </section>

            <section v-else-if="screen === 'quiz'" key="quiz" class="sw-sub-page">
                <article class="sw-card sw-quiz-card">
                    <div class="sw-section-row">
                        <div>
                            <h2>{{ currentQuiz.title }}</h2>
                            <span>السؤال {{ currentQuestionIndex + 1 }} من {{ currentQuiz.questions.length }}</span>
                        </div>
                        <strong>{{ quizProgressPercent }}%</strong>
                    </div>
                    <div class="sw-progress-track"><i :style="{ width: `${quizProgressPercent}%` }"></i></div>
                    <h3>{{ currentQuestion.question }}</h3>
                    <div class="sw-answer-list">
                        <button
                            v-for="answer in currentQuestion.answers"
                            :key="answer"
                            type="button"
                            :class="{ selected: selectedAnswer === answer, correct: selectedAnswer === answer && answer === currentQuestion.correctAnswer }"
                            @click="selectedAnswer = answer"
                        >
                            <span>{{ answer }}</span>
                            <b v-if="selectedAnswer === answer && answer === currentQuestion.correctAnswer">✓</b>
                        </button>
                    </div>
                    <button type="button" class="sw-primary-button" :disabled="!selectedAnswer" @click="goToNextQuestion">{{ isLastQuestion ? 'عرض النتيجة' : 'السؤال التالي' }}</button>
                    <p class="sw-footer-note">{{ currentQuestion.feedback }}</p>
                </article>
            </section>

            <section v-else-if="screen === 'quiz-result'" key="quiz-result" class="sw-sub-page">
                <article class="sw-card sw-result-card">
                    <div class="sw-confetti" aria-hidden="true"><i></i><i></i><i></i><i></i></div>
                    <span aria-hidden="true">🏆</span>
                    <h2>أحسنت!</h2>
                    <p>لقد حصلت على</p>
                    <strong>{{ quizScore }} من {{ currentQuiz.questions.length }}</strong>
                    <small>({{ quizResultPercent }}%)</small>
                    <p>{{ quizResultMessage }}</p>
                    <div class="sw-result-indicators">
                        <span v-for="(question, index) in currentQuiz.questions" :key="question.question" :class="{ wrong: quizSelections[index] !== question.correctAnswer }">{{ index + 1 }}</span>
                    </div>
                    <button type="button" class="sw-primary-button" @click="restartQuiz">إعادة الاختبار</button>
                    <button type="button" class="sw-soft-button" @click="screen = 'main'">العودة للاختبارات</button>
                </article>
            </section>
        </Transition>

        <Teleport to="body">
            <transition name="sw-image-viewer">
                <section
                    v-if="selectedSafeWaterImage"
                    class="sw-image-viewer"
                    aria-label="عرض الصورة بحجم أكبر"
                    @click.self="selectedSafeWaterImage = null"
                >
                    <article class="sw-image-viewer-card">
                        <button type="button" aria-label="إغلاق الصورة" @click="selectedSafeWaterImage = null">×</button>
                        <img :src="selectedSafeWaterImage.detailSrc || selectedSafeWaterImage.src" :alt="selectedSafeWaterImage.title">
                        <h2>{{ selectedSafeWaterImage.title }}</h2>
                    </article>
                </section>
            </transition>
        </Teleport>

        <Teleport to="body">
            <transition name="sw-article-viewer">
                <section
                    v-if="selectedTextArticle"
                    class="sw-article-viewer"
                    aria-label="قراءة المقال"
                    @click.self="selectedTextArticle = null"
                >
                    <article class="sw-article-viewer-card">
                        <header>
                            <button type="button" class="sw-article-back" @click="selectedTextArticle = null">
                                رجوع
                            </button>
                        </header>

                        <h2>{{ selectedTextArticle.title }}</h2>
                        <template v-for="block in selectedArticleContentBlocks" :key="block.key">
                            <h3 v-if="block.type === 'heading'" :class="['sw-article-section-title', block.tone]">
                                {{ block.text }}
                            </h3>
                            <p v-else>{{ block.text }}</p>
                        </template>

                        <section v-if="selectedTextArticle.videoCta" class="sw-article-video-cta">
                            <h3>{{ selectedTextArticle.videoCta.title }}</h3>
                            <p>{{ selectedTextArticle.videoCta.text }}</p>
                            <button type="button" class="sw-primary-button" @click="openSafeWaterVideoFromArticle">
                                {{ selectedTextArticle.videoCta.buttonLabel }}
                            </button>
                        </section>
                    </article>
                </section>
            </transition>
        </Teleport>

        <Teleport to="body">
            <VideoPlayer
                :video="selectedVideo"
                @close="selectedVideo = null"
            />
        </Teleport>
    </article>
</template>

<script setup>
import { computed, nextTick, onMounted, ref } from 'vue';
import AudioContentCard from './content/AudioContentCard.vue';
import ContentTabs from './content/ContentTabs.vue';
import ImageContentCard from './content/ImageContentCard.vue';
import PaginationDots from './content/PaginationDots.vue';
import SectionHeader from './content/SectionHeader.vue';
import TextContentCard from './content/TextContentCard.vue';
import VideoPlayer from './content/VideoPlayer.vue';

const emit = defineEmits(['back']);

const screen = ref('main');
const challengeTab = ref('active');
const selectedChallengeKey = ref('');
const selectedAnswer = ref('');
const selectedQuizType = ref('basic');
const currentQuestionIndex = ref(0);
const quizSelections = ref([]);
const activeMediaTab = ref('texts');
const mediaSlider = ref(null);
const selectedSafeWaterImage = ref(null);
const selectedTextArticle = ref(null);
const selectedVideo = ref(null);
const activeAudioId = ref('');

const screenTitle = computed(() => ({
    main: 'المياه الآمنة',
    challenges: 'التحديات',
    'challenge-detail': selectedChallenge.value?.title || 'تفاصيل التحدي',
    quiz: 'الاختبار',
    'quiz-result': 'نتيجة الاختبار',
}[screen.value] || 'المياه الآمنة'));

const screenIcon = computed(() => ({
    challenges: '🏆',
    'challenge-detail': '📅',
    quiz: '✅',
    'quiz-result': '🏆',
}[screen.value] || '💧'));

const quizPreview = [
    { key: 'basic', icon: '▤', title: 'اختبار أساسي', description: '5 أسئلة سريعة' },
    { key: 'advanced', icon: '🏅', title: 'اختبار متقدم', description: '10 أسئلة تحدي' },
];

const quizBank = {
    basic: {
        title: 'اختبار أساسي',
        questions: [
            {
                question: 'لماذا يجب علينا شرب مياه نظيفة وآمنة؟',
                answers: ['لتكون لذيذة المذاق فقط', 'للحفاظ على صحتنا وتجنب الأمراض', 'لأن الآخرين يشربونها', 'للاستحمام فقط'],
                correctAnswer: 'للحفاظ على صحتنا وتجنب الأمراض',
                feedback: 'المياه الآمنة تقلل خطر الإسهال والأمراض المرتبطة بالتلوث.',
            },
            {
                question: 'ما أفضل طريقة لحفظ مياه الشرب في البيت؟',
                answers: ['في وعاء نظيف ومغطى', 'في وعاء مفتوح قرب الأرض', 'في أي زجاجة مستخدمة دون غسل', 'بجانب النفايات'],
                correctAnswer: 'في وعاء نظيف ومغطى',
                feedback: 'التغطية والنظافة تمنع دخول الغبار والحشرات والملوثات.',
            },
            {
                question: 'ماذا نفعل إذا شككنا أن الماء ملوث؟',
                answers: ['نشربه مباشرة', 'نستخدمه للأطفال فقط', 'نغليه أو نعقمه بطريقة آمنة قبل الشرب', 'نخلطه مع ماء آخر فقط'],
                correctAnswer: 'نغليه أو نعقمه بطريقة آمنة قبل الشرب',
                feedback: 'الغلي أو التعقيم الصحيح يساعد على جعل الماء أكثر أماناً.',
            },
            {
                question: 'أي سلوك يحافظ على سلسلة المياه الآمنة؟',
                answers: ['غسل اليدين قبل لمس ماء الشرب', 'ترك الغطاء مفتوحاً', 'استخدام كوب متسخ', 'وضع اليد داخل الوعاء'],
                correctAnswer: 'غسل اليدين قبل لمس ماء الشرب',
                feedback: 'نظافة اليدين والأدوات جزء مهم من حماية مياه الشرب.',
            },
            {
                question: 'ما علامة مهمة عند اختيار مصدر مياه للشرب؟',
                answers: ['أن يكون قريباً فقط', 'أن يكون موثوقاً ومحميّاً من التلوث', 'أن يكون لونه غامقاً', 'أن يكون بلا غطاء'],
                correctAnswer: 'أن يكون موثوقاً ومحميّاً من التلوث',
                feedback: 'المصدر الآمن هو بداية سلسلة مياه صحية للأسرة.',
            },
        ],
    },
    advanced: {
        title: 'اختبار متقدم',
        questions: [
            {
                question: 'ما المقصود بسلسلة المياه الآمنة؟',
                answers: ['حماية الماء من المصدر حتى الاستخدام', 'شرب الماء عند العطش فقط', 'تخزين الماء في أي مكان', 'استخدام الماء للغسيل فقط'],
                correctAnswer: 'حماية الماء من المصدر حتى الاستخدام',
                feedback: 'السلسلة تشمل المصدر والنقل والتخزين والاستخدام بطريقة تمنع التلوث.',
            },
            {
                question: 'أي خطوة تقلل تلوث الماء أثناء النقل؟',
                answers: ['استخدام وعاء نظيف ومغلق', 'حمل الماء بوعاء مفتوح', 'وضع الوعاء قرب الحيوانات', 'ملامسة الماء باليد'],
                correctAnswer: 'استخدام وعاء نظيف ومغلق',
                feedback: 'الوعاء المغلق يحمي الماء أثناء الطريق من الغبار والملوثات.',
            },
            {
                question: 'لماذا لا نأخذ ماء الشرب بكوب متسخ من وعاء التخزين؟',
                answers: ['لأنه قد ينقل الجراثيم إلى الماء', 'لأنه يجعل الماء بارداً', 'لأنه يغير كمية الماء فقط', 'لا يوجد سبب'],
                correctAnswer: 'لأنه قد ينقل الجراثيم إلى الماء',
                feedback: 'أداة السحب النظيفة تمنع تلويث كل كمية الماء المخزنة.',
            },
            {
                question: 'ما التصرف الأفضل عند تغير لون أو رائحة الماء؟',
                answers: ['التوقف عن شربه وطلب مصدر آمن أو معالجته', 'شرب كمية أكبر', 'إعطاؤه للأطفال أولاً', 'تجاهل الأمر'],
                correctAnswer: 'التوقف عن شربه وطلب مصدر آمن أو معالجته',
                feedback: 'تغير اللون أو الرائحة علامة خطر تستدعي الحذر.',
            },
            {
                question: 'ما المكان الأنسب لتخزين مياه الشرب؟',
                answers: ['مكان نظيف ومرتفع بعيد عن النفايات', 'قرب الحمام', 'تحت الشمس المباشرة دائماً', 'على الأرض بجانب الأحذية'],
                correctAnswer: 'مكان نظيف ومرتفع بعيد عن النفايات',
                feedback: 'مكان التخزين يؤثر مباشرة على بقاء الماء آمناً.',
            },
            {
                question: 'ما فائدة تنظيف جالونات المياه دورياً؟',
                answers: ['إزالة الرواسب وتقليل نمو الجراثيم', 'زيادة وزن الجالون', 'تغيير لون الماء', 'جعل الغطاء غير مهم'],
                correctAnswer: 'إزالة الرواسب وتقليل نمو الجراثيم',
                feedback: 'الأوعية غير النظيفة قد تلوث الماء حتى لو كان مصدره آمناً.',
            },
            {
                question: 'أي ممارسة تحمي نقطة تعبئة المياه؟',
                answers: ['إبقاؤها نظيفة وبعيدة عن المياه الراكدة', 'رمي النفايات بجانبها', 'ترك التسربات دون إصلاح', 'غسل الأحذية قربها'],
                correctAnswer: 'إبقاؤها نظيفة وبعيدة عن المياه الراكدة',
                feedback: 'نظافة محيط نقطة التعبئة تحمي المجتمع كله.',
            },
            {
                question: 'متى نحتاج لتعقيم الماء في المنزل؟',
                answers: ['عند الشك بمصدره أو طريقة نقله أو تخزينه', 'فقط عندما يكون بارداً', 'عندما يكون في زجاجة جديدة فقط', 'لا نحتاج أبداً'],
                correctAnswer: 'عند الشك بمصدره أو طريقة نقله أو تخزينه',
                feedback: 'أي خلل في السلسلة قد يستدعي معالجة الماء قبل الشرب.',
            },
            {
                question: 'ما السلوك الأفضل للأطفال حول ماء الشرب؟',
                answers: ['تعليمهم استخدام كوب نظيف وعدم إدخال اليد في الوعاء', 'تركهم يفتحون الوعاء طوال الوقت', 'السماح لهم بالشرب من أي مصدر', 'وضع الماء قرب أماكن اللعب المتسخة'],
                correctAnswer: 'تعليمهم استخدام كوب نظيف وعدم إدخال اليد في الوعاء',
                feedback: 'تعليم الأطفال عادات بسيطة يحمي صحة الأسرة.',
            },
            {
                question: 'ما الرسالة الأهم في المياه الآمنة؟',
                answers: ['كل مرحلة من المصدر إلى الكوب مسؤولية صحية', 'الماء آمن دائماً بلا فحص', 'الغطاء غير ضروري', 'النظافة مهمة للطعام فقط'],
                correctAnswer: 'كل مرحلة من المصدر إلى الكوب مسؤولية صحية',
                feedback: 'الحفاظ على الماء مسؤولية مستمرة من المصدر حتى الاستخدام.',
            },
        ],
    },
};

const mediaTabs = [
    { key: 'texts', label: 'نصوص', icon: '▤', empty: '' },
    { key: 'images', label: 'صور', icon: '▧', empty: '' },
    { key: 'videos', label: 'فيديوهات', icon: '▷', empty: 'سيتم عرض الفيديوهات التعليمية هنا.' },
    { key: 'audio', label: 'تسجيلات صوتية', icon: '◉', empty: 'سيتم عرض التسجيلات الصوتية هنا.' },
];

const activeMediaTabData = computed(() => mediaTabs.find((tab) => tab.key === activeMediaTab.value) || mediaTabs[0]);
const selectedArticleContentBlocks = computed(() => {
    if (!selectedTextArticle.value) {
        return [];
    }

    if (selectedTextArticle.value.sections?.length) {
        return selectedTextArticle.value.sections.flatMap((section, sectionIndex) => [
            ...(sectionIndex === 0 && section.heading === selectedTextArticle.value.title ? [] : [{
                key: `${sectionIndex}-heading`,
                type: 'heading',
                text: section.heading,
                tone: section.tone || '',
            }]),
            ...section.items.map((item, itemIndex) => ({
                key: `${sectionIndex}-item-${itemIndex}`,
                type: 'paragraph',
                text: item,
            })),
        ]);
    }

    return selectedTextArticle.value.content.split(/\n+/).filter(Boolean).map((paragraph, index) => ({
        key: `paragraph-${index}`,
        type: 'paragraph',
        text: paragraph,
    }));
});

const safeWaterImages = [
    {
        src: '/assets/images/img1.png',
        detailSrc: '/assets/images/safewater1.png',
        title: 'خطوات تنظيف وتعقيم جالونات مياه الشرب',
    },
    {
        src: '/assets/images/img2.png',
        detailSrc: '/assets/images/safewater2.png',
        title: 'المحافظة على نظافة نقاط تعبئة المياه',
    },
];

const safeWaterAudios = [
    {
        id: 'safe-water-storage',
        src: '/assets/voices/التخزين الأمن للمياه.mpeg',
        image: '/assets/images/voice1.png',
        title: 'التخزين الآمن للمياه',
        description: 'إرشادات صوتية حول حفظ مياه الشرب بطريقة سليمة.',
    },
    {
        id: 'safe-water-drinking-safety-guidelines',
        src: '/assets/voices/إرشادات مهمة للحفاظ على سلامة مياه الشرب.mpeg',
        image: '/assets/images/voice1.png',
        title: 'إرشادات مهمة للحفاظ على سلامة مياه الشرب',
        description: 'استمع إلى إرشادات تساعدك على الحفاظ على مياه الشرب آمنة وصحية.',
    },
    {
        id: 'safe-water-gallon-cleanliness-guidelines',
        src: '/assets/voices/إرشادات مهمة للحفاظ على نظافة وسلامة مياه الجالونات.mpeg',
        image: '/assets/images/voice1.png',
        title: 'إرشادات مهمة للحفاظ على نظافة وسلامة مياه الجالونات',
        description: 'تعرف على خطوات بسيطة للحفاظ على نظافة الجالونات وسلامة المياه بداخلها.',
    },
];

const safeWaterArticles = [
    {
        id: 'safe-water-chain',
        title: 'سلسلة المياه الآمنة',
        content: `سلسلة المياه الآمنة هي مجموعة من الخطوات المترابطة التي تبدأ من مصدر المياه وحتى وصولها إلى المستخدم، وتهدف إلى الحفاظ على جودة المياه، ورفع وتحسين الوضع الصحي، والحد من مخاطر تلوث المياه، والوقاية من الأمراض المنقولة بالمياه.

استخدام المياه المنزلية

✔️ تستخدم المياه المنزلية (البلدية) لأغراض النظافة الشخصية ونظافة المنزل فقط.
✔️ تجنب/ي شرب المياه المنزلية بشكل مباشر، فهي غير صالحة للشرب دون تعقيم.
✔️ يُعد الماء وسطًا مناسبًا لنمو البكتيريا، لذلك يجب تعقيمه بالطرق السليمة قبل الشرب.

تتكون سلسلة المياه الآمنة من المراحل التالية:

💧 البئر
⬅️ محطة التحلية
⬅️ سيارة نقل المياه
⬅️ الخزان أو الجالون
⬅️ شرب أو استخدام المياه`,
        sections: [
            {
                heading: 'سلسلة المياه الآمنة',
                items: [
                    'سلسلة المياه الآمنة هي مجموعة من الخطوات المترابطة التي تبدأ من مصدر المياه وحتى وصولها إلى المستخدم، وتهدف إلى الحفاظ على جودة المياه، ورفع وتحسين الوضع الصحي، والحد من مخاطر تلوث المياه، والوقاية من الأمراض المنقولة بالمياه.',
                ],
            },
            {
                heading: 'استخدام المياه المنزلية',
                items: [
                    '✔️ تستخدم المياه المنزلية (البلدية) لأغراض النظافة الشخصية ونظافة المنزل فقط.',
                    '✔️ تجنب/ي شرب المياه المنزلية بشكل مباشر، فهي غير صالحة للشرب دون تعقيم.',
                    '✔️ يُعد الماء وسطًا مناسبًا لنمو البكتيريا، لذلك يجب تعقيمه بالطرق السليمة قبل الشرب.',
                ],
            },
            {
                heading: 'مراحل سلسلة المياه الآمنة',
                items: [
                    '💧 البئر',
                    '⬅️ محطة التحلية',
                    '⬅️ سيارة نقل المياه',
                    '⬅️ الخزان أو الجالون',
                    '⬅️ شرب أو استخدام المياه',
                ],
            },
        ],
        videoCta: {
            title: '🎥 هل تريد مشاهدة شرح مرئي؟',
            text: 'يمكنك مشاهدة فيديو قصير يشرح سلسلة المياه الآمنة خطوة بخطوة.',
            buttonLabel: '▶️ مشاهدة الفيديو',
        },
    },
    {
        id: 'safe-water-main-text',
        title: 'من قطرة ماء إلى حياة آمنة وصحية',
        content: `تخيّل أن يومك يبدأ بكوب ماء… تشربه، تستخدمه في الطبخ، وفي تنظيف بيتك، وحتى في رعاية أطفالك أو عملك اليومي. لكن هل فكرت يومًا من أين جاءت هذه المياه؟ وكيف وصلت إليك نظيفة وآمنة؟

هنا تبدأ قصة “سلسلة المياه الآمنة”. هي رحلة تمر بها كل قطرة ماء قبل أن تصل إلى يدك. تبدأ من المصدر، مثل الآبار أو شبكات المياه، ثم تمر بمراحل حماية وتنقية وتخزين ونقل، حتى لا تتعرض للتلوث أو أي خطر.

في كل مرحلة من هذه الرحلة، هناك مسؤولية كبيرة: أن تبقى المياه نظيفة وصالحة للاستخدام. لأن أي خطأ بسيط في هذه السلسلة قد يؤثر على صحة الناس جميعًا، سواء رجال أو نساء أو أطفال.

المياه الآمنة ليست مجرد خدمة… هي حياة يومية نحافظ عليها معًا. عندما نفهم هذه السلسلة، نعرف كيف نحمي أنفسنا، وكيف نستخدم المياه بطريقة صحيحة وآمنة تحافظ على صحتنا وصحة من حولنا.`,
    },
    {
        id: 'safe-water-storage-guidelines',
        title: 'مواصفات المكان الجيد لوضع خزان المياه',
        content: `يُفضل وضع الخزان في مكان مظلل بعيدًا عن أشعة الشمس المباشرة.
يجب أن يكون بعيدًا عن أماكن تربية الحيوانات أو تواجدها.
يُحفظ بعيدًا عن متناول الأطفال لضمان السلامة.
يُرفع الخزان على قاعدة بارتفاع لا يقل عن 70 سم لتجنب ملامسة الصنبور للتراب وتسهيل التعبئة.
`,
        sections: [
            {
                heading: 'مواصفات المكان الجيد لوضع خزان المياه',
                items: [
                    '• يُفضل وضع الخزان في مكان مظلل بعيدًا عن أشعة الشمس المباشرة.',
                    '• يجب أن يكون بعيدًا عن أماكن تربية الحيوانات أو تواجدها.',
                    '• يُحفظ بعيدًا عن متناول الأطفال لضمان السلامة.',
                    '• يُرفع الخزان على قاعدة بارتفاع لا يقل عن 70 سم لتجنب ملامسة الصنبور للتراب وتسهيل التعبئة.',
                ],
            },
        ],
    },
];

const safeWaterVideos = [
    {
        id: 'safe-water-chain-video',
        title: 'سلسلة المياه الآمنة',
        description: 'شاهد خطوات انتقال المياه من المصدر حتى الاستخدام بطريقة آمنة.',
        src: '/assets/videos/WaterChainn.mp4',
    },
];

const challenges = ref([
    {
        key: 'clean-water-week',
        icon: '💧',
        title: 'تحدي 7 أيام من الماء النظيف',
        description: 'اشرب 8 أكواب ماء يومياً لمدة 7 أيام',
        about: 'هذا التحدي يساعدك على بناء عادة شرب الماء الآمن يومياً. اختر ماءً من مصدر موثوق، واحفظه في وعاء نظيف ومغطى، وسجل إنجازك كل يوم.',
        totalDays: 7,
        completedDays: 1,
        reward: 'شارة: حامي الماء الآمن',
        tasks: [
            { id: 'source', text: 'تأكد أن ماء الشرب من مصدر موثوق', done: true },
            { id: 'cups', text: 'اشرب كمية كافية من الماء خلال اليوم', done: false },
            { id: 'cover', text: 'أغلق وعاء الماء بعد كل استخدام', done: false },
        ],
    },
    {
        key: 'save-drops',
        icon: '🚰',
        title: 'تحدي حافظ على القطرات',
        description: 'لا تهدر الماء لمدة 3 أيام',
        about: 'يركز هذا التحدي على استخدام الماء بحكمة. أغلق الصنبور عند عدم الحاجة، وأبلغ عن أي تسرب، واستخدم كمية مناسبة دون إسراف.',
        totalDays: 3,
        completedDays: 0,
        reward: 'شارة: صديق القطرات',
        tasks: [
            { id: 'close-tap', text: 'أغلق الصنبور أثناء غسل اليدين أو تنظيف الأدوات', done: false },
            { id: 'report-leak', text: 'راقب أي تسرب ماء وأبلغ عنه', done: false },
            { id: 'reuse', text: 'استخدم الماء بقدر الحاجة فقط', done: false },
        ],
    },
    {
        key: 'safe-container',
        icon: '🧴',
        title: 'تحدي قارورة الماء',
        description: 'حافظ على وعاء ماء نظيف ومغطى لمدة 5 أيام',
        about: 'هذا التحدي يحمي الماء بعد وصوله للبيت. نظف وعاء التخزين، استخدم كوباً نظيفاً للسحب، واحفظ الوعاء بعيداً عن النفايات ومصادر التلوث.',
        totalDays: 5,
        completedDays: 0,
        reward: 'شارة: وعاء نظيف',
        tasks: [
            { id: 'wash-container', text: 'اغسل وعاء الماء أو القارورة جيداً', done: false },
            { id: 'clean-cup', text: 'استخدم كوباً نظيفاً عند الشرب', done: false },
            { id: 'safe-place', text: 'ضع الماء في مكان نظيف ومرتفع', done: false },
        ],
    },
]);

const visibleChallenges = computed(() => challengeTab.value === 'done'
    ? challenges.value.filter((challenge) => isChallengeDone(challenge))
    : challenges.value.filter((challenge) => !isChallengeDone(challenge)));
const challengePreview = computed(() => challenges.value.slice(0, 2));
const selectedChallenge = computed(() => challenges.value.find((challenge) => challenge.key === selectedChallengeKey.value) || null);

const currentQuiz = computed(() => quizBank[selectedQuizType.value] || quizBank.basic);
const currentQuestion = computed(() => currentQuiz.value.questions[currentQuestionIndex.value] || currentQuiz.value.questions[0]);
const quizProgressPercent = computed(() => Math.round(((currentQuestionIndex.value + 1) / currentQuiz.value.questions.length) * 100));
const isLastQuestion = computed(() => currentQuestionIndex.value === currentQuiz.value.questions.length - 1);
const quizScore = computed(() => currentQuiz.value.questions.reduce((score, question, index) => (
    quizSelections.value[index] === question.correctAnswer ? score + 1 : score
), 0));
const quizResultPercent = computed(() => Math.round((quizScore.value / currentQuiz.value.questions.length) * 100));
const quizResultMessage = computed(() => {
    if (quizResultPercent.value >= 80) {
        return 'ممتاز! لديك فهم قوي لكيفية حماية مياه الشرب من التلوث.';
    }

    if (quizResultPercent.value >= 50) {
        return 'نتيجة جيدة. راجع خطوات التخزين والنقل الآمن لتقوية معلوماتك.';
    }

    return 'لا بأس، أعد قراءة رسالة المياه الآمنة ثم جرّب مرة أخرى بهدوء.';
});

onMounted(() => {
    setActiveMediaTab('texts');
});

function handleAudioPause(audioId) {
    if (activeAudioId.value === audioId) {
        activeAudioId.value = '';
    }
}

function openChallenges() {
    challengeTab.value = 'active';
    screen.value = 'challenges';
}

function openChallenge(challenge) {
    selectedChallengeKey.value = challenge.key;
    screen.value = 'challenge-detail';
}

function isChallengeDone(challenge) {
    return challenge.completedDays >= challenge.totalDays;
}

function challengeProgressPercent(challenge) {
    return Math.round((challenge.completedDays / challenge.totalDays) * 100);
}

function challengeProgressLabel(challenge) {
    return `${challenge.completedDays} / ${challenge.totalDays}`;
}

function completedTaskCount(challenge) {
    return challenge.tasks.filter((task) => task.done).length;
}

function toggleChallengeTask(task) {
    task.done = !task.done;
}

function completeChallengeDay() {
    const challenge = selectedChallenge.value;

    if (!challenge || isChallengeDone(challenge)) {
        return;
    }

    challenge.completedDays += 1;

    if (isChallengeDone(challenge)) {
        challengeTab.value = 'done';
    }
}

function startQuiz(type = 'basic') {
    selectedQuizType.value = quizBank[type] ? type : 'basic';
    currentQuestionIndex.value = 0;
    quizSelections.value = [];
    selectedAnswer.value = '';
    screen.value = 'quiz';
}

function goToNextQuestion() {
    if (!selectedAnswer.value) {
        return;
    }

    quizSelections.value[currentQuestionIndex.value] = selectedAnswer.value;

    if (isLastQuestion.value) {
        screen.value = 'quiz-result';
        return;
    }

    currentQuestionIndex.value += 1;
    selectedAnswer.value = quizSelections.value[currentQuestionIndex.value] || '';
}

function restartQuiz() {
    startQuiz(selectedQuizType.value);
}

function setActiveMediaTab(tabKey) {
    activeMediaTab.value = tabKey;
    const tabIndex = mediaTabs.findIndex((tab) => tab.key === tabKey);
    const sliderIndex = getReversedMediaIndex(tabIndex);

    nextTick(() => {
        const slider = mediaSlider.value;

        if (!slider || sliderIndex < 0) {
            return;
        }

        slider.scrollTo({
            left: slider.clientWidth * sliderIndex,
            behavior: 'smooth',
        });
    });
}

function handleMediaScroll(event) {
    const slider = event.target;
    const width = slider.clientWidth || 1;
    const sliderIndex = Math.min(mediaTabs.length - 1, Math.max(0, Math.round(slider.scrollLeft / width)));
    const tabIndex = getReversedMediaIndex(sliderIndex);
    const tab = mediaTabs[tabIndex];

    if (tab && tab.key !== activeMediaTab.value) {
        activeMediaTab.value = tab.key;
    }
}

function openSafeWaterVideoFromArticle() {
    selectedVideo.value = safeWaterVideos[0] || null;
}

function getReversedMediaIndex(index) {
    return mediaTabs.length - 1 - index;
}

function handleBack() {
    if (screen.value === 'main') {
        emit('back');
        return;
    }

    if (screen.value === 'challenge-detail') {
        screen.value = 'challenges';
        return;
    }

    if (screen.value === 'quiz-result') {
        screen.value = 'quiz';
        return;
    }

    screen.value = 'main';
}
</script>

<style>
.safe-water-flow {
    width: min(100%, 430px);
    margin-inline: auto;
    overflow-x: hidden;
    color: #14395b;
    font-family: 'Cairo', 'Tajawal', sans-serif;
}

.sw-header {
    position: sticky;
    top: 0;
    z-index: 30;
    display: grid;
    grid-template-areas: "back title spacer";
    grid-template-columns: 3rem minmax(0, 1fr) 3rem;
    align-items: center;
    gap: 0.45rem;
    margin: -0.15rem 0 0.85rem;
    border-radius: 0 0 1.55rem 1.55rem;
    background: rgba(247, 251, 255, 0.92);
    padding: 0.42rem 0.2rem 0.52rem;
    box-shadow: 0 0.65rem 1.4rem rgba(29, 111, 163, 0.08);
    backdrop-filter: blur(14px);
}

.sw-header::after {
    grid-area: spacer;
    width: 2.75rem;
    height: 2.75rem;
    content: "";
}

.sw-header > .sw-icon-button {
    grid-area: back;
}

.sw-title-block {
    grid-area: title;
}

.sw-icon-button {
    display: grid;
    width: 2.75rem;
    height: 2.75rem;
    place-items: center;
    border: 0;
    border-radius: 1rem;
    background: #ffffff;
    color: #0b69ae;
    cursor: pointer;
    box-shadow: 0 0.55rem 1.15rem rgba(29, 111, 163, 0.12);
}

.sw-icon-button svg {
    width: 1.3rem;
    height: 1.3rem;
}

.sw-icon-button path {
    fill: none;
    stroke: currentColor;
    stroke-linecap: round;
    stroke-linejoin: round;
    stroke-width: 2.6;
}

.sw-title-block {
    display: flex;
    min-width: 0;
    align-items: center;
    justify-content: center;
    direction: rtl;
    gap: 0.4rem;
}

.sw-title-block h1 {
    overflow: hidden;
    color: #0b3559;
    font-size: clamp(1rem, 4.6vw, 1.12rem);
    font-weight: 900;
    line-height: 1.25;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.sw-number-badge,
.sw-header-symbol {
    display: grid;
    width: 2rem;
    height: 2rem;
    flex: 0 0 auto;
    place-items: center;
    border-radius: 999px;
    background: linear-gradient(145deg, #26a8ff, #0f86e8);
    color: #ffffff;
    font-size: 0.95rem;
    font-weight: 900;
    box-shadow: 0 0.5rem 1rem rgba(15, 134, 232, 0.2);
}

.sw-mascot {
    position: relative;
    display: grid;
    width: 2.35rem;
    height: 2.72rem;
    flex: 0 0 auto;
    border-radius: 58% 42% 62% 38% / 60% 44% 56% 40%;
    background: linear-gradient(145deg, #8de5ff, #23a9ef 58%, #0b87dc);
    box-shadow: inset 0.35rem 0.5rem 0.7rem rgba(255, 255, 255, 0.5), 0 0.5rem 1rem rgba(15, 134, 232, 0.17);
    transform: rotate(-7deg);
}

.sw-mascot::before,
.sw-mascot::after {
    content: "";
    position: absolute;
    top: 1.12rem;
    width: 0.25rem;
    height: 0.25rem;
    border-radius: 999px;
    background: #0b3559;
}

.sw-mascot::before {
    right: 0.75rem;
}

.sw-mascot::after {
    left: 0.75rem;
}

.sw-main-page,
.sw-sub-page {
    display: grid;
    gap: 0.9rem;
}

.sw-card,
.sw-illustration-card,
.sw-detail-list-card,
.sw-motivation-card {
    border: 1px solid rgba(30, 159, 251, 0.08);
    border-radius: 24px;
    background: #ffffff;
    box-shadow: 0 0.85rem 1.8rem rgba(29, 111, 163, 0.08);
}

.sw-hero-grid,
.sw-action-grid {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    gap: 0.78rem;
}

.sw-info-card {
    display: grid;
    gap: 0.68rem;
    border-color: transparent;
    background: url('/assets/images/backtext1.png') center / cover no-repeat;
    padding: 1rem;
}

.sw-info-stack {
    display: grid;
    gap: 0.72rem;
}

.sw-card-title,
.sw-action-heading,
.sw-content-heading {
    display: grid;
    gap: 0.24rem;
    justify-items: center;
    text-align: center;
}

.sw-card-title {
    grid-template-columns: 1.8rem minmax(0, 1fr);
    align-items: center;
    justify-items: start;
    text-align: start;
}

.sw-card-title > span,
.sw-action-heading > span,
.sw-content-heading > span,
.sw-detail-list-card > span,
.sw-reward-card > span {
    display: grid;
    width: 2.85rem;
    height: 2.85rem;
    place-items: center;
    border-radius: 999px;
    background: radial-gradient(circle at 30% 25%, #ffffff, #dbf4ff 56%, #23a9ef);
    color: #0b69ae;
    font-size: 1.35rem;
    box-shadow: 0 0.55rem 1rem rgba(15, 134, 232, 0.12);
}

.sw-card-title h2,
.sw-action-heading h2,
.sw-content-heading h2,
.sw-detail-hero h2,
.sw-detail-section h2,
.sw-quiz-card h2,
.sw-result-card h2 {
    color: #0b5f9f;
    font-size: 17px;
    font-weight: 900;
    line-height: 1.35;
}

.sw-info-card > p,
.sw-tab-panel p,
.sw-action-heading p,
.sw-detail-list-card p,
.sw-detail-section p,
.sw-detail-hero p,
.sw-result-card p,
.sw-footer-note {
    color: #304963;
    font-size: 14px;
    font-weight: 750;
    line-height: 1.85;
}

.sw-info-card > p {
    max-width: 24rem;
    margin-inline: auto;
}

.sw-reminder {
    display: grid;
    grid-template-columns: 3rem minmax(0, 1fr);
    align-items: center;
    gap: 0.65rem;
    border: 0;
    border-radius: 18px;
    background: url('/assets/images/backtext11.jpeg') center / cover no-repeat;
    padding: 0.72rem;
    text-align: center;
    box-shadow: 0 0.75rem 1.45rem rgba(29, 111, 163, 0.08);
}

.sw-reminder span {
    display: grid;
    width: 2.8rem;
    height: 2.8rem;
    place-items: center;
    border-radius: 999px;
    background: #ffffff;
    box-shadow: 0 0.35rem 0.8rem rgba(29, 111, 163, 0.12);
}

.sw-reminder span img {
    display: block;
    width: 2.35rem;
    height: 2.35rem;
    object-fit: contain;
}

.sw-reminder strong {
    color: #304963;
    font-size: 14px;
    font-weight: 800;
    line-height: 1.8;
}

.sw-illustration-card {
    overflow: hidden;
    min-height: 12.4rem;
    background: linear-gradient(145deg, #dff3ff, #bfeaff);
}

.sw-illustration-card img {
    display: block;
    width: 100%;
    height: 100%;
    min-height: 12.4rem;
    border-radius: 24px;
    object-fit: cover;
    object-position: center;
}

.sw-action-card {
    display: grid;
    gap: 0.65rem;
    padding: 0.85rem;
}

.sw-challenge-theme .sw-action-heading > span,
.sw-challenge-theme .sw-action-item > span {
    background: radial-gradient(circle at 30% 25%, #ffffff, #eee8ff 56%, #8f6df2);
    color: #7652d7;
}

.sw-action-heading p,
.sw-content-heading p {
    color: #435269;
    font-size: 13px;
    font-weight: 750;
    line-height: 1.6;
}

.sw-action-list,
.sw-card-list {
    display: grid;
    gap: 0.55rem;
}

.sw-action-item,
.sw-detail-list-card {
    display: grid;
    grid-template-columns: 2.75rem minmax(0, 1fr) 1rem;
    align-items: center;
    gap: 0.62rem;
    min-height: 3.78rem;
    border: 1px solid rgba(30, 159, 251, 0.08);
    border-radius: 16px;
    background: #f4fbf8;
    color: #0d8e61;
    cursor: pointer;
    font: inherit;
    padding: 0.55rem 0.65rem;
    text-align: start;
}

.sw-challenge-theme .sw-action-item {
    background: #f7f4ff;
    color: #7652d7;
}

.sw-action-item > span {
    display: grid;
    width: 2.55rem;
    height: 2.55rem;
    place-items: center;
    border-radius: 999px;
    background: #e0f7ed;
    font-size: 1.15rem;
}

.sw-action-item strong,
.sw-detail-list-card strong,
.sw-reward-card strong {
    display: block;
    color: #0b5f9f;
    font-size: 14px;
    font-weight: 900;
    line-height: 1.45;
}

.sw-action-item small,
.sw-detail-list-card small {
    display: block;
    color: #435269;
    font-size: 12px;
    font-weight: 750;
    line-height: 1.55;
}

.sw-action-item i {
    color: currentColor;
    font-size: 1.45rem;
    font-style: normal;
    font-weight: 900;
}

.sw-outline-button,
.sw-primary-button,
.sw-soft-button {
    min-height: 2.75rem;
    border-radius: 999px;
    cursor: pointer;
    font: inherit;
    font-size: 15px;
    font-weight: 900;
    padding: 0 1rem;
}

.sw-outline-button {
    border: 1px solid rgba(13, 142, 97, 0.36);
    background: #ffffff;
    color: #0d8e61;
}

.sw-outline-button.purple {
    border-color: rgba(137, 93, 239, 0.38);
    color: #7652d7;
}

.sw-primary-button {
    border: 0;
    background: linear-gradient(135deg, #2ba7a0, #1e9ffb);
    color: #ffffff;
    box-shadow: 0 0.8rem 1.5rem rgba(30, 159, 251, 0.18);
}

.sw-primary-button:disabled {
    cursor: not-allowed;
    opacity: 0.55;
}

.sw-soft-button {
    border: 0;
    background: #eafaff;
    color: #0b88bd;
}

.sw-content-card {
    position: relative;
    display: grid;
    overflow: hidden;
    gap: 1rem;
    background:
        linear-gradient(180deg, rgba(255, 255, 255, 0.98) 0%, rgba(246, 252, 255, 0.96) 68%, rgba(232, 246, 255, 0.9) 100%);
    font-family: "Cairo", sans-serif;
    padding: 1.35rem 0.72rem 2.45rem;
}

.sw-content-card::after {
    content: "";
    position: absolute;
    inset-inline: -10%;
    inset-block-end: -1.45rem;
    height: 4rem;
    pointer-events: none;
    background:
        radial-gradient(90% 70% at 20% 0%, rgba(167, 222, 255, 0.55) 0 52%, transparent 54%),
        radial-gradient(90% 80% at 78% 20%, rgba(205, 236, 255, 0.75) 0 55%, transparent 57%);
    opacity: 0.95;
    z-index: 0;
}

.sw-content-card > * {
    position: relative;
    z-index: 1;
}

.sw-content-heading {
    gap: 0.3rem;
}

.sw-content-heading > span {
    width: 4.3rem;
    height: 4.3rem;
    background: rgba(255, 255, 255, 0.72);
    color: #159deb;
    font-size: 2.1rem;
    box-shadow: 0 0.9rem 1.8rem rgba(24, 145, 224, 0.14);
}

.sw-content-heading h2 {
    color: #0a4d90;
    font-size: 26px;
    line-height: 1.2;
}

.sw-media-tabs {
    display: flex;
    overflow-x: auto;
    direction: rtl;
    gap: 0.22rem;
    border: 1px solid rgba(22, 141, 221, 0.13);
    border-radius: 999px;
    background:
        linear-gradient(90deg, rgba(255, 255, 255, 0), rgba(255, 255, 255, 0.96) 1rem, rgba(255, 255, 255, 0.96) calc(100% - 1rem), rgba(255, 255, 255, 0)),
        rgba(255, 255, 255, 0.96);
    box-shadow: 0 0.65rem 1.5rem rgba(28, 113, 170, 0.08);
    padding: 0.22rem;
    scroll-padding-inline: 0.5rem;
    scroll-snap-type: x proximity;
    scrollbar-width: none;
    -webkit-overflow-scrolling: touch;
}

.sw-media-tabs::-webkit-scrollbar {
    display: none;
}

.sw-media-tabs button {
    position: relative;
    display: inline-flex;
    min-width: 5.9rem;
    flex: 0 0 auto;
    align-items: center;
    justify-content: center;
    gap: 0.34rem;
    min-height: 2.72rem;
    border: 0;
    border-radius: 999px;
    background: transparent;
    color: #657489;
    cursor: pointer;
    font: inherit;
    font-size: 12px;
    font-weight: 900;
    line-height: 1.25;
    padding: 0 0.75rem;
    scroll-snap-align: center;
    white-space: nowrap;
}

.sw-media-tabs button.active {
    color: #1297ee;
    background: rgba(237, 249, 255, 0.72);
}

.sw-media-tabs button.active::after {
    content: "";
    position: absolute;
    inset-inline: 0.9rem;
    bottom: 0.18rem;
    height: 0.24rem;
    border-radius: 999px;
    background: #1297ee;
}

.sw-tab-slider {
    display: flex;
    overflow-x: auto;
    direction: ltr;
    border: 0;
    border-radius: 0;
    scroll-behavior: smooth;
    scroll-snap-type: x mandatory;
    scrollbar-width: none;
}

.sw-tab-slider::-webkit-scrollbar {
    display: none;
}

.sw-tab-panel {
    display: grid;
    flex: 0 0 100%;
    gap: 0.85rem;
    align-content: center;
    direction: rtl;
    border: 1px solid rgba(30, 159, 251, 0.1);
    border-width: 0;
    border-top: 0;
    min-height: 7.2rem;
    padding: 0.35rem 0.12rem 0.5rem;
    scroll-snap-align: start;
    text-align: center;
    transition: opacity 0.22s ease, transform 0.22s ease;
}

.sw-placeholder-panel {
    display: grid;
    place-items: center;
    gap: 0.4rem;
    color: #435269;
    font-size: 13px;
    font-weight: 800;
}

.sw-placeholder-panel span {
    color: #1297ee;
    font-size: 1.75rem;
}

.sw-audio-list,
.sw-video-list,
.sw-water-gallery,
.sw-text-list {
    max-height: min(56vh, 24rem);
    overflow-y: auto;
    overscroll-behavior: contain;
    padding-block: 0.15rem 0.75rem;
    padding-inline-end: 0.15rem;
}

.sw-water-gallery {
    display: grid;
    gap: 1rem;
    text-align: start;
}

.sw-water-image-card {
    position: relative;
    display: flex;
    flex-direction: row-reverse;
    align-items: stretch;
    gap: 0.7rem;
    overflow: hidden;
    min-height: 13.8rem;
    border: 1px solid rgba(30, 159, 251, 0.11);
    border-radius: 1.45rem;
    background: rgba(255, 255, 255, 0.98);
    color: #0b5f9f;
    padding: 0.72rem;
    text-align: start;
    box-shadow: 0 0.95rem 1.8rem rgba(29, 111, 163, 0.1);
    transition: transform 180ms ease, box-shadow 180ms ease;
}

.sw-water-image-card:hover,
.sw-water-image-card:focus-within {
    transform: translateY(-2px);
    box-shadow: 0 1rem 1.8rem rgba(29, 111, 163, 0.14);
    outline: none;
}

.sw-water-card-figure {
    display: grid;
    align-self: stretch;
    width: min(45%, 12rem);
    min-width: 8.7rem;
    margin: 0;
    overflow: hidden;
    border-radius: 1.1rem;
    background: #eaf8ff;
}

.sw-water-card-figure img {
    display: block;
    width: 100%;
    height: 100%;
    min-height: 12.3rem;
    object-fit: cover;
    object-position: center;
}

.sw-water-card-copy {
    display: grid;
    flex: 1 1 auto;
    align-content: center;
    justify-items: start;
    gap: 0.82rem;
    min-width: 0;
    padding: 0.2rem 0.1rem;
}

.sw-water-card-copy h3 {
    margin: 0;
    color: #073f7d;
    font-family: "Cairo", sans-serif;
    font-size: clamp(15px, 4.1vw, 21px);
    font-weight: 900;
    line-height: 1.55;
}

.sw-water-details-button {
    display: inline-flex;
    align-items: center;
    justify-content: flex-start;
    gap: 0.58rem;
    border: 0;
    background: transparent;
    color: #159deb;
    cursor: pointer;
    font: inherit;
    font-size: 15px;
    font-weight: 900;
    padding: 0;
}

.sw-water-details-button > span {
    display: grid;
    width: 2.05rem;
    height: 2.05rem;
    place-items: center;
    border-radius: 999px;
    background: #1297ee;
    color: #ffffff;
    font-size: 1.65rem;
    font-weight: 900;
    line-height: 1;
}

.sw-water-details-button:focus-visible {
    outline: 3px solid rgba(18, 151, 238, 0.24);
    outline-offset: 0.25rem;
}

.sw-text-list {
    display: grid;
    gap: 1rem;
    text-align: start;
}

.sw-text-card {
    position: relative;
    display: grid;
    gap: 0.72rem;
    overflow: visible;
    border: 1px solid rgba(30, 159, 251, 0.1);
    border-radius: 24px;
    background: rgba(255, 255, 255, 0.98);
    color: inherit;
    cursor: pointer;
    font: inherit;
    padding: 0.9rem;
    text-align: center;
    box-shadow: 0 0.95rem 1.8rem rgba(29, 111, 163, 0.09);
    transition: transform 180ms ease, box-shadow 180ms ease;
}

.sw-text-card::after {
    content: "";
    position: absolute;
    inset: auto auto 50% 50%;
    width: 0;
    height: 0;
    border-radius: 999px;
    background: rgba(18, 151, 238, 0.1);
    transform: translate(-50%, 50%);
    transition: width 220ms ease, height 220ms ease;
}

.sw-text-card:hover,
.sw-text-card:focus-visible {
    transform: translateY(-2px);
    box-shadow: 0 1.05rem 2rem rgba(29, 111, 163, 0.13);
    outline: none;
}

.sw-text-card:active::after {
    width: 15rem;
    height: 15rem;
}

.sw-text-card h3 {
    margin: 0;
    color: #0a66b8;
    font-family: "Cairo", sans-serif;
    font-size: 20px;
    font-weight: 900;
    line-height: 1.45;
}

.sw-text-card p {
    margin: 0;
    color: #657489;
    font-size: 14px;
    font-weight: 750;
    line-height: 1.9;
}

.sw-text-read-more {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.58rem;
    justify-self: center;
    border-radius: 999px;
    background: #e9f7ff;
    color: #0b78c7;
    font-size: 0;
    font-weight: 900;
    padding: 0.35rem 0.45rem 0.35rem 0.8rem;
}

.sw-text-read-more::after {
    content: "اقرأ المزيد";
    font-size: 14px;
}

.sw-text-read-more > span {
    display: grid;
    width: 2.05rem;
    height: 2.05rem;
    place-items: center;
    border-radius: 999px;
    background: #1297ee;
    color: #ffffff;
    font-size: 1.65rem;
    line-height: 1;
}

.sw-video-list {
    display: grid;
    gap: 1rem;
    text-align: start;
}

.sw-video-card {
    display: grid;
    grid-template-columns: minmax(8.8rem, 42%) minmax(0, 1fr);
    align-items: stretch;
    gap: 0.85rem;
    overflow: hidden;
    border: 1px solid rgba(30, 159, 251, 0.11);
    border-radius: 24px;
    background: rgba(255, 255, 255, 0.98);
    padding: 0.8rem;
    box-shadow: 0 0.95rem 1.8rem rgba(29, 111, 163, 0.1);
}

.sw-video-thumb {
    position: relative;
    overflow: hidden;
    min-height: 12rem;
    border: 0;
    border-radius: 1.1rem;
    background: #eaf8ff;
    cursor: pointer;
    padding: 0;
}

.sw-video-thumb video {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.sw-video-play {
    position: absolute;
    inset: 50% auto auto 50%;
    display: grid;
    width: 3.4rem;
    height: 3.4rem;
    place-items: center;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.92);
    color: #1297ee;
    font-size: 1.35rem;
    transform: translate(-50%, -50%);
    box-shadow: 0 0.75rem 1.45rem rgba(29, 111, 163, 0.18);
}

.sw-video-thumb time {
    position: absolute;
    inset-block-end: 0.65rem;
    inset-inline-start: 0.65rem;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.88);
    color: #435269;
    font-size: 12px;
    font-weight: 900;
    padding: 0.22rem 0.58rem;
}

.sw-video-copy {
    display: grid;
    align-content: center;
    justify-items: start;
    gap: 0.72rem;
}

.sw-video-icon {
    display: grid;
    width: 3rem;
    height: 3rem;
    place-items: center;
    border-radius: 0.85rem;
    background: #e5f6ff;
    color: #1297ee;
    font-size: 1.35rem;
    font-weight: 900;
}

.sw-video-copy h3 {
    margin: 0;
    color: #073f7d;
    font-size: clamp(17px, 4.7vw, 25px);
    font-weight: 900;
    line-height: 1.55;
}

.sw-video-copy p {
    margin: 0;
    color: #657489;
    font-size: 13px;
    font-weight: 750;
    line-height: 1.85;
}

.sw-video-action {
    display: inline-flex;
    align-items: center;
    gap: 0.58rem;
    border: 0;
    background: transparent;
    color: #159deb;
    cursor: pointer;
    font: inherit;
    font-size: 15px;
    font-weight: 900;
    padding: 0;
}

.sw-video-action > span {
    display: grid;
    width: 2.05rem;
    height: 2.05rem;
    place-items: center;
    border-radius: 999px;
    background: #1297ee;
    color: #ffffff;
    font-size: 1.65rem;
    line-height: 1;
}

.sw-video-empty {
    display: grid;
    gap: 0.9rem;
    border: 1px solid rgba(30, 159, 251, 0.11);
    border-radius: 24px;
    background: rgba(255, 255, 255, 0.98);
    padding: 0.9rem;
    box-shadow: 0 0.95rem 1.8rem rgba(29, 111, 163, 0.1);
}

.sw-video-empty-previews {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 0.65rem;
}

.sw-video-empty-previews img {
    display: block;
    width: 100%;
    aspect-ratio: 1.15;
    border-radius: 1rem;
    object-fit: cover;
    background: #eaf8ff;
}

.sw-video-empty strong {
    color: #0b5f9f;
    font-size: 14px;
    font-weight: 900;
    line-height: 1.7;
}

.sw-audio-list {
    display: grid;
    gap: 1rem;
    text-align: start;
}

.sw-audio-card {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    grid-template-areas:
        "copy"
        "player";
    align-items: stretch;
    gap: 0.62rem;
    overflow: visible;
    border: 1px solid rgba(30, 159, 251, 0.11);
    border-radius: 24px;
    background: linear-gradient(180deg, #ffffff, #f4fbff);
    padding: 0.82rem;
    box-shadow: 0 0.95rem 1.8rem rgba(29, 111, 163, 0.1);
}

.sw-audio-card-copy {
    display: grid;
    grid-area: copy;
    grid-template-columns: 2.45rem minmax(0, 1fr);
    align-content: center;
    align-items: start;
    gap: 0.28rem 0.65rem;
    min-width: 0;
}

.sw-audio-card-copy::before {
    content: "";
    display: grid;
    width: 2.25rem;
    height: 2.25rem;
    place-items: center;
    border-radius: 999px;
    background: #e9f7ff url('/assets/images/voice2.png') center / 72% auto no-repeat;
    color: transparent;
    font-size: 1rem;
    font-weight: 900;
    box-shadow: 0 0.45rem 0.9rem rgba(15, 134, 232, 0.12);
}

.sw-audio-card h3 {
    grid-column: 2;
    margin: 0;
    color: #073f7d;
    font-family: "Cairo", sans-serif;
    font-size: 15px;
    font-weight: 900;
    line-height: 1.5;
    text-align: start;
}

.sw-audio-card p {
    grid-column: 2;
    margin: 0;
    color: #657489;
    font-size: 12.5px;
    font-weight: 750;
    line-height: 1.7;
    text-align: start;
}

.sw-audio-card-figure {
    display: none;
    align-self: center;
    justify-self: end;
    width: clamp(5.6rem, 28vw, 7.5rem);
    min-height: clamp(5.4rem, 26vw, 7.1rem);
    margin: 0;
    overflow: visible;
    border-radius: 1.25rem;
    background: #eaf8ff;
    box-shadow: 0 0.45rem 0.9rem rgba(15, 134, 232, 0.12);
}

.sw-audio-card-figure img {
    display: block;
    content: url('/assets/images/voice2.png');
    width: 100%;
    height: 100%;
    object-fit: contain;
    object-position: center;
    padding: 0.35rem;
}

.sw-audio-player {
    display: grid;
    grid-area: player;
    grid-template-columns: 2.75rem minmax(0, 1fr) 3.2rem;
    align-items: center;
    direction: ltr;
    gap: 0.5rem;
    border: 1px solid rgba(18, 151, 238, 0.18);
    border-radius: 999px;
    background: #ffffff;
    padding: 0.3rem 0.38rem;
    box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.7), 0 0.45rem 1rem rgba(29, 111, 163, 0.08);
}

.sw-audio-play-button {
    display: grid;
    width: 2.45rem;
    height: 2.45rem;
    place-items: center;
    border: 0;
    border-radius: 999px;
    background: #1297ee;
    color: #ffffff;
    cursor: pointer;
    font: inherit;
    font-size: 1rem;
    font-weight: 900;
    box-shadow: 0 0.35rem 0.85rem rgba(18, 151, 238, 0.24);
}

.sw-audio-play-button:focus-visible {
    outline: 3px solid rgba(18, 151, 238, 0.24);
    outline-offset: 0.16rem;
}

.sw-audio-waveform {
    display: flex;
    align-items: center;
    justify-content: stretch;
    gap: 0.16rem;
    min-width: 0;
    height: 2.45rem;
    border: 0;
    background: transparent;
    cursor: pointer;
    padding: 0;
}

.sw-audio-waveform span {
    flex: 1 1 0;
    max-width: 0.24rem;
    min-width: 0.08rem;
    border-radius: 999px;
    background: #c8d7e4;
    transition: background 0.18s ease, transform 0.18s ease;
}

.sw-audio-waveform span.active {
    background: #1297ee;
    transform: scaleY(1.08);
}

.sw-audio-player time {
    color: #5e6f84;
    font-size: 13px;
    font-weight: 850;
    text-align: end;
}

.sw-audio-action-button {
    display: inline-flex;
    grid-column: 1 / -1;
    justify-self: end;
    align-items: center;
    gap: 0.58rem;
    border: 0;
    background: transparent;
    color: #159deb;
    cursor: pointer;
    font: inherit;
    font-size: 16px;
    font-weight: 900;
    padding: 0.05rem 0.2rem;
}

.sw-audio-action-button > span {
    display: grid;
    width: 2.05rem;
    height: 2.05rem;
    place-items: center;
    border-radius: 999px;
    background: #1297ee;
    color: #ffffff;
    font-size: 1.65rem;
    font-weight: 900;
    line-height: 1;
}

.sw-image-viewer {
    position: fixed;
    inset: 0;
    z-index: 120;
    display: grid;
    place-items: center;
    background: rgba(8, 32, 48, 0.64);
    padding: 1rem;
    backdrop-filter: blur(10px);
}

.sw-image-viewer-card {
    position: relative;
    display: grid;
    width: min(100%, 42rem);
    gap: 0.85rem;
    border: 1px solid rgba(255, 255, 255, 0.55);
    border-radius: 1.35rem;
    background: #ffffff;
    padding: 0.8rem;
    box-shadow: 0 1.5rem 3.5rem rgba(5, 39, 72, 0.32);
}

.sw-image-viewer-card button {
    position: absolute;
    inset-block-start: 0.55rem;
    inset-inline-start: 0.55rem;
    z-index: 2;
    display: grid;
    width: 2.15rem;
    height: 2.15rem;
    place-items: center;
    border: 0;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.92);
    color: #0b5f9f;
    cursor: pointer;
    font: inherit;
    font-size: 1.3rem;
    font-weight: 900;
    box-shadow: 0 0.5rem 1rem rgba(5, 39, 72, 0.16);
}

.sw-image-viewer-card img {
    display: block;
    width: 100%;
    max-height: min(72vh, 38rem);
    border-radius: 1rem;
    object-fit: contain;
    background: #eefaff;
}

.sw-image-viewer-card h2 {
    margin: 0;
    color: #0b5f9f;
    font-size: 16px;
    font-weight: 900;
    line-height: 1.65;
    text-align: center;
}

.sw-image-viewer-enter-active,
.sw-image-viewer-leave-active {
    transition: opacity 170ms ease;
}

.sw-image-viewer-enter-active .sw-image-viewer-card,
.sw-image-viewer-leave-active .sw-image-viewer-card {
    transition: transform 170ms ease, opacity 170ms ease;
}

.sw-image-viewer-enter-from,
.sw-image-viewer-leave-to {
    opacity: 0;
}

.sw-image-viewer-enter-from .sw-image-viewer-card,
.sw-image-viewer-leave-to .sw-image-viewer-card {
    opacity: 0;
    transform: translateY(0.6rem) scale(0.98);
}

.sw-article-viewer {
    position: fixed;
    inset: 0;
    z-index: 125;
    display: grid;
    place-items: center;
    background: rgba(8, 32, 48, 0.58);
    padding: 1rem;
    backdrop-filter: blur(10px);
}

.sw-article-viewer-card {
    display: grid;
    width: min(100%, 34rem);
    max-height: min(82vh, 42rem);
    overflow-y: auto;
    gap: 1rem;
    border: 1px solid rgba(255, 255, 255, 0.62);
    border-radius: 24px;
    background: linear-gradient(180deg, #ffffff, #f5fbff);
    box-shadow: 0 1.5rem 3.5rem rgba(5, 39, 72, 0.28);
    direction: rtl;
    font-family: "Cairo", sans-serif;
    padding: 1rem;
}

.sw-article-viewer-card header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
}

.sw-article-back {
    min-height: 2.35rem;
    border-radius: 999px;
    font: inherit;
    font-size: 13px;
    font-weight: 900;
    padding: 0 0.95rem;
}

.sw-article-back {
    border: 0;
    background: #1297ee;
    color: #ffffff;
    cursor: pointer;
}

.sw-article-viewer-card h2 {
    margin: 0;
    color: #073f7d;
    font-size: 24px;
    font-weight: 900;
    line-height: 1.45;
    text-align: center;
}

.sw-article-section-title {
    margin: 0.45rem 0 0;
    color: #073f7d;
    font-size: 20px;
    font-weight: 900;
    line-height: 1.55;
    text-align: start;
}

.sw-article-section-title.warning {
    color: #c66a00;
}

.sw-article-viewer-card p {
    margin: 0;
    color: #304963;
    font-size: 16px;
    font-weight: 750;
    line-height: 2.05;
    text-align: start;
}

.sw-article-video-cta {
    display: grid;
    gap: 0.7rem;
    margin-top: 0.35rem;
    border-radius: 18px;
    background: #e9f7ff;
    padding: 1rem;
}

.sw-article-video-cta h3 {
    margin: 0;
    color: #073f7d;
    font-size: 18px;
    font-weight: 900;
    line-height: 1.5;
}

.sw-article-video-cta .sw-primary-button {
    justify-self: start;
}

.sw-article-viewer-enter-active,
.sw-article-viewer-leave-active {
    transition: opacity 180ms ease;
}

.sw-article-viewer-enter-active .sw-article-viewer-card,
.sw-article-viewer-leave-active .sw-article-viewer-card {
    transition: transform 180ms ease, opacity 180ms ease;
}

.sw-article-viewer-enter-from,
.sw-article-viewer-leave-to {
    opacity: 0;
}

.sw-article-viewer-enter-from .sw-article-viewer-card,
.sw-article-viewer-leave-to .sw-article-viewer-card {
    opacity: 0;
    transform: translateY(0.7rem) scale(0.98);
}

.sw-video-viewer {
    position: fixed;
    inset: 0;
    z-index: 126;
    display: grid;
    place-items: center;
    background: rgba(8, 32, 48, 0.66);
    padding: 1rem;
    backdrop-filter: blur(10px);
}

.sw-video-viewer-card {
    display: grid;
    width: min(100%, 42rem);
    gap: 0.85rem;
    border: 1px solid rgba(255, 255, 255, 0.55);
    border-radius: 24px;
    background: #ffffff;
    padding: 0.85rem;
    box-shadow: 0 1.5rem 3.5rem rgba(5, 39, 72, 0.32);
}

.sw-video-viewer-card header {
    display: grid;
    grid-template-columns: auto minmax(0, 1fr);
    align-items: center;
    gap: 0.75rem;
}

.sw-video-viewer-card header button {
    min-height: 2.35rem;
    border: 0;
    border-radius: 999px;
    background: #1297ee;
    color: #ffffff;
    cursor: pointer;
    font: inherit;
    font-size: 13px;
    font-weight: 900;
    padding: 0 0.95rem;
}

.sw-video-viewer-card h2 {
    margin: 0;
    color: #073f7d;
    font-size: 17px;
    font-weight: 900;
    line-height: 1.55;
}

.sw-video-viewer-card video {
    display: block;
    width: 100%;
    max-height: min(74vh, 34rem);
    border-radius: 1rem;
    background: #0b3559;
}

.sw-video-viewer-enter-active,
.sw-video-viewer-leave-active {
    transition: opacity 180ms ease;
}

.sw-video-viewer-enter-active .sw-video-viewer-card,
.sw-video-viewer-leave-active .sw-video-viewer-card {
    transition: transform 180ms ease, opacity 180ms ease;
}

.sw-video-viewer-enter-from,
.sw-video-viewer-leave-to {
    opacity: 0;
}

.sw-video-viewer-enter-from .sw-video-viewer-card,
.sw-video-viewer-leave-to .sw-video-viewer-card {
    opacity: 0;
    transform: translateY(0.7rem) scale(0.98);
}

.sw-dots {
    display: flex;
    justify-content: center;
    gap: 0.7rem;
}

.sw-dots button {
    width: 0.62rem;
    height: 0.62rem;
    border: 0;
    border-radius: 999px;
    background: #cfe9fb;
    cursor: pointer;
    padding: 0;
    transition: width 0.2s ease, background 0.2s ease, transform 0.2s ease;
}

.sw-dots button.active {
    width: 1.55rem;
    background: #1297ee;
    transform: scale(1.02);
}

.sw-tabs {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 0.28rem;
    border: 1px solid rgba(30, 159, 251, 0.1);
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.82);
    padding: 0.25rem;
}

.sw-tabs button {
    min-height: 2.35rem;
    border: 0;
    border-radius: 999px;
    background: transparent;
    color: #53788c;
    cursor: pointer;
    font: inherit;
    font-size: 0.82rem;
    font-weight: 900;
}

.sw-tabs button.active {
    background: linear-gradient(135deg, #e7f8ff, #eafff6);
    color: #0b88bd;
}

.sw-progress-track {
    overflow: hidden;
    height: 0.62rem;
    border-radius: 999px;
    background: #dff3fb;
    margin-block: 0.38rem;
}

.sw-progress-track i {
    display: block;
    height: 100%;
    border-radius: inherit;
    background: linear-gradient(90deg, #2ba7a0, #1e9ffb);
    animation: sw-fill 580ms ease both;
}

.sw-detail-list-card {
    grid-template-columns: 3rem minmax(0, 1fr);
}

.sw-motivation-card {
    display: grid;
    gap: 0.25rem;
    background: linear-gradient(135deg, #eafaff, #eafff6);
    color: #0b6f97;
    padding: 0.95rem;
    text-align: center;
}

.sw-empty-card {
    display: grid;
    gap: 0.35rem;
    padding: 1rem;
    text-align: center;
}

.sw-empty-card strong {
    color: #0b5f9f;
    font-size: 0.95rem;
    font-weight: 900;
}

.sw-empty-card span {
    color: #435269;
    font-size: 0.82rem;
    font-weight: 750;
    line-height: 1.6;
}

.sw-detail-hero,
.sw-detail-section,
.sw-quiz-card,
.sw-result-card,
.sw-reward-card {
    display: grid;
    gap: 0.78rem;
    padding: 1rem;
}

.sw-detail-hero {
    text-align: center;
}

.sw-task-list {
    display: grid;
    gap: 0.55rem;
}

.sw-task-item {
    display: grid;
    grid-template-columns: 2rem minmax(0, 1fr);
    align-items: center;
    gap: 0.55rem;
    min-height: 3rem;
    border: 1px solid rgba(30, 159, 251, 0.12);
    border-radius: 1rem;
    background: #f7fdff;
    color: #315b72;
    cursor: pointer;
    font: inherit;
    padding: 0.65rem;
    text-align: start;
}

.sw-task-item span {
    display: grid;
    width: 1.75rem;
    height: 1.75rem;
    place-items: center;
    border-radius: 999px;
    background: #eafaff;
    color: #0b88bd;
    font-size: 0.95rem;
    font-weight: 900;
}

.sw-task-item strong {
    color: inherit;
    font-size: 0.84rem;
    font-weight: 850;
    line-height: 1.55;
}

.sw-task-item.done {
    border-color: rgba(43, 167, 160, 0.28);
    background: #eafff6;
    color: #087b73;
}

.sw-task-item.done span {
    background: #2ba7a0;
    color: #ffffff;
}

.sw-detail-hero > span,
.sw-result-card > span {
    display: grid;
    width: 4.2rem;
    height: 4.2rem;
    place-items: center;
    border-radius: 999px;
    background: #eafaff;
    font-size: 2rem;
    margin-inline: auto;
}

.sw-section-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.8rem;
}

.sw-section-row strong {
    color: #2ba7a0;
    font-weight: 900;
}

.sw-day-row,
.sw-result-indicators {
    display: grid;
    grid-template-columns: repeat(7, minmax(0, 1fr));
    gap: 0.38rem;
}

.sw-result-indicators {
    grid-template-columns: repeat(5, 2.15rem);
    justify-content: center;
}

.sw-day-row span,
.sw-result-indicators span {
    display: grid;
    aspect-ratio: 1;
    place-items: center;
    border-radius: 999px;
    background: #eafaff;
    color: #0b88bd;
    font-size: 0.78rem;
    font-weight: 900;
}

.sw-day-row span.done,
.sw-result-indicators span:not(.wrong) {
    background: #eafff6;
    color: #087b73;
}

.sw-day-row span.active {
    border: 2px solid #1e9ffb;
    background: #ffffff;
}

.sw-result-indicators span.wrong {
    background: #fff0ed;
    color: #c2412d;
}

.sw-answer-list {
    display: grid;
    gap: 0.55rem;
}

.sw-answer-list button {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
    min-height: 3rem;
    border: 1px solid rgba(30, 159, 251, 0.12);
    border-radius: 1rem;
    background: #f7fdff;
    color: #315b72;
    cursor: pointer;
    font: inherit;
    font-size: 0.86rem;
    font-weight: 850;
    line-height: 1.5;
    padding: 0.7rem;
    text-align: start;
}

.sw-answer-list button.selected {
    border-color: rgba(30, 159, 251, 0.34);
    background: #eef9ff;
    color: #0b5f9f;
}

.sw-answer-list button.correct {
    border-color: rgba(43, 167, 160, 0.36);
    background: #eafff6;
    color: #087b73;
}

.sw-answer-list b {
    display: grid;
    width: 1.5rem;
    height: 1.5rem;
    place-items: center;
    border-radius: 999px;
    background: #2ba7a0;
    color: #ffffff;
}

.sw-result-card {
    position: relative;
    overflow: hidden;
    text-align: center;
}

.sw-result-card strong {
    color: #0b88bd;
    font-size: 2rem;
    font-weight: 900;
}

.sw-confetti i {
    position: absolute;
    top: 0.9rem;
    width: 0.45rem;
    height: 0.9rem;
    border-radius: 0.25rem;
    background: #2ba7a0;
    animation: sw-confetti 1200ms ease infinite;
}

.sw-confetti i:nth-child(1) { right: 18%; }
.sw-confetti i:nth-child(2) { right: 35%; background: #1e9ffb; animation-delay: 120ms; }
.sw-confetti i:nth-child(3) { left: 32%; background: #f4b44b; animation-delay: 220ms; }
.sw-confetti i:nth-child(4) { left: 16%; background: #7bdcb5; animation-delay: 320ms; }

.sw-page-enter-active,
.sw-page-leave-active {
    transition: opacity 180ms ease, transform 180ms ease;
}

.sw-page-enter-from,
.sw-page-leave-to {
    opacity: 0;
    transform: translateY(0.35rem) scale(0.99);
}

@keyframes sw-fill {
    from { width: 0; }
}

@keyframes sw-confetti {
    0% { opacity: 0; transform: translateY(-0.5rem) rotate(0deg); }
    35% { opacity: 1; }
    100% { opacity: 0; transform: translateY(4.5rem) rotate(180deg); }
}

@media (max-width: 420px) {
    .sw-content-card {
        padding-inline: 0.58rem;
    }

    .sw-media-tabs {
        margin-inline: -0.1rem;
        border-radius: 1.45rem;
    }

    .sw-media-tabs button {
        min-width: 5.55rem;
        min-height: 2.62rem;
        font-size: 11.5px;
        padding-inline: 0.62rem;
    }

    .sw-media-tabs button:last-child {
        min-width: 7.3rem;
    }

    .sw-video-card {
        grid-template-columns: minmax(0, 1fr);
    }

    .sw-video-thumb {
        min-height: 13rem;
    }
}

@media (min-width: 520px) {
    .sw-media-tabs button {
        flex: 1 0 0;
    }
}

@media (min-width: 700px) {
    .safe-water-flow {
        width: min(100%, 58rem);
    }

    .sw-hero-grid,
    .sw-action-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .sw-illustration-card {
        min-height: 18rem;
    }

    .sw-illustration-card img {
        min-height: 18rem;
    }

    .sw-water-gallery {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}
</style>
