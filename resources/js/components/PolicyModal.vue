<template>
    <div
        v-if="visible"
        class="modal fade show d-block"
        tabindex="-1"
        role="dialog"
        aria-modal="true"
        style="background-color: rgba(7, 28, 50, 0.72); backdrop-filter: blur(4px);"
        @click.self="$emit('close')"
    >
        <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
            <div class="modal-content border-0 rounded-4 overflow-hidden shadow-lg">
                <div
                    class="modal-header border-0 text-white px-4 py-3"
                    style="background: linear-gradient(135deg, #A30F18 0%, #BF1619 100%);"
                >
                    <h5 class="modal-title fw-bold mb-0">
                        {{ policyType === 'refund' ? 'Refund Policy — Axom Communication and Cable' : 'Privacy Policy — AXOM ISPL / AX Digital TV' }}
                    </h5>
                    <button
                        type="button"
                        class="btn-close btn-close-white"
                        aria-label="Close"
                        @click="$emit('close')"
                    ></button>
                </div>

                <div class="modal-body p-4 small text-secondary" style="line-height: 1.7;">
                    <template v-if="policyType === 'refund'">
                        <p class="fw-semibold text-dark">
                            AXOM COMMUNICATION AND CABLE REFUND POLICY
                        </p>
                        <ul>
                            <li>Subscription fees once billed are non-refundable, with no partial-period refunds or credits.</li>
                            <li>Cancelled subscriptions remain active until the end of the current billing period.</li>
                            <li>Failed online transactions are automatically refunded through the payment gateway.</li>
                            <li>Chargebacks result in immediate service suspension and applicable chargeback fees.</li>
                        </ul>
                        <p class="mb-0">
                            For billing assistance, email <a href="mailto:support@axom.co.in">support@axom.co.in</a> or call <strong>1800 889 3188</strong>.
                        </p>
                    </template>

                    <template v-else>
                        <p class="fw-semibold text-dark">
                            PRIVACY POLICY — AXOM ISPL / AX DIGITAL TV
                        </p>
                        <p>
                            Axom Communication and Cable (AXOM ISPL / AX Digital TV) respects subscriber privacy. We collect only the information required to provision, maintain, and support broadband, IPTV, and digital cable services, including log data, cookies, and standard app/platform diagnostics (such as Google Play Services where applicable).
                        </p>
                        <p class="mb-0">
                            For privacy enquiries or data requests, contact <a href="mailto:support@axom.co.in">support@axom.co.in</a>.
                        </p>
                    </template>
                </div>

                <div class="modal-footer border-0 px-4 py-3 bg-light">
                    <button type="button" class="btn btn-sm btn-secondary rounded-pill px-4" @click="$emit('close')">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
defineProps({
    visible: {
        type: Boolean,
        default: false,
    },
    policyType: {
        type: String,
        default: 'privacy',
    },
});

defineEmits(['close']);
</script>
