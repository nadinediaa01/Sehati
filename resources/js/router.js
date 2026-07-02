import { createRouter, createWebHashHistory } from 'vue-router';
import MhmCalendarPage from './MhmCalendarPage.vue';
import MhmChallengesPage from './MhmChallengesPage.vue';
import MhmHub from './MhmHub.vue';
import MhmJourneyPage from './MhmJourneyPage.vue';
import MhmKnowBodyPage from './MhmKnowBodyPage.vue';
import MhmQuizPage from './MhmQuizPage.vue';
import MhmSelfCarePage from './MhmSelfCarePage.vue';

const routes = [
    { path: '/', redirect: '/mhm' },
    { path: '/mhm', name: 'mhm-hub', component: MhmHub },
    { path: '/mhm/calendar', name: 'mhm-calendar', component: MhmCalendarPage },
    { path: '/mhm/know-body', name: 'mhm-know-body', component: MhmKnowBodyPage },
    { path: '/mhm/self-care', name: 'mhm-self-care', component: MhmSelfCarePage },
    { path: '/mhm/challenges', name: 'mhm-challenges', component: MhmChallengesPage },
    { path: '/mhm/quiz', name: 'mhm-quiz', component: MhmQuizPage },
    { path: '/mhm/journey', name: 'mhm-journey', component: MhmJourneyPage },
];

const router = createRouter({
    history: createWebHashHistory(),
    routes,
});

export default router;
