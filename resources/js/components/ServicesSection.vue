<template>
    <section id="services" class="dark-section">
        <div class="axom-container">
            <div class="mb-5" style="max-width: 680px;">
                <div class="section-eyebrow">SERVICES BUILT AROUND YOU</div>
                <h2 class="section-heading text-white">
                    Everything you need to stay connected.
                </h2>
                <p class="section-subtitle mb-0" style="color: #9CA3AF;">
                    From fast home fibre to dedicated business connectivity and entertainment,
                    explore the services that keep your world moving.
                </p>
            </div>

            <div class="row g-4">
                <div
                    v-for="service in services"
                    :key="service.slug"
                    class="col-md-6 col-lg-4"
                >
                    <div class="dark-card">
                        <div class="service-icon-badge">
                            <i :class="['bi', service.icon]"></i>
                        </div>
                        <h3 class="h5 fw-bold text-white mb-2">{{ service.title }}</h3>
                        <p class="mb-0 small" style="color: #9CA3AF; line-height: 1.65;">
                            {{ service.description }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
defineProps({
    services: {
        type: Array,
        required: true,
    },
});
</script>
