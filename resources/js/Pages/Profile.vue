<template>
  <AppLayout title="Perfil" large-title="Perfil">
    <div class="space-y-6">
      <!-- Profile Header -->
      <div class="flex flex-col items-center space-y-4 py-6">
        <Avatar class="h-24 w-24 border-4 border-background shadow-lg">
          <span class="text-3xl">{{ initials }}</span>
        </Avatar>
        <div class="text-center">
          <h2 class="text-2xl font-bold tracking-tight">{{ user.name }}</h2>
          <p class="text-sm text-muted-foreground">{{ user.email }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
          <Badge
            v-for="role in user.roles"
            :key="role"
            :variant="role === 'admin' ? 'default' : 'secondary'"
          >
            {{ role }}
          </Badge>
        </div>
      </div>

      <!-- Stats Cards -->
      <div class="space-y-4">
        <h3 class="px-1 text-sm font-medium text-muted-foreground uppercase tracking-wider">Estadísticas</h3>
        
        <Card class="overflow-hidden">
          <div class="divide-y divide-border">
            <div class="flex items-center justify-between p-4">
              <div class="flex items-center gap-3">
                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-100/50 text-blue-600 dark:bg-blue-900/20">
                  <Clock class="h-4 w-4" />
                </div>
                <span class="text-sm font-medium">Hoy trabajado</span>
              </div>
              <span class="font-semibold">{{ stats.todayFormatted }}</span>
            </div>

            <div class="flex items-center justify-between p-4">
              <div class="flex items-center gap-3">
                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-purple-100/50 text-purple-600 dark:bg-purple-900/20">
                  <BarChart3 class="h-4 w-4" />
                </div>
                <span class="text-sm font-medium">Fichajes totales</span>
              </div>
              <span class="font-semibold">{{ stats.totalEntries }}</span>
            </div>

            <div class="flex items-center justify-between p-4">
              <div class="flex items-center gap-3">
                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-orange-100/50 text-orange-600 dark:bg-orange-900/20">
                  <Calendar class="h-4 w-4" />
                </div>
                <span class="text-sm font-medium">Miembro desde</span>
              </div>
              <span class="font-semibold">{{ user.created_at }}</span>
            </div>
          </div>
        </Card>
      </div>

      <!-- Actions -->
      <div class="pt-8 px-4">
        <Button variant="destructive" class="w-full" @click="logout">
          <LogOut class="mr-2 h-4 w-4" />
          Cerrar Sesión
        </Button>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { computed } from 'vue';
import { router } from '@inertiajs/vue3';
import { Clock, BarChart3, Calendar, LogOut } from 'lucide-vue-next';
import AppLayout from '@/Layouts/AppLayout.vue';
import Button from '@/Components/ui/Button.vue';
import Badge from '@/Components/ui/Badge.vue';
import Avatar from '@/Components/ui/Avatar.vue';
import Card from '@/Components/ui/Card.vue';

const props = defineProps({
    user: Object,
    stats: Object,
});

const initials = computed(() => {
    if (!props.user?.name) return '?';
    return props.user.name
        .split(' ')
        .map(w => w[0])
        .join('')
        .toUpperCase()
        .slice(0, 2);
});

function logout() {
    router.post('/logout');
}
</script>
