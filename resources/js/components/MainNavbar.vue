<template>
    <header class="main-navbar">
        <div class="axom-container d-flex flex-wrap justify-content-between align-items-center gap-3">
            <router-link to="/" class="d-flex align-items-center gap-3 text-decoration-none">
                <img
                    :src="appUrl('/images/acc-logo.png')"
                    alt="AXOM ISPL ACC Logo"
                    height="42"
                    class="d-block"
                />
                <div class="brand-tagline">
                    <div>INTERNET</div>
                    <div>• CABLE •</div>
                    <div>IPTV</div>
                </div>
            </router-link>

            <nav class="d-flex flex-wrap justify-content-center align-items-center gap-1 gap-lg-2" aria-label="Primary navigation">
                <router-link
                    to="/"
                    :class="['nav-link-item', { active: route.path === '/' && activeSection === 'top' }]"
                >
                    Home
                </router-link>
                <router-link
                    to="/#plans"
                    :class="['nav-link-item', { active: route.path === '/' && activeSection === 'plans' }]"
                >
                    Broadband
                </router-link>
                <router-link
                    to="/#availability"
                    :class="['nav-link-item', { active: route.path === '/' && activeSection === 'availability' }]"
                >
                    Cable TV
                </router-link>
                <router-link
                    to="/#services"
                    :class="['nav-link-item', { active: route.path === '/' && activeSection === 'services' }]"
                >
                    IPTV
                </router-link>
                <router-link
                    to="/about-us"
                    :class="['nav-link-item', { active: route.path === '/about-us' }]"
                >
                    About Us
                </router-link>
                <router-link
                    to="/#services"
                    class="nav-link-item"
                >
                    Services
                </router-link>
                <router-link
                    to="/plans-packages"
                    :class="['nav-link-item', { active: route.path === '/plans-packages' }]"
                >
                    Plans &amp; Packages
                </router-link>
            </nav>

            <div class="d-flex justify-content-center">
                <button
                    type="button"
                    class="btn-acc-primary"
                    @click="$emit('open-booking')"
                >
                    <span>Book Now!</span>
                    <i class="bi bi-arrow-up-right"></i>
                </button>
            </div>
        </div>
    </header>
</template>

<script setup>
import { onMounted, onUnmounted, ref } from 'vue';
import { useRoute } from 'vue-router';
import { appUrl } from '../utils/url';

defineEmits(['open-booking']);

const route = useRoute();
const activeSection = ref('top');
const sectionIds = ['top', 'services', 'plans', 'availability', 'about'];

function updateActiveSection() {
    if (route.path !== '/') return;
    const scrollPos = window.scrollY + 130;
    let current = 'top';
    for (const id of sectionIds) {
        const el = document.getElementById(id);
        if (el && el.offsetTop <= scrollPos) {
            current = id;
        }
    }
    activeSection.value = current;
}

onMounted(() => {
    window.addEventListener('scroll', updateActiveSection, { passive: true });
    updateActiveSection();
});

onUnmounted(() => {
    window.removeEventListener('scroll', updateActiveSection);
});
</script>
