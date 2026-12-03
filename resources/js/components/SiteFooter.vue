<template>
    <footer class="site-footer">
        <div class="axom-container">
            <div class="row g-5">
                <div class="col-lg-4">
                    <p class="small mb-4" style="color: #D1D5DB; max-width: 300px; line-height: 1.65;">
                        Axom Communication &amp; Cable (AXOM ISPL) — DoT-licensed internet, IPTV, and digital cable solutions for homes and businesses.
                    </p>
                    <img
                        :src="appUrl('/images/acc-logo.png')"
                        alt="AXOM ISPL ACC"
                        height="44"
                        class="d-block"
                    />
                </div>

                <div class="col-6 col-md-4 col-lg-2">
                    <div class="footer-heading">SERVICES</div>
                    <a href="#plans" class="footer-link">Broadband</a>
                    <a href="#services" class="footer-link">IPTV</a>
                    <a href="#availability" class="footer-link">Digital cable TV</a>
                    <a href="#support" class="footer-link">24/7 Support</a>
                </div>

                <div class="col-6 col-md-4 col-lg-2">
                    <div class="footer-heading">COMPANY</div>
                    <router-link to="/about-us" class="footer-link">About AXOM</router-link>
                    <router-link to="/plans-packages" class="footer-link">Plans &amp; packages</router-link>
                    <button type="button" class="footer-link btn btn-link p-0 text-start border-0" @click="$emit('open-policy', 'privacy')">
                        Privacy policy
                    </button>
                    <button type="button" class="footer-link btn btn-link p-0 text-start border-0" @click="$emit('open-policy', 'refund')">
                        Refund policy
                    </button>
                    <router-link to="/admin/inquiries" class="footer-link">
                        Staff portal
                    </router-link>
                </div>

                <div class="col-md-4 col-lg-4">
                    <div class="footer-heading">GET IN TOUCH</div>
                    <p class="small mb-2" style="color: #D1D5DB; line-height: 1.65;">
                        {{ contact.address }}
                    </p>
                    <a :href="`mailto:${contact.email}`" class="footer-link fw-semibold text-white">
                        {{ contact.email }}
                    </a>
                    <div v-if="contact.nodal_officer" class="small mt-3" style="color: #9CA3AF;">
                        Nodal Officer: {{ contact.nodal_officer.name }} ({{ contact.nodal_officer.email }})
                    </div>
                </div>
            </div>

            <div class="footer-legal d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>&copy; 2026 AXOM ISPL. All rights reserved.</div>
                <div>Connectivity without limits.</div>
            </div>
        </div>
    </footer>
</template>

<script setup>
import { appUrl } from '../utils/url';

defineProps({
    contact: {
        type: Object,
        required: true,
    },
});

defineEmits(['open-policy']);
</script>
