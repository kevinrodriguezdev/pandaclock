<template>
    <div 
        class="flex w-full items-center justify-between rounded-xl bg-card p-4 shadow-sm border border-border animate-in slide-in-from-bottom-2 fade-in duration-500" 
        :style="{ animationDelay: `${index * 100}ms` }"
    >
        <div class="flex items-center gap-4">
            <div 
                class="flex h-10 w-10 items-center justify-center rounded-full bg-secondary/50"
                :class="entry.check_out ? 'text-muted-foreground' : 'text-green-600 bg-green-100 dark:bg-green-900/20'"
            >
                <component :is="entry.check_out ? CheckCircle2 : Clock" class="h-5 w-5" />
            </div>
            
            <div class="flex flex-col gap-0.5">
                <div class="flex items-center gap-2 text-sm font-medium tabular-nums">
                    <span>{{ formatTime(entry.check_in) }}</span>
                    <ArrowRight class="h-3 w-3 text-muted-foreground" />
                    <span :class="!entry.check_out && 'text-muted-foreground italic'">
                        {{ entry.check_out ? formatTime(entry.check_out) : 'En curso...' }}
                    </span>
                </div>
                <span class="text-xs text-muted-foreground capitalize">
                     {{ formatDate(entry.check_in) }}
                </span>
            </div>
        </div>

        <div class="flex flex-col items-end gap-1">
             <Badge v-if="entry.worked_minutes != null" variant="secondary" class="tabular-nums font-mono">
                {{ formatDuration(entry.worked_minutes) }}
            </Badge>
            <Badge v-else variant="success" class="animate-pulse">
                Activo
            </Badge>
        </div>
    </div>
</template>

<script setup>
import { Clock, ArrowRight, CheckCircle2 } from 'lucide-vue-next';
import Badge from '@/Components/ui/Badge.vue';

defineProps({
    entry: {
        type: Object,
        required: true,
    },
    index: {
        type: Number,
        default: 0,
    },
});

function formatTime(datetime) {
    if (!datetime) return '—';
    return new Date(datetime).toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' });
}

function formatDate(datetime) {
    if (!datetime) return '';
    return new Date(datetime).toLocaleDateString('es-ES', { weekday: 'long' }); // e.g., "lunes"
}

function formatDuration(minutes) {
    if (minutes == null) return '';
    const h = Math.floor(minutes / 60);
    const m = minutes % 60;
    return `${h}h ${String(m).padStart(2, '0')}min`; // e.g., 2h 05min
}
</script>
