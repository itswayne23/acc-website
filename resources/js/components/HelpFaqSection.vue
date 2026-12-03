<template>
    <section id="support" class="plans-section">
        <div class="axom-container">
            <div class="row g-5 align-items-start">
                <div class="col-lg-5">
                    <div class="section-eyebrow">HELP &amp; SUPPORT</div>
                    <h2 class="section-heading" style="color: #111827;">
                        Round-the-clock support, right here in Assam.
                    </h2>
                    <p class="section-subtitle mb-4" style="color: #64748B;">
                        Need help with broadband activation, IPTV enquiries, or billing? Reach our 24/7 support desk or Nodal Officer directly.
                    </p>

                    <div class="card border-0 rounded-4 shadow-sm p-4 bg-white">
                        <div class="mb-3">
                            <div class="small fw-bold text-uppercase" style="color: var(--acc-red); letter-spacing: 0.08em;">
                                24/7 Broadband &amp; Support
                            </div>
                            <div class="fw-semibold text-dark mt-1">{{ contact.phones }}</div>
                        </div>
                        <div class="mb-3">
                            <div class="small fw-bold text-uppercase" style="color: var(--acc-red); letter-spacing: 0.08em;">
                                IPTV Enquiries
                            </div>
                            <div class="fw-semibold text-dark mt-1">{{ contact.iptv_phones }}</div>
                        </div>
                        <div v-if="contact.nodal_officer">
                            <div class="small fw-bold text-uppercase" style="color: var(--acc-red); letter-spacing: 0.08em;">
                                Nodal Officer
                            </div>
                            <div class="small text-dark mt-1">
                                <strong>{{ contact.nodal_officer.name }}</strong> &bull;
                                <a :href="`mailto:${contact.nodal_officer.email}`" class="text-decoration-none">
                                    {{ contact.nodal_officer.email }}
                                </a>
                                <div class="text-muted">{{ contact.nodal_officer.phone }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="accordion" id="axomFaqAccordion">
                        <div
                            v-for="(faq, idx) in faqs"
                            :key="idx"
                            class="accordion-item border rounded-4 mb-3 overflow-hidden bg-white"
                        >
                            <h3 class="accordion-header">
                                <button
                                    class="accordion-button fw-semibold"
                                    :class="{ collapsed: openIndex !== idx }"
                                    type="button"
                                    @click="toggle(idx)"
                                >
                                    {{ faq.q }}
                                </button>
                            </h3>
                            <div
                                class="accordion-collapse collapse"
                                :class="{ show: openIndex === idx }"
                            >
                                <div class="accordion-body small text-secondary" style="line-height: 1.65;">
                                    {{ faq.a }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
import { ref } from 'vue';

defineProps({
    faqs: {
        type: Array,
        required: true,
    },
    contact: {
        type: Object,
        required: true,
    },
});

const openIndex = ref(0);

function toggle(idx) {
    openIndex.value = openIndex.value === idx ? -1 : idx;
}
</script>
