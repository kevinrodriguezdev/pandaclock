<template>
    <span class="badge" :class="badgeClass">
        <span class="badge-dot"></span>
        {{ label }}
    </span>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    active: {
        type: Boolean,
        default: false,
    },
    label: {
        type: String,
        default: '',
    },
});

const badgeClass = computed(() => props.active ? 'badge-success' : 'badge-inactive');
</script>
