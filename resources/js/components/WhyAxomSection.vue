<template>
    <section id="about" class="dark-section pt-0">
        <div class="axom-container">
            <div class="mb-5" style="max-width: 780px;">
                <div class="section-eyebrow">ABOUT AXOM ISPL &amp; THE AXOM DIFFERENCE</div>
                <h2 class="section-heading text-white">
                    {{ about.headline }}
                </h2>
                <p class="section-subtitle mb-0" style="color: #9CA3AF;">
                    {{ about.summary }}
                </p>
            </div>

            <!-- Stats Counters -->
            <div v-if="about.stats" class="row g-3 mb-5">
                <div
                    v-for="stat in about.stats"
                    :key="stat.label"
                    class="col-6 col-md-3"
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

            <!-- Vision / Mission / Motto -->
            <div v-if="about.pillars" class="row g-4 mb-5">
                <div
                    v-for="pillar in about.pillars"
                    :key="pillar.title"
                    class="col-md-4"
                >
                    <div class="navy-card">
                        <div class="small fw-bold text-uppercase mb-2" style="color: var(--acc-red-coral); letter-spacing: 0.1em;">
                            {{ pillar.title }}
                        </div>
                        <p class="mb-0 small" style="color: #CBD5E1; line-height: 1.65;">
                            {{ pillar.body }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- The AXOM Difference -->
            <div class="row g-4 mb-5">
                <div
                    v-for="item in differences"
                    :key="item.slug"
                    class="col-md-4"
                >
                    <div class="dark-card">
                        <div class="mb-3" style="color: var(--acc-red); font-size: 24px;">
                            <i :class="['bi', item.icon]"></i>
                        </div>
                        <h3 class="h5 fw-bold text-white mb-2">{{ item.title }}</h3>
                        <p class="mb-0 small" style="color: #9CA3AF; line-height: 1.65;">
                            {{ item.description }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Leadership & Group Entities -->
            <div v-if="about.founder || about.partners" class="dark-card">
                <div class="row g-4 align-items-center">
                    <div v-if="about.founder" class="col-lg-4">
                        <div class="small fw-bold text-uppercase mb-1" style="color: var(--acc-red); letter-spacing: 0.1em;">
                            LEADERSHIP
                        </div>
                        <div class="h5 fw-bold text-white mb-0">{{ about.founder.name }}</div>
                        <div class="small" style="color: #9CA3AF;">{{ about.founder.role }}, AXOM ISPL</div>
                    </div>
                    <div v-if="about.partners" class="col-lg-8">
                        <div class="small fw-bold text-uppercase mb-2" style="color: #9CA3AF; letter-spacing: 0.1em;">
                            AXOM GROUP &amp; ASSOCIATED BRANDS
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <span
                                v-for="partner in about.partners"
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
        </div>
    </section>
</template>

<script setup>
defineProps({
    differences: {
        type: Array,
        required: true,
    },
    about: {
        type: Object,
        required: true,
    },
});
</script>
