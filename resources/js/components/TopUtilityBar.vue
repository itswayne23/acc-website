<template>
    <div class="utility-bar">
        <div class="axom-container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex flex-wrap align-items-center gap-3 gap-md-4">
                <a :href="`tel:${contact.primary_tel}`" class="d-inline-flex align-items-center gap-2">
                    <i class="bi bi-telephone-fill"></i>
                    <span>{{ contact.phones }}</span>
                </a>
                <a :href="`mailto:${contact.email}`" class="d-inline-flex align-items-center gap-2">
                    <i class="bi bi-envelope-fill"></i>
                    <span>{{ contact.email }}</span>
                </a>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-3 gap-md-4">
                <a href="#support">Help &amp; Support</a>
                <a href="#contact" @click.prevent="$emit('open-booking')">Contact Us</a>
            </div>
        </div>
    </div>
</template>

<script setup>
defineProps({
    contact: {
        type: Object,
        required: true,
    },
});

defineEmits(['open-booking']);
</script>
