export const mhmImagePath = '/assets/images/mhm.png';

export const phases = [
    { icon: '🩸', label: 'أيام الدورة', position: 'right-0 top-6 sm:right-10' },
    { icon: '🌫️', label: 'أيام ما قبل الدورة', position: 'left-0 top-12 sm:left-8' },
    { icon: '🌸', label: 'مرحلة التبويض', position: 'right-2 bottom-14 sm:right-16' },
    { icon: '🤍', label: 'أيام طبيعية', position: 'left-3 bottom-8 sm:left-16' },
];

export const quickLinks = [
    { title: 'تقويم الدورة', description: 'تابعي أيامك ومراحل دورتك', icon: '📅', to: '/mhm/calendar' },
    { title: 'اعرفي جسمك', description: 'معلومات بسيطة وواضحة', icon: '🌸', to: '/mhm/know-body' },
    { title: 'كيف أعتني بنفسي؟', description: 'نصائح يومية للعناية', icon: '🧼', to: '/mhm/self-care' },
    { title: 'تحديات الأسبوع', description: 'اكسبِي نقاطًا بخطوات صحية', icon: '🎯', to: '/mhm/challenges' },
    { title: 'خرافة أم حقيقة؟', description: 'اختبري معلوماتك بهدوء', icon: '🧠', to: '/mhm/quiz' },
    { title: 'رحلتي الصحية', description: 'تقدّمك وأوسمتك', icon: '⭐', to: '/mhm/journey' },
];

export const legendItems = [
    { icon: '🩸', title: 'أيام الدورة', description: 'تظهر باللون الوردي مع رمز قطرة دم', color: 'bg-[#ffd9e1]' },
    { icon: '🌫️', title: 'أيام ما قبل الدورة', description: 'تظهر باللون الرمادي', color: 'bg-[#edf0f3]' },
    { icon: '🌸', title: 'مرحلة التبويض', description: 'تظهر برمز وردة', color: 'bg-[#ffe8f1]' },
    { icon: '🤍', title: 'أيام طبيعية', description: 'تظهر باللون الأبيض', color: 'bg-white' },
];

export const weekDays = ['س', 'ح', 'ن', 'ث', 'ر', 'خ', 'ج'];

export const calendarDays = Array.from({ length: 31 }, (_, index) => {
    const day = index + 1;
    let type = 'normal';

    if ([1, 2, 3, 4, 5].includes(day)) {
        type = 'period';
    }

    if ([9, 10, 11].includes(day)) {
        type = 'pre';
    }

    if (day === 12) {
        type = 'ovulation';
    }

    return {
        day,
        type,
        current: day === 12,
    };
});

export const infoCards = [
    {
        icon: '🩸',
        title: 'ما هي الدورة الشهرية؟',
        description: 'الدورة الشهرية عملية طبيعية تحدث نتيجة تغيرات هرمونية في جسم المرأة.',
    },
    {
        icon: '📅',
        title: 'كم تستمر طبيعيًا؟',
        description: 'غالبًا تستمر من 3 إلى 7 أيام وقد تختلف من شخص لآخر.',
    },
    {
        icon: '🌸',
        title: 'ماذا يحدث للجسم؟',
        description: 'تحدث تغيرات هرمونية قد تؤثر على المزاج والطاقة والشهية.',
    },
    {
        icon: '🩺',
        title: 'متى أراجع مختص؟',
        description: 'عند وجود ألم شديد أو نزيف غزير أو دوخة مستمرة أو عدم انتظام واضح.',
    },
    {
        icon: '💬',
        title: 'علامات قد تلاحظينها أثناء الدورة',
        description: 'ألم أسفل البطن، تغير المزاج، انتفاخ بسيط، تعب عام، زيادة الشهية.',
    },
];

export const careTips = [
    { icon: '🧼', title: 'النظافة الشخصية', description: 'اغسلي يديكِ قبل وبعد تغيير الفوطة.' },
    { icon: '💧', title: 'شرب الماء', description: 'حافظي على شرب 6–8 أكواب ماء يوميًا.' },
    { icon: '🩹', title: 'تغيير الفوط بانتظام', description: 'يفضل تغيير الفوطة كل عدة ساعات حسب الحاجة.' },
    { icon: '🧘', title: 'تقليل الألم', description: 'الكمادات الدافئة تساعد على تخفيف التشنجات.' },
    { icon: '🛌', title: 'الراحة والنوم', description: 'النوم الجيد يساعد الجسم على الراحة والتعافي.' },
];

export const challenges = [
    { icon: '💧', title: 'اشربي 6–8 أكواب ماء يوميًا', points: 10, completed: true },
    { icon: '🧼', title: 'تابعي نظافتك اليوم', points: 10, completed: true },
    { icon: '🧠', title: 'اكتبي شعورك اليوم', points: 10, completed: true },
    { icon: '🚶', title: 'امشي 10 دقائق', points: 10, completed: true },
    { icon: '☕', title: 'اشربي مشروبًا دافئًا', points: 10, completed: true },
];

export const quizQuestions = [
    {
        question: 'الدورة الشهرية لازم تكون مؤلمة جدًا دائمًا',
        options: ['خرافة', 'حقيقة'],
        correctAnswer: 'خرافة',
        explanation: 'ليس من الطبيعي أن تكون الدورة مؤلمة جدًا دائمًا. الألم الشديد الذي يمنعك من ممارسة حياتك اليومية يحتاج استشارة صحية.',
    },
    {
        question: 'ممنوع الاستحمام أثناء الدورة الشهرية',
        options: ['خرافة', 'حقيقة'],
        correctAnswer: 'خرافة',
        explanation: 'الاستحمام أثناء الدورة آمن ومفيد، ويساعد على الشعور بالنظافة والراحة وتقليل بعض التشنجات. استخدمي ماءً بدرجة حرارة مريحة واهتمي بتغيير الفوطة بانتظام.',
    },
];

export const journeyStats = [
    { label: 'عدد التحديات المكتملة', value: '5', icon: '🎯' },
    { label: 'عدد الأيام المسجلة', value: '12', icon: '📅' },
    { label: 'عدد الاختبارات المجتازة', value: '2', icon: '🧠' },
    { label: 'إجمالي النقاط', value: '50', icon: '⭐' },
    { label: 'الأوسمة المكتسبة', value: '3', icon: '🏅' },
];

export const journeyBadges = [
    '🏅 خبيرة العناية بالنفس',
    '💧 بطلة شرب الماء',
    '🧠 مكتشفة الحقائق',
];
