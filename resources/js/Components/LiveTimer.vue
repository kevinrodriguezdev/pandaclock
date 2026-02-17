<template>
    <div class="flex flex-col items-center gap-1">
        <span class="text-6xl font-extralight tracking-tighter tabular-nums font-mono text-foreground">
            {{ displayTime }}
        </span>
        <span class="text-sm font-medium text-muted-foreground uppercase tracking-widest text-[10px]">
            {{ label }}
        </span>
    </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';

const props = defineProps({
    startTime: {
        type: String,
        default: null,
    },
    baseMinutes: {
        type: Number,
        default: 0,
    },
    label: {
        type: String,
        default: 'TIEMPO TOTAL',
    },
    running: {
        type: Boolean,
        default: false,
    },
});

const now = ref(Date.now());
let timer = null;

onMounted(() => {
    if (props.running && props.startTime) {
        timer = setInterval(() => {
            now.value = Date.now();
        }, 1000);
    }
});

onUnmounted(() => {
    if (timer) clearInterval(timer);
});

const displayTime = computed(() => {
    let totalMinutes = props.baseMinutes;

    if (props.running && props.startTime) {
        const start = new Date(props.startTime).getTime();
        const elapsed = Math.floor((now.value - start) / 60000);
        totalMinutes += elapsed;
    }

    const hours = Math.floor(totalMinutes / 60);
    const mins = totalMinutes % 60;
    const secs = props.running
        ? Math.floor(((now.value - new Date(props.startTime).getTime()) / 1000) % 60)
        : 0;
    
    // Format: HH:MM:SS if running, HH:MM if not (or keep SS for consistency)
    // Let's keep seconds for "tech" feel
    return `${String(hours).padStart(2, '0')}:${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
});
</script>
