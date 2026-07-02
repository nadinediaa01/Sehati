<template>
    <main dir="rtl" class="min-h-screen bg-[#f7fbff] text-[#083f75]">
        <SplashScreen v-if="showSplash" />

        <section
            v-else-if="authenticatedUser && showPrivacyPolicyScreen"
            class="privacy-policy-screen"
            aria-labelledby="privacy-policy-title"
        >
            <div class="privacy-policy-shell">
                <header class="privacy-policy-header">
                    <div class="privacy-policy-illustration" aria-hidden="true">
                        <svg viewBox="0 0 180 150">
                            <path class="privacy-blob" d="M31 45c16-28 47-37 78-30 30 7 53 29 55 59 2 31-18 57-48 65-30 9-68 1-88-24S15 73 31 45Z"/>
                            <path class="privacy-shield" d="M90 24 133 39v34c0 28-17 51-43 61-26-10-43-33-43-61V39l43-15Z"/>
                            <rect class="privacy-lock-body" x="67" y="70" width="46" height="38" rx="11"/>
                            <path class="privacy-lock-loop" d="M76 70V57c0-9 6-17 14-17s14 8 14 17v13"/>
                            <circle class="privacy-lock-dot" cx="90" cy="89" r="4"/>
                            <path class="privacy-line" d="M38 118h34M108 118h34M50 130h80"/>
                            <circle class="privacy-spark privacy-spark-one" cx="43" cy="34" r="5"/>
                            <circle class="privacy-spark privacy-spark-two" cx="142" cy="31" r="4"/>
                        </svg>
                    </div>
                    <p class="privacy-policy-kicker">صحتي</p>
                    <h1 id="privacy-policy-title">سياسة الخصوصية وحماية البيانات</h1>
                    <p>يرجى قراءة سياسة الخصوصية والموافقة عليها قبل البدء باستخدام التطبيق.</p>
                </header>

                <section class="privacy-policy-cards" aria-label="بنود سياسة الخصوصية">
                    <article class="privacy-policy-card">
                        <h2>خصوصيتك تهمنا</h2>
                        <p>نلتزم في تطبيق <strong>"صحتي"</strong> بحماية بياناتك الشخصية واستخدامها فقط لتقديم خدمات صحية وتوعوية أفضل.</p>
                    </article>

                    <article class="privacy-policy-card">
                        <h2>البيانات التي نجمعها</h2>
                        <p>يقوم التطبيق بجمع البيانات التي أدخلتها أثناء إنشاء الحساب، وتشمل:</p>
                        <ul>
                            <li>الاسم الرباعي</li>
                            <li>رقم الهوية</li>
                            <li>رقم الجوال</li>
                            <li>تاريخ الميلاد</li>
                            <li>الجنس</li>
                            <li>حالة الإعاقة (إن وجدت)</li>
                            <li>اسم مركز الإيواء</li>
                            <li>العنوان بالتفصيل</li>
                            <li>كلمة المرور (تُحفظ بشكل مشفر وآمن)</li>
                        </ul>
                        <p>كما قد يجمع التطبيق لاحقاً:</p>
                        <ul>
                            <li>البلاغات الصحية</li>
                            <li>صور البلاغات</li>
                            <li>المشاركات المجتمعية</li>
                            <li>الموقع الجغرافي عند استخدام خدمات تتطلب ذلك وبعد موافقتك.</li>
                        </ul>
                    </article>

                    <article class="privacy-policy-card">
                        <h2>كيف نستخدم البيانات</h2>
                        <p>تستخدم البيانات من أجل:</p>
                        <ul>
                            <li>إنشاء حسابك وإدارته.</li>
                            <li>التحقق من هوية المستخدم.</li>
                            <li>تقديم المحتوى الصحي المناسب.</li>
                            <li>متابعة البلاغات والمشكلات الصحية.</li>
                            <li>تحسين خدمات التطبيق.</li>
                            <li>التواصل معك عند الحاجة.</li>
                        </ul>
                    </article>

                    <article class="privacy-policy-card">
                        <h2>حماية البيانات</h2>
                        <p>نلتزم بحماية بياناتك باستخدام وسائل أمنية مناسبة، ولا تتم مشاركة بياناتك مع أي جهة غير مخولة إلا إذا تطلب ذلك تنفيذ الخدمات أو وفقاً للقوانين المعمول بها.</p>
                    </article>

                    <article class="privacy-policy-card">
                        <h2>صلاحيات التطبيق</h2>
                        <p>قد يطلب التطبيق صلاحية:</p>
                        <ul>
                            <li>الموقع الجغرافي.</li>
                            <li>الكاميرا.</li>
                            <li>معرض الصور.</li>
                        </ul>
                        <p>ولا يتم استخدامها إلا عند تنفيذ الخدمات التي تحتاج إليها وبعد موافقتك.</p>
                    </article>

                    <article class="privacy-policy-card">
                        <h2>حقوقك</h2>
                        <p>يمكنك:</p>
                        <ul>
                            <li>تعديل بياناتك الشخصية.</li>
                            <li>حذف حسابك.</li>
                            <li>طلب حذف بياناتك.</li>
                            <li>إيقاف استخدام التطبيق في أي وقت.</li>
                        </ul>
                    </article>

                    <article class="privacy-policy-card">
                        <h2>الموافقة</h2>
                        <p>باستخدام تطبيق <strong>"صحتي"</strong> فإنك توافق على سياسة الخصوصية وحماية البيانات.</p>
                    </article>
                </section>

                <footer class="privacy-policy-actions">
                    <label class="privacy-policy-checkbox">
                        <input v-model="privacyPolicyAccepted" type="checkbox">
                        <span>أوافق على سياسة الخصوصية وحماية البيانات.</span>
                    </label>
                    <button
                        type="button"
                        class="privacy-policy-continue"
                        :disabled="!privacyPolicyAccepted"
                        @click="acceptPrivacyPolicy"
                    >
                        متابعة
                    </button>
                </footer>
            </div>
        </section>

        <section
            v-else-if="authenticatedUser && showAuthWelcome"
            class="auth-welcome-screen"
            aria-live="polite"
        >
            <article class="auth-welcome-card">
                <div class="auth-welcome-logo">
                    <img :src="logoPath" alt="">
                </div>
                <p class="auth-welcome-kicker">صحتي</p>
                <h1>أهلاً {{ firstName }}</h1>
                <p>
                    جهزنا لك رحلة وعي صحية بسيطة، تفاعلية، وقريبة من يومك.
                </p>
                <div class="auth-welcome-progress" aria-hidden="true">
                    <span></span>
                </div>
            </article>
        </section>

        <section
            v-else-if="authenticatedUser && isChildMode"
            aria-label="الصف الصديق"
        >
            <FriendlyClassroom @back="disableChildMode" />
        </section>

        <section
            v-else-if="authenticatedUser && currentView === 'home'"
            class="sehatna-home-screen"
        >
            <div class="sehatna-home-content">
                <HomeHeader
                    :user="authenticatedUser"
                    :title="accountHeadline"
                    @alerts="openAlerts"
                    @messages="openConsultant"
                    @child-mode="enableChildMode"
                />

                <HeroTipCard :is-female-user="isFemaleUser" @add-tip="openAddTip" />

                <HealthMessagesStations
                    :stations="visibleHomeHealthStations"
                    @select="openHomeStation"
                />

                <section class="sehatna-home-cards" dir="rtl" aria-label="بطاقات الصفحة الرئيسية">
                    <DailyChallengeCard @start="openChallenges" />
                    <HealthConsultantCard @ask="openConsultantWhatsApp" />
                </section>
            </div>
        </section>

        <AddTipPage
            v-else-if="authenticatedUser && currentView === 'add-tip'"
            @back="goBack"
        />

        <section
            v-else-if="authenticatedUser && currentView === 'stations'"
            dir="rtl"
            class="station-shell min-h-screen px-4 pb-28 pt-5 sm:px-8"
        >
            <div class="station-page-card">
                <header class="station-page-header">
                    <button type="button" class="back-icon-button" aria-label="الرجوع للصفحة السابقة" @click="goBack">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M9 18 15 12 9 6"/>
                        </svg>
                    </button>
                    <div>
                        <h1>رحلة الوعي</h1>
                        <p>اختاري محطتك التعليمية في المياه والنظافة والصرف الصحي</p>
                        <span>تعلمي واكتشفي واكسبي الشارات</span>
                    </div>
                </header>

                <section class="station-journey-hero">
                    <img :src="communityHero.image" alt="رسم توعوي صحي لطبيعة ومجتمع صحي">
                    <div class="station-journey-hero-copy">
                        <h2>رحلة الوعي</h2>
                        <p>اختاري محطتك التعليمية في المياه والنظافة والصرف الصحي</p>
                    </div>
                </section>

                <section class="station-learning-section">
                    <div class="station-mini-grid">
                        <button
                            v-for="(station, index) in learningJourneyStations"
                            :key="station.key"
                            type="button"
                            class="station-mini-card"
                            :style="{
                                '--station-accent': station.accent,
                                '--station-soft': station.softBg,
                            }"
                            @click="openLearningStation(station)"
                        >
                            <span class="station-number" aria-hidden="true">{{ index + 1 }}</span>
                            <span class="station-mini-icon" aria-hidden="true">
                                <svg viewBox="0 0 48 48">
                                    <template v-if="station.icon === 'mhm'">
                                        <path d="M24 7c-5.6 7.7-8.8 13.1-8.8 18.3a8.8 8.8 0 0 0 17.6 0C32.8 20.1 29.6 14.7 24 7Z"/>
                                        <path d="M30.5 14.5c5.2-.3 8.1 2.1 8.8 6.9-4.6.9-8.2-.2-10.6-3.4"/>
                                        <path d="M17.5 14.5c-5.2-.3-8.1 2.1-8.8 6.9 4.6.9 8.2-.2 10.6-3.4"/>
                                    </template>
                                    <template v-else-if="station.icon === 'hands'">
                                        <path d="M14 25V12a3 3 0 0 1 6 0v10"/>
                                        <path d="M20 22V9a3 3 0 0 1 6 0v13"/>
                                        <path d="M26 23V12a3 3 0 0 1 6 0v14"/>
                                        <path d="M14 25c-3-2-6-1-7 2 4 8 10 13 18 13 7 0 12-5 12-12v-4a3 3 0 0 0-6 0"/>
                                        <circle cx="36" cy="12" r="3"/>
                                        <circle cx="40" cy="18" r="2"/>
                                    </template>
                                    <path v-else-if="station.icon === 'water'" d="M24 5C17 15 12 22 12 30a12 12 0 0 0 24 0C36 22 31 15 24 5Z"/>
                                    <template v-else-if="station.icon === 'bacteria-water'">
                                        <path d="M24 5C17 15 12 22 12 30a12 12 0 0 0 24 0C36 22 31 15 24 5Z"/>
                                        <circle cx="24" cy="29" r="5"/>
                                        <path d="M24 21v-3M24 40v-3M16 29h-3M35 29h-3M19 24l-2-2M31 36l-2-2M29 24l2-2M17 36l2-2"/>
                                        <circle cx="22" cy="28" r=".8"/>
                                        <circle cx="27" cy="31" r=".8"/>
                                    </template>
                                    <path v-else-if="station.icon === 'waste'" d="M15 17h18l-2 24H17l-2-24ZM19 17v-5h10v5M20 25h8M20 31h7"/>
                                    <template v-else-if="station.icon === 'environment-home'">
                                        <path d="M9 24 24 12l15 12"/>
                                        <path d="M14 23v16h20V23"/>
                                        <path d="M20 39V28h8v11"/>
                                        <path d="M32 15c3-4 6-5 10-5 0 6-3 9-8 10"/>
                                        <path d="M14 18c-3-3-6-4-9-4 0 5 3 8 8 9"/>
                                    </template>
                                    <path v-else-if="station.icon === 'eco'" d="M24 40c10-7 14-15 10-25-9 1-16 6-18 15M15 39c0-12 7-20 18-24M10 33c4 1 8 3 11 7"/>
                                    <template v-else-if="station.icon === 'document'">
                                        <path d="M15 12h18v26H15zM19 12V8h10v4M20 21h8M20 27h8M20 33h5"/>
                                        <path d="M31 29h6M34 26v6"/>
                                    </template>
                                    <template v-else-if="station.icon === 'mosquito'">
                                        <ellipse cx="24" cy="25" rx="4" ry="8"/>
                                        <path d="M24 17V9M24 33v7M20 19l-7-7M28 19l7-7M19 25H8M29 25h11M20 31l-8 6M28 31l8 6"/>
                                        <circle cx="24" cy="14" r="2.6"/>
                                    </template>
                                    <template v-else>
                                        <path d="M10 26c6-11 16-16 28-15 1 13-5 22-18 27"/>
                                        <path d="M11 39c4-9 12-17 25-27"/>
                                        <path d="M12 25h8v12h-8zM20 20h10v17"/>
                                    </template>
                                </svg>
                            </span>
                            <span class="station-mini-title">{{ station.label }}</span>
                        </button>
                    </div>
                </section>

                <section class="station-journey-progress">
                    <div class="station-progress-heading">
                        <h2>تقدم رحلة الوعي</h2>
                        <span>12 / 32 محطة مكتملة</span>
                    </div>
                    <div class="station-progress-track" aria-hidden="true">
                        <span style="width: 37.5%"></span>
                    </div>
                </section>

                <section class="station-reward-box">
                    <span aria-hidden="true">🎁</span>
                    <div>
                        <h2>صندوق المكافآت</h2>
                        <p>اجمعي الشارات وأكملي المحطات للحصول على مكافآت.</p>
                    </div>
                </section>
            </div>

            <nav class="bottom-nav" aria-label="التنقل الرئيسي">
                <button
                    v-for="item in bottomNavItems"
                    :key="item.key"
                    type="button"
                    class="bottom-nav-item"
                    :class="{
                        'bottom-nav-item-active': item.key === activeNavKey,
                        'bottom-nav-challenge': item.featured,
                    }"
                    @click="openBottomNav(item)"
                >
                    <span class="bottom-nav-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24">
                            <template v-if="item.icon === 'home'">
                                <path d="M3 10.5 12 3l9 7.5"/>
                                <path d="M5 10v10h14V10"/>
                                <path d="M9 20v-6h6v6"/>
                            </template>
                            <template v-else-if="item.icon === 'book-open'">
                                <path d="M12 7v14"/>
                                <path d="M4 5.5A4.5 4.5 0 0 1 8.5 1H12v18H8.5A4.5 4.5 0 0 0 4 23V5.5Z"/>
                                <path d="M20 5.5A4.5 4.5 0 0 0 15.5 1H12v18h3.5A4.5 4.5 0 0 1 20 23V5.5Z"/>
                            </template>
                            <template v-else-if="item.icon === 'heart-handshake'">
                                <path d="M12 20s-7-4.4-9.4-8.6C.8 8.2 2.7 5 6 5c1.9 0 3.2 1 4 2.1C10.8 6 12.1 5 14 5c3.3 0 5.2 3.2 3.4 6.4C15 15.6 12 20 12 20Z"/>
                                <path d="m8 13 2 2 4-4"/>
                                <path d="M17 12h4l-2 3"/>
                            </template>
                                <template v-else-if="item.icon === 'location'">
                                    <path d="M12 21s7-6.1 7-12a7 7 0 1 0-14 0c0 5.9 7 12 7 12Z"/>
                                    <circle cx="12" cy="9" r="2.5"/>
                                </template>
                                <template v-else-if="item.icon === 'plus'">
                                    <path d="M12 5v14M5 12h14"/>
                                </template>
                                <template v-else-if="item.icon === 'chart'">
                                    <path d="M5 19V5"/>
                                    <path d="M5 19h14"/>
                                    <path d="M9 15v-4M13 15V8M17 15v-7"/>
                                </template>
                                <template v-else>
                                    <circle cx="12" cy="8" r="4"/>
                                    <path d="M4 21c1.8-5 5-7 8-7s6.2 2 8 7"/>
                                </template>
                        </svg>
                    </span>
                    <span>{{ item.label }}</span>
                </button>
            </nav>
        </section>

        <section
            v-else-if="authenticatedUser && currentView === 'challenges'"
            class="home-shell min-h-screen px-5 pb-28 pt-6 sm:px-8"
        >
            <div class="mx-auto max-w-5xl">
                <header class="home-header border-0 pb-0">
                    <button type="button" class="back-icon-button" aria-label="الرجوع للصفحة السابقة" @click="goBack">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M9 18 15 12 9 6"/>
                        </svg>
                    </button>
                    <div>
                        <p class="text-sm font-black text-[#f28c00]">ابدأ التحدي</p>
                        <h1 class="text-2xl font-black text-[#005ca8]">التحديات والمكافآت</h1>
                    </div>
                    <div class="rounded-full bg-white px-3 py-2 text-sm font-black text-[#005ca8] shadow-[0_0.65rem_1.4rem_rgba(0,92,168,0.1)]">
                        0 نقطة
                    </div>
                </header>

                <section class="mt-5 grid gap-3">
                    <article
                        v-for="challenge in challenges"
                        :key="challenge.title"
                        class="rounded-lg border border-[#d7e8f6] bg-white p-4 shadow-[0_0.75rem_1.8rem_rgba(0,92,168,0.08)]"
                    >
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-xs font-black text-[#f28c00]">{{ challenge.type }}</p>
                                <h2 class="mt-1 text-lg font-black text-[#083f75]">{{ challenge.title }}</h2>
                                <p class="mt-2 text-sm font-bold leading-7 text-[#4a6f8d]">{{ challenge.description }}</p>
                            </div>
                            <span class="grid h-12 w-12 shrink-0 place-items-center rounded-full bg-[#edf6ff] text-xl">
                                {{ challenge.icon }}
                            </span>
                        </div>
                        <button type="button" class="mt-4 min-h-11 rounded-md bg-[#005ca8] px-4 text-sm font-black text-white">
                            {{ challenge.cta }}
                        </button>
                    </article>
                </section>
            </div>

            <nav class="bottom-nav" aria-label="التنقل الرئيسي">
                <button
                    v-for="item in bottomNavItems"
                    :key="item.key"
                    type="button"
                    class="bottom-nav-item"
                    :class="{
                        'bottom-nav-item-active': item.key === activeNavKey,
                        'bottom-nav-challenge': item.featured,
                    }"
                    @click="openBottomNav(item)"
                >
                    <span class="bottom-nav-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24">
                            <template v-if="item.icon === 'home'">
                                <path d="M3 10.5 12 3l9 7.5"/>
                                <path d="M5 10v10h14V10"/>
                                <path d="M9 20v-6h6v6"/>
                            </template>
                            <template v-else-if="item.icon === 'book-open'">
                                <path d="M12 7v14"/>
                                <path d="M4 5.5A4.5 4.5 0 0 1 8.5 1H12v18H8.5A4.5 4.5 0 0 0 4 23V5.5Z"/>
                                <path d="M20 5.5A4.5 4.5 0 0 0 15.5 1H12v18h3.5A4.5 4.5 0 0 1 20 23V5.5Z"/>
                            </template>
                            <template v-else-if="item.icon === 'heart-handshake'">
                                <path d="M12 20s-7-4.4-9.4-8.6C.8 8.2 2.7 5 6 5c1.9 0 3.2 1 4 2.1C10.8 6 12.1 5 14 5c3.3 0 5.2 3.2 3.4 6.4C15 15.6 12 20 12 20Z"/>
                                <path d="m8 13 2 2 4-4"/>
                                <path d="M17 12h4l-2 3"/>
                            </template>
                                <template v-else-if="item.icon === 'location'">
                                    <path d="M12 21s7-6.1 7-12a7 7 0 1 0-14 0c0 5.9 7 12 7 12Z"/>
                                    <circle cx="12" cy="9" r="2.5"/>
                                </template>
                                <template v-else-if="item.icon === 'plus'">
                                    <path d="M12 5v14M5 12h14"/>
                                </template>
                                <template v-else-if="item.icon === 'chart'">
                                    <path d="M5 19V5"/>
                                    <path d="M5 19h14"/>
                                    <path d="M9 15v-4M13 15V8M17 15v-7"/>
                                </template>
                                <template v-else>
                                    <circle cx="12" cy="8" r="4"/>
                                    <path d="M4 21c1.8-5 5-7 8-7s6.2 2 8 7"/>
                                </template>
                        </svg>
                    </span>
                    <span>{{ item.label }}</span>
                </button>
            </nav>
        </section>

        <section
            v-else-if="authenticatedUser && currentView === 'alerts'"
            class="min-h-screen"
        >
            <NotificationsPage @back="goBack" />
        </section>

        <section
            v-else-if="authenticatedUser && currentView === 'community'"
            class="community-mobile-screen"
            dir="rtl"
        >
            <div class="community-mobile-page">
                <div class="community-status-bar" aria-hidden="true"></div>

                <header class="community-top-header">
                    <button type="button" class="community-bell" aria-label="الرجوع" @click="goHome">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M9 18 15 12 9 6"/>
                        </svg>
                    </button>
                    <div>
                        <h1>معاً لبيئة صحية ومجتمع أفضل</h1>
                    </div>
                </header>

                <nav class="community-tabs" aria-label="تصنيفات المجتمع">
                    <button type="button" class="active">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z"/></svg>
                        <span>الكل</span>
                    </button>
                    <button type="button">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 15 9l6 .8-4.5 4.4 1.1 6.2L12 17.4 6.4 20.4l1.1-6.2L3 9.8 9 9z"/></svg>
                        <span>التحديات</span>
                    </button>
                    <button type="button">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-7-4.4-9.4-8.6C.8 8.2 2.7 5 6 5c1.9 0 3.2 1 4 2.1C10.8 6 12.1 5 14 5c3.3 0 5.2 3.2 3.4 6.4C15 15.6 12 21 12 21Z"/></svg>
                        <span>المبادرات</span>
                    </button>
                    <button type="button">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                        <span>المهام</span>
                    </button>
                    <button type="button">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 19V5"/><path d="M4 19h16"/><path d="M8 16v-5M12 16V8M16 16v-8"/></svg>
                        <span>التأثير</span>
                    </button>
                </nav>

                <section class="community-hero-card">
                    <div class="community-hero-copy">
                        <h2>شارك اليوم<br>لتساهم في بناء<br>مجتمع صحي ومستدام</h2>
                        <button type="button" @click="openCommunityShare">شارك الآن</button>
                    </div>
                    <img class="community-hero-image" :src="'/assets/images/share.png'" alt="مشاركة مجتمعية">
                </section>

                <section class="community-section-block">
                    <header>
                        <h2>تحديات جارية</h2>
                        <a href="#">عرض الكل</a>
                    </header>

                    <article class="community-challenge-card">
                        <div class="community-challenge-image water" aria-hidden="true">
                            <img :src="'/assets/images/waterr.png'" alt="">
                        </div>
                        <div class="community-card-copy">
                            <h3>تحدي ترشيد المياه</h3>
                            <p>7 أيام بدون هدر مياه</p>
                            <div class="community-participants">
                                <span class="avatars"><i></i><i></i><i></i></span>
                                <strong>3,245 مشارك</strong>
                            </div>
                            <small>ينتهي بعد 3 أيام</small>
                        </div>
                        <div class="community-progress" style="--progress: 60">
                            <span>60%</span>
                            <small>التقدم</small>
                        </div>
                    </article>

                    <article class="community-challenge-card">
                        <div class="community-challenge-image bin" aria-hidden="true">
                            <img :src="'/assets/images/clean.png'" alt="">
                        </div>
                        <div class="community-card-copy">
                            <h3>تحدي بيئة نظيفة</h3>
                            <p>لننظف شوارعنا ومحيطنا</p>
                            <div class="community-participants">
                                <span class="avatars"><i></i><i></i><i></i></span>
                                <strong>2,120 مشارك</strong>
                            </div>
                            <small>ينتهي بعد 5 أيام</small>
                        </div>
                        <div class="community-progress" style="--progress: 40">
                            <span>40%</span>
                            <small>التقدم</small>
                        </div>
                    </article>
                </section>

                <section class="community-section-block">
                    <header>
                        <h2>مبادرات نشطة</h2>
                        <a href="#">عرض الكل</a>
                    </header>

                    <article class="community-initiative-card">
                        <div class="community-initiative-image" aria-hidden="true">
                            <img :src="'/assets/images/tree.png'" alt="">
                        </div>
                        <div>
                            <h3>مبادرة ازرع شجرة</h3>
                            <p>ازرع شجرة وساهم في مستقبل اخضر</p>
                            <div class="community-participants">
                                <span class="avatars"><i></i><i></i><i></i></span>
                                <strong>28 مشارك</strong>
                            </div>
                        </div>
                        <button type="button">انضم الآن</button>
                    </article>
                </section>

                <section class="community-section-block">
                    <header>
                        <h2>مهام مقترحة</h2>
                    </header>

                    <article class="community-task-card">
                        <span class="task-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path d="M4 8h4l2-3h4l2 3h4v11H4z"/><circle cx="12" cy="13" r="3"/></svg>
                        </span>
                        <div>
                            <h3>التقط صورة لمشكلة نظافة</h3>
                            <p>ساعدنا في معرفة الأماكن التي تحتاج اهتمام</p>
                            <button type="button">ابدأ الآن</button>
                        </div>
                        <strong>+10 نقاط</strong>
                    </article>
                </section>
            </div>

        </section>

        <section
            v-else-if="authenticatedUser && currentView === 'community-share'"
            class="community-share-screen"
            dir="rtl"
        >
            <header class="community-share-hero">
                <button type="button" class="community-share-back" aria-label="الرجوع" @click="goBack">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M9 18 15 12 9 6"/>
                    </svg>
                </button>
                <img class="community-share-plant" :src="'/assets/images/right.png'" alt="" aria-hidden="true">
                <h1>توثيق مشكلة مجتمعية</h1>
                <p>ساهم في تحسين مجتمعك من خلال توثيق المشكلة وإظهار الأثر بعد معالجتها.</p>
            </header>

            <form class="community-share-card" @submit.prevent="submitCommunityShare">
                <section class="community-share-section">
                    <h2>1. معلومات المشكلة</h2>
                    <label>
                        <span>عنوان المشكلة *</span>
                        <input v-model.trim="communityShareForm.title" type="text" placeholder="اكتب عنوان المشكلة">
                    </label>
                    <small v-if="communityShareErrors.title">{{ communityShareErrors.title }}</small>
                    <label>
                        <span>وصف المشكلة *</span>
                        <textarea v-model.trim="communityShareForm.description" placeholder="صف المشكلة بالتفصيل..."></textarea>
                    </label>
                    <small v-if="communityShareErrors.description">{{ communityShareErrors.description }}</small>
                    <label>
                        <span>الموقع (اختياري)</span>
                        <span class="community-location-field">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12 21s7-6.1 7-12a7 7 0 1 0-14 0c0 5.9 7 12 7 12Z"/>
                                <circle cx="12" cy="9" r="2.5"/>
                            </svg>
                            <input v-model.trim="communityShareForm.location" type="text" placeholder="حدد الموقع أو اكتب اسم المكان">
                        </span>
                    </label>
                </section>

                <section class="community-share-section">
                    <h2>2. صور المشكلة قبل المعالجة</h2>
                    <div class="community-upload-grid">
                        <label v-for="index in 3" :key="`before-${index}`" class="community-upload-card">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 8h4l2-3h4l2 3h4v11H4z"/><circle cx="12" cy="13" r="3"/></svg>
                            <span>إضافة صورة قبل {{ index }}</span>
                            <input type="file" accept="image/*" @change="handleCommunityShareImage($event, 'before', index - 1)">
                        </label>
                    </div>
                    <small v-if="communityShareErrors.beforeImages">{{ communityShareErrors.beforeImages }}</small>
                </section>

                <section class="community-share-section">
                    <h2>3. صور بعد تنفيذ النشاط أو الحل</h2>
                    <div class="community-upload-grid after">
                        <label v-for="index in 3" :key="`after-${index}`" class="community-upload-card">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 8h4l2-3h4l2 3h4v11H4z"/><circle cx="12" cy="13" r="3"/></svg>
                            <span>إضافة صورة بعد {{ index }}</span>
                            <input type="file" accept="image/*" @change="handleCommunityShareImage($event, 'after', index - 1)">
                        </label>
                    </div>
                    <small v-if="communityShareErrors.afterImages">{{ communityShareErrors.afterImages }}</small>
                </section>

                <section class="community-share-section">
                    <h2>4. ما الذي تغير بعد التدخل؟ *</h2>
                    <textarea v-model.trim="communityShareForm.impact" placeholder="وضح ما الذي تغير بعد تنفيذ الحل أو النشاط..."></textarea>
                    <small v-if="communityShareErrors.impact">{{ communityShareErrors.impact }}</small>
                </section>

                <button type="submit" class="community-share-submit">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                    <span>إرسال المشاركة</span>
                </button>
            </form>

            <transition name="community-success">
                <div v-if="showCommunityShareSuccess" class="community-success-overlay">
                    <section class="community-success-modal">
                        <img :src="'/assets/images/agree.png'" alt="" aria-hidden="true">
                        <h2>شكراً لمساهمتك 🌱</h2>
                        <p>تم استلام مشاركتك بنجاح، وسيتم مراجعتها وإضافتها ضمن قصص النجاح والمبادرات المجتمعية.</p>
                        <button type="button" @click="showCommunityShareSuccess = false">حسناً</button>
                    </section>
                </div>
            </transition>
        </section>

        <section
            v-else-if="authenticatedUser && (currentView === 'health-guide' || currentView === 'map')"
            class="health-guide-shell min-h-screen px-4 pb-28 pt-5 sm:px-8"
            dir="rtl"
        >
            <div class="health-guide-page">
                <header class="health-guide-header">
                    <button type="button" class="back-icon-button" aria-label="الرجوع للصفحة الرئيسية" @click="goHome">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M9 18 15 12 9 6"/>
                        </svg>
                    </button>
                    <div>
                        <h1>دليلي الصحي</h1>
                        <p>اعثري على أقرب المراكز الصحية والخدمات الطبية حولك</p>
                    </div>
                </header>

                <section class="health-guide-map-card">
                    <div ref="healthGuideMap" class="health-guide-map" aria-label="خريطة المراكز الصحية القريبة"></div>
                    <div class="health-guide-map-label">
                        <span>الموقع المستخدم</span>
                        <strong>{{ healthGuideLocationContext }}</strong>
                    </div>
                    <button
                        type="button"
                        class="health-guide-location-button"
                        :disabled="isLocatingHealthGuide"
                        @click="requestHealthGuideUserLocation"
                    >
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 2v3M12 19v3M2 12h3M19 12h3"/>
                            <circle cx="12" cy="12" r="6"/>
                            <circle cx="12" cy="12" r="2"/>
                        </svg>
                        <span>{{ isLocatingHealthGuide ? 'جاري تحديد الموقع...' : 'استخدام موقعي الحالي' }}</span>
                    </button>
                </section>
                <p v-if="healthGuideLocationError" class="health-guide-location-error">
                    {{ healthGuideLocationError }}
                </p>

                <label class="health-guide-search">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"/>
                        <path d="m16.5 16.5 4 4"/>
                    </svg>
                    <input v-model="healthGuideSearch" type="search" placeholder="ابحثي عن مركز صحي">
                </label>

                <section class="health-guide-filters" aria-label="تصفية الخدمات الطبية">
                    <button
                        v-for="filter in healthGuideFilters"
                        :key="filter"
                        type="button"
                        :class="{ 'health-guide-filter-active': healthGuideFilter === filter }"
                        @click="healthGuideFilter = filter"
                    >
                        {{ filter }}
                    </button>
                </section>

                <section class="health-center-list" aria-label="قائمة المراكز الصحية">
                    <header class="health-center-list-head">
                        <div>
                            <strong>
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M12 2v3M12 19v3M2 12h3M19 12h3"/>
                                    <circle cx="12" cy="12" r="6"/>
                                    <circle cx="12" cy="12" r="2"/>
                                </svg>
                                <span>أقرب المراكز إليك</span>
                            </strong>
                            <span>{{ healthGuideLocationContext }}</span>
                        </div>
                    </header>

                    <button
                        v-for="center in filteredHealthCenters"
                        :key="center.name"
                        type="button"
                        class="health-center-card"
                        @click="openHealthCenterDetails(center)"
                    >
                        <span class="health-center-type-icon" aria-hidden="true">
                            {{ center.icon }}
                        </span>
                        <div>
                            <h2>{{ center.name }}</h2>
                            <p>{{ center.type }}</p>
                            <span>{{ center.displayDistance }}</span>
                        </div>
                        <span class="health-center-actions" aria-hidden="true">
                            <svg viewBox="0 0 24 24">
                                <path d="M12 21s7-6.1 7-12a7 7 0 1 0-14 0c0 5.9 7 12 7 12Z"/>
                                <circle cx="12" cy="9" r="2.5"/>
                            </svg>
                            <svg viewBox="0 0 24 24">
                                <path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.4 19.4 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.3 1.7.6 2.5a2 2 0 0 1-.5 2.1L8 9.5a16 16 0 0 0 6.5 6.5l1.2-1.2a2 2 0 0 1 2.1-.5c.8.3 1.6.5 2.5.6a2 2 0 0 1 1.7 2Z"/>
                            </svg>
                        </span>
                    </button>

                    <article v-if="!filteredHealthCenters.length" class="health-guide-empty">
                        لا توجد نتائج مطابقة للبحث الحالي.
                    </article>
                </section>

                <transition name="badge-sheet">
                    <section
                        v-if="selectedHealthCenter"
                        class="health-center-modal-overlay"
                        @click.self="closeHealthCenterDetails"
                    >
                        <article class="health-center-modal">
                            <button type="button" class="health-center-modal-close" aria-label="إغلاق" @click="closeHealthCenterDetails">×</button>
                            <span class="health-center-modal-icon" aria-hidden="true">{{ selectedHealthCenter.icon }}</span>
                            <h2>{{ selectedHealthCenter.name }}</h2>
                            <p>{{ selectedHealthCenter.type }} · {{ selectedHealthCenter.displayDistance }}</p>

                            <dl>
                                <div>
                                    <dt>العنوان</dt>
                                    <dd>{{ selectedHealthCenter.address }}</dd>
                                </div>
                                <div>
                                    <dt>رقم الهاتف</dt>
                                    <dd>{{ selectedHealthCenter.phone }}</dd>
                                </div>
                                <div>
                                    <dt>ساعات العمل</dt>
                                    <dd>{{ selectedHealthCenter.hours }}</dd>
                                </div>
                            </dl>

                            <div class="health-center-modal-actions">
                                <a :href="`tel:${selectedHealthCenter.phone}`">اتصال</a>
                                <a :href="healthCenterMapUrl(selectedHealthCenter)" target="_blank" rel="noopener noreferrer">فتح الموقع</a>
                            </div>
                        </article>
                    </section>
                </transition>
            </div>

            <nav class="bottom-nav" aria-label="التنقل الرئيسي">
                <button
                    v-for="item in bottomNavItems"
                    :key="item.key"
                    type="button"
                    class="bottom-nav-item"
                    :class="{
                        'bottom-nav-item-active': item.key === activeNavKey,
                        'bottom-nav-challenge': item.featured,
                    }"
                    @click="openBottomNav(item)"
                >
                    <span class="bottom-nav-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24">
                            <template v-if="item.icon === 'home'">
                                <path d="M3 10.5 12 3l9 7.5"/>
                                <path d="M5 10v10h14V10"/>
                                <path d="M9 20v-6h6v6"/>
                            </template>
                            <template v-else-if="item.icon === 'book-open'">
                                <path d="M12 7v14"/>
                                <path d="M4 5.5A4.5 4.5 0 0 1 8.5 1H12v18H8.5A4.5 4.5 0 0 0 4 23V5.5Z"/>
                                <path d="M20 5.5A4.5 4.5 0 0 0 15.5 1H12v18h3.5A4.5 4.5 0 0 1 20 23V5.5Z"/>
                            </template>
                            <template v-else-if="item.icon === 'heart-handshake'">
                                <path d="M12 20s-7-4.4-9.4-8.6C.8 8.2 2.7 5 6 5c1.9 0 3.2 1 4 2.1C10.8 6 12.1 5 14 5c3.3 0 5.2 3.2 3.4 6.4C15 15.6 12 20 12 20Z"/>
                                <path d="m8 13 2 2 4-4"/>
                                <path d="M17 12h4l-2 3"/>
                            </template>
                            <template v-else-if="item.icon === 'location'">
                                <path d="M12 21s7-6.1 7-12a7 7 0 1 0-14 0c0 5.9 7 12 7 12Z"/>
                                <circle cx="12" cy="9" r="2.5"/>
                            </template>
                            <template v-else-if="item.icon === 'plus'">
                                <path d="M12 5v14M5 12h14"/>
                            </template>
                            <template v-else-if="item.icon === 'chart'">
                                <path d="M5 19V5"/>
                                <path d="M5 19h14"/>
                                <path d="M9 15v-4M13 15V8M17 15v-7"/>
                            </template>
                            <template v-else>
                                <circle cx="12" cy="8" r="4"/>
                                <path d="M4 21c1.8-5 5-7 8-7s6.2 2 8 7"/>
                            </template>
                        </svg>
                    </span>
                    <span>{{ item.label }}</span>
                </button>
            </nav>
        </section>

        <section
            v-else-if="authenticatedUser && currentView === 'profile'"
            class="account-shell min-h-screen px-4 pb-28 pt-5 sm:px-8"
            dir="rtl"
        >
            <div class="account-page">
                <header class="account-topbar">
                    <button type="button" class="back-icon-button" aria-label="الرجوع للصفحة الرئيسية" @click="goHome">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M9 18 15 12 9 6"/>
                        </svg>
                    </button>
                    <div>
                        <strong>مساحتك الصحية الشخصية</strong>
                    </div>
                </header>

                <section class="account-hero">
                    <div class="account-hero-main">
                        <span class="account-avatar" aria-hidden="true">
                            <img :src="accountAvatarImage" alt="">
                        </span>

                        <div class="account-identity">
                            <p>{{ accountHeadline }}</p>
                            <h1>{{ authenticatedUser.name }}</h1>
                        </div>
                    </div>

                    <div class="account-health-meter">
                        <div>
                            <span>التقدم في المستوى</span>
                            <strong>{{ badgeProgress }}%</strong>
                        </div>
                        <div class="account-health-track" aria-hidden="true">
                            <span :style="{ width: `${badgeProgress}%` }"></span>
                        </div>
                    </div>

                    <div class="account-stats" aria-label="ملخص الحساب">
                        <article>
                            <span class="account-stat-icon" aria-hidden="true">
                                <img :src="'/assets/icons/cup.svg'" alt="">
                            </span>
                            <strong>{{ activePoints }}</strong>
                            <span>نقطة</span>
                        </article>
                        <article>
                            <span class="account-stat-icon" aria-hidden="true">
                                <img :src="'/assets/icons/level.svg'" alt="">
                            </span>
                            <strong>{{ accountLevel }}</strong>
                            <span>المستوى</span>
                        </article>
                        <article>
                            <span class="account-stat-icon" aria-hidden="true">
                                <img :src="'/assets/icons/points.svg'" alt="">
                            </span>
                            <strong>{{ completedChallengesCount }}</strong>
                            <span>تحديات</span>
                        </article>
                    </div>
                </section>

                <section class="account-actions" aria-label="خيارات الحساب">
                    <div class="account-action-block">
                        <button
                            type="button"
                            class="account-action-trigger"
                            :class="{ 'account-action-active': accountPanel === 'profile' }"
                            @click="accountPanel = accountPanel === 'profile' ? '' : 'profile'"
                        >
                            <span class="account-action-icon account-action-blue" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <circle cx="12" cy="8" r="4"/>
                                    <path d="M4 21c1.8-5 5-7 8-7s6.2 2 8 7"/>
                                </svg>
                            </span>
                            <span>
                                <strong>الملف الشخصي</strong>
                                <small>عرض وتعديل بيانات الحساب</small>
                            </span>
                            <i aria-hidden="true">›</i>
                        </button>

                        <section v-if="accountPanel === 'profile'" class="account-panel">
                            <header>
                                <h2>الملف الشخصي</h2>
                                <p>البيانات التي تم إدخالها أثناء إنشاء الحساب.</p>
                            </header>

                            <div class="account-profile-summary">
                                <article>
                                    <span>الاسم</span>
                                    <strong>{{ profileForm.fullName || 'غير محدد' }}</strong>
                                </article>
                                <article>
                                    <span>رقم الهوية</span>
                                    <strong>{{ profileForm.nationalId || 'غير محدد' }}</strong>
                                </article>
                                <article>
                                    <span>الجوال</span>
                                    <strong>{{ profileForm.phone || 'غير محدد' }}</strong>
                                </article>
                                <article>
                                    <span>مركز الإيواء</span>
                                    <strong>{{ profileForm.shelterCenterName || 'غير محدد' }}</strong>
                                </article>
                                <article>
                                    <span>العنوان</span>
                                    <strong>{{ profileForm.detailedAddress || 'غير محدد' }}</strong>
                                </article>
                            </div>

                            <form class="account-profile-form" @submit.prevent="updateProfile">
                                <label>
                                    <span>الاسم الرباعي</span>
                                    <input v-model="profileForm.fullName" type="text">
                                    <small v-if="profileErrors.full_name">{{ profileErrors.full_name[0] }}</small>
                                </label>
                                <label>
                                    <span>رقم الهوية</span>
                                    <input v-model="profileForm.nationalId" type="text">
                                    <small v-if="profileErrors.national_id">{{ profileErrors.national_id[0] }}</small>
                                </label>
                                <label>
                                    <span>رقم الجوال</span>
                                    <input v-model="profileForm.phone" type="tel">
                                    <small v-if="profileErrors.phone">{{ profileErrors.phone[0] }}</small>
                                </label>
                                <label>
                                    <span>تاريخ الميلاد</span>
                                    <input v-model="profileForm.birthDate" type="date">
                                    <small v-if="profileErrors.birth_date">{{ profileErrors.birth_date[0] }}</small>
                                </label>
                                <label>
                                    <span>الجنس</span>
                                    <select v-model="profileForm.gender">
                                        <option value="male">ذكر</option>
                                        <option value="female">أنثى</option>
                                    </select>
                                    <small v-if="profileErrors.gender">{{ profileErrors.gender[0] }}</small>
                                </label>
                                <label>
                                    <span>حالة الإعاقة</span>
                                    <select v-model="profileForm.hasDisability">
                                        <option value="no">لا</option>
                                        <option value="yes">نعم</option>
                                    </select>
                                    <small v-if="profileErrors.has_disability">{{ profileErrors.has_disability[0] }}</small>
                                </label>
                                <label v-if="profileForm.hasDisability === 'yes'" class="account-form-wide">
                                    <span>نوع الإعاقة</span>
                                    <input v-model="profileForm.disabilityType" type="text">
                                    <small v-if="profileErrors.disability_type">{{ profileErrors.disability_type[0] }}</small>
                                </label>
                                <label>
                                    <span>اسم مركز الإيواء</span>
                                    <input v-model="profileForm.shelterCenterName" type="text">
                                    <small v-if="profileErrors.shelter_center_name">{{ profileErrors.shelter_center_name[0] }}</small>
                                </label>
                                <label class="account-form-wide">
                                    <span>العنوان بالتفصيل</span>
                                    <textarea v-model="profileForm.detailedAddress" rows="3"></textarea>
                                    <small v-if="profileErrors.detailed_address">{{ profileErrors.detailed_address[0] }}</small>
                                </label>

                                <p v-if="profileStatusMessage" class="account-profile-status">{{ profileStatusMessage }}</p>

                                <button type="submit" :disabled="isSubmitting">
                                    {{ isSubmitting ? 'جاري الحفظ...' : 'حفظ التعديلات' }}
                                </button>

                                <button
                                    type="button"
                                    class="account-profile-delete-data-button"
                                    :disabled="isSubmitting"
                                    @click="deleteProfileData"
                                >
                                    <span>حذف بياناتي</span>
                                </button>
                            </form>
                        </section>
                    </div>

                    <div class="account-action-block">
                        <button
                            type="button"
                            class="account-action-trigger"
                            :class="{ 'account-action-active': accountPanel === 'progress' }"
                            @click="accountPanel = accountPanel === 'progress' ? '' : 'progress'"
                        >
                            <span class="account-action-icon account-action-gold" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <path d="M5 19V5"/>
                                    <path d="M5 19h14"/>
                                    <path d="M9 15v-4M13 15V8M17 15v-7"/>
                                </svg>
                            </span>
                            <span>
                                <strong>تقدمي</strong>
                                <small>إنجازاتك ونقاطك ومستواك</small>
                            </span>
                            <i aria-hidden="true">›</i>
                        </button>

                        <section v-if="accountPanel === 'progress'" class="account-panel account-progress-panel">
                            <header>
                                <h2>تقدمي</h2>
                                <p>تابعي نقاطك، مستواك، والشارة القادمة.</p>
                            </header>

                            <div class="account-progress-hero">
                                <span class="account-badge-mark" aria-hidden="true">{{ currentBadge.icon }}</span>
                                <div>
                                    <strong>{{ currentBadge.title }}</strong>
                                    <p>{{ badgeProgressMessage }}</p>
                                </div>
                            </div>

                            <div class="account-progress-track" aria-hidden="true">
                                <span :style="{ width: `${badgeProgress}%` }"></span>
                            </div>

                            <div class="account-progress-grid">
                                <article>
                                    <strong>{{ badgeProgress }}%</strong>
                                    <span>تقدم الشارة</span>
                                </article>
                                <article>
                                    <strong>{{ challengesToNextBadge }}</strong>
                                    <span>تحديات متبقية</span>
                                </article>
                                <article>
                                    <strong>{{ nextBadge?.title || 'الأعلى' }}</strong>
                                    <span>اللقب القادم</span>
                                </article>
                            </div>

                            <div class="account-achievements">
                                <article
                                    v-for="item in accountProgressCards"
                                    :key="item.title"
                                    :class="{ 'account-achievement-done': item.done }"
                                >
                                    <span aria-hidden="true">
                                        <svg viewBox="0 0 24 24">
                                            <path v-if="item.done" d="m5 12 4 4L19 6"/>
                                            <path v-else d="M12 6v6l4 2"/>
                                            <circle cx="12" cy="12" r="9"/>
                                        </svg>
                                    </span>
                                    <div>
                                        <strong>{{ item.title }}</strong>
                                        <small>{{ item.description }}</small>
                                    </div>
                                </article>
                            </div>
                        </section>
                    </div>

                    <div class="account-action-block">
                        <button
                            type="button"
                            class="account-action-trigger account-action-danger"
                            :class="{ 'account-action-active': accountPanel === 'account-deletion' }"
                            @click="accountPanel = accountPanel === 'account-deletion' ? '' : 'account-deletion'"
                        >
                            <span class="account-action-icon account-action-red" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <circle cx="12" cy="8" r="4"/>
                                    <path d="M4 21c1.8-5 5-7 8-7s6.2 2 8 7"/>
                                    <path d="M19 5 5 19"/>
                                </svg>
                            </span>
                            <span>
                                <strong>حذف الحساب</strong>
                                <small>حذف الحساب نهائياً وإنهاء الجلسة الحالية</small>
                            </span>
                            <i aria-hidden="true">›</i>
                        </button>

                        <section v-if="accountPanel === 'account-deletion'" class="account-panel account-danger-panel">
                            <header>
                                <h2>حذف الحساب</h2>
                                <p>هذا الإجراء نهائي وسيتم تسجيل خروجك مباشرة بعد حذف الحساب.</p>
                            </header>
                            <button type="button" class="account-danger-button account-danger-button-solid" :disabled="isSubmitting" @click="deleteAccount">
                                حذف الحساب نهائياً
                            </button>
                        </section>
                    </div>

                    <div class="account-action-block">
                        <button type="button" class="account-logout-button" :disabled="isSubmitting" @click="logout">
                            <svg v-if="!isSubmitting" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M10 17 15 12 10 7"/>
                                <path d="M15 12H3"/>
                                <path d="M21 3v18"/>
                            </svg>
                            <span>{{ isSubmitting ? 'جاري تسجيل الخروج...' : 'تسجيل الخروج' }}</span>
                        </button>
                    </div>
                </section>
            </div>

            <nav class="bottom-nav" aria-label="التنقل الرئيسي">
                <button
                    v-for="item in bottomNavItems"
                    :key="item.key"
                    type="button"
                    class="bottom-nav-item"
                    :class="{
                        'bottom-nav-item-active': item.key === activeNavKey,
                        'bottom-nav-challenge': item.featured,
                    }"
                    @click="openBottomNav(item)"
                >
                    <span class="bottom-nav-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24">
                            <template v-if="item.icon === 'home'">
                                <path d="M3 10.5 12 3l9 7.5"/>
                                <path d="M5 10v10h14V10"/>
                                <path d="M9 20v-6h6v6"/>
                            </template>
                            <template v-else-if="item.icon === 'book-open'">
                                <path d="M12 7v14"/>
                                <path d="M4 5.5A4.5 4.5 0 0 1 8.5 1H12v18H8.5A4.5 4.5 0 0 0 4 23V5.5Z"/>
                                <path d="M20 5.5A4.5 4.5 0 0 0 15.5 1H12v18h3.5A4.5 4.5 0 0 1 20 23V5.5Z"/>
                            </template>
                            <template v-else-if="item.icon === 'heart-handshake'">
                                <path d="M12 20s-7-4.4-9.4-8.6C.8 8.2 2.7 5 6 5c1.9 0 3.2 1 4 2.1C10.8 6 12.1 5 14 5c3.3 0 5.2 3.2 3.4 6.4C15 15.6 12 20 12 20Z"/>
                                <path d="m8 13 2 2 4-4"/>
                                <path d="M17 12h4l-2 3"/>
                            </template>
                                <template v-else-if="item.icon === 'location'">
                                    <path d="M12 21s7-6.1 7-12a7 7 0 1 0-14 0c0 5.9 7 12 7 12Z"/>
                                    <circle cx="12" cy="9" r="2.5"/>
                                </template>
                                <template v-else-if="item.icon === 'plus'">
                                    <path d="M12 5v14M5 12h14"/>
                                </template>
                                <template v-else-if="item.icon === 'chart'">
                                    <path d="M5 19V5"/>
                                    <path d="M5 19h14"/>
                                    <path d="M9 15v-4M13 15V8M17 15v-7"/>
                                </template>
                                <template v-else>
                                    <circle cx="12" cy="8" r="4"/>
                                    <path d="M4 21c1.8-5 5-7 8-7s6.2 2 8 7"/>
                                </template>
                        </svg>
                    </span>
                    <span>{{ item.label }}</span>
                </button>
            </nav>
        </section>

        <section
            v-else-if="authenticatedUser && currentView === 'mhm'"
            class="min-h-screen"
        >
            <RouterView v-slot="{ Component }">
                <component :is="Component" @back="handleMhmBack" @navigate="navigateFromMhmHub" />
            </RouterView>
        </section>

        <section
            v-else-if="authenticatedUser && currentView === 'section'"
            :class="[
                isLearningStationSection && !stationJourneyStarted ? 'station-detail-shell' : 'home-shell',
                isLearningStationSection ? 'pb-6' : 'pb-28',
            ]"
            class="min-h-screen px-5 pt-6 sm:px-8"
        >
            <div v-if="isLearningStationSection && !stationJourneyStarted" class="station-detail-card">
                <header class="station-detail-header">
                    <button type="button" class="back-icon-button" aria-label="الرجوع للصفحة السابقة" @click="goBack">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M9 18 15 12 9 6"/>
                        </svg>
                    </button>
                    <div>
                        <h1>{{ selectedSection?.label }}</h1>
                        <p>المحطة {{ selectedStationJourneyIndex }} من 7</p>
                    </div>
                    <span class="station-refresh-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24">
                            <path d="M20 12a8 8 0 1 1-2.35-5.65"/>
                            <path d="M20 4v6h-6"/>
                        </svg>
                    </span>
                </header>

                <section
                    class="station-detail-hero"
                    :style="{
                        '--station-accent': selectedSection?.accent,
                        '--station-soft': selectedSection?.softBg,
                    }"
                >
                    <span class="station-detail-hero-icon" aria-hidden="true">
                        <svg viewBox="0 0 48 48">
                            <template v-if="selectedSection?.icon === 'hands'">
                                <path d="M14 25V12a3 3 0 0 1 6 0v10"/>
                                <path d="M20 22V9a3 3 0 0 1 6 0v13"/>
                                <path d="M26 23V12a3 3 0 0 1 6 0v14"/>
                                <path d="M14 25c-3-2-6-1-7 2 4 8 10 13 18 13 7 0 12-5 12-12v-4a3 3 0 0 0-6 0"/>
                                <circle cx="36" cy="12" r="3"/>
                            </template>
                            <path v-else-if="selectedSection?.icon === 'water'" d="M24 5C17 15 12 22 12 30a12 12 0 0 0 24 0C36 22 31 15 24 5Z"/>
                            <template v-else-if="selectedSection?.icon === 'bacteria-water'">
                                <path d="M24 5C17 15 12 22 12 30a12 12 0 0 0 24 0C36 22 31 15 24 5Z"/>
                                <circle cx="24" cy="29" r="5"/>
                                <path d="M24 21v-3M24 40v-3M16 29h-3M35 29h-3M19 24l-2-2M31 36l-2-2M29 24l2-2M17 36l2-2"/>
                            </template>
                            <path v-else-if="selectedSection?.icon === 'waste'" d="M15 17h18l-2 24H17l-2-24ZM19 17v-5h10v5M20 25h8M20 31h7"/>
                            <template v-else-if="selectedSection?.icon === 'environment-home'">
                                <path d="M9 24 24 12l15 12"/>
                                <path d="M14 23v16h20V23"/>
                                <path d="M20 39V28h8v11"/>
                                <path d="M32 15c3-4 6-5 10-5 0 6-3 9-8 10"/>
                            </template>
                            <template v-else-if="selectedSection?.icon === 'mosquito'">
                                <ellipse cx="24" cy="25" rx="4" ry="8"/>
                                <path d="M24 17V9M24 33v7M20 19l-7-7M28 19l7-7M19 25H8M29 25h11M20 31l-8 6M28 31l8 6"/>
                                <circle cx="24" cy="14" r="2.6"/>
                            </template>
                            <template v-else-if="selectedSection?.icon === 'document'">
                                <path d="M15 12h18v26H15zM19 12V8h10v4M20 21h8M20 27h8M20 33h5"/>
                                <path d="M31 29h6M34 26v6"/>
                            </template>
                            <template v-else>
                                <path d="M8 10h32v22H18l-10 8V10Z"/>
                                <path d="M16 19h16M16 26h11"/>
                            </template>
                        </svg>
                    </span>
                    <h2>{{ selectedSection?.label }}</h2>
                    <p>
                        {{ selectedStationJourney.description }}
                    </p>
                </section>

                <section class="station-topics-card">
                    <h2>ماذا ستتعلمين في هذه المحطة؟</h2>
                    <div class="station-topic-list">
                        <article
                            v-for="topic in selectedStationJourney.topics"
                            :key="topic"
                        >
                            {{ topic }}
                        </article>
                    </div>
                </section>

                <button type="button" class="station-start-journey-button" @click="startStationJourney">
                    ابدئي الرحلة
                </button>
            </div>

            <div v-else-if="isConsultantSection" class="consultant-page">
                <header class="consultant-header">
                    <button type="button" class="back-icon-button" aria-label="الرجوع للصفحة السابقة" @click="goBack">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M9 18 15 12 9 6"/>
                        </svg>
                    </button>
                    <h1>{{ consultantChatOpen ? 'استشارة صحية' : 'ركن الاستشاري الصحي' }}</h1>
                </header>

                <template v-if="!consultantChatOpen">
                    <section class="consultant-profile-card">
                        <span class="consultant-avatar" aria-hidden="true">
                            <svg viewBox="0 0 64 64">
                                <circle cx="32" cy="21" r="10"/>
                                <path d="M17 56c3-12 10-19 15-19s12 7 15 19"/>
                                <path d="M24 39h16"/>
                                <path d="M32 43v8M28 47h8"/>
                            </svg>
                        </span>
                        <h2>د. أحمد سالم</h2>
                        <p>استشاري الصحة العامة</p>
                        <span class="consultant-status"><i></i> متاح الآن</span>
                        <button type="button" class="consultant-start-button" @click="openConsultantChat">
                            ابدأ الاستشارة
                        </button>
                    </section>

                    <nav class="consultant-tabs" aria-label="تبويبات ركن الاستشاري الصحي">
                        <button
                            type="button"
                            :class="{ 'consultant-tab-active': consultantTab === 'history' }"
                            @click="consultantTab = 'history'"
                        >
                            استشارات سابقة
                        </button>
                        <button
                            type="button"
                            :class="{ 'consultant-tab-active': consultantTab === 'questions' }"
                            @click="consultantTab = 'questions'"
                        >
                            الأسئلة
                        </button>
                    </nav>

                    <section v-if="consultantTab === 'history'" class="consultant-history-list">
                        <button
                            v-for="item in consultantHistory"
                            :key="item.title"
                            type="button"
                            class="consultant-history-card"
                        >
                            <span aria-hidden="true">{{ item.icon }}</span>
                            <div>
                                <h2>{{ item.title }}</h2>
                                <p>{{ item.date }}</p>
                            </div>
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M9 18 15 12 9 6"/>
                            </svg>
                        </button>
                    </section>

                    <section v-else class="consultant-faq-list">
                        <article
                            v-for="faq in consultantFaqs"
                            :key="faq.question"
                            class="consultant-faq-item"
                        >
                            <button type="button" @click="toggleConsultantFaq(faq.question)">
                                <span>{{ faq.question }}</span>
                                <strong>{{ openConsultantFaq === faq.question ? '−' : '+' }}</strong>
                            </button>
                            <p v-if="openConsultantFaq === faq.question">{{ faq.answer }}</p>
                        </article>
                    </section>
                </template>

                <section v-else class="consultant-chat-page">
                    <p class="consultant-disclaimer">
                        هذه الخدمة للتوعية والإرشاد الصحي فقط ولا تغني عن مراجعة الطبيب في الحالات الطارئة.
                    </p>

                    <div class="consultant-chat-messages" aria-label="رسائل الاستشارة">
                        <article
                            v-for="(message, index) in consultantMessages"
                            :key="`${message.sender}-${index}`"
                            :class="message.sender === 'user' ? 'consultant-message-user' : 'consultant-message-advisor'"
                        >
                            {{ message.text }}
                        </article>
                    </div>

                    <form class="consultant-chat-input" @submit.prevent="sendConsultantMessage">
                        <input v-model="consultantMessageInput" type="text" placeholder="اكتبي سؤالك هنا...">
                        <button type="submit">إرسال</button>
                    </form>
                </section>
            </div>

            <SafeWaterMessage
                v-else-if="selectedSection?.key === 'safe-water-chain'"
                @back="goBack"
                @next="openNextLearningMessage"
            />

            <PersonalHygieneMessage
                v-else-if="selectedSection?.key === 'personal-hygiene'"
                @back="goBack"
            />

            <SanitationFacilitiesMessage
                v-else-if="selectedSection?.key === 'sanitation-facilities'"
                @back="goBack"
            />

            <WasteManagementMessage
                v-else-if="selectedSection?.key === 'waste-management'"
                @back="goBack"
            />

            <WaterborneDiseasesMessage
                v-else-if="selectedSection?.key === 'waterborne-diseases'"
                @back="goBack"
            />

            <VectorBorneDiseasesMessage
                v-else-if="selectedSection?.key === 'vector-borne-diseases'"
                @back="goBack"
            />

            <DecomposedBodiesMessage
                v-else-if="selectedSection?.key === 'decomposed-bodies'"
                @back="goBack"
            />

            <div v-else class="mx-auto max-w-5xl">
                <header class="station-topbar">
                    <button type="button" class="back-icon-button" aria-label="الرجوع للصفحة السابقة" @click="goBack">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M9 18 15 12 9 6"/>
                        </svg>
                    </button>
                    <button type="button" class="notification-button" aria-label="الإشعارات">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                            <path d="M10 21h4"/>
                        </svg>
                        <span class="notification-dot" aria-hidden="true"></span>
                    </button>
                </header>

                <section class="rounded-lg border border-[#d7e8f6] bg-white p-5 text-center shadow-[0_1rem_2.6rem_rgba(0,92,168,0.11)]">
                    <span
                        class="mx-auto grid h-16 w-16 place-items-center rounded-full"
                        :class="selectedSection?.iconClass || 'bg-[#edf6ff] text-[#005ca8]'"
                        aria-hidden="true"
                    >
                        <svg class="h-9 w-9" viewBox="0 0 48 48">
                            <path d="M8 10h32v22H18l-10 8V10Z"/>
                            <path d="M16 19h16M16 26h11"/>
                        </svg>
                    </span>
                    <h1 class="mt-4 text-xl font-black text-[#005ca8]">{{ selectedSection?.label }}</h1>
                    <p class="mx-auto mt-3 max-w-xl text-sm font-bold leading-7 text-[#4a6f8d]">
                        صفحة {{ selectedSection?.label }} جاهزة للربط بالمحتوى التفصيلي الخاص بها.
                    </p>
                </section>
            </div>

            <nav v-if="!isLearningStationSection" class="bottom-nav" aria-label="التنقل الرئيسي">
                <button
                    v-for="item in bottomNavItems"
                    :key="item.key"
                    type="button"
                    class="bottom-nav-item"
                    :class="{
                        'bottom-nav-item-active': item.key === activeNavKey,
                        'bottom-nav-challenge': item.featured,
                    }"
                    @click="openBottomNav(item)"
                >
                    <span class="bottom-nav-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24">
                            <template v-if="item.icon === 'home'">
                                <path d="M3 10.5 12 3l9 7.5"/>
                                <path d="M5 10v10h14V10"/>
                                <path d="M9 20v-6h6v6"/>
                            </template>
                            <template v-else-if="item.icon === 'book-open'">
                                <path d="M12 7v14"/>
                                <path d="M4 5.5A4.5 4.5 0 0 1 8.5 1H12v18H8.5A4.5 4.5 0 0 0 4 23V5.5Z"/>
                                <path d="M20 5.5A4.5 4.5 0 0 0 15.5 1H12v18h3.5A4.5 4.5 0 0 1 20 23V5.5Z"/>
                            </template>
                            <template v-else-if="item.icon === 'heart-handshake'">
                                <path d="M12 20s-7-4.4-9.4-8.6C.8 8.2 2.7 5 6 5c1.9 0 3.2 1 4 2.1C10.8 6 12.1 5 14 5c3.3 0 5.2 3.2 3.4 6.4C15 15.6 12 20 12 20Z"/>
                                <path d="m8 13 2 2 4-4"/>
                                <path d="M17 12h4l-2 3"/>
                            </template>
                                <template v-else-if="item.icon === 'location'">
                                    <path d="M12 21s7-6.1 7-12a7 7 0 1 0-14 0c0 5.9 7 12 7 12Z"/>
                                    <circle cx="12" cy="9" r="2.5"/>
                                </template>
                                <template v-else-if="item.icon === 'plus'">
                                    <path d="M12 5v14M5 12h14"/>
                                </template>
                                <template v-else-if="item.icon === 'chart'">
                                    <path d="M5 19V5"/>
                                    <path d="M5 19h14"/>
                                    <path d="M9 15v-4M13 15V8M17 15v-7"/>
                                </template>
                                <template v-else>
                                    <circle cx="12" cy="8" r="4"/>
                                    <path d="M4 21c1.8-5 5-7 8-7s6.2 2 8 7"/>
                                </template>
                        </svg>
                    </span>
                    <span>{{ item.label }}</span>
                </button>
            </nav>
        </section>

        <section
            v-else-if="authenticatedUser && currentView === 'health-report'"
            class="health-report-shell min-h-screen px-4 pb-28 pt-5 sm:px-8"
            dir="rtl"
        >
            <div class="health-report-page">
                <header class="health-report-topbar">
                    <button type="button" class="back-icon-button" aria-label="الرجوع للصفحة الرئيسية" @click="goHome">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M9 18 15 12 9 6"/>
                        </svg>
                    </button>
                </header>

                <section class="health-report-hero">
                    <h1>الإبلاغات الصحية</h1>
                    <p>
                        بلّغ عن مشكلة صحية أو بيئية ليتم متابعتها بشكل أسرع
                    </p>
                </section>

                <p v-if="reportSuccess" class="report-success-message">
                    سيتم تحويلك إلى واتساب لإرسال البلاغ للمؤسسة.
                </p>

                <form class="health-report-form" @submit.prevent="submitHealthReport">
                    <section class="report-section report-section-featured">
                        <h2>صفة المبلّغ داخل مركز الإيواء <span class="required-mark">*</span></h2>
                        <p>ما صفتك بالنسبة لمركز الإيواء؟</p>
                        <div class="report-options">
                            <label
                                v-for="option in reporterRoleOptions"
                                :key="option"
                                class="report-option-card"
                                :class="{ 'report-option-active': reportForm.reporterRole === option }"
                            >
                                <input v-model="reportForm.reporterRole" type="radio" :value="option">
                                <span>{{ option }}</span>
                            </label>
                        </div>
                        <small v-if="reportErrors.reporterRole">{{ reportErrors.reporterRole }}</small>
                    </section>

                    <section class="report-section">
                        <h2>نوع المشكلة <span class="required-mark">*</span></h2>
                        <p>ما نوع المشكلة التي تريد الإبلاغ عنها؟</p>
                        <div class="report-options">
                            <label
                                v-for="option in reportProblemOptions"
                                :key="option.value"
                                class="report-option-card"
                                :class="{ 'report-option-active': reportForm.problemType === option.value }"
                            >
                                <input v-model="reportForm.problemType" type="radio" :value="option.value">
                                <span>{{ option.label }}</span>
                            </label>
                        </div>
                        <label v-if="reportForm.problemType === 'other'" class="form-field mt-3">
                            <span>يرجى تحديد نوع المشكلة</span>
                            <input v-model="reportForm.problemTypeOther" type="text" placeholder="اكتب نوع المشكلة">
                        </label>
                        <small v-if="reportErrors.problemType">{{ reportErrors.problemType }}</small>
                    </section>

                    <section class="report-section">
                        <h2>موقع المشكلة <span class="required-mark">*</span></h2>
                        <p>أين توجد المشكلة؟</p>
                        <div class="report-map-card">
                            <div ref="reportMap" class="report-map" aria-label="خريطة اختيار موقع المشكلة"></div>
                        </div>
                        <div class="report-location-actions">
                            <button type="button" class="report-action-button" @click="focusReportMap">
                                تحديد الموقع من الخريطة
                            </button>
                            <button type="button" class="report-action-button report-action-button-primary" :disabled="isLocatingReport" @click="useCurrentLocation">
                                {{ isLocatingReport ? 'جار تحديد الموقع...' : 'استخدام موقعي الحالي' }}
                            </button>
                            <label class="form-field">
                                <span>اكتب اسم المنطقة أو المكان</span>
                                <input v-model="reportForm.location.name" type="text" placeholder="مثال: مخيم xxx">
                                <small v-if="reportErrors.location" class="report-location-error">{{ reportErrors.location }}</small>
                            </label>
                        </div>
                        <div v-if="hasReportCoordinates()" class="selected-location-preview">
                            <strong>الموقع المحدد:</strong>
                            <span>Latitude: {{ formattedReportLatitude }}</span>
                            <span>Longitude: {{ formattedReportLongitude }}</span>
                        </div>
                    </section>

                    <section class="report-section">
                        <h2>عدد الأشخاص المتأثرين <span class="required-mark">*</span></h2>
                        <p>كم عدد الأشخاص المتأثرين تقريباً؟</p>
                        <div class="report-options">
                            <label
                                v-for="option in affectedPeopleOptions"
                                :key="option"
                                class="report-option-card"
                                :class="{ 'report-option-active': reportForm.affectedPeople === option }"
                            >
                                <input v-model="reportForm.affectedPeople" type="radio" :value="option">
                                <span>{{ option }}</span>
                            </label>
                        </div>
                        <small v-if="reportErrors.affectedPeople">{{ reportErrors.affectedPeople }}</small>
                    </section>

                    <section class="report-section">
                        <h2>خطورة المشكلة <span class="required-mark">*</span></h2>
                        <p>ما مدى خطورة المشكلة؟</p>
                        <div class="report-options">
                            <label
                                v-for="option in severityOptions"
                                :key="option.value"
                                class="report-option-card"
                                :class="{ 'report-option-active': reportForm.severity === option.value }"
                            >
                                <input v-model="reportForm.severity" type="radio" :value="option.value">
                                <span>{{ option.label }}</span>
                            </label>
                        </div>
                        <small v-if="reportErrors.severity">{{ reportErrors.severity }}</small>
                    </section>

                    <section class="report-section">
                        <h2>حالة المشكلة <span class="required-mark">*</span></h2>
                        <p>هل ما زالت المشكلة قائمة الآن؟</p>
                        <div class="report-options">
                            <label
                                v-for="option in ['نعم', 'لا']"
                                :key="option"
                                class="report-option-card"
                                :class="{ 'report-option-active': reportForm.isOngoing === option }"
                            >
                                <input v-model="reportForm.isOngoing" type="radio" :value="option">
                                <span>{{ option }}</span>
                            </label>
                        </div>
                        <small v-if="reportErrors.isOngoing">{{ reportErrors.isOngoing }}</small>
                    </section>

                    <section class="report-section">
                        <h2>صورة المشكلة <span class="required-mark">*</span></h2>
                        <p>أضف صورة أو أكثر توضح المشكلة.</p>
                        <div class="report-image-picker-grid">
                            <label class="report-image-add-tile" aria-label="رفع الصور">
                                <span aria-hidden="true">+</span>
                                <strong>إضافة صور</strong>
                                <input class="hidden" type="file" multiple accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" @change="handleReportImage">
                            </label>
                            <figure v-for="(image, index) in reportForm.imagePreviews" :key="`${image.name}-${index}`">
                                <img :src="image.src" :alt="`معاينة صورة المشكلة ${index + 1}`">
                                <figcaption>{{ image.name }}</figcaption>
                            </figure>
                        </div>
                        <small v-if="reportErrors.image">{{ reportErrors.image }}</small>
                    </section>

                    <section class="report-section report-water-section">
                        <h2>قسم المياه <span class="required-mark">*</span></h2>
                        <fieldset class="grid gap-3">
                            <legend>ما المصدر الرئيسي لمياه الشرب؟</legend>
                            <div class="report-options">
                                <label v-for="option in waterSourceOptions" :key="option" class="report-option-card" :class="{ 'report-option-active': reportForm.water.drinkingSource === option }">
                                    <input v-model="reportForm.water.drinkingSource" type="radio" :value="option">
                                    <span>{{ option }}</span>
                                </label>
                            </div>
                            <label v-if="reportForm.water.drinkingSource === 'أخرى'" class="form-field">
                                <span>يرجى التحديد</span>
                                <input v-model="reportForm.water.drinkingSourceOther" type="text">
                            </label>
                        </fieldset>
                        <fieldset class="grid gap-3">
                            <legend>كيف تقيم مياه الشرب في مكانك؟</legend>
                            <div class="report-options">
                                <label v-for="option in waterRatingOptions" :key="option" class="report-option-card" :class="{ 'report-option-active': reportForm.water.drinkingRating === option }">
                                    <input v-model="reportForm.water.drinkingRating" type="radio" :value="option">
                                    <span>{{ option }}</span>
                                </label>
                            </div>
                        </fieldset>
                        <fieldset class="grid gap-3">
                            <legend>ما المصدر الرئيسي لمياه الاستخدام اليومي؟</legend>
                            <div class="report-options">
                                <label v-for="option in waterSourceOptions" :key="option" class="report-option-card" :class="{ 'report-option-active': reportForm.water.dailySource === option }">
                                    <input v-model="reportForm.water.dailySource" type="radio" :value="option">
                                    <span>{{ option }}</span>
                                </label>
                            </div>
                            <label v-if="reportForm.water.dailySource === 'أخرى'" class="form-field">
                                <span>يرجى التحديد</span>
                                <input v-model="reportForm.water.dailySourceOther" type="text">
                            </label>
                        </fieldset>
                        <fieldset class="grid gap-3">
                            <legend>ما المشكلة؟</legend>
                            <div class="report-options">
                                <label v-for="option in waterProblemOptions" :key="option" class="report-option-card" :class="{ 'report-option-active': reportForm.water.problem === option }">
                                    <input v-model="reportForm.water.problem" type="radio" :value="option">
                                    <span>{{ option }}</span>
                                </label>
                            </div>
                            <label v-if="reportForm.water.problem === 'أخرى'" class="form-field">
                                <span>يرجى التحديد</span>
                                <input v-model="reportForm.water.problemOther" type="text">
                            </label>
                        </fieldset>
                        <label class="form-field">
                            <span>وصف المشكلة <span class="required-mark">*</span></span>
                            <textarea v-model="reportForm.water.description" rows="4" placeholder="اكتب وصفاً مختصراً للمشكلة"></textarea>
                        </label>
                        <small v-if="reportErrors.water">{{ reportErrors.water }}</small>
                    </section>

                    <section class="report-section report-sanitation-section">
                        <h2>قسم الحمامات والصرف الصحي <span class="required-mark">*</span></h2>
                        <fieldset class="grid gap-3">
                            <legend>ما المشكلة؟</legend>
                            <div class="report-options">
                                <label v-for="option in sanitationProblemOptions" :key="option" class="report-option-card" :class="{ 'report-option-active': reportForm.sanitation.problem === option }">
                                    <input v-model="reportForm.sanitation.problem" type="radio" :value="option">
                                    <span>{{ option }}</span>
                                </label>
                            </div>
                            <label v-if="reportForm.sanitation.problem === 'أخرى'" class="form-field">
                                <span>يرجى التحديد</span>
                                <input v-model="reportForm.sanitation.problemOther" type="text">
                            </label>
                        </fieldset>
                        <label class="form-field">
                            <span>وصف المشكلة <span class="required-mark">*</span></span>
                            <textarea v-model="reportForm.sanitation.description" rows="4" placeholder="اكتب وصفاً مختصراً للمشكلة"></textarea>
                        </label>
                        <small v-if="reportErrors.sanitation">{{ reportErrors.sanitation }}</small>
                    </section>

                    <section class="report-section report-waste-section">
                        <h2>قسم إدارة النفايات والنظافة البيئية <span class="required-mark">*</span></h2>
                        <fieldset class="grid gap-3">
                            <legend>ما المشكلة؟</legend>
                            <div class="report-options">
                                <label v-for="option in wasteProblemOptions" :key="option" class="report-option-card" :class="{ 'report-option-active': reportForm.waste.problem === option }">
                                    <input v-model="reportForm.waste.problem" type="radio" :value="option">
                                    <span>{{ option }}</span>
                                </label>
                            </div>
                            <label v-if="reportForm.waste.problem === 'أخرى'" class="form-field">
                                <span>يرجى التحديد</span>
                                <input v-model="reportForm.waste.problemOther" type="text">
                            </label>
                        </fieldset>
                        <label class="form-field">
                            <span>وصف المشكلة <span class="required-mark">*</span></span>
                            <textarea v-model="reportForm.waste.description" rows="4" placeholder="اكتب وصفاً مختصراً للمشكلة"></textarea>
                        </label>
                        <small v-if="reportErrors.waste">{{ reportErrors.waste }}</small>
                    </section>

                    <section class="report-section report-disease-section">
                        <h2>قسم انتشار الأمراض <span class="required-mark">*</span></h2>
                        <fieldset class="grid gap-3">
                            <legend>ما الأعراض المنتشرة؟</legend>
                            <div class="report-options">
                                <label v-for="option in diseaseSymptomOptions" :key="option" class="report-option-card" :class="{ 'report-option-active': reportForm.disease.symptom === option }">
                                    <input v-model="reportForm.disease.symptom" type="radio" :value="option">
                                    <span>{{ option }}</span>
                                </label>
                            </div>
                            <label v-if="reportForm.disease.symptom === 'أخرى'" class="form-field">
                                <span>يرجى التحديد</span>
                                <input v-model="reportForm.disease.symptomOther" type="text">
                            </label>
                        </fieldset>
                        <label class="form-field">
                            <span>وصف المشكلة <span class="required-mark">*</span></span>
                            <textarea v-model="reportForm.disease.description" rows="4" placeholder="اكتب وصفاً مختصراً للمشكلة"></textarea>
                        </label>
                        <small v-if="reportErrors.disease">{{ reportErrors.disease }}</small>
                    </section>

                    <section v-if="reportForm.problemType === 'other'" class="report-section">
                        <h2>تفاصيل المشكلة الأخرى</h2>
                        <label class="form-field">
                            <span>وصف المشكلة <span class="required-mark">*</span></span>
                            <textarea v-model="reportForm.other.description" rows="4" placeholder="اكتب وصفاً مختصراً للمشكلة"></textarea>
                        </label>
                        <small v-if="reportErrors.description">{{ reportErrors.description }}</small>
                    </section>

                    <section class="report-section">
                        <h2>المواد الصحية غير المتوفرة (اختياري)</h2>
                        <div class="report-options">
                            <label v-for="option in supplyOptions" :key="option" class="report-option-card" :class="{ 'report-option-active': reportForm.supplies.includes(option) }">
                                <input v-model="reportForm.supplies" type="checkbox" :value="option">
                                <span>{{ option }}</span>
                            </label>
                        </div>
                        <label v-if="reportForm.supplies.includes('أخرى')" class="form-field mt-3">
                            <span>يرجى التحديد</span>
                            <input v-model="reportForm.suppliesOther" type="text">
                        </label>
                    </section>

                    <section class="report-section">
                        <h2>التوصيات <span class="required-mark">*</span></h2>
                        <label class="form-field">
                            <span>ما هي الإجراءات أو التوصيات المطلوبة؟ <span class="required-mark">*</span></span>
                            <textarea v-model="reportForm.recommendations" rows="4" placeholder="اكتب التوصيات أو الإجراءات المطلوبة هنا"></textarea>
                        </label>
                        <small v-if="reportErrors.recommendations">{{ reportErrors.recommendations }}</small>
                        <fieldset class="mt-3 grid gap-3">
                            <legend>هل يحتاج الموضوع إلى نشاط توعوي صحي؟ <span class="required-mark">*</span></legend>
                            <div class="report-options">
                                <label v-for="option in ['نعم', 'لا']" :key="option" class="report-option-card" :class="{ 'report-option-active': reportForm.needsAwarenessActivity === option }">
                                    <input v-model="reportForm.needsAwarenessActivity" type="radio" :value="option">
                                    <span>{{ option }}</span>
                                </label>
                            </div>
                        </fieldset>
                        <small v-if="reportErrors.needsAwarenessActivity">{{ reportErrors.needsAwarenessActivity }}</small>
                    </section>

                    <section class="report-submit-actions">
                        <button type="submit" class="primary-button">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M21 3 10 14"/>
                                <path d="m21 3-7 18-4-7-7-4 18-7Z"/>
                            </svg>
                            <span>إرسال البلاغ</span>
                        </button>
                        <button type="button" class="secondary-button" @click="saveHealthReportDraft">حفظ كمسودة</button>
                    </section>
                </form>
            </div>
        </section>

        <transition name="badge-sheet">
            <section
                v-if="authenticatedUser && showWhatsAppConfirm"
                class="badge-sheet-overlay"
                aria-label="تأكيد إرسال البلاغ"
                @click.self="showWhatsAppConfirm = false"
            >
                <article class="badge-sheet">
                    <button type="button" class="badge-sheet-close" aria-label="إغلاق" @click="showWhatsAppConfirm = false">
                        ×
                    </button>

                    <div class="text-center">
                        <h2 class="mt-3 text-2xl font-black text-[#005ca8]">إرسال البلاغ</h2>
                        <p class="mt-3 text-sm font-bold leading-7 text-[#4a6f8d]">
                            سيتم إرسال هذا البلاغ مباشرة إلى المؤسسة عبر واتساب.
                        </p>
                    </div>

                    <div class="mt-5 grid gap-3 sm:grid-cols-2">
                        <button type="button" class="primary-button" @click="confirmWhatsAppReport">
                            إرسال الآن
                        </button>
                        <button type="button" class="secondary-button" @click="showWhatsAppConfirm = false">
                            إلغاء
                        </button>
                    </div>
                </article>
            </section>
        </transition>

        <section
            v-if="!authenticatedUser && !showSplash"
            class="auth-shell auth-page-shell min-h-screen grid content-center px-5 py-8 sm:px-6"
        >
            <div class="auth-container mx-auto w-full max-w-md">
                <header class="auth-header mb-8 text-center">
                    <img class="brand-logo mx-auto" :src="logoPath" alt="شعار صحتي">
                    <h1 class="mt-5 text-3xl font-bold text-[#005ca8]">أهلًا بك في صحتي</h1>
                    <p class="mt-2 text-sm leading-6 text-[#4a6f8d]">
                        سجّل الدخول لمتابعة التحديات والمواد الصحية والتنبيهات المهمة.
                    </p>
                </header>

                <section class="auth-panel">
                    <div class="auth-tabs" role="tablist" aria-label="اختيار نوع الدخول">
                        <button
                            type="button"
                            class="auth-tab"
                            :class="{ 'auth-tab-active': isLogin }"
                            @click="switchMode('login')"
                        >
                            تسجيل الدخول
                        </button>
                        <button
                            type="button"
                            class="auth-tab"
                            :class="{ 'auth-tab-active': !isLogin }"
                            @click="switchMode('register')"
                        >
                            إنشاء حساب
                        </button>
                    </div>

                    <p v-if="statusMessage" class="status-message">
                        {{ statusMessage }}
                    </p>

                    <form v-if="isLogin" class="auth-form mt-6 space-y-4" @submit.prevent="submitLogin">
                        <label class="form-field">
                            <span>رقم الهوية</span>
                            <span class="login-input-wrap">
                                <svg class="login-field-icon login-field-icon-left" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M20 21a8 8 0 0 0-16 0"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                                <input
                                    v-model="loginForm.nationalId"
                                    type="text"
                                    inputmode="numeric"
                                    autocomplete="username"
                                    placeholder="أدخل رقم الهوية"
                                    required
                                >
                            </span>
                        </label>

                        <label class="form-field">
                            <span>كلمة السر</span>
                            <span class="login-input-wrap">
                                <svg class="login-field-icon login-field-icon-left" viewBox="0 0 24 24" aria-hidden="true">
                                    <rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                </svg>
                                <input
                                    v-model="loginForm.password"
                                    :type="showLoginPassword ? 'text' : 'password'"
                                    autocomplete="current-password"
                                    placeholder="أدخل كلمة السر"
                                    required
                                >
                                <button
                                    type="button"
                                    class="login-password-toggle login-password-toggle-right"
                                    :aria-label="showLoginPassword ? 'إخفاء كلمة السر' : 'إظهار كلمة السر'"
                                    @click="showLoginPassword = !showLoginPassword"
                                >
                                    <svg v-if="!showLoginPassword" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                    <svg v-else viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"></path>
                                        <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c6.5 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"></path>
                                        <path d="M6.61 6.61A13.53 13.53 0 0 0 2 12s3.5 7 10 7a9.74 9.74 0 0 0 5.39-1.61"></path>
                                        <path d="M2 2l20 20"></path>
                                    </svg>
                                </button>
                            </span>
                            <small v-if="errors.password">{{ errors.password[0] }}</small>
                        </label>

                        <label v-if="hasLoginCredentials" class="auth-remember-option">
                            <input v-model="loginForm.remember" type="checkbox">
                            <span>
                                <strong>حفظ تسجيل الدخول</strong>
                                <small>ابقَ مسجلًا على هذا الجهاز حتى تقوم بتسجيل الخروج.</small>
                            </span>
                        </label>

                        <button type="submit" class="primary-button w-full" :disabled="isSubmitting">
                            <svg v-if="!isSubmitting" class="login-button-icon" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
                                <path d="M10 17l5-5-5-5"></path>
                                <path d="M15 12H3"></path>
                            </svg>
                            <span>{{ isSubmitting ? 'جاري الدخول...' : 'دخول' }}</span>
                        </button>
                    </form>

                    <form v-else class="auth-form mt-6 space-y-4" @submit.prevent="submitRegister">
                        <label class="form-field">
                            <span>الاسم الرباعي</span>
                            <input
                                v-model="registerForm.fullName"
                                type="text"
                                autocomplete="name"
                                placeholder="أدخل الاسم الرباعي"
                                required
                            >
                            <small v-if="errors.full_name">{{ errors.full_name[0] }}</small>
                        </label>

                        <label class="form-field">
                            <span>رقم الهوية</span>
                            <input
                                v-model="registerForm.nationalId"
                                type="text"
                                inputmode="numeric"
                                autocomplete="username"
                                placeholder="أدخل رقم الهوية"
                                required
                            >
                        </label>

                        <label class="form-field">
                            <span>رقم الجوال</span>
                            <input
                                v-model="registerForm.phone"
                                class="phone-input"
                                type="tel"
                                inputmode="tel"
                                autocomplete="tel"
                                dir="rtl"
                                placeholder="أدخل رقم الجوال"
                                required
                            >
                            <small v-if="errors.phone">{{ errors.phone[0] }}</small>
                        </label>

                        <label class="form-field">
                            <span>تاريخ الميلاد</span>
                            <input
                                v-model="registerForm.birthDate"
                                type="date"
                                autocomplete="bday"
                                required
                            >
                            <small v-if="errors.birth_date">{{ errors.birth_date[0] }}</small>
                        </label>

                        <label class="form-field">
                            <span>الجنس</span>
                            <select v-model="registerForm.gender" required>
                                <option value="" disabled>اختر الجنس</option>
                                <option value="male">ذكر</option>
                                <option value="female">أنثى</option>
                            </select>
                            <small v-if="errors.gender">{{ errors.gender[0] }}</small>
                        </label>

                        <fieldset class="choice-field">
                            <legend>هل تعاني من إعاقة؟</legend>
                            <div class="choice-row">
                                <label class="choice-option">
                                    <input
                                        v-model="registerForm.hasDisability"
                                        type="radio"
                                        name="has_disability"
                                        value="yes"
                                        required
                                    >
                                    <span>نعم</span>
                                </label>
                                <label class="choice-option">
                                    <input
                                        v-model="registerForm.hasDisability"
                                        type="radio"
                                        name="has_disability"
                                        value="no"
                                        required
                                    >
                                    <span>لا</span>
                                </label>
                            </div>
                            <small v-if="errors.has_disability">{{ errors.has_disability[0] }}</small>
                        </fieldset>

                        <label v-if="registerForm.hasDisability === 'yes'" class="form-field">
                            <span>نوع الإعاقة</span>
                            <select v-model="registerForm.disabilityType" required>
                                <option value="" disabled>اختر نوع الإعاقة</option>
                                <option value="visual">بصرية</option>
                                <option value="physical">حركية</option>
                                <option value="hearing">سمعية</option>
                            </select>
                            <small v-if="errors.disability_type">{{ errors.disability_type[0] }}</small>
                        </label>

                        <label class="form-field">
                            <span>اسم مركز الإيواء</span>
                            <input
                                v-model="registerForm.shelterCenterName"
                                type="text"
                                autocomplete="organization"
                                placeholder="مثال: مركز إيواء الأمل"
                                required
                            >
                            <small v-if="errors.shelter_center_name">{{ errors.shelter_center_name[0] }}</small>
                        </label>

                        <label class="form-field">
                            <span>العنوان بالتفصيل</span>
                            <textarea
                                v-model="registerForm.detailedAddress"
                                rows="3"
                                autocomplete="street-address"
                                placeholder="المدينة، الحي، أقرب معلم، رقم الخيمة أو الغرفة"
                                required
                            ></textarea>
                            <small v-if="errors.detailed_address">{{ errors.detailed_address[0] }}</small>
                        </label>

                        <label class="form-field">
                            <span>كلمة السر</span>
                            <span class="login-input-wrap">
                                <svg class="login-field-icon login-field-icon-left" viewBox="0 0 24 24" aria-hidden="true">
                                    <rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                </svg>
                                <input
                                    v-model="registerForm.password"
                                    :type="showRegisterPassword ? 'text' : 'password'"
                                    autocomplete="new-password"
                                    placeholder="أنشئ كلمة سر"
                                    required
                                >
                                <button
                                    type="button"
                                    class="login-password-toggle login-password-toggle-right"
                                    :aria-label="showRegisterPassword ? 'إخفاء كلمة السر' : 'إظهار كلمة السر'"
                                    @click="showRegisterPassword = !showRegisterPassword"
                                >
                                    <svg v-if="!showRegisterPassword" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                    <svg v-else viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"></path>
                                        <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c6.5 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"></path>
                                        <path d="M6.61 6.61A13.53 13.53 0 0 0 2 12s3.5 7 10 7a9.74 9.74 0 0 0 5.39-1.61"></path>
                                        <path d="M2 2l20 20"></path>
                                    </svg>
                                </button>
                            </span>
                            <small v-if="errors.password">{{ errors.password[0] }}</small>
                        </label>

                        <label class="form-field">
                            <span>تأكيد كلمة السر</span>
                            <span class="login-input-wrap">
                                <svg class="login-field-icon login-field-icon-left" viewBox="0 0 24 24" aria-hidden="true">
                                    <rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                </svg>
                                <input
                                    v-model="registerForm.passwordConfirmation"
                                    :type="showRegisterPasswordConfirmation ? 'text' : 'password'"
                                    autocomplete="new-password"
                                    placeholder="أعد كتابة كلمة السر"
                                    required
                                >
                                <button
                                    type="button"
                                    class="login-password-toggle login-password-toggle-right"
                                    :aria-label="showRegisterPasswordConfirmation ? 'إخفاء كلمة السر' : 'إظهار كلمة السر'"
                                    @click="showRegisterPasswordConfirmation = !showRegisterPasswordConfirmation"
                                >
                                    <svg v-if="!showRegisterPasswordConfirmation" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                    <svg v-else viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"></path>
                                        <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c6.5 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"></path>
                                        <path d="M6.61 6.61A13.53 13.53 0 0 0 2 12s3.5 7 10 7a9.74 9.74 0 0 0 5.39-1.61"></path>
                                        <path d="M2 2l20 20"></path>
                                    </svg>
                                </button>
                            </span>
                        </label>

                        <button type="submit" class="primary-button w-full" :disabled="isSubmitting">
                            <svg v-if="!isSubmitting" class="login-button-icon" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M19 8v6"></path>
                                <path d="M22 11h-6"></path>
                            </svg>
                            <span>{{ isSubmitting ? 'جاري إنشاء الحساب...' : 'إنشاء حساب' }}</span>
                        </button>
                    </form>
                </section>
            </div>
        </section>

        <transition name="badge-sheet">
            <section
                v-if="authenticatedUser && showBadgeSheet"
                class="badge-sheet-overlay"
                aria-label="تفاصيل اللقب"
                @click.self="showBadgeSheet = false"
            >
                <article class="badge-sheet">
                    <button type="button" class="badge-sheet-close" aria-label="إغلاق" @click="showBadgeSheet = false">
                        ×
                    </button>

                    <div class="text-center">
                        <span class="badge-sheet-medal" aria-hidden="true">{{ currentBadge.icon }}</span>
                        <p class="mt-3 text-sm font-black text-[#f28c00]">اللقب الحالي</p>
                        <h2 class="mt-1 text-2xl font-black text-[#005ca8]">{{ currentBadge.title }}</h2>
                    </div>

                    <dl class="mt-5 grid grid-cols-2 gap-2">
                        <div class="badge-sheet-stat">
                            <dt>النقاط الحالية</dt>
                            <dd>{{ activePoints }} نقطة</dd>
                        </div>
                        <div class="badge-sheet-stat">
                            <dt>اللقب التالي</dt>
                            <dd>{{ nextBadge?.title || 'أعلى لقب' }}</dd>
                        </div>
                    </dl>

                    <div class="mt-5">
                        <div class="flex items-center justify-between text-xs font-black text-[#4a6f8d]">
                            <span>التقدم</span>
                            <span>{{ badgeProgress }}%</span>
                        </div>
                        <div class="badge-progress-track" aria-hidden="true">
                            <span :style="{ width: `${badgeProgress}%` }"></span>
                        </div>
                        <p class="mt-3 text-sm font-bold leading-7 text-[#4a6f8d]">
                            {{ badgeProgressMessage }}
                        </p>
                    </div>
                </article>
            </section>
        </transition>

        <Teleport to="body">
            <BottomNav
                v-if="authenticatedUser && !showSplash && !isChildMode && !showAuthWelcome && !showPrivacyPolicyScreen && !isHealthMessageScreen && currentView !== 'add-tip' && currentView !== 'community-share' && currentView !== 'alerts'"
                :active-view="currentView"
                @navigate="navigateTo"
                @report="openWashAlert"
            />
        </Teleport>
    </main>
