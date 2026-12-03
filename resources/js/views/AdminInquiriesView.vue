<template>
    <div class="min-vh-100" style="background-color: #F4F4F6;">
        <header class="main-navbar">
            <div class="axom-container d-flex justify-content-between align-items-center">
                <router-link to="/" class="d-flex align-items-center gap-3 text-decoration-none">
                    <img :src="appUrl('/images/acc-logo.png')" alt="AXOM ISPL" height="38" />
                    <span class="fw-bold text-dark small">Connection Inquiries</span>
                </router-link>

                <div class="d-flex align-items-center gap-3">
                    <router-link to="/" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                        <i class="bi bi-arrow-left me-1"></i>Back to Site
                    </router-link>
                    <button
                        v-if="user"
                        type="button"
                        class="btn btn-sm btn-outline-danger rounded-pill px-3"
                        @click="logout"
                    >
                        Sign Out ({{ user.name }})
                    </button>
                </div>
            </div>
        </header>

        <main class="axom-container py-5">
            <div v-if="loadingAuth" class="text-center py-5 text-muted">
                <div class="spinner-border text-danger mb-2" role="status"></div>
                <div class="small">Checking session...</div>
            </div>

            <div v-else-if="!user" class="row justify-content-center">
                <div class="col-md-5">
                    <div class="card border-0 rounded-4 shadow-sm p-4">
                        <div class="section-eyebrow mb-1">AXOM ISPL STAFF</div>
                        <h1 class="h4 fw-bold mb-3">Admin Sign In</h1>

                        <div v-if="loginError" class="alert alert-danger py-2 small">
                            {{ loginError }}
                        </div>

                        <form @submit.prevent="login">
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Email</label>
                                <input
                                    v-model.trim="loginForm.email"
                                    type="email"
                                    class="form-control"
                                    placeholder="admin@axom.co.in"
                                    required
                                />
                            </div>
                            <div class="mb-4">
                                <label class="form-label small fw-semibold">Password</label>
                                <input
                                    v-model="loginForm.password"
                                    type="password"
                                    class="form-control"
                                    required
                                />
                            </div>
                            <button
                                type="submit"
                                class="btn-acc-primary w-100 justify-content-center"
                                :disabled="loggingIn"
                            >
                                {{ loggingIn ? 'Signing in...' : 'Sign In' }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div v-else>
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                    <div>
                        <div class="section-eyebrow mb-1">CONNECTION REQUESTS</div>
                        <h1 class="h3 fw-bold mb-0">Customer Inquiries ({{ inquiries.length }})</h1>
                    </div>

                    <div class="d-inline-flex gap-2 bg-white p-1 rounded-pill border">
                        <button
                            v-for="tab in statusTabs"
                            :key="tab.value"
                            type="button"
                            class="btn btn-sm rounded-pill px-3"
                            :class="statusFilter === tab.value ? 'btn-filter-active' : 'btn-light text-secondary border-0'"
                            @click="changeFilter(tab.value)"
                        >
                            {{ tab.label }}
                        </button>
                    </div>
                </div>

                <div class="card border-0 rounded-4 shadow-sm overflow-hidden">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light small text-uppercase text-muted">
                                <tr>
                                    <th class="px-4 py-3">Customer</th>
                                    <th class="py-3">Area</th>
                                    <th class="py-3">Service / Plan</th>
                                    <th class="py-3">Submitted</th>
                                    <th class="px-4 py-3">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="inquiries.length === 0">
                                    <td colspan="5" class="text-center py-5 text-muted small">
                                        No inquiries found for this filter.
                                    </td>
                                </tr>
                                <tr v-for="item in inquiries" :key="item.id">
                                    <td class="px-4 py-3">
                                        <div class="fw-semibold">{{ item.full_name }}</div>
                                        <div class="small text-muted">
                                            {{ item.phone }}
                                            <span v-if="item.email"> &bull; {{ item.email }}</span>
                                        </div>
                                    </td>
                                    <td class="py-3 small">
                                        <div>{{ item.city_area }}</div>
                                        <div v-if="item.address" class="text-muted">{{ item.address }}</div>
                                    </td>
                                    <td class="py-3 small">
                                        <div class="fw-semibold">{{ item.service_type }}</div>
                                        <div v-if="item.plan" class="text-muted">
                                            {{ item.plan.name }} (₹{{ item.plan.price }})
                                        </div>
                                    </td>
                                    <td class="py-3 small text-muted">
                                        {{ formatDate(item.created_at) }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <select
                                            :value="item.status"
                                            class="form-select form-select-sm"
                                            style="width: 140px;"
                                            @change="updateStatus(item, $event.target.value)"
                                        >
                                            <option value="pending">Pending</option>
                                            <option value="contacted">Contacted</option>
                                            <option value="scheduled">Scheduled</option>
                                        </select>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</template>

<script setup>
import { onMounted, reactive, ref } from 'vue';
import { appUrl, csrfToken } from '../utils/url';

const loadingAuth = ref(true);
const loggingIn = ref(false);
const loginError = ref('');
const user = ref(null);
const inquiries = ref([]);
const statusFilter = ref('all');

const loginForm = reactive({
    email: '',
    password: '',
});

const statusTabs = [
    { label: 'All', value: 'all' },
    { label: 'Pending', value: 'pending' },
    { label: 'Contacted', value: 'contacted' },
    { label: 'Scheduled', value: 'scheduled' },
];

async function checkSession() {
    loadingAuth.value = true;
    try {
        const res = await fetch(appUrl('/api/admin/me'), {
            headers: { Accept: 'application/json' },
            credentials: 'same-origin',
        });
        const data = await res.json();
        user.value = data.user || null;
        if (user.value) {
            await fetchInquiries();
        }
    } finally {
        loadingAuth.value = false;
    }
}

async function login() {
    loggingIn.value = true;
    loginError.value = '';
    try {
        const res = await fetch(appUrl('/api/admin/login'), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrfToken(),
            },
            credentials: 'same-origin',
            body: JSON.stringify(loginForm),
        });
        const data = await res.json();
        if (!res.ok) {
            loginError.value = data.message || 'Sign in failed.';
            return;
        }
        user.value = data.user;
        await fetchInquiries();
    } catch {
        loginError.value = 'Network error while signing in.';
    } finally {
        loggingIn.value = false;
    }
}

async function logout() {
    await fetch(appUrl('/api/admin/logout'), {
        method: 'POST',
        headers: {
            Accept: 'application/json',
            'X-CSRF-TOKEN': csrfToken(),
        },
        credentials: 'same-origin',
    });
    user.value = null;
    inquiries.value = [];
}

async function fetchInquiries() {
    const query = statusFilter.value === 'all' ? '' : `?status=${statusFilter.value}`;
    const res = await fetch(appUrl(`/api/admin/inquiries${query}`), {
        headers: { Accept: 'application/json' },
        credentials: 'same-origin',
    });
    if (res.ok) {
        const data = await res.json();
        inquiries.value = data.inquiries || [];
    }
}

async function changeFilter(status) {
    statusFilter.value = status;
    await fetchInquiries();
}

async function updateStatus(item, newStatus) {
    const res = await fetch(appUrl(`/api/admin/inquiries/${item.id}`), {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            Accept: 'application/json',
            'X-CSRF-TOKEN': csrfToken(),
        },
        credentials: 'same-origin',
        body: JSON.stringify({ status: newStatus }),
    });
    if (res.ok) {
        item.status = newStatus;
    }
}

function formatDate(iso) {
    return new Date(iso).toLocaleString();
}

onMounted(checkSession);
</script>
