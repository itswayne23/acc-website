<template>
    <div>
        <TopUtilityBar :contact="siteData.contact" @open-booking="bookingVisible = true" />
        <MainNavbar @open-booking="bookingVisible = true" />

        <main>
            <!-- Hero Banner -->
            <section class="hero-section py-5">
                <div class="axom-container py-3">
                    <div class="section-eyebrow text-white-50 mb-2" style="color: #FFE7E8 !important;">
                        AXOM COMMUNICATION &amp; CABLE
                    </div>
                    <h1 class="hero-title mb-3">About Us</h1>
                    <p class="hero-lead mb-0" style="max-width: 680px;">
                        {{ siteData.about.headline }}
                    </p>
                </div>
            </section>

            <!-- Company Overview & Stats -->
            <section class="dark-section">
                <div class="axom-container">
                    <div class="row g-5 align-items-center mb-5">
                        <div class="col-lg-7">
                            <div class="section-eyebrow">WHO WE ARE</div>
                            <h2 class="section-heading text-white">
                                DoT-Licensed ICT &amp; Internet Service Provider
                            </h2>
                            <p class="section-subtitle mb-3" style="color: #D1D5DB;">
                                {{ siteData.about.summary }}
                            </p>
                            <p class="mb-0 small" style="color: #9CA3AF; line-height: 1.7;">
                                AXOM ISPL has been serving homes and businesses across Assam with robust growth and dependable local support from our headquarters in Ulubari, Guwahati.
                            </p>
                        </div>
                        <div class="col-lg-5">
                            <div class="row g-3">
                                <div
                                    v-for="stat in siteData.about.stats"
                                    :key="stat.label"
                                    class="col-6"
                                >
                                    <div class="dark-card text-center py-4">
                                        <div class="fw-extrabold text-white mb-1" style="font-size: 32px; letter-spacing: -0.03em;">
                                            {{ stat.value }}
                                        </div>
                                        <div class="small fw-medium" style="color: #9CA3AF;">
                                            {{ stat.label }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Vision / Mission / Motto -->
                    <div class="row g-4 mb-5">
                        <div
                            v-for="pillar in siteData.about.pillars"
                            :key="pillar.title"
                            class="col-md-4"
                        >
                            <div class="navy-card">
                                <div class="small fw-bold text-uppercase mb-2" style="color: var(--acc-red-coral); letter-spacing: 0.1em;">
                                    {{ pillar.title }}
                                </div>
                                <p class="mb-0 small" style="color: #CBD5E1; line-height: 1.7;">
                                    {{ pillar.body }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Leadership & Associated Brands -->
                    <div class="dark-card mb-5">
                        <div class="row g-4 align-items-center">
                            <div v-if="siteData.about.founder" class="col-lg-4">
                                <div class="small fw-bold text-uppercase mb-1" style="color: var(--acc-red); letter-spacing: 0.1em;">
                                    LEADERSHIP
                                </div>
                                <div class="h4 fw-bold text-white mb-1">{{ siteData.about.founder.name }}</div>
                                <div class="small" style="color: #9CA3AF;">{{ siteData.about.founder.role }}, AXOM ISPL</div>
                            </div>
                            <div v-if="siteData.about.partners" class="col-lg-8">
                                <div class="small fw-bold text-uppercase mb-2" style="color: #9CA3AF; letter-spacing: 0.1em;">
                                    AXOM GROUP &amp; ASSOCIATED ENTITIES
                                </div>
                                <div class="d-flex flex-wrap gap-2">
                                    <span
                                        v-for="partner in siteData.about.partners"
                                        :key="partner"
                                        class="badge rounded-pill px-3 py-2 fw-medium"
                                        style="background-color: rgba(255, 255, 255, 0.06); color: #E5E7EB; border: 1px solid rgba(255, 255, 255, 0.1);"
                                    >
                                        {{ partner }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button
                        type="button"
                        class="connect-banner-btn"
                        @click="bookingVisible = true"
                    >
                        <span>Connect with ACC</span>
                        <i class="bi bi-arrow-up-right"></i>
                    </button>
                </div>
            </section>
        </main>

        <SiteFooter :contact="siteData.contact" @open-policy="openPolicy" />

        <BookingModal
            :visible="bookingVisible"
            :selected-plan="null"
            :plans="siteData.plans"
            @close="bookingVisible = false"
        />

        <PolicyModal
            :visible="policyVisible"
            :policy-type="policyType"
            @close="policyVisible = false"
        />
    </div>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import TopUtilityBar from '../components/TopUtilityBar.vue';
import MainNavbar from '../components/MainNavbar.vue';
import SiteFooter from '../components/SiteFooter.vue';
import BookingModal from '../components/BookingModal.vue';
import PolicyModal from '../components/PolicyModal.vue';
import { useSiteData } from '../composables/useSiteData';

const { siteData, loadSiteData } = useSiteData();

const bookingVisible = ref(false);
const policyVisible = ref(false);
const policyType = ref('privacy');

function openPolicy(type) {
    policyType.value = type;
    policyVisible.value = true;
}

onMounted(loadSiteData);
</script>