</template>

<script>
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';
import AddTipPage from './AddTipPage.vue';
import BottomNav from './components/BottomNav.vue';
import DailyChallengeCard from './components/DailyChallengeCard.vue';
import DecomposedBodiesMessage from './components/DecomposedBodiesMessage.vue';
import FriendlyClassroom from './components/FriendlyClassroom.vue';
import HealthConsultantCard from './components/HealthConsultantCard.vue';
import HealthMessagesStations from './components/HealthMessagesStations.vue';
import HeroTipCard from './components/HeroTipCard.vue';
import HomeHeader from './components/HomeHeader.vue';
import NotificationsPage from './components/notifications/NotificationsPage.vue';
import PersonalHygieneMessage from './components/PersonalHygieneMessage.vue';
import SafeWaterMessage from './components/SafeWaterMessage.vue';
import SanitationFacilitiesMessage from './components/SanitationFacilitiesMessage.vue';
import SplashScreen from './components/SplashScreen.vue';
import VectorBorneDiseasesMessage from './components/VectorBorneDiseasesMessage.vue';
import WaterborneDiseasesMessage from './components/WaterborneDiseasesMessage.vue';
import WasteManagementMessage from './components/WasteManagementMessage.vue';

const HEALTH_GUIDE_KNOWN_LOCATIONS = [
    { label: 'حي الرمال', aliases: ['الرمال', 'حي الرمال', 'شارع الرمال'], latitude: 31.5196, longitude: 34.4453 },
    { label: 'مستشفى الشفاء', aliases: ['الشفاء', 'مستشفى الشفاء', 'شارع الوحدة'], latitude: 31.5261, longitude: 34.4459 },
    { label: 'تل الهوى', aliases: ['تل الهوى', 'تل الهوا'], latitude: 31.5018, longitude: 34.4363 },
    { label: 'النصر', aliases: ['النصر', 'حي النصر'], latitude: 31.5314, longitude: 34.4534 },
    { label: 'الشيخ رضوان', aliases: ['الشيخ رضوان', 'شيخ رضوان'], latitude: 31.5372, longitude: 34.4667 },
    { label: 'الشجاعية', aliases: ['الشجاعية', 'الشجاعيه'], latitude: 31.5038, longitude: 34.4818 },
    { label: 'جباليا', aliases: ['جباليا', 'جباليا البلد', 'مخيم جباليا'], latitude: 31.5272, longitude: 34.4835 },
    { label: 'بيت لاهيا', aliases: ['بيت لاهيا'], latitude: 31.5464, longitude: 34.4951 },
    { label: 'بيت حانون', aliases: ['بيت حانون'], latitude: 31.5357, longitude: 34.5358 },
    { label: 'النصيرات', aliases: ['النصيرات', 'مخيم النصيرات'], latitude: 31.4495, longitude: 34.3928 },
    { label: 'دير البلح', aliases: ['دير البلح'], latitude: 31.4176, longitude: 34.3503 },
    { label: 'خان يونس', aliases: ['خان يونس', 'خانيونس'], latitude: 31.3462, longitude: 34.3063 },
    { label: 'رفح', aliases: ['رفح'], latitude: 31.2969, longitude: 34.2435 },
];

