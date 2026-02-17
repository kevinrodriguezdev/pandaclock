<template>
    <div class="min-h-screen bg-background pb-[calc(80px+env(safe-area-inset-bottom))] text-foreground font-sans antialiased">
        <header v-if="showNavbar" class="sticky top-0 z-50 w-full border-b border-border/40 bg-background/80 backdrop-blur-xl supports-[backdrop-filter]:bg-background/60 pt-safe-top">
            <div class="flex h-14 items-center justify-center px-4">
                <span class="text-base font-semibold">{{ title }}</span>
            </div>
        </header>

        <main class="container max-w-md mx-auto px-4 pt-4 animate-in fade-in slide-in-from-bottom-4 duration-500">
            <h1 v-if="largeTitle" class="mt-2 mb-6 text-3xl font-bold tracking-tight px-1">{{ largeTitle }}</h1>
            <slot />
        </main>

        <BottomNav />
    </div>
</template>

<script setup>
import BottomNav from '@/Components/BottomNav.vue';

defineProps({
    title: {
        type: String,
        default: '',
    },
    largeTitle: {
        type: String,
        default: '',
    },
    showNavbar: {
        type: Boolean,
        default: true,
    },
});
</script>
