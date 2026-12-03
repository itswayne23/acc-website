<template>
    <section id="plans" class="plans-section">
        <div class="axom-container">
            <div class="text-center mx-auto mb-5" style="max-width: 740px;">
                <div class="section-eyebrow">BROADBAND PLANS &amp; PACKAGES</div>
                <h2 class="section-heading" style="color: #111827;">
                    Pick your pace. Own your connection.
                </h2>
                <p class="section-subtitle mb-4" style="color: #64748B;">
                    Compare one-time activation offers, monthly broadband plans and 6+1-month packages.
                    Find the speed and validity that fit your home or business.
                </p>

                <div class="d-flex flex-wrap justify-content-center align-items-center gap-3">
                    <div class="d-inline-flex flex-wrap justify-content-center gap-2 bg-white p-1 rounded-pill border">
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

                    <select
                        v-model="sortBy"
                        class="form-select form-select-sm rounded-pill px-3 py-2 bg-white"
                        style="width: auto; font-size: 13px;"
                        aria-label="Sort broadband plans"
                    >
                        <option value="default">Sort: Recommended</option>
                        <option value="speed_desc">Speed: High to Low</option>
                        <option value="price_asc">Price: Low to High</option>
                        <option value="price_desc">Price: High to Low</option>
                    </select>
                </div>
            </div>

            <div class="row g-4">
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
                            <h3
                                class="h5 fw-bold mb-3"
                                :class="plan.is_popular ? 'text-white' : 'text-dark'"
                            >
                                {{ plan.name }}
                            </h3>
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
                            @click="$emit('choose-plan', plan)"
                        >
                            <span>Choose plan</span>
                            <i v-if="plan.is_popular" class="bi bi-arrow-up-right ms-1"></i>
                        </button>
                    </div>
                </div>
            </div>

            <p class="text-center small mx-auto mt-5 mb-4" style="max-width: 680px; color: #64748B;">
                Plan names, speeds, prices and validity are indicative of the currently displayed packages.
                Check the latest offers, terms and availability before subscribing.
            </p>

            <div class="text-center">
                <router-link
                    to="/plans-packages"
                    class="btn-acc-primary px-4 py-3"
                >
                    <span>View all packages</span>
                </router-link>
            </div>
        </div>
    </section>
</template>

<script setup>
import { computed, ref } from 'vue';

const props = defineProps({
    plans: {
        type: Array,
        required: true,
    },
    plansUrl: {
        type: String,
        default: 'https://axom.co.in/plans-packages/',
    },
});

defineEmits(['choose-plan']);

const activeCategory = ref('all');
const sortBy = ref('default');

const tabs = [
    { label: 'All Plans', value: 'all' },
    { label: 'Activation', value: 'activation' },
    { label: 'Monthly', value: 'monthly' },
    { label: '6 + 1 Months', value: 'semi_annual' },
];

const filteredPlans = computed(() => {
    const base = activeCategory.value === 'all'
        ? [...props.plans]
        : props.plans.filter((p) => p.category === activeCategory.value);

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
</script>
