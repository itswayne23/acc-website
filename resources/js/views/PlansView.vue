<template>
    <div>
        <TopUtilityBar :contact="siteData.contact" @open-booking="openBooking(null)" />
        <MainNavbar @open-booking="openBooking(null)" />

        <main>
            <!-- Hero Banner -->
            <section class="hero-section py-5">
                <div class="axom-container py-3">
                    <div class="section-eyebrow text-white-50 mb-2" style="color: #FFE7E8 !important;">
                        BROADBAND PLANS &amp; PACKAGES
                    </div>
                    <h1 class="hero-title mb-3">Plans &amp; Packages</h1>
                    <p class="hero-lead mb-4" style="max-width: 680px;">
                        Discover the perfect broadband solution for your home or business — compare one-time activation schemes, monthly unlimited/FUP plans, and 6+1-month packages.
                    </p>
                    <div class="d-flex flex-wrap gap-3 small fw-semibold" style="color: #FFE7E8;">
                        <span><i class="bi bi-lightning-charge-fill me-1"></i>Lightning-Fast Speeds</span>
                        <span>&bull;</span>
                        <span><i class="bi bi-shield-check me-1"></i>100% Uptime Focus</span>
                        <span>&bull;</span>
                        <span><i class="bi bi-headset me-1"></i>24/7 Support</span>
                        <span>&bull;</span>
                        <span><i class="bi bi-credit-card me-1"></i>Simply Pay Online</span>
                    </div>
                </div>
            </section>

            <!-- Filter + Cards + Comparison Table -->
            <section class="plans-section">
                <div class="axom-container">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                        <div class="d-inline-flex flex-wrap gap-2 bg-white p-1 rounded-pill border">
                            <button
                                v-for="tab in tabs"
                                :key="tab.value"
                                type="button"
                                class="btn btn-sm rounded-pill px-3 py-1 fw-medium"
                                :class="activeCategory === tab.value ? 'btn-filter-active' : 'btn-light text-secondary border-0'"
                                @click="activeCategory = tab.value"
                            >
                                {{ tab.label }}
                            </button>
                        </div>

                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <input
                                v-model.trim="searchQuery"
                                type="search"
                                class="form-control form-control-sm rounded-pill px-3"
                                style="width: 210px;"
                                placeholder="Search plan or speed..."
                                aria-label="Search plans"
                            />
                            <select
                                v-model="sortBy"
                                class="form-select form-select-sm rounded-pill px-3 bg-white"
                                style="width: auto; font-size: 13px;"
                                aria-label="Sort plans"
                            >
                                <option value="default">Sort: Recommended</option>
                                <option value="speed_desc">Speed: High to Low</option>
                                <option value="price_asc">Price: Low to High</option>
                                <option value="price_desc">Price: High to Low</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-4 mb-5">
                        <div
                            v-for="plan in filteredPlans"
                            :key="plan.id || plan.slug"
                            class="col-md-6 col-lg-4"
                        >
                            <div :class="['plan-card', { 'plan-card-popular': plan.is_popular }]">
                                <div>
                                    <span v-if="plan.badge_text" class="popular-badge">
                                        {{ plan.badge_text }}
                                    </span>
                                    <h2
                                        class="h5 fw-bold mb-3"
                                        :class="plan.is_popular ? 'text-white' : 'text-dark'"
                                    >
                                        {{ plan.name }}
                                    </h2>
                                    <div class="d-flex align-items-baseline gap-2">
                                        <span class="plan-price">₹{{ plan.price }}</span>
                                        <span
                                            class="plan-billing"
                                            :style="{ color: plan.is_popular ? 'rgba(255,255,255,0.88)' : '#64748B' }"
                                        >
                                            {{ plan.billing_cycle }}
                                        </span>
                                    </div>
                                    <div class="plan-speed">{{ plan.speed_label }}</div>
                                    <div class="plan-validity">{{ plan.validity }}</div>
                                </div>

                                <button
                                    type="button"
                                    :class="plan.is_popular ? 'btn-plan-white' : 'btn-plan-outline'"
                                    @click="openBooking(plan)"
                                >
                                    <span>Choose plan</span>
                                    <i v-if="plan.is_popular" class="bi bi-arrow-up-right ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Full Comparison Table -->
                    <div class="card border-0 rounded-4 shadow-sm overflow-hidden mb-5">
                        <div class="card-header bg-white border-bottom px-4 py-3">
                            <h3 class="h5 fw-bold mb-0">Complete Package Comparison</h3>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light small text-uppercase text-muted">
                                    <tr>
                                        <th class="px-4 py-3">Plan</th>
                                        <th class="py-3">Type</th>
                                        <th class="py-3">Speed / Data</th>
                                        <th class="py-3">Validity</th>
                                        <th class="py-3">Price</th>
                                        <th class="px-4 py-3 text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="plan in filteredPlans" :key="`row-${plan.slug}`">
                                        <td class="px-4 py-3 fw-semibold">
                                            {{ plan.name }}
                                            <span v-if="plan.is_popular" class="badge bg-danger ms-1">Popular</span>
                                        </td>
                                        <td class="py-3 small text-muted text-capitalize">
                                            {{ plan.category.replace('_', ' ') }}
                                        </td>
                                        <td class="py-3 small fw-semibold" style="color: var(--acc-red);">
                                            {{ plan.speed_label }}
                                        </td>
                                        <td class="py-3 small text-muted">{{ plan.validity }}</td>
                                        <td class="py-3 fw-bold">
                                            ₹{{ plan.price }}
                                            <span class="small fw-normal text-muted">{{ plan.billing_cycle }}</span>
                                        </td>
                                        <td class="px-4 py-3 text-end">
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-outline-danger rounded-pill px-3"
                                                @click="openBooking(plan)"
                                            >
                                                Book
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- IPTV & Enterprise Callout -->
                    <div class="card border-0 rounded-4 p-4 text-white" style="background-color: var(--acc-navy);">
                        <div class="row g-3 align-items-center">
                            <div class="col-lg-8">
                                <div class="small fw-bold text-uppercase mb-1" style="color: var(--acc-red-coral); letter-spacing: 0.1em;">
                                    IPTV &amp; ENTERPRISE LEASED LINE
                                </div>
                                <h3 class="h5 fw-bold mb-1">Looking for IPTV or Dedicated Business Connectivity?</h3>
                                <p class="small mb-0" style="color: #CBD5E1;">
                                    IPTV Enquiries: {{ siteData.contact.iptv_phones }} &bull; Broadband &amp; Corporate Support: {{ siteData.contact.phones }}
                                </p>
                            </div>
                            <div class="col-lg-4 text-lg-end">
                                <button type="button" class="btn-acc-primary" @click="openBooking(null)">
                                    <span>Request Custom Quote</span>
                                    <i class="bi bi-arrow-up-right"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <SiteFooter :contact="siteData.contact" @open-policy="openPolicy" />

        <BookingModal
            :visible="bookingVisible"
            :selected-plan="selectedPlan"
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
import { computed, onMounted, ref } from 'vue';
import TopUtilityBar from '../components/TopUtilityBar.vue';
import MainNavbar from '../components/MainNavbar.vue';
import SiteFooter from '../components/SiteFooter.vue';
import BookingModal from '../components/BookingModal.vue';
import PolicyModal from '../components/PolicyModal.vue';
import { useSiteData } from '../composables/useSiteData';

