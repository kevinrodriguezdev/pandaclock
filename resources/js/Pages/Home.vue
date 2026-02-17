<template>
  <AppLayout title="PandaClock">
    <div class="flex flex-col items-center justify-center space-y-8 py-6">
      <!-- Flash Messages -->
      <div v-if="$page.props.flash?.success" class="w-full rounded-md bg-green-50 p-4 text-center text-sm font-medium text-green-600 shadow-sm dark:bg-green-900/20 dark:text-green-400 animate-in slide-in-from-top-2 fade-in">
        {{ $page.props.flash.success }}
      </div>
      <div v-if="$page.props.errors?.clock" class="w-full rounded-md bg-red-50 p-4 text-center text-sm font-medium text-destructive shadow-sm dark:bg-red-900/20 dark:text-red-400 animate-in slide-in-from-top-2 fade-in">
        {{ $page.props.errors.clock }}
      </div>

      <!-- Greeting -->
      <div class="text-center animate-in fade-in zoom-in-95 duration-500">
        <p class="text-sm font-medium text-muted-foreground">Hola,</p>
        <h2 class="text-3xl font-bold tracking-tight text-foreground">{{ userName }}</h2>
      </div>

      <!-- Status Badge -->
      <div class="animate-in fade-in zoom-in-95 duration-700 delay-100">
        <Badge :variant="isCheckedIn ? 'success' : 'secondary'" class="px-4 py-1 text-sm">
          {{ isCheckedIn ? 'Trabajando' : 'Fuera de turno' }}
        </Badge>
      </div>

      <!-- Timer & Clock Button -->
      <div class="flex flex-col items-center gap-8 animate-in fade-in slide-in-from-bottom-8 duration-700 delay-200">
        <LiveTimer
          :start-time="openEntry?.check_in"
          :base-minutes="closedMinutes"
          :running="isCheckedIn"
          label="HOY TRABAJADO"
        />

        <ClockButton :is-checked-in="isCheckedIn" @click="toggleClock" />
      </div>

      <!-- Today's Entries -->
      <div v-if="todayEntries && todayEntries.length > 0" class="w-full space-y-4 animate-in fade-in slide-in-from-bottom-8 duration-700 delay-300">
        <div class="flex items-center justify-between px-1">
          <h3 class="text-sm font-medium text-muted-foreground uppercase tracking-wider">Fichajes de hoy</h3>
        </div>
        <div class="space-y-3">
          <TimeEntryCard
            v-for="(entry, i) in todayEntries"
            :key="entry.id"
            :entry="entry"
            :index="i"
          />
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { computed } from 'vue';
import { router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import ClockButton from '@/Components/ClockButton.vue';
import LiveTimer from '@/Components/LiveTimer.vue';
import TimeEntryCard from '@/Components/TimeEntryCard.vue';
import Badge from '@/Components/ui/Badge.vue';

const props = defineProps({
    isCheckedIn: Boolean,
    openEntry: Object,
    todayEntries: Array,
    totalMinutes: Number,
    totalHours: Number,
    formattedTime: String,
    userName: String,
});

const closedMinutes = computed(() => {
    if (!props.todayEntries) return 0;
    return props.todayEntries
        .filter(e => e.worked_minutes != null)
        .reduce((sum, e) => sum + e.worked_minutes, 0);
});

function toggleClock() {
    if (props.isCheckedIn) {
        router.post('/check-out');
    } else {
        router.post('/check-in');
    }
}
</script>
