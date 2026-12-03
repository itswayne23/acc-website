import { reactive } from 'vue';
import { fallbackHomeData } from '../data/fallbackData';
import { appUrl } from '../utils/url';

const siteData = reactive({
    contact: { ...fallbackHomeData.contact },
    about: { ...fallbackHomeData.about },
    faqs: [...fallbackHomeData.faqs],
    services: [...fallbackHomeData.services],
    plans: [...fallbackHomeData.plans],
    audiences: [...fallbackHomeData.audiences],
    differences: [...fallbackHomeData.differences],
});

let loaded = false;

export function useSiteData() {
    async function loadSiteData() {
        if (loaded) return;
        try {
            const res = await fetch(appUrl('/api/home-data'), {
                headers: { Accept: 'application/json' },
            });
            if (!res.ok) return;
            const data = await res.json();
            if (data.contact) siteData.contact = data.contact;
            if (data.about) siteData.about = data.about;
            if (Array.isArray(data.faqs) && data.faqs.length) siteData.faqs = data.faqs;
            if (Array.isArray(data.services) && data.services.length) siteData.services = data.services;
            if (Array.isArray(data.plans) && data.plans.length) siteData.plans = data.plans;
            if (Array.isArray(data.audiences) && data.audiences.length) siteData.audiences = data.audiences;
            if (Array.isArray(data.differences) && data.differences.length) siteData.differences = data.differences;
            loaded = true;
        } catch {
            // Keep fallback data if API is unavailable
        }
    }

    return {
        siteData,
        loadSiteData,
    };
}
