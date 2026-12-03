import { createRouter, createWebHistory } from 'vue-router';
import HomeView from '../views/HomeView.vue';
import AboutUsView from '../views/AboutUsView.vue';
import PlansView from '../views/PlansView.vue';
import AdminInquiriesView from '../views/AdminInquiriesView.vue';

const router = createRouter({
    history: createWebHistory(window.__AXOM_BASE_PATH__ || '/'),
    routes: [
        {
            path: '/',
            name: 'home',
            component: HomeView,
        },
        {
            path: '/about-us',
            name: 'about',
            component: AboutUsView,
        },
        {
            path: '/plans-packages',
            name: 'plans',
            component: PlansView,
        },
        {
            path: '/admin/inquiries',
            name: 'admin.inquiries',
            component: AdminInquiriesView,
        },
        {
            path: '/:pathMatch(.*)*',
            redirect: '/',
        },
    ],
    scrollBehavior(to) {
        if (to.hash) {
            return { el: to.hash, behavior: 'smooth' };
        }
        return { top: 0 };
    },
});

export default router;
