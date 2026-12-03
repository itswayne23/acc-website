<template>
    <section id="availability" class="dark-section">
        <div class="axom-container">
            <div class="mb-5" style="max-width: 680px;">
                <h2 class="section-heading text-white">
                    One network. Countless connections.
                </h2>
                <p class="section-subtitle mb-0" style="color: #9CA3AF;">
                    From the first fibre connection to every device at home and every team at work,
                    ACC keeps your world moving.
                </p>
            </div>

            <div class="row g-4 mb-4">
                <div
                    v-for="item in audiences"
                    :key="item.slug"
                    class="col-md-4"
                >
                    <div class="navy-card">
                        <div class="navy-icon-badge">
                            <i :class="['bi', item.icon]"></i>
                        </div>
                        <h3 class="h5 fw-bold text-white mb-2">{{ item.title }}</h3>
                        <p class="mb-0 small" style="color: #CBD5E1; line-height: 1.65;">
                            {{ item.description }}
                        </p>
                    </div>
                </div>
            </div>

            <button
                type="button"
                class="connect-banner-btn"
                @click="$emit('open-booking')"
            >
                <span>Connect with ACC</span>
                <i class="bi bi-arrow-up-right"></i>
            </button>
        </div>
    </section>
</template>

<script setup>
defineProps({
    audiences: {
        type: Array,
        required: true,
    },
});

defineEmits(['open-booking']);
</script>