const { siteData, loadSiteData } = useSiteData();

const activeCategory = ref('all');
const sortBy = ref('default');
const searchQuery = ref('');
const bookingVisible = ref(false);
const selectedPlan = ref(null);
const policyVisible = ref(false);
const policyType = ref('privacy');

const tabs = [
    { label: 'All Plans', value: 'all' },
    { label: 'Activation', value: 'activation' },
    { label: 'Monthly', value: 'monthly' },
    { label: '6 + 1 Months', value: 'semi_annual' },
];

const filteredPlans = computed(() => {
    let base = activeCategory.value === 'all'
        ? [...siteData.plans]
        : siteData.plans.filter((p) => p.category === activeCategory.value);

    if (searchQuery.value) {
        const q = searchQuery.value.toLowerCase();
        base = base.filter(
            (p) =>
                p.name.toLowerCase().includes(q) ||
                p.speed_label.toLowerCase().includes(q) ||
                String(p.price).includes(q)
        );
    }

    if (sortBy.value === 'speed_desc') {
        return base.sort((a, b) => (b.speed_mbps || 0) - (a.speed_mbps || 0));
    }
    if (sortBy.value === 'price_asc') {
        return base.sort((a, b) => a.price - b.price);
    }
    if (sortBy.value === 'price_desc') {
        return base.sort((a, b) => b.price - a.price);
    }
    return base;
});

function openBooking(plan = null) {
    selectedPlan.value = plan;
    bookingVisible.value = true;
}

function openPolicy(type) {
    policyType.value = type;
    policyVisible.value = true;
}

onMounted(loadSiteData);
</script>
