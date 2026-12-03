<template>
    <div>
        <TopUtilityBar :contact="siteData.contact" @open-booking="openBooking(null)" />
        <MainNavbar @open-booking="openBooking(null)" />
        <main>
            <HeroSection @open-booking="openBooking(null)" />
            <ServicesSection :services="siteData.services" />
            <PlansSection
                :plans="siteData.plans"
                :plans-url="siteData.contact.plans_url"
                @choose-plan="openBooking"
            />
            <AvailabilitySection
                :audiences="siteData.audiences"
                @open-booking="openBooking(null)"
            />
            <WhyAxomSection
                :differences="siteData.differences"
                :about="siteData.about"
            />
            <HelpFaqSection
                :faqs="siteData.faqs"
                :contact="siteData.contact"
            />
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
import { onMounted, ref } from 'vue';
import TopUtilityBar from '../components/TopUtilityBar.vue';
import MainNavbar from '../components/MainNavbar.vue';
import HeroSection from '../components/HeroSection.vue';
import ServicesSection from '../components/ServicesSection.vue';
import PlansSection from '../components/PlansSection.vue';
import AvailabilitySection from '../components/AvailabilitySection.vue';
import WhyAxomSection from '../components/WhyAxomSection.vue';
import HelpFaqSection from '../components/HelpFaqSection.vue';
import SiteFooter from '../components/SiteFooter.vue';
import BookingModal from '../components/BookingModal.vue';
import PolicyModal from '../components/PolicyModal.vue';
import { useSiteData } from '../composables/useSiteData';

const { siteData, loadSiteData } = useSiteData();

const bookingVisible = ref(false);
const selectedPlan = ref(null);
const policyVisible = ref(false);
const policyType = ref('privacy');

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