const normalizeArabicText = (value) => String(value || '')
    .toLowerCase()
    .replace(/[أإآ]/g, 'ا')
    .replace(/ة/g, 'ه')
    .replace(/ى/g, 'ي')
    .replace(/[^\u0600-\u06FFa-z0-9\s]/g, ' ')
    .replace(/\s+/g, ' ')
    .trim();

export default {
    components: {
        AddTipPage,
        BottomNav,
        DailyChallengeCard,
        DecomposedBodiesMessage,
        FriendlyClassroom,
        HealthConsultantCard,
        HealthMessagesStations,
        HeroTipCard,
        HomeHeader,
        NotificationsPage,
        PersonalHygieneMessage,
        SafeWaterMessage,
        SanitationFacilitiesMessage,
        SplashScreen,
        VectorBorneDiseasesMessage,
        WaterborneDiseasesMessage,
        WasteManagementMessage,
    },
    data() {
        return {
            showSplash: true,
            showAuthWelcome: false,
            showPrivacyPolicyScreen: false,
            privacyPolicyAccepted: false,
            privacyPolicyVersion: '1.0',
            authWelcomeTimer: null,
            authMode: 'login',
            currentView: 'home',
            previousView: 'home',
            isChildMode: false,
            accountPanel: '',
            profileStatusMessage: '',
            profileErrors: {},
            profileForm: {
                fullName: '',
                nationalId: '',
                phone: '',
                birthDate: '',
                gender: 'male',
                hasDisability: 'no',
                disabilityType: '',
                shelterCenterName: '',
                detailedAddress: '',
            },
            showBadgeSheet: false,
            showQuickActions: false,
            stationJourneyStarted: false,
            showCommunityShareSuccess: false,
            consultantTab: 'history',
            openConsultantFaq: '',
            consultantChatOpen: false,
            consultantMessageInput: '',
            consultantMessages: [
                {
                    sender: 'advisor',
                    text: 'مرحباً، كيف يمكنني مساعدتك اليوم؟',
                },
            ],
            consultantHistory: [
                {
                    icon: '🧼',
                    title: 'سؤال حول النظافة الشخصية',
                    date: '20/05/2024',
                },
                {
                    icon: '💉',
                    title: 'استفسار عن تطعيم الأطفال',
                    date: '16/05/2024',
                },
            ],
            consultantFaqs: [
                {
                    question: 'متى يجب مراجعة الطبيب؟',
                    answer: 'راجعي الطبيب عند وجود ألم شديد، حرارة مرتفعة مستمرة، صعوبة تنفس، جفاف واضح، أو أي عرض طارئ.',
                },
                {
                    question: 'كيف أحافظ على نظافة اليدين؟',
                    answer: 'اغسلي اليدين بالماء والصابون لمدة لا تقل عن 20 ثانية، خصوصاً قبل الطعام وبعد استخدام المرافق العامة.',
                },
                {
                    question: 'ما علامات الجفاف عند الأطفال؟',
                    answer: 'من العلامات قلة التبول، جفاف الفم، الخمول، العطش الشديد، أو غياب الدموع عند البكاء.',
                },
                {
                    question: 'كيف أتعامل مع الإسهال؟',
                    answer: 'احرصي على شرب السوائل ومحلول الإماهة، وتجنبي الأطعمة الثقيلة، وراجعي الطبيب إذا استمر أو ظهرت علامات جفاف.',
                },
            ],
            userPoints: 350,
            childPoints: 120,
            logoPath: '/assets/images/logo.png',
            mhmHeroPath: '/assets/images/mhm-hero-girl.png',
            homeHealthStations: [
                { number: 1, title: 'المياه الآمنة', description: 'اشرب مياهًا موثوقة واحفظها في وعاء نظيف ومغطى.', icon: 'water', imageIcon: '/assets/images/1.png', tone: 'blue' },
                { number: 2, title: 'النظافة الشخصية', description: 'اغسل يديك بالماء والصابون لحماية نفسك وعائلتك.', icon: 'hands', imageIcon: '/assets/images/2.png', tone: 'green' },
                { number: 3, title: 'نظافة المرافق الصحية', description: 'اترك المرفق نظيفًا وآمنًا ليستفيد منه الجميع.', icon: 'toilet', imageIcon: '/assets/images/3.png', tone: 'purple' },
                { number: 4, title: 'إدارة النفايات', description: 'اجمع النفايات في أكياس محكمة وأبعدها عن أماكن المعيشة.', icon: 'waste', imageIcon: '/assets/images/4.png', tone: 'orange' },
                { number: 5, title: 'النظافة الشهرية أثناء الحيض', description: 'استخدمي مواد نظيفة وبدّليها بانتظام واغسلي يديك بعدها.', icon: 'mhm', imageIcon: '/assets/images/5.png', tone: 'pink', femaleOnly: true },
                { number: 6, title: 'الأمراض المنقولة بالماء', description: 'اغلِ الماء عند الشك وتجنب الطعام أو الشراب الملوث.', icon: 'shield', imageIcon: '/assets/images/6.png', tone: 'indigo' },
                { number: 7, title: 'الأمراض المنقولة بالحشرات', description: 'قلّل أماكن تكاثر الحشرات وغطِّ الماء والطعام جيدًا.', icon: 'insects', imageIcon: '/assets/images/7.png', tone: 'yellow' },
                { number: 8, title: 'التعامل مع الجثث المتحللة', description: 'لا تلمسها مباشرة، أبلغ الجهات المختصة واتبع إرشادات السلامة.', icon: 'body-care', imageIcon: '/assets/images/8.png', tone: 'teal' },
            ],
            mhmSections: ['معلومات عامة', 'فيديوهات وصور', 'تقويم', 'تحديات', 'اختبار قصير'],
            selectedSection: null,
            adultBadges: [
                { min: 0, title: 'متعلم الصحة', icon: '🏅' },
                { min: 100, title: 'مستكشف العادات الصحية', icon: '🏅' },
                { min: 200, title: 'بداية الطريق', icon: '🏅' },
                { min: 300, title: 'صديقة النظافة', icon: '🏅' },
                { min: 450, title: 'بطل العادات الصحية', icon: '🏆' },
                { min: 600, title: 'حارس الصحة', icon: '🏆' },
                { min: 800, title: 'سفير الصحة', icon: '⭐', advanced: true },
                { min: 1000, title: 'قائد الوعي الصحي', icon: '⭐', advanced: true },
                { min: 1250, title: 'نجم المياه والنظافة', icon: '⭐', advanced: true },
                { min: 1550, title: 'بطل الصحة الذهبي', icon: '👑', advanced: true },
                { min: 1900, title: 'أسطورة العادات الصحية', icon: '👑', advanced: true },
                { min: 2300, title: 'خبير الصحة المجتمعية', icon: '👑', advanced: true },
            ],
            childBadges: [
                { min: 0, title: 'بطل الصابون الصغير', icon: '⭐' },
                { min: 80, title: 'صديق الفرشاة', icon: '⭐' },
                { min: 160, title: 'مستكشف النظافة الصغير', icon: '⭐' },
                { min: 260, title: 'نجم غسل اليدين', icon: '🏅' },
                { min: 380, title: 'حامي الابتسامة', icon: '🏅' },
                { min: 520, title: 'بطل العادات الجميلة', icon: '🏅' },
                { min: 700, title: 'سفير النظافة الصغير', icon: '🏆', advanced: true },
                { min: 900, title: 'قائد الصحة الصغير', icon: '🏆', advanced: true },
                { min: 1150, title: 'نجم صحتي الصغير', icon: '👑', advanced: true },
            ],
            bottomNavItems: [
                { key: 'home', label: 'الرئيسية', icon: 'home', view: 'home' },
                { key: 'health-guide', label: 'دليلي الصحي', icon: 'location', view: 'health-guide' },
                { key: 'quick', label: '+', icon: 'plus', action: 'quick', featured: true },
                { key: 'progress', label: 'تقدمي', icon: 'chart', view: 'challenges' },
                { key: 'profile', label: 'ملفي', icon: 'circle-user', view: 'profile' },
            ],
            healthGuideSearch: '',
            healthGuideFilter: 'الكل',
            selectedHealthCenter: null,
            healthGuideMap: null,
            healthGuideMarkers: [],
            healthGuideUserMarker: null,
            healthGuideUserLocation: null,
            healthGuideLocationSource: '',
            healthGuideLocationError: '',
            isLocatingHealthGuide: false,
            communityShareForm: {
                title: '',
                description: '',
                location: '',
                beforeImages: [null, null, null],
                afterImages: [null, null, null],
                impact: '',
            },
            communityShareErrors: {},
            healthGuideFilters: ['الكل', 'مراكز صحية', 'مستشفيات', 'طوارئ'],
            healthCenters: [
                {
                    name: 'مركز العودة',
                    distance: '1.2 كم',
                    type: 'مركز صحي',
                    filterType: 'مراكز صحية',
                    icon: '🏥',
                    address: 'حي الرمال، شارع الصحة، بالقرب من السوق المركزي',
                    phone: '0599001001',
                    hours: 'السبت - الخميس، 8:00 صباحاً - 4:00 مساءً',
                    lat: 31.5196,
                    lng: 34.4453,
                },
                {
                    name: 'مستشفى الشفاء',
                    distance: '3.5 كم',
                    type: 'مستشفى',
                    filterType: 'مستشفيات',
                    icon: '🏨',
                    address: 'شارع الوحدة، بجانب مجمع العيادات الطبية',
                    phone: '0599001002',
                    hours: 'طوال أيام الأسبوع، 24 ساعة',
                    lat: 31.5261,
                    lng: 34.4459,
                },
                {
                    name: 'جمعية الهلال الأحمر الفلسطيني',
                    distance: '2.1 كم',
                    type: 'طوارئ',
                    filterType: 'طوارئ',
                    icon: '🚑',
                    address: 'شارع الطوارئ، مدخل الحي الغربي',
                    phone: '0599001004',
                    hours: 'طوال أيام الأسبوع، 24 ساعة',
                    lat: 31.5117,
                    lng: 34.4387,
                },
            ],
            challenges: [
                {
                    type: 'تحدي يومي',
                    title: 'تحدي غسل اليدين',
                    description: 'اتبعي خطوات غسل اليدين الصحيحة وسجلي إنجازك اليومي.',
                    icon: '💧',
                    cta: 'ابدأ الآن',
                },
                {
                    type: 'تحدي أسبوعي',
                    title: 'حقيبة النظافة الآمنة',
                    description: 'جهزي قائمة أدوات النظافة وتابعي تقدمك خلال الأسبوع.',
                    icon: '🎒',
                    cta: 'تابع التقدم',
                },
                {
                    type: 'تحدي مجتمعي',
                    title: 'بيئة نظيفة حولي',
                    description: 'شاركي بنشاط بسيط يحافظ على نظافة محيطك ومجتمعك.',
                    icon: '🌿',
                    cta: 'شارك النشاط',
                },
            ],
            communityHero: {
                title: 'تحدي تنظيف البيئة',
                description: 'ازرع شجرة لمكان ألطف',
                points: '500 نقطة',
                image: '/assets/images/community-hero.svg',
            },
            communityPosts: [
                {
                    name: 'أحمد محمد',
                    role: 'متطوع',
                    image: '/assets/images/community-post-cleanup.svg',
                    alt: 'مشاركة تنظيف شارع وبيئة',
                    initials: 'أ',
                    avatarClass: 'bg-[#005ca8]',
                    points: '120',
                    time: 'منذ ساعة',
                },
                {
                    name: 'هبة خالد',
                    role: 'نشيطة',
                    image: '/assets/images/community-post-tree.svg',
                    alt: 'مشاركة زراعة شجرة',
                    initials: 'هـ',
                    avatarClass: 'bg-[#f28c00]',
                    points: '180',
                    time: 'اليوم',
                },
            ],
            reportSuccess: false,
            showWhatsAppConfirm: false,
            whatsappNumber: '970595521236',
            reportMap: null,
            reportMarker: null,
            isLocatingReport: false,
            reportErrors: {},
            reporterRoleOptions: ['ممثل مجتمعي', 'عضو إدارة', 'مسؤول المشاركة المجتمعية'],
            reportProblemOptions: [
                { value: 'water', label: 'مشكلة مياه' },
                { value: 'sanitation', label: 'مشكلة حمامات أو صرف صحي' },
                { value: 'waste', label: 'إدارة النفايات والنظافة البيئية' },
                { value: 'disease', label: 'انتشار مرض أو أعراض مرضية' },
                { value: 'other', label: 'أخرى' },
            ],
            affectedPeopleOptions: ['شخص واحد', 'أقل من 10 أشخاص', '10 – 50 شخص', 'أكثر من 50 شخص', 'لا أعرف'],
            severityOptions: [
                { value: 'high', label: 'خطيرة جداً' },
                { value: 'medium', label: 'متوسطة' },
                { value: 'low', label: 'بسيطة' },
            ],
            waterSourceOptions: ['شبكة مياه', 'صهريج مياه', 'بئر', 'أخرى'],
            waterRatingOptions: ['سيئة جداً', 'سيئة', 'متوسطة', 'جيدة', 'جيدة جداً'],
            waterProblemOptions: ['انقطاع المياه', 'مياه ملوثة', 'كمية المياه غير كافية', 'نقطة المياه بعيدة', 'أخرى'],
            sanitationProblemOptions: ['انسداد', 'امتلاء حفرة الصرف', 'لا توجد مياه', 'أخرى'],
            wasteProblemOptions: ['تراكم النفايات', 'انتشار الحشرات', 'انتشار القوارض', 'عدم وجود حاويات نفايات', 'تأخر جمع النفايات', 'روائح كريهة', 'أخرى'],
            diseaseSymptomOptions: ['إسهال', 'قيء', 'حمى', 'طفح جلدي', 'أخرى'],
            supplyOptions: ['صابون', 'شامبو', 'فوط صحية', 'حفاضات أطفال', 'مسحوق غسيل', 'مطهرات', 'أكياس نفايات', 'مناشف', 'جالون مياه', 'أخرى'],
            reportForm: {
                reporterRole: '',
                problemType: '',
                problemTypeOther: '',
                location: {
                    name: '',
                    latitude: null,
                    longitude: null,
                    source: '',
                },
                affectedPeople: '',
                severity: '',
                isOngoing: '',
                imageFileNames: [],
                imagePreviews: [],
                water: {
                    drinkingSource: '',
                    drinkingSourceOther: '',
                    drinkingRating: '',
                    dailySource: '',
                    dailySourceOther: '',
                    problem: '',
                    problemOther: '',
                    description: '',
                },
                sanitation: {
                    problem: '',
                    problemOther: '',
                    description: '',
                },
                waste: {
                    problem: '',
                    problemOther: '',
                    description: '',
                },
                disease: {
                    symptom: '',
                    symptomOther: '',
                    description: '',
                },
                other: {
                    description: '',
                },
                supplies: [],
                suppliesOther: '',
                recommendations: '',
                needsAwarenessActivity: '',
            },
            alerts: [
                {
                    type: 'تنبيه عاجل',
                    title: 'انتبهي لمصادر المياه غير الآمنة',
                    body: 'استخدمي ماءً محفوظاً بطريقة سليمة وتجنبي المصادر المكشوفة.',
                    icon: '!',
                    urgent: true,
                },
                {
                    type: 'تحديث تحدي',
                    title: 'تم فتح تحدي غسل اليدين لهذا اليوم',
                    body: 'يمكنك البدء الآن وكسب نقاط إضافية عند إكمال الخطوات.',
                    icon: '🎯',
                    urgent: false,
                },
                {
                    type: 'رد المستشار الصحي',
                    title: 'وصل رد جديد على استفسارك',
                    body: 'راجعي ركن المستشار الصحي لقراءة الإرشاد المرسل لك.',
                    icon: '＋',
                    urgent: false,
                },
            ],
            profileItems: [
                'الإنجازات والشارات',
                'الإعدادات',
                'سجل النشاطات',
                'التحديات المكتملة',
            ],
            childModeSections: [
                {
                    title: 'ألعاب النظافة',
                    description: 'اختار السلوك الصحيح',
                    icon: '🧼',
                },
                {
                    title: 'قصص مصورة',
                    description: 'مغامرات صحية قصيرة',
                    icon: '📖',
                },
                {
                    title: 'فيديوهات',
                    description: 'رسوم تعليمية بسيطة',
                    icon: '🎬',
                },
                {
                    title: 'تحديات ونجوم',
                    description: 'اغسل يديك واجمع نجوم',
                    icon: '⭐',
                },
            ],
            learningStations: [
                {
                    key: 'mhm',
                    label: 'إدارة النظافة أثناء الدورة الشهرية',
                    icon: 'mhm',
                    iconClass: 'bg-[#fff0f5] text-[#d83b3b]',
                    accent: '#d83b3b',
                    softBg: '#FDF0F8',
                    journeyOrder: 0,
                    action: 'mhm',
                    progress: 'ابدئي',
                    femaleOnly: true,
                },
                {
                    key: 'personal-hygiene',
                    label: 'النظافة الشخصية',
                    icon: 'hands',
                    iconClass: 'bg-[#edf6ff] text-[#005ca8]',
                    accent: '#F7941D',
                    softBg: '#FFF3E3',
                    journeyOrder: 2,
                    progress: '0%',
                },
                {
                    key: 'safe-water-chain',
                    label: 'سلسلة المياه الآمنة',
                    icon: 'water',
                    iconClass: 'bg-[#eef8ff] text-[#3ea7d8]',
                    accent: '#3ea7d8',
                    softBg: '#EAF5FF',
                    journeyOrder: 1,
                    progress: '0%',
                },
                {
                    key: 'sanitation-facilities',
                    label: 'نظافة المرافق الصحية',
                    icon: 'toilet',
                    iconClass: 'bg-[#f6f2ff] text-[#6f42c1]',
                    accent: '#6f42c1',
                    softBg: '#F6F0FF',
                    journeyOrder: 3,
                    progress: '0%',
                },
                {
                    key: 'waterborne-diseases',
                    label: 'الأمراض المنقولة بالمياه',
                    icon: 'bacteria-water',
                    iconClass: 'bg-[#eefaf7] text-[#088f9f]',
                    accent: '#2BA7A0',
                    softBg: '#EFFFF4',
                    journeyOrder: 4,
                    progress: '0%',
                },
                {
                    key: 'waste-management',
                    label: 'إدارة النفايات ومرافق الصرف الصحي',
                    icon: 'waste',
                    iconClass: 'bg-[#f2fbf1] text-[#44a645]',
                    accent: '#44a645',
                    softBg: '#EAF9F5',
                    journeyOrder: 5,
                    progress: '0%',
                },
                {
                    key: 'vector-borne-diseases',
                    label: 'الأمراض المنقولة بالنواقل',
                    icon: 'mosquito',
                    iconClass: 'bg-[#fff7eb] text-[#f28c00]',
                    accent: '#F7941D',
                    softBg: '#FFF7E6',
                    journeyOrder: 7,
                    progress: '0%',
                },
                {
                    key: 'decomposed-bodies',
                    label: 'التعامل مع الجثث المتحللة',
                    icon: 'document',
                    iconClass: 'bg-[#f6f2ff] text-[#6c5ce7]',
                    accent: '#6c5ce7',
                    softBg: '#F4F0FF',
                    journeyOrder: 8,
                    progress: '0%',
                },
                {
                    key: 'surrounding-environment',
                    label: 'البيئة المحيطة',
                    icon: 'environment-home',
                    iconClass: 'bg-[#f1fbf6] text-[#2f9e44]',
                    accent: '#2f9e44',
                    softBg: '#F4FFF2',
                    journeyOrder: 6,
                    progress: '0%',
                },
            ],
            csrfToken: null,
            authenticatedUser: null,
            isSubmitting: false,
            errors: {},
            statusMessage: '',
            loginForm: {
                nationalId: '',
                password: '',
                remember: false,
            },
            showLoginPassword: false,
            showRegisterPassword: false,
            showRegisterPasswordConfirmation: false,
            registerForm: {
                fullName: '',
                nationalId: '',
                phone: '',
                birthDate: '',
                gender: '',
                hasDisability: '',
                disabilityType: '',
                shelterCenterName: '',
                detailedAddress: '',
                password: '',
                passwordConfirmation: '',
            },
        };
    },
    computed: {
        isLogin() {
            return this.authMode === 'login';
        },
        hasLoginCredentials() {
            return this.loginForm.nationalId.trim() !== '' && this.loginForm.password.trim() !== '';
        },
        firstName() {
            const name = this.authenticatedUser?.name || '';
            return name.trim().split(/\s+/)[0] || 'صديقي';
        },
        accountAvatarImage() {
            return this.isFemaleUser ? '/assets/images/female.png' : '/assets/images/male.png';
        },
        accountHeadline() {
            return this.currentBadge.title;
        },
        isFemaleUser() {
            const gender = String(this.authenticatedUser?.gender || this.authenticatedUser?.sex || '').trim().toLowerCase();
            return ['female', 'f', 'أنثى', 'انثى'].includes(gender);
        },
        visibleHomeHealthStations() {
            return this.homeHealthStations.filter((station) => !station.femaleOnly || this.isFemaleUser);
        },
        urgentAlertsCount() {
            return this.alerts.filter((alert) => alert.urgent).length;
        },
        regularAlertsCount() {
            return Math.max(this.alerts.length - this.urgentAlertsCount, 0);
        },
        visibleLearningStations() {
            return this.learningStations.filter((station) => !station.femaleOnly || this.isFemaleUser);
        },
        learningJourneyStations() {
            return [...this.visibleLearningStations].sort((first, second) => first.journeyOrder - second.journeyOrder);
        },
        nonMhmLearningStations() {
            return this.learningStations
                .filter((station) => station.key !== 'mhm')
                .sort((first, second) => first.journeyOrder - second.journeyOrder);
        },
        isLearningStationSection() {
            return this.nonMhmLearningStations.some((station) => station.key === this.selectedSection?.key);
        },
        isHealthMessageScreen() {
            return this.currentView === 'mhm' || (this.currentView === 'section' && this.isLearningStationSection);
        },
        isConsultantSection() {
            return this.selectedSection?.key === 'health-consultant';
        },
        selectedStationJourneyIndex() {
            const index = this.nonMhmLearningStations.findIndex((station) => station.key === this.selectedSection?.key);
            return index >= 0 ? index + 1 : 1;
        },
        selectedStationJourney() {
            const journeys = {
                'safe-water-chain': {
                    description: 'المياه النظيفة أساس الحياة. تعلمي كيف نحافظ على مياه الشرب الآمنة.',
                    topics: [
                        '💡 لماذا المياه النظيفة مهمة؟',
                        '💧 مصادر المياه الآمنة',
                        '🛡️ كيف نحافظ على نظافة المياه؟',
                        '✅ اختبار معلوماتك',
                    ],
                },
                'personal-hygiene': {
                    description: 'النظافة اليومية تحمي صحتك وصحة عائلتك وتمنحك شعوراً أفضل.',
                    topics: [
                        '🧼 أهمية النظافة الشخصية',
                        '🖐️ خطوات غسل اليدين',
                        '🦷 العناية بالأسنان',
                        '✅ اختبار معلوماتك',
                    ],
                },
                'sanitation-facilities': {
                    description: 'نظافة المرافق الصحية المشتركة تساعد على تقليل الجراثيم وتحافظ على راحة الجميع.',
                    topics: [
                        '🚽 نظافة المراحيض والمغاسل',
                        '🧴 توفر الصابون والماء',
                        '🧹 الاستخدام الآمن والمريح للمرافق',
                        '✅ اختبار معلوماتك',
                    ],
                },
                'waterborne-diseases': {
                    description: 'تعرفي على الأمراض المرتبطة بالمياه الملوثة وكيفية الوقاية منها.',
                    topics: [
                        '🦠 ما هي الأمراض المنقولة بالمياه؟',
                        '⚠️ الأعراض الشائعة',
                        '💧 طرق الوقاية',
                        '✅ اختبار معلوماتك',
                    ],
                },
                'waste-management': {
                    description: 'إدارة النفايات والمرافق الصحية تقلل المخاطر وتحافظ على البيئة.',
                    topics: [
                        '🗑️ إدارة النفايات',
                        '🚽 الاستخدام الآمن للمرافق الصحية',
                        '🌍 أثر النظافة البيئية',
                        '✅ اختبار معلوماتك',
                    ],
                },
                'vector-borne-diseases': {
                    description: 'تعلمي كيف تنتقل الأمراض عبر النواقل وكيف نقلل أماكن تكاثرها.',
                    topics: [
                        '🦟 ما هي النواقل؟',
                        '⚠️ علامات تستحق الانتباه',
                        '🛡️ طرق الوقاية اليومية',
                        '✅ اختبار معلوماتك',
                    ],
                },
                'surrounding-environment': {
                    description: 'بيئة نظيفة حول المنزل والمجتمع تساعد على حماية الجميع.',
                    topics: [
                        '🏠 البيئة الصحية حول المنزل',
                        '🌿 تقليل مصادر التلوث',
                        '🤝 دور المجتمع في النظافة',
                        '✅ اختبار معلوماتك',
                    ],
                },
                'decomposed-bodies': {
                    description: 'إرشادات صحية محترمة وآمنة للتعامل مع المخاطر البيئية الحساسة.',
                    topics: [
                        '📄 الإرشادات الصحية الأساسية',
                        '⚠️ متى نطلب المساعدة المختصة؟',
                        '🧤 الوقاية الشخصية الآمنة',
                        '✅ اختبار معلوماتك',
                    ],
                },
            };

            return journeys[this.selectedSection?.key] || {
                description: 'تعلمي خطوات صحية بسيطة تساعدك على حماية نفسك ومجتمعك.',
                topics: [
                    '💡 مفاهيم أساسية',
                    '🛡️ طرق الوقاية',
                    '🌍 تطبيقات يومية',
                    '✅ اختبار معلوماتك',
                ],
            };
        },
        filteredHealthCenters() {
            const search = this.healthGuideSearch.trim().toLowerCase();
            const userLocation = this.healthGuideActiveUserLocation;

            const centers = this.healthCenters.filter((center) => {
                const matchesFilter = this.healthGuideFilter === 'الكل' || center.filterType === this.healthGuideFilter;
                const matchesSearch = !search || center.name.toLowerCase().includes(search) || center.type.toLowerCase().includes(search);

                return matchesFilter && matchesSearch;
            }).map((center) => {
                const distanceValue = userLocation
                    ? this.getDistanceBetweenCoordinates(userLocation, center)
                    : Number.POSITIVE_INFINITY;

                return {
                    ...center,
                    distanceValue,
                    displayDistance: Number.isFinite(distanceValue)
                        ? this.formatHealthGuideDistance(distanceValue)
                        : center.distance,
                };
            });

            if (!userLocation) {
                return centers;
            }

            return [...centers].sort((first, second) => {
                return first.distanceValue - second.distanceValue;
            });
        },
        emergencyHealthCentersCount() {
            return this.healthCenters.filter((center) => center.filterType === 'طوارئ' || center.type === 'طوارئ').length;
        },
        healthGuideUserCampName() {
            return this.authenticatedUser?.camp
                || this.authenticatedUser?.camp_name
                || this.authenticatedUser?.campName
                || this.authenticatedUser?.area
                || this.authenticatedUser?.neighborhood
                || this.authenticatedUser?.location_name
                || this.authenticatedUser?.shelter_center_name
                || '';
        },
        healthGuideRegisteredLocationText() {
            return [
                this.authenticatedUser?.shelter_center_name,
                this.authenticatedUser?.detailed_address,
                this.healthGuideUserCampName,
            ].filter(Boolean).join(' ');
        },
        healthGuideRegisteredLocation() {
            const locationText = normalizeArabicText(this.healthGuideRegisteredLocationText);

            if (!locationText) {
                return null;
            }

            const matchedLocation = HEALTH_GUIDE_KNOWN_LOCATIONS.find((location) => {
                return location.aliases.some((alias) => locationText.includes(normalizeArabicText(alias)));
            });

            if (!matchedLocation) {
                return null;
            }

            return {
                latitude: matchedLocation.latitude,
                longitude: matchedLocation.longitude,
                label: matchedLocation.label,
                source: 'profile',
            };
        },
        healthGuideActiveUserLocation() {
            return this.healthGuideUserLocation || this.healthGuideRegisteredLocation;
        },
        healthGuideLocationContext() {
            if (this.healthGuideUserLocation) {
                return this.healthGuideUserCampName
                    ? `مرتبة حسب موقعك الحالي وبيانات حسابك في ${this.healthGuideUserCampName}`
                    : 'مرتبة حسب موقعك الحالي';
            }

            if (this.healthGuideRegisteredLocation) {
                return `مرتبة حسب موقعك المسجل: ${this.healthGuideRegisteredLocation.label}`;
            }

            if (this.healthGuideUserCampName) {
                return `أدخلي موقعك الحالي لعرض الأقرب إلى ${this.healthGuideUserCampName}`;
            }

            return 'أدخلي موقعك الحالي لعرض الأقرب إليك';
        },
        activeNavKey() {
            if (this.currentView === 'mhm' || this.currentView === 'section') {
                return 'stations';
            }

            const item = this.bottomNavItems.find((navItem) => navItem.view === this.currentView);
            return item?.key || 'home';
        },
        activeBadgeList() {
            const badges = this.isChildMode ? this.childBadges : this.adultBadges;

            if (this.isChildMode || this.isFemaleUser) {
                return badges;
            }

            return badges.map((badge) => (
                badge.title === 'صديقة النظافة'
                    ? { ...badge, title: 'صديق النظافة' }
                    : badge
            ));
        },
        activePoints() {
            return this.isChildMode ? this.childPoints : this.userPoints;
        },
        accountLevel() {
            return Math.max(1, this.activeBadgeList.findIndex((badge) => badge.title === this.currentBadge.title) + 1);
        },
        completedChallengesCount() {
            return Math.max(0, Math.floor(this.activePoints / 120));
        },
        currentBadge() {
            return this.activeBadgeList.reduce((current, badge) => (
                this.activePoints >= badge.min ? badge : current
            ), this.activeBadgeList[0]);
        },
        nextBadge() {
            return this.activeBadgeList.find((badge) => badge.min > this.activePoints) || null;
        },
        previousBadge() {
            const currentIndex = this.activeBadgeList.findIndex((badge) => badge.title === this.currentBadge.title);
            return this.activeBadgeList[Math.max(currentIndex - 1, 0)] || this.activeBadgeList[0];
        },
        badgeProgress() {
            if (!this.nextBadge) {
                return 100;
            }

            const start = this.currentBadge.min;
            const end = this.nextBadge.min;
            return Math.min(100, Math.round(((this.activePoints - start) / (end - start)) * 100));
        },
        pointsToNextBadge() {
            if (!this.nextBadge) {
                return 0;
            }

            return Math.max(this.nextBadge.min - this.activePoints, 0);
        },
        challengesToNextBadge() {
            return Math.ceil(this.pointsToNextBadge / 50);
        },
        badgeProgressMessage() {
            if (!this.nextBadge) {
                return 'وصلت إلى أعلى لقب حالياً. إنجاز رائع!';
            }

            return `يبقى ${this.challengesToNextBadge} تحديات تقريباً للوصول إلى لقب "${this.nextBadge.title}".`;
        },
        accountProgressCards() {
            return [
                {
                    title: 'بداية الرحلة',
                    description: 'تم إنشاء الحساب والانضمام إلى صحتي.',
                    done: true,
                },
                {
                    title: 'متابعة التحديات',
                    description: `${this.completedChallengesCount} تحديات مكتملة حتى الآن.`,
                    done: this.completedChallengesCount > 0,
                },
                {
                    title: 'اللقب القادم',
                    description: this.nextBadge ? `اجمع ${this.pointsToNextBadge} نقطة للوصول إلى ${this.nextBadge.title}.` : 'أنت في أعلى لقب متاح حالياً.',
                    done: !this.nextBadge,
                },
            ];
        },
        formattedReportLatitude() {
            return this.reportForm.location.latitude?.toFixed(6) || '';
        },
        formattedReportLongitude() {
            return this.reportForm.location.longitude?.toFixed(6) || '';
        },
    },
    watch: {
        'registerForm.hasDisability'(value) {
            if (value !== 'yes') {
                this.registerForm.disabilityType = '';
            }
        },
        currentView(value, oldValue) {
            if (oldValue === 'health-report' && value !== 'health-report') {
                this.destroyReportMap();
            }

            if ((oldValue === 'health-guide' || oldValue === 'map') && value !== 'health-guide' && value !== 'map') {
                this.destroyHealthGuideMap();
            }

            if (value === 'health-report') {
                this.$nextTick(() => {
                    this.initializeReportMap();
                });
            }

            if (value === 'health-guide' || value === 'map') {
                this.$nextTick(() => {
                    this.initializeHealthGuideMap();
                });
            }
        },
        healthGuideSearch() {
            this.$nextTick(() => {
                this.refreshHealthGuideMarkers();
            });
        },
        healthGuideFilter() {
            this.$nextTick(() => {
                this.refreshHealthGuideMarkers();
            });
        },
    },
    mounted() {
        this.isChildMode = window.localStorage.getItem('sehatna_mode') === 'child';
        this.restoreRememberedLogin();
        this.loadAuthenticatedUser();

        window.setTimeout(() => {
            this.showSplash = false;
        }, 3000);
    },
    beforeUnmount() {
        window.clearTimeout(this.authWelcomeTimer);
    },
    methods: {
        switchMode(mode) {
            this.authMode = mode;
            this.errors = {};
            this.statusMessage = '';
        },
        openMhmStation() {
            if (!this.isFemaleUser) {
                this.navigateTo('stations');
                return;
            }

            this.navigateTo('mhm');
            this.$router?.push('/mhm');
        },
        openLearningStations() {
            this.showQuickActions = false;
            this.navigateTo('stations');
        },
        openHomeStation(station) {
            if (station?.icon === 'mhm') {
                this.openMhmStation();
                return;
            }

            const learningStation = this.getLearningStationFromHomeStation(station);

            if (!learningStation) {
                this.openLearningStations();
                return;
            }

            this.openLearningStationContent(learningStation);
        },
        openChallenges() {
            this.showQuickActions = false;
            this.navigateTo('challenges');
        },
        openAddTip() {
            this.showQuickActions = false;
            this.navigateTo('add-tip');
        },
        openAlerts() {
            this.showQuickActions = false;
            this.navigateTo('alerts');
        },
        enableChildMode() {
            this.isChildMode = true;
            window.localStorage.setItem('sehatna_mode', 'child');
        },
        disableChildMode() {
            this.isChildMode = false;
            window.localStorage.setItem('sehatna_mode', 'parent');
            this.currentView = 'home';
        },
        openConsultant() {
            this.showQuickActions = false;
            this.consultantChatOpen = false;
            this.selectedSection = {
                key: 'health-consultant',
                label: 'ركن المستشار الصحي',
                iconClass: 'bg-[#eefaf7] text-[#088f9f]',
            };
            this.navigateTo('section');
        },
        openConsultantWhatsApp() {
            window.location.href = 'https://wa.me/970595521236';
        },
        openConsultantChat() {
            this.consultantChatOpen = true;
        },
        toggleConsultantFaq(question) {
            this.openConsultantFaq = this.openConsultantFaq === question ? '' : question;
        },
        sendConsultantMessage() {
            const text = this.consultantMessageInput.trim();

            if (!text) {
                return;
            }

            this.consultantMessages.push({
                sender: 'user',
                text,
            });
            this.consultantMessages.push({
                sender: 'advisor',
                text: 'شكراً لسؤالك. سأساعدك بإرشادات صحية عامة، وفي الحالات الطارئة يُفضّل مراجعة أقرب مركز صحي فوراً.',
            });
            this.consultantMessageInput = '';
        },
        openCommunityActivity() {
            this.selectedSection = {
                key: 'environment-cleanup-challenge',
                label: 'تفاصيل تحدي تنظيف البيئة',
                iconClass: 'bg-[#f1fbf6] text-[#2f9e44]',
            };
            this.navigateTo('section');
        },
        openCommunityShare() {
            this.showQuickActions = false;
            this.showCommunityShareSuccess = false;
            this.communityShareErrors = {};
            this.navigateTo('community-share');
        },
        handleCommunityShareImage(event, type, index) {
            const [file] = event.target.files || [];

            if (!file) {
                return;
            }

            const key = type === 'before' ? 'beforeImages' : 'afterImages';
            this.communityShareForm[key].splice(index, 1, file);
            this.communityShareErrors[key] = '';
            event.target.value = '';
        },
        submitCommunityShare() {
            const errors = {};

            if (!this.communityShareForm.title.trim()) {
                errors.title = 'عنوان المشكلة مطلوب';
            }

            if (!this.communityShareForm.description.trim()) {
                errors.description = 'وصف المشكلة مطلوب';
            }

            if (!this.communityShareForm.beforeImages.some(Boolean)) {
                errors.beforeImages = 'يرجى إضافة صورة واحدة على الأقل قبل المعالجة';
            }

            if (!this.communityShareForm.afterImages.some(Boolean)) {
                errors.afterImages = 'يرجى إضافة صورة واحدة على الأقل بعد تنفيذ الحل';
            }

            if (!this.communityShareForm.impact.trim()) {
                errors.impact = 'يرجى توضيح ما الذي تغير بعد التدخل';
            }

            this.communityShareErrors = errors;

            if (Object.keys(errors).length) {
                return;
            }

            this.showCommunityShareSuccess = true;
        },
        openCommunityPost(post) {
            this.selectedSection = {
                key: `community-post-${post.name}`,
                label: `مشاركة ${post.name}`,
                iconClass: post.avatarClass,
            };
            this.navigateTo('section');
        },
        openWashAlert() {
            this.showQuickActions = false;
            this.navigateTo('health-report');
        },
        openLearningStation(station) {
            if (station.action === 'mhm') {
                this.openMhmStation();
                return;
            }

            this.openLearningStationContent(station);
        },
        getLearningStationFromHomeStation(station) {
            const stationKeyByIcon = {
                water: 'safe-water-chain',
                hands: 'personal-hygiene',
                toilet: 'sanitation-facilities',
                waste: 'waste-management',
                shield: 'waterborne-diseases',
                insects: 'vector-borne-diseases',
                'body-care': 'decomposed-bodies',
            };

            const stationKey = stationKeyByIcon[station?.icon];
            return this.learningStations.find((item) => item.key === stationKey);
        },
        openLearningStationContent(station) {
            this.showQuickActions = false;
            this.stationJourneyStarted = true;
            this.selectedSection = station;
            this.navigateTo('section');
        },
        openNextLearningMessage() {
            const currentIndex = this.nonMhmLearningStations.findIndex((station) => station.key === this.selectedSection?.key);
            const nextStation = this.nonMhmLearningStations[currentIndex + 1] || this.nonMhmLearningStations[0];

            if (nextStation) {
                this.openLearningStationContent(nextStation);
            }
        },
        openHomeSection(section) {
            if (section.action === 'stations') {
                this.openLearningStations();
                return;
            }

            if (section.action === 'mhm') {
                this.openMhmStation();
                return;
            }

            this.selectedSection = section;
            this.stationJourneyStarted = false;
            this.navigateTo('section');
        },
        startStationJourney() {
            this.stationJourneyStarted = true;
        },
        openBottomNav(item) {
            if (item.action === 'quick') {
                this.showQuickActions = !this.showQuickActions;
                return;
            }

            this.showQuickActions = false;
            this.navigateTo(item.view || 'home');
        },
        navigateFromMhmHub(view) {
            if (view === 'favorites' || view === 'more') {
                this.selectedSection = {
                    key: view,
                    label: view === 'favorites' ? 'المفضلة' : 'المزيد',
                    iconClass: 'bg-[#fff2f4] text-[#c85073]',
                };
                this.navigateTo('section');
                return;
            }

            if (view === 'mhm') {
                this.navigateTo('mhm');
                this.$router?.push('/mhm');
                return;
            }

            this.navigateTo(view || 'home');
        },
        navigateTo(view) {
            if (view !== 'home') {
                this.showQuickActions = false;
            }

            if (this.currentView !== view) {
                this.previousView = this.currentView;
                this.currentView = view;
            }
        },
        goBack() {
            const targetView = this.previousView || 'home';
            this.previousView = this.currentView;
            this.currentView = targetView;
        },
        handleMhmBack() {
            if (this.$route?.path && this.$route.path !== '/mhm') {
                if (window.history.state?.back) {
                    this.$router.back();
                    return;
                }

                this.$router.push('/mhm');
                return;
            }

            this.goBack();
        },
        goHome() {
            this.navigateTo('home');
        },
        initializeHealthGuideMap() {
            if (!this.$refs.healthGuideMap) {
                return;
            }

            if (this.healthGuideMap) {
                window.setTimeout(() => {
                    this.healthGuideMap.invalidateSize();
                    this.refreshHealthGuideMarkers();
                }, 80);
                return;
            }

            const defaultCenter = [31.5196, 34.4453];
            this.healthGuideMap = L.map(this.$refs.healthGuideMap, {
                zoomControl: false,
                attributionControl: true,
            }).setView(defaultCenter, 13);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors',
            }).addTo(this.healthGuideMap);

            L.control.zoom({ position: 'topright' }).addTo(this.healthGuideMap);
            this.syncHealthGuideUserMarker();
            this.refreshHealthGuideMarkers();
            this.requestHealthGuideUserLocation({ silent: true });
        },
        createHealthGuideMarkerIcon(center) {
            return L.divIcon({
                className: 'health-guide-map-marker',
                html: `<span>${center.icon}</span>`,
                iconSize: [38, 44],
                iconAnchor: [19, 40],
            });
        },
        refreshHealthGuideMarkers() {
            if (!this.healthGuideMap) {
                return;
            }

            this.healthGuideMarkers.forEach((marker) => marker.remove());
            this.healthGuideMarkers = this.filteredHealthCenters.map((center) => {
                const marker = L.marker([center.lat, center.lng], {
                    icon: this.createHealthGuideMarkerIcon(center),
                }).addTo(this.healthGuideMap);

                marker.on('click', () => {
                    this.openHealthCenterDetails(center);
                });

                return marker;
            });

            if (this.healthGuideMarkers.length) {
                const group = L.featureGroup(this.healthGuideMarkers);
                this.healthGuideMap.fitBounds(group.getBounds().pad(0.18), {
                    maxZoom: 14,
                    animate: true,
                });
            }
        },
        getDistanceFromHealthGuideUser(center) {
            if (!this.healthGuideActiveUserLocation) {
                return Number.POSITIVE_INFINITY;
            }

            return this.getDistanceBetweenCoordinates(this.healthGuideActiveUserLocation, center);
        },
        getDistanceBetweenCoordinates(origin, destination) {
            const toRadians = (degrees) => degrees * Math.PI / 180;
            const earthRadiusKm = 6371;
            const latitudeDelta = toRadians(destination.lat - origin.latitude);
            const longitudeDelta = toRadians(destination.lng - origin.longitude);
            const firstLatitude = toRadians(origin.latitude);
            const secondLatitude = toRadians(destination.lat);
            const haversine =
                Math.sin(latitudeDelta / 2) ** 2
                + Math.cos(firstLatitude) * Math.cos(secondLatitude) * Math.sin(longitudeDelta / 2) ** 2;

            return 2 * earthRadiusKm * Math.atan2(Math.sqrt(haversine), Math.sqrt(1 - haversine));
        },
        formatHealthGuideDistance(distanceInKm) {
            if (!Number.isFinite(distanceInKm)) {
                return 'المسافة غير متاحة';
            }

            if (distanceInKm < 1) {
                return `${Math.max(1, Math.round(distanceInKm * 1000))} متر`;
            }

            return `${distanceInKm.toFixed(distanceInKm < 10 ? 1 : 0)} كم`;
        },
        syncHealthGuideUserMarker() {
            if (!this.healthGuideMap) {
                return;
            }

            const userLocation = this.healthGuideActiveUserLocation;

            if (!userLocation) {
                if (this.healthGuideUserMarker) {
                    this.healthGuideUserMarker.remove();
                    this.healthGuideUserMarker = null;
                }
                return;
            }

            const latLng = [userLocation.latitude, userLocation.longitude];

            if (this.healthGuideUserMarker) {
                this.healthGuideUserMarker.setLatLng(latLng);
                return;
            }

            this.healthGuideUserMarker = L.circleMarker(latLng, {
                radius: 7,
                color: '#ffffff',
                weight: 3,
                fillColor: '#2BA7A0',
                fillOpacity: 1,
            }).addTo(this.healthGuideMap);
        },
        requestHealthGuideUserLocation(options = {}) {
            if (!navigator.geolocation) {
                this.healthGuideLocationError = 'المتصفح لا يدعم تحديد الموقع الحالي، سيتم الاعتماد على موقعك المسجل إن أمكن.';
                this.syncHealthGuideUserMarker();
                return;
            }

            const isSilent = Boolean(options.silent);

            if (!isSilent) {
                this.healthGuideLocationError = '';
            }

            this.isLocatingHealthGuide = true;

            navigator.geolocation.getCurrentPosition(
                (position) => {
                    this.healthGuideUserLocation = {
                        latitude: position.coords.latitude,
                        longitude: position.coords.longitude,
                        source: 'gps',
                    };
                    this.healthGuideLocationSource = 'gps';
                    this.healthGuideLocationError = '';
                    this.isLocatingHealthGuide = false;

                    this.syncHealthGuideUserMarker();
                    this.refreshHealthGuideMarkers();
                },
                (error) => {
                    this.isLocatingHealthGuide = false;
                    this.syncHealthGuideUserMarker();
                    this.refreshHealthGuideMarkers();

                    if (isSilent) {
                        return;
                    }

                    if (error.code === error.PERMISSION_DENIED) {
                        this.healthGuideLocationError = 'يرجى السماح بصلاحية الموقع من المتصفح لعرض الأقرب إلى مكانك الحالي.';
                    } else if (error.code === error.POSITION_UNAVAILABLE) {
                        this.healthGuideLocationError = 'تعذر توفر الموقع الحالي. تأكدي من تشغيل خدمة الموقع في الجهاز.';
                    } else if (error.code === error.TIMEOUT) {
                        this.healthGuideLocationError = 'انتهت مهلة تحديد الموقع. حاولي مرة أخرى.';
                    } else {
                        this.healthGuideLocationError = 'تعذر الوصول إلى موقعك الحالي، سيتم الاعتماد على موقعك المسجل إن أمكن.';
                    }
                },
                {
                    enableHighAccuracy: true,
                    timeout: 8000,
                    maximumAge: 60000,
                },
            );
        },
        destroyHealthGuideMap() {
            if (this.healthGuideMap) {
                this.healthGuideMap.remove();
            }

            this.healthGuideMap = null;
            this.healthGuideMarkers = [];
            this.healthGuideUserMarker = null;
            this.healthGuideUserLocation = null;
            this.healthGuideLocationSource = '';
            this.healthGuideLocationError = '';
            this.isLocatingHealthGuide = false;
            this.selectedHealthCenter = null;
        },
        openHealthCenterDetails(center) {
            this.selectedHealthCenter = center;

            if (this.healthGuideMap) {
                this.healthGuideMap.setView([center.lat, center.lng], 15, {
                    animate: true,
                });
            }
        },
        closeHealthCenterDetails() {
            this.selectedHealthCenter = null;
        },
        healthCenterMapUrl(center) {
            return `https://www.google.com/maps/search/?api=1&query=${center.lat},${center.lng}`;
        },
        destroyReportMap() {
            if (this.reportMap) {
                this.reportMap.remove();
            }

            this.reportMap = null;
            this.reportMarker = null;
        },
        initializeReportMap() {
            if (!this.$refs.reportMap) {
                return;
            }

            if (this.reportMap) {
                window.setTimeout(() => {
                    this.reportMap.invalidateSize();
                }, 80);
                return;
            }

            const defaultCenter = [31.9522, 35.2332];
            this.reportMap = L.map(this.$refs.reportMap, {
                zoomControl: false,
                attributionControl: true,
                scrollWheelZoom: false,
            }).setView(defaultCenter, 11);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors',
            }).addTo(this.reportMap);

            this.reportMap.on('click', (event) => {
                this.setReportMapLocation(event.latlng.lat, event.latlng.lng, 'map');
            });

            if (this.hasReportCoordinates()) {
                this.setReportMapLocation(this.reportForm.location.latitude, this.reportForm.location.longitude, this.reportForm.location.source || 'map');
            }
        },
        createReportMarkerIcon() {
            return L.divIcon({
                className: 'report-map-marker',
                html: '<span></span>',
                iconSize: [28, 28],
                iconAnchor: [14, 14],
            });
        },
        setReportMapLocation(lat, lng, source = 'map') {
            const latitude = Number(lat.toFixed(6));
            const longitude = Number(lng.toFixed(6));

            this.reportForm.location.latitude = latitude;
            this.reportForm.location.longitude = longitude;
            this.reportForm.location.source = source;
            this.reportErrors.location = '';

            if (!this.reportMap) {
                return;
            }

            if (!this.reportMarker) {
                this.reportMarker = L.marker([latitude, longitude], {
                    draggable: true,
                    icon: this.createReportMarkerIcon(),
                }).addTo(this.reportMap);

                this.reportMarker.on('dragend', () => {
                    const position = this.reportMarker.getLatLng();
                    this.setReportMapLocation(position.lat, position.lng, 'map');
                });
            } else {
                this.reportMarker.setLatLng([latitude, longitude]);
            }

            this.reportMap.setView([latitude, longitude], Math.max(this.reportMap.getZoom(), 14));
        },
        hasReportCoordinates() {
            return Number.isFinite(this.reportForm.location.latitude) && Number.isFinite(this.reportForm.location.longitude);
        },
        useCurrentLocation() {
            if (!navigator.geolocation) {
                this.reportErrors.location = 'المتصفح لا يدعم تحديد الموقع الحالي.';
                return;
            }

            this.isLocatingReport = true;
            this.reportErrors.location = '';

            navigator.geolocation.getCurrentPosition(
                (position) => {
                    this.setReportMapLocation(position.coords.latitude, position.coords.longitude, 'current');
                    this.isLocatingReport = false;
                },
                (error) => {
                    console.error('Report geolocation error', {
                        code: error.code,
                        message: error.message,
                    });

                    if (error.code === error.PERMISSION_DENIED) {
                        this.reportErrors.location = 'يرجى السماح بصلاحية الموقع من المتصفح لتحديد موقعك الحالي.';
                    } else if (error.code === error.POSITION_UNAVAILABLE) {
                        this.reportErrors.location = 'تعذر توفر الموقع. يرجى تشغيل خدمة الموقع في الجهاز والمحاولة مرة أخرى.';
                    } else if (error.code === error.TIMEOUT) {
                        this.reportErrors.location = 'انتهت مهلة تحديد الموقع. يرجى المحاولة مرة أخرى.';
                    } else {
                        this.reportErrors.location = 'تعذر الوصول إلى موقعك الحالي. يمكنك تحديد الموقع من الخريطة أو كتابته يدوياً.';
                    }

                    this.isLocatingReport = false;
                },
                {
                    enableHighAccuracy: true,
                    timeout: 15000,
                    maximumAge: 0,
                },
            );
        },
        focusReportMap() {
            this.$refs.reportMap?.scrollIntoView({ behavior: 'smooth', block: 'center' });

            if (this.reportMap) {
                window.setTimeout(() => {
                    this.reportMap.invalidateSize();
                }, 220);
            }
        },
        handleReportImage(event) {
            const files = Array.from(event.target.files || []);
            if (!files.length) {
                return;
            }

            this.reportForm.imageFileNames = [
                ...this.reportForm.imageFileNames,
                ...files.map((file) => file.name),
            ];
            this.reportErrors.image = '';

            files.forEach((file) => {
                const reader = new FileReader();
                reader.onload = () => {
                    this.reportForm.imagePreviews.push({
                        name: file.name,
                        src: reader.result,
                    });
                };
                reader.readAsDataURL(file);
            });

            event.target.value = '';
        },
        getProblemTypeLabel() {
            const option = this.reportProblemOptions.find((item) => item.value === this.reportForm.problemType);
            if (this.reportForm.problemType === 'other' && this.reportForm.problemTypeOther.trim()) {
                return `${option?.label || 'أخرى'} - ${this.reportForm.problemTypeOther.trim()}`;
            }

            return option?.label || 'غير محدد';
        },
        getSeverityLabel() {
            return this.severityOptions.find((item) => item.value === this.reportForm.severity)?.label || 'غير محدد';
        },
        formatOtherValue(value, otherValue) {
            if (value === 'أخرى' && otherValue?.trim()) {
                return `أخرى - ${otherValue.trim()}`;
            }

            return value || 'غير محدد';
        },
        getAllReportDetails() {
            return [
                'قسم المياه',
                `- مصدر مياه الشرب: ${this.formatOtherValue(this.reportForm.water.drinkingSource, this.reportForm.water.drinkingSourceOther)}`,
                `- تقييم مياه الشرب: ${this.reportForm.water.drinkingRating || 'غير محدد'}`,
                `- مصدر مياه الاستخدام اليومي: ${this.formatOtherValue(this.reportForm.water.dailySource, this.reportForm.water.dailySourceOther)}`,
                `- المشكلة: ${this.formatOtherValue(this.reportForm.water.problem, this.reportForm.water.problemOther)}`,
                `- الوصف: ${this.reportForm.water.description || 'غير محدد'}`,
                '',
                'قسم الحمامات والصرف الصحي',
                `- المشكلة: ${this.formatOtherValue(this.reportForm.sanitation.problem, this.reportForm.sanitation.problemOther)}`,
                `- الوصف: ${this.reportForm.sanitation.description || 'غير محدد'}`,
                '',
                'قسم إدارة النفايات والنظافة البيئية',
                `- المشكلة: ${this.formatOtherValue(this.reportForm.waste.problem, this.reportForm.waste.problemOther)}`,
                `- الوصف: ${this.reportForm.waste.description || 'غير محدد'}`,
                '',
                'قسم انتشار الأمراض',
                `- الأعراض المنتشرة: ${this.formatOtherValue(this.reportForm.disease.symptom, this.reportForm.disease.symptomOther)}`,
                `- الوصف: ${this.reportForm.disease.description || 'غير محدد'}`,
            ];
        },
        getSuppliesText() {
            if (!this.reportForm.supplies.length) {
                return 'لا يوجد';
            }

            return this.reportForm.supplies
                .map((item) => (item === 'أخرى' && this.reportForm.suppliesOther.trim() ? `أخرى - ${this.reportForm.suppliesOther.trim()}` : item))
                .join('، ');
        },
        getRecommendationsText() {
            return this.reportForm.recommendations.trim() || 'غير محدد';
        },
        getReportLocationLines() {
            const locationName = this.reportForm.location.name?.trim() || 'غير محدد';
            const lines = [
                'الموقع:',
                `اسم المنطقة: ${locationName}`,
            ];

            if (this.hasReportCoordinates()) {
                const { latitude, longitude } = this.reportForm.location;
                lines.push(
                    '',
                    'الإحداثيات:',
                    `Latitude: ${latitude.toFixed(6)}`,
                    `Longitude: ${longitude.toFixed(6)}`,
                    `رابط الخريطة: https://maps.google.com/?q=${latitude},${longitude}`,
                );
            }

            return lines;
        },
        getReporterAccountInfo() {
            return {
                fullName: this.authenticatedUser?.name || this.authenticatedUser?.full_name || 'غير محدد',
                phone: this.authenticatedUser?.phone || 'غير محدد',
                shelterName: this.authenticatedUser?.shelter_center_name || 'غير محدد',
                area: this.authenticatedUser?.detailed_address || this.authenticatedUser?.area || 'غير محدد',
            };
        },
        buildWhatsAppReportMessage() {
            const reporterInfo = this.getReporterAccountInfo();

            return [
                'بلاغ صحي جديد - صحتي',
                '',
                'بيانات مقدم البلاغ',
                '',
                'الاسم:',
                reporterInfo.fullName || 'غير محدد',
                '',
                'رقم الجوال:',
                reporterInfo.phone || 'غير محدد',
                '',
                'اسم مركز الإيواء:',
                reporterInfo.shelterName || 'غير محدد',
                '',
                'المنطقة / المحافظة:',
                reporterInfo.area || 'غير محدد',
                '',
                'البيانات الأساسية',
                '',
                `- صفة المبلّغ: ${this.reportForm.reporterRole || 'غير محدد'}`,
                `- نوع المشكلة: ${this.getProblemTypeLabel()}`,
                `- عدد المتأثرين: ${this.reportForm.affectedPeople || 'غير محدد'}`,
                `- مستوى الخطورة: ${this.getSeverityLabel()}`,
                `- هل المشكلة قائمة الآن؟ ${this.reportForm.isOngoing || 'غير محدد'}`,
                this.reportForm.imageFileNames.length ? `- الصور المرفقة في التطبيق: ${this.reportForm.imageFileNames.join('، ')}` : '- الصور المرفقة: لا يوجد',
                '',
                ...this.getReportLocationLines(),
                '',
                'تفاصيل الأقسام الصحية',
                ...this.getAllReportDetails(),
                '',
                'المواد الصحية غير المتوفرة',
                this.getSuppliesText(),
                '',
                'التوصيات',
                this.getRecommendationsText(),
                '',
                `يحتاج إلى نشاط توعوي صحي: ${this.reportForm.needsAwarenessActivity || 'غير محدد'}`,
                '',
                'تم إنشاء هذا البلاغ من تطبيق صحتي.',
            ].join('\n');
        },
        validateHealthReport() {
            const errors = {};

            if (!this.reportForm.reporterRole) {
                errors.reporterRole = 'صفة المبلّغ مطلوبة.';
            }

            if (!this.reportForm.problemType) {
                errors.problemType = 'نوع المشكلة مطلوب.';
            }

            if (this.reportForm.problemType === 'other' && !this.reportForm.problemTypeOther.trim()) {
                errors.problemType = 'يرجى تحديد نوع المشكلة.';
            }

            if (!this.reportForm.location.name.trim() && !this.hasReportCoordinates()) {
                errors.location = 'يرجى كتابة الموقع أو تحديده من الخريطة.';
            }

            if (!this.reportForm.affectedPeople) {
                errors.affectedPeople = 'عدد الأشخاص المتأثرين مطلوب.';
            }

            if (!this.reportForm.severity) {
                errors.severity = 'خطورة المشكلة مطلوبة.';
            }

            if (!this.reportForm.isOngoing) {
                errors.isOngoing = 'حالة المشكلة مطلوبة.';
            }

            if (!this.reportForm.imageFileNames.length) {
                errors.image = 'يجب رفع صورة واحدة على الأقل للمشكلة.';
            }

            if (!this.reportForm.water.drinkingSource || !this.reportForm.water.drinkingRating || !this.reportForm.water.dailySource || !this.reportForm.water.problem || !this.reportForm.water.description.trim()) {
                errors.water = 'يرجى إكمال جميع حقول قسم المياه.';
            }

            if ((this.reportForm.water.drinkingSource === 'أخرى' && !this.reportForm.water.drinkingSourceOther.trim()) || (this.reportForm.water.dailySource === 'أخرى' && !this.reportForm.water.dailySourceOther.trim()) || (this.reportForm.water.problem === 'أخرى' && !this.reportForm.water.problemOther.trim())) {
                errors.water = 'يرجى توضيح خيارات أخرى في قسم المياه.';
            }

            if (!this.reportForm.sanitation.problem || !this.reportForm.sanitation.description.trim()) {
                errors.sanitation = 'يرجى إكمال جميع حقول قسم الحمامات والصرف الصحي.';
            }

            if (this.reportForm.sanitation.problem === 'أخرى' && !this.reportForm.sanitation.problemOther.trim()) {
                errors.sanitation = 'يرجى توضيح خيار أخرى في قسم الحمامات والصرف الصحي.';
            }

            if (!this.reportForm.waste.problem || !this.reportForm.waste.description.trim()) {
                errors.waste = 'يرجى إكمال جميع حقول قسم إدارة النفايات والنظافة البيئية.';
            }

            if (this.reportForm.waste.problem === 'أخرى' && !this.reportForm.waste.problemOther.trim()) {
                errors.waste = 'يرجى توضيح خيار أخرى في قسم إدارة النفايات والنظافة البيئية.';
            }

            if (!this.reportForm.disease.symptom || !this.reportForm.disease.description.trim()) {
                errors.disease = 'يرجى إكمال جميع حقول قسم انتشار الأمراض.';
            }

            if (this.reportForm.disease.symptom === 'أخرى' && !this.reportForm.disease.symptomOther.trim()) {
                errors.disease = 'يرجى توضيح خيار أخرى في قسم انتشار الأمراض.';
            }

            if (!this.reportForm.recommendations.trim()) {
                errors.recommendations = 'التوصيات مطلوبة.';
            }

            if (!this.reportForm.needsAwarenessActivity) {
                errors.needsAwarenessActivity = 'يرجى تحديد الحاجة إلى نشاط توعوي صحي.';
            }

            this.reportErrors = errors;
            return Object.keys(errors).length === 0;
        },
        submitHealthReport() {
            this.reportSuccess = false;

            if (!this.validateHealthReport()) {
                return;
            }

            console.log('health report', this.reportForm);
            this.showWhatsAppConfirm = true;
        },
        confirmWhatsAppReport() {
            const message = this.buildWhatsAppReportMessage();
            const url = `https://wa.me/${this.whatsappNumber}?text=${encodeURIComponent(message)}`;

            this.showWhatsAppConfirm = false;
            window.open(url, '_blank', 'noopener');
            this.reportSuccess = true;
        },
        saveHealthReportDraft() {
            console.log('health report draft', this.reportForm);
            this.reportSuccess = false;
        },
        async submitLogin() {
            await this.submitAuth('/api/auth/login', {
                national_id: this.loginForm.nationalId,
                password: this.loginForm.password,
                remember: this.loginForm.remember,
            });
        },
        async submitRegister() {
            await this.submitAuth('/api/auth/register', {
                full_name: this.registerForm.fullName,
                national_id: this.registerForm.nationalId,
                phone: this.registerForm.phone,
                birth_date: this.registerForm.birthDate,
                gender: this.registerForm.gender,
                has_disability: this.registerForm.hasDisability,
                disability_type: this.registerForm.disabilityType,
                shelter_center_name: this.registerForm.shelterCenterName,
                detailed_address: this.registerForm.detailedAddress,
                password: this.registerForm.password,
                password_confirmation: this.registerForm.passwordConfirmation,
            }, { afterRegister: true });
        },
        async submitAuth(url, payload, options = {}) {
            this.isSubmitting = true;
            this.errors = {};
            this.statusMessage = '';

            try {
                const response = await this.apiRequest(url, {
                    method: 'POST',
                    body: payload,
                });

                this.authenticatedUser = response.data.user;
                this.syncProfileForm();
                this.currentView = 'home';
                this.csrfToken = null;
                this.syncRememberedLogin();

                if (options.afterRegister && !this.hasAcceptedPrivacyPolicy()) {
                    this.privacyPolicyAccepted = false;
                    this.showPrivacyPolicyScreen = true;
                    this.showAuthWelcome = false;
                    window.clearTimeout(this.authWelcomeTimer);
                    return;
                }

                this.showAuthenticatedWelcome();
            } catch (error) {
                this.errors = error.errors || {};
                this.statusMessage = error.message || 'تعذر إكمال العملية. حاول مرة أخرى.';
            } finally {
                this.isSubmitting = false;
            }
        },
        async loadAuthenticatedUser() {
            try {
                const response = await this.apiRequest('/api/auth/me');
                this.authenticatedUser = response.data.user;
                this.syncProfileForm();
                this.currentView = 'home';
            } catch {
                this.authenticatedUser = null;
            }
        },
        syncProfileForm() {
            if (!this.authenticatedUser) {
                return;
            }

            this.profileForm = {
                fullName: this.authenticatedUser.name || '',
                nationalId: this.authenticatedUser.national_id || '',
                phone: this.authenticatedUser.phone || '',
                birthDate: this.authenticatedUser.birth_date || '',
                gender: this.authenticatedUser.gender || '',
                hasDisability: this.authenticatedUser.has_disability ? 'yes' : 'no',
                disabilityType: this.authenticatedUser.disability_type || '',
                shelterCenterName: this.authenticatedUser.shelter_center_name || '',
                detailedAddress: this.authenticatedUser.detailed_address || '',
            };
            this.profileErrors = {};
            this.profileStatusMessage = '';
        },
        async updateProfile() {
            this.isSubmitting = true;
            this.profileErrors = {};
            this.profileStatusMessage = '';

            try {
                const response = await this.apiRequest('/api/auth/profile', {
                    method: 'PATCH',
                    body: {
                        full_name: this.profileForm.fullName,
                        national_id: this.profileForm.nationalId,
                        phone: this.profileForm.phone,
                        birth_date: this.profileForm.birthDate,
                        gender: this.profileForm.gender,
                        has_disability: this.profileForm.hasDisability,
                        disability_type: this.profileForm.disabilityType,
                        shelter_center_name: this.profileForm.shelterCenterName,
                        detailed_address: this.profileForm.detailedAddress,
                    },
                });

                this.authenticatedUser = response.data.user;
                this.syncProfileForm();
                this.profileStatusMessage = 'تم حفظ التعديلات بنجاح.';
            } catch (error) {
                this.profileErrors = error.errors || {};
                this.profileStatusMessage = error.message || 'تعذر حفظ التعديلات. حاول مرة أخرى.';
            } finally {
                this.isSubmitting = false;
            }
        },
        async deleteProfileData() {
            if (!window.confirm('هل تريد حذف بياناتك الشخصية القابلة للحذف؟')) {
                return;
            }

            this.isSubmitting = true;
            this.profileErrors = {};
            this.profileStatusMessage = '';

            try {
                const response = await this.apiRequest('/api/auth/profile-data', { method: 'DELETE' });

                this.authenticatedUser = response.data.user;
                this.syncProfileForm();
                this.profileStatusMessage = 'تم حذف البيانات الشخصية بنجاح.';
                this.accountPanel = 'profile';
            } catch (error) {
                this.profileStatusMessage = error.message || 'تعذر حذف البيانات. حاول مرة أخرى.';
            } finally {
                this.isSubmitting = false;
            }
        },
        async deleteAccount() {
            if (!window.confirm('هل تريد حذف الحساب نهائياً؟ لا يمكن التراجع عن هذا الإجراء.')) {
                return;
            }

            this.isSubmitting = true;

            try {
                await this.apiRequest('/api/auth/account', { method: 'DELETE' });
                this.authenticatedUser = null;
                this.currentView = 'home';
                this.csrfToken = null;
                this.authMode = 'login';
                this.loginForm.password = '';
                this.loginForm.remember = false;
                window.localStorage.removeItem('sehatna_remember_login');
                window.localStorage.removeItem('sehatna_remembered_national_id');
                this.showAuthWelcome = false;
                window.clearTimeout(this.authWelcomeTimer);
            } finally {
                this.isSubmitting = false;
            }
        },
        async logout() {
            this.isSubmitting = true;

            try {
                await this.apiRequest('/api/auth/logout', { method: 'POST' });
                this.authenticatedUser = null;
                this.currentView = 'home';
                this.csrfToken = null;
                this.authMode = 'login';
                this.loginForm.password = '';
                this.loginForm.remember = false;
                window.localStorage.removeItem('sehatna_remember_login');
                window.localStorage.removeItem('sehatna_remembered_national_id');
                this.showAuthWelcome = false;
                window.clearTimeout(this.authWelcomeTimer);
            } finally {
                this.isSubmitting = false;
            }
        },
        restoreRememberedLogin() {
            const shouldRemember = window.localStorage.getItem('sehatna_remember_login') === 'true';
            const nationalId = window.localStorage.getItem('sehatna_remembered_national_id') || '';

            this.loginForm.remember = shouldRemember;

            if (shouldRemember && nationalId) {
                this.loginForm.nationalId = nationalId;
            }
        },
        syncRememberedLogin() {
            if (!this.loginForm.remember) {
                window.localStorage.removeItem('sehatna_remember_login');
                window.localStorage.removeItem('sehatna_remembered_national_id');
                return;
            }

            window.localStorage.setItem('sehatna_remember_login', 'true');
            window.localStorage.setItem('sehatna_remembered_national_id', this.loginForm.nationalId);
        },
        hasAcceptedPrivacyPolicy() {
            return window.localStorage.getItem('privacyAccepted') === 'true'
                && window.localStorage.getItem('privacyPolicyVersion') === this.privacyPolicyVersion;
        },
        acceptPrivacyPolicy() {
            if (!this.privacyPolicyAccepted) {
                return;
            }

            window.localStorage.setItem('privacyAccepted', 'true');
            window.localStorage.setItem('privacyPolicyVersion', this.privacyPolicyVersion);
            window.localStorage.setItem('privacyAcceptedAt', new Date().toISOString());
            this.showPrivacyPolicyScreen = false;
            this.currentView = 'home';
        },
        showAuthenticatedWelcome() {
            this.showAuthWelcome = true;
            window.clearTimeout(this.authWelcomeTimer);
            this.authWelcomeTimer = window.setTimeout(() => {
                this.showAuthWelcome = false;
            }, 3000);
        },
        async ensureCsrfToken() {
            if (this.csrfToken) {
                return;
            }

            const response = await fetch('/api/csrf-token', {
                headers: { Accept: 'application/json' },
                credentials: 'include',
            });
            const payload = await response.json();
            this.csrfToken = payload.data.token;
        },
        async apiRequest(url, options = {}) {
            const method = options.method || 'GET';

            if (method !== 'GET') {
                await this.ensureCsrfToken();
            }

            const response = await fetch(url, {
                method,
                credentials: 'include',
                headers: {
                    Accept: 'application/json',
                    ...(method !== 'GET' ? { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': this.csrfToken } : {}),
                },
                body: options.body ? JSON.stringify(options.body) : undefined,
            });

            const payload = await response.json();

            if (!response.ok) {
                throw payload;
            }

            return payload;
        },
    },
};
</script>


