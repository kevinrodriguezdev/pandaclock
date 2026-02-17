<template>
    <button
        class="group relative flex h-48 w-48 items-center justify-center rounded-full transition-all duration-300 active:scale-95 touch-manipulation"
        @click="$emit('click')"
    >
        <!-- Animated Ring -->
        <div 
            class="absolute inset-0 rounded-full bg-gradient-to-tr transition-all duration-500 blur-xl opacity-40"
            :class="isCheckedIn ? 'from-red-500 to-orange-500 animate-pulse' : 'from-blue-500 to-cyan-400 group-hover:blur-2xl'"
        ></div>
        
        <!-- Border Ring -->
        <div 
            class="absolute inset-0 rounded-full border-4 transition-colors duration-500"
            :class="isCheckedIn ? 'border-red-500/20 bg-red-500/5' : 'border-blue-500/20 bg-blue-500/5'"
        ></div>

        <!-- Inner Circle -->
        <div 
            class="relative flex h-44 w-44 flex-col items-center justify-center rounded-full bg-background shadow-2xl transition-all duration-300 border"
             :class="isCheckedIn ? 'border-red-100 shadow-red-500/20' : 'border-blue-100 shadow-blue-500/20'"
        >
            <div 
                class="mb-2 flex h-16 w-16 items-center justify-center rounded-full transition-colors duration-300"
                :class="isCheckedIn ? 'bg-red-100 text-red-600' : 'bg-blue-100 text-blue-600'"
            >
                <component :is="isCheckedIn ? Square : Play" class="h-8 w-8 fill-current" />
            </div>
            
            <span 
                class="text-sm font-semibold uppercase tracking-wider transition-colors duration-300"
                :class="isCheckedIn ? 'text-red-900' : 'text-blue-900'"
            >
                {{ isCheckedIn ? 'Fichar Salida' : 'Fichar Entrada' }}
            </span>
        </div>
    </button>
</template>

<script setup>
import { Play, Square } from 'lucide-vue-next';

defineProps({
    isCheckedIn: {
        type: Boolean,
        default: false,
    },
});

defineEmits(['click']);
</script>
