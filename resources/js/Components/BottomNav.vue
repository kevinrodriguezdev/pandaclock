<template>
    <nav class="fixed bottom-0 left-0 right-0 z-50 border-t border-border/40 bg-background/80 backdrop-blur-xl pb-safe-bottom">
        <div class="flex items-center justify-around h-16 max-w-md mx-auto">
            <Link
                v-for="tab in tabs"
                :key="tab.name"
                :href="tab.href"
                :class="cn(
                    'flex flex-col items-center justify-center gap-1 w-full h-full text-[10px] font-medium transition-colors',
                    isActive(tab.href) 
                        ? 'text-primary' 
                        : 'text-muted-foreground hover:text-foreground active:scale-95'
                )"
            >
                <component :is="tab.icon" class="w-6 h-6" :stroke-width="isActive(tab.href) ? 2.5 : 2" />
                <span>{{ tab.label }}</span>
            </Link>
        </div>
    </nav>
</template>

<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { cn } from '@/lib/utils';
import { Clock, CalendarDays, User } from 'lucide-vue-next';

const page = usePage();
const currentUrl = computed(() => page.url);

const tabs = [
    { name: 'home', label: 'Inicio', href: '/', icon: Clock },
    { name: 'summary', label: 'Resumen', href: '/daily-summary', icon: CalendarDays },
    { name: 'profile', label: 'Perfil', href: '/profile', icon: User },
];

function isActive(href) {
    if (href === '/') {
        return currentUrl.value === '/';
    }
    return currentUrl.value.startsWith(href);
}
</script>
