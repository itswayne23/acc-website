<template>
    <section id="top" class="hero-section">
        <div class="axom-container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <h1 class="hero-title">
                        Innovation that keeps Assam connected.
                    </h1>
                    <p class="hero-lead">
                        From high-speed fibre broadband to IPTV and enterprise connectivity,
                        discover smarter ways to live, work and stream with AXOM.
                    </p>
                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <button
                            type="button"
                            class="btn-hero-white"
                            @click="$emit('open-booking')"
                        >
                            <span>Book Now!</span>
                            <i class="bi bi-arrow-up-right"></i>
                        </button>
                        <a href="#services" class="btn-hero-outline">
                            Explore Services
                        </a>
                    </div>
                    <p class="hero-capabilities mb-0">
                        Fibre broadband &bull; IPTV &bull; Digital HD cable &bull; Enterprise connectivity
                    </p>
                </div>

                <div class="col-lg-6">
                    <div class="hero-visual-card">
                        <img
                            :src="appUrl('/images/hero-network.png')"
                            alt="AXOM Connected Media & Fibre Network"
                            class="img-fluid rounded-4 w-100 d-block"
                        />
                        <div class="hero-visual-caption">
                            <div class="fw-bold fs-6 mb-1">Built for what’s next.</div>
                            <div class="small text-white-50" style="color: #FFE7E8 !important;">
                                One connected experience, across Assam.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
import { appUrl } from '../utils/url';

defineEmits(['open-booking']);
</script>
