<template>
    <div
        v-if="visible"
        class="modal fade show d-block"
        tabindex="-1"
        role="dialog"
        aria-modal="true"
        style="background-color: rgba(7, 28, 50, 0.72); backdrop-filter: blur(4px);"
        @click.self="closeModal"
    >
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 rounded-4 overflow-hidden shadow-lg">
                <div
                    class="modal-header border-0 text-white px-4 py-3"
                    style="background: linear-gradient(135deg, #A30F18 0%, #BF1619 100%);"
                >
                    <div>
                        <h5 class="modal-title fw-bold mb-0">
                            {{ selectedPlan ? `Book ${selectedPlan.name}` : 'Book a New AXOM Connection' }}
                        </h5>
                        <small style="color: #FFE7E8;">
                            {{
                                selectedPlan
                                    ? `₹${selectedPlan.price} ${selectedPlan.billing_cycle} • ${selectedPlan.speed_label}`
                                    : 'Fibre Broadband, Enterprise Leased Line, IPTV & Digital HD Cable'
                            }}
                        </small>
                    </div>
                    <button
                        type="button"
                        class="btn-close btn-close-white"
                        aria-label="Close"
                        @click="closeModal"
                    ></button>
                </div>

                <div class="modal-body p-4">
                    <div v-if="successMessage" class="alert alert-success rounded-3 mb-0">
                        <div class="fw-bold mb-1">
                            <i class="bi bi-check-circle-fill me-2"></i>Request Submitted
                        </div>
                        <p class="mb-3 small">{{ successMessage }}</p>
                        <button type="button" class="btn btn-sm btn-success" @click="resetAndClose">
                            Done
                        </button>
                    </div>

                    <form v-else novalidate @submit.prevent="submitForm">
                        <div v-if="errorMessage" class="alert alert-danger py-2 small">
                            {{ errorMessage }}
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Full Name *</label>
                                <input
                                    v-model.trim="form.full_name"
                                    type="text"
                                    :class="['form-control', { 'is-invalid': fieldErrors.full_name }]"
                                    placeholder="e.g. Anurag Das"
                                    required
                                />
                                <div v-if="fieldErrors.full_name" class="invalid-feedback">
                                    {{ fieldErrors.full_name[0] }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Phone Number *</label>
                                <input
                                    v-model.trim="form.phone"
                                    type="tel"
                                    :class="['form-control', { 'is-invalid': fieldErrors.phone }]"
                                    placeholder="e.g. 98640 12345"
                                    required
                                />
                                <div v-if="fieldErrors.phone" class="invalid-feedback">
                                    {{ fieldErrors.phone[0] }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Email (optional)</label>
                                <input
                                    v-model.trim="form.email"
                                    type="email"
                                    :class="['form-control', { 'is-invalid': fieldErrors.email }]"
                                    placeholder="you@example.com"
                                />
                                <div v-if="fieldErrors.email" class="invalid-feedback">
                                    {{ fieldErrors.email[0] }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">City / Area in Assam *</label>
                                <input
                                    v-model.trim="form.city_area"
                                    type="text"
                                    :class="['form-control', { 'is-invalid': fieldErrors.city_area }]"
                                    placeholder="e.g. Ulubari, Guwahati"
                                    required
                                />
                                <div v-if="fieldErrors.city_area" class="invalid-feedback">
                                    {{ fieldErrors.city_area[0] }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Service Type *</label>
                                <select
                                    v-model="form.service_type"
                                    :class="['form-select', { 'is-invalid': fieldErrors.service_type }]"
                                    required
                                >
                                    <option value="Broadband">Broadband</option>
                                    <option value="Enterprise Leased Line">Enterprise Leased Line</option>
                                    <option value="IPTV">IPTV</option>
                                    <option value="Digital Cable TV">Digital Cable TV</option>
                                </select>
                                <div v-if="fieldErrors.service_type" class="invalid-feedback">
                                    {{ fieldErrors.service_type[0] }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Preferred Plan</label>
                                <select
                                    v-model="form.plan_id"
                                    :class="['form-select', { 'is-invalid': fieldErrors.plan_id }]"
                                >
                                    <option :value="null">Let our team recommend a plan</option>
                                    <option v-for="plan in plans" :key="plan.id" :value="plan.id">
                                        {{ plan.name }} — ₹{{ plan.price }} ({{ plan.speed_label }})
                                    </option>
                                </select>
                                <div v-if="fieldErrors.plan_id" class="invalid-feedback">
                                    {{ fieldErrors.plan_id[0] }}
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold">Installation Address</label>
                                <input
                                    v-model.trim="form.address"
                                    type="text"
                                    :class="['form-control', { 'is-invalid': fieldErrors.address }]"
                                    placeholder="House / Flat no., Street, Landmark"
                                />
                                <div v-if="fieldErrors.address" class="invalid-feedback">
                                    {{ fieldErrors.address[0] }}
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold">Notes</label>
                                <textarea
                                    v-model.trim="form.notes"
                                    rows="2"
                                    :class="['form-control', { 'is-invalid': fieldErrors.notes }]"
                                    placeholder="Preferred callback time or questions"
                                ></textarea>
                                <div v-if="fieldErrors.notes" class="invalid-feedback">
                                    {{ fieldErrors.notes[0] }}
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <button type="button" class="btn btn-light" @click="closeModal">
                                Cancel
                            </button>
                            <button type="submit" class="btn-acc-primary" :disabled="submitting">
                                <span v-if="submitting" class="spinner-border spinner-border-sm"></span>
                                <span>{{ submitting ? 'Submitting...' : 'Submit Request' }}</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { onUnmounted, reactive, ref, watch } from 'vue';
import { appUrl } from '../utils/url';

const props = defineProps({
    visible: {
        type: Boolean,
        default: false,
    },
    selectedPlan: {
        type: Object,
        default: null,
    },
    plans: {
        type: Array,
        default: () => [],
    },
});

const emit = defineEmits(['close']);

const submitting = ref(false);
const successMessage = ref('');
const errorMessage = ref('');
const fieldErrors = ref({});

const form = reactive({
    full_name: '',
    phone: '',
    email: '',
    city_area: '',
    service_type: 'Broadband',
    plan_id: null,
    address: '',
    notes: '',
});

function handleKeydown(event) {
    if (event.key === 'Escape' && props.visible) {
        closeModal();
    }
}

watch(
    () => props.visible,
    (isOpen) => {
        if (isOpen) {
            errorMessage.value = '';
            fieldErrors.value = {};
            successMessage.value = '';
            document.body.style.overflow = 'hidden';
            window.addEventListener('keydown', handleKeydown);
        } else {
            document.body.style.overflow = '';
            window.removeEventListener('keydown', handleKeydown);
        }
    }
);

watch(
    () => props.selectedPlan,
    (plan) => {
        form.plan_id = plan?.id ?? null;
        if (plan) {
            form.service_type = 'Broadband';
        }
    },
    { immediate: true }
);

onUnmounted(() => {
    document.body.style.overflow = '';
    window.removeEventListener('keydown', handleKeydown);
});

async function submitForm() {
    submitting.value = true;
    errorMessage.value = '';
    fieldErrors.value = {};
    successMessage.value = '';

    try {
        const response = await fetch(appUrl('/api/inquiries'), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
            },
            body: JSON.stringify(form),
        });

        const data = await response.json();
        if (!response.ok) {
            fieldErrors.value = data.errors || {};
            errorMessage.value = data.message || 'Please check the highlighted fields and try again.';
            return;
        }

        successMessage.value = data.message;
    } catch {
        errorMessage.value = 'Network error while submitting your request. Please try again.';
    } finally {
        submitting.value = false;
    }
}

function closeModal() {
    emit('close');
}

function resetAndClose() {
    successMessage.value = '';
    errorMessage.value = '';
    fieldErrors.value = {};
    form.full_name = '';
    form.phone = '';
    form.email = '';
    form.city_area = '';
    form.address = '';
    form.notes = '';
    emit('close');
}
</script>
