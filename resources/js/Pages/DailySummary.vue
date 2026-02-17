<template>
  <AppLayout title="Resumen" large-title="Resumen">
    <div class="space-y-6">
      <!-- Date Picker -->
      <Card class="p-4">
        <label class="mb-2 block text-sm font-medium text-muted-foreground">Seleccionar fecha</label>
        <Input
          type="date"
          :value="selectedDate"
          @change="changeDate"
          class="block w-full"
        />
      </Card>

      <!-- Stats Grid -->
      <div class="grid grid-cols-2 gap-4">
        <Card class="flex flex-col items-center justify-center p-6 text-center">
          <span class="text-3xl font-bold tracking-tight">{{ summary.entries?.length || 0 }}</span>
          <span class="text-xs font-medium uppercase text-muted-foreground">Fichajes</span>
        </Card>
        <Card class="flex flex-col items-center justify-center p-6 text-center">
          <span class="text-3xl font-bold tracking-tight text-primary">{{ summary.formatted_time || '0h 00m' }}</span>
          <span class="text-xs font-medium uppercase text-muted-foreground">Total</span>
        </Card>
      </div>

      <!-- Entries List -->
      <div v-if="summary.entries && summary.entries.length > 0" class="space-y-4">
        <h3 class="px-1 text-sm font-medium text-muted-foreground uppercase tracking-wider">Detalle</h3>
        <div class="space-y-3">
          <TimeEntryCard
            v-for="(entry, i) in summary.entries"
            :key="entry.id"
            :entry="entry"
            :index="i"
          />
        </div>
      </div>

      <!-- Empty State -->
      <Card v-else class="flex flex-col items-center justify-center py-12 text-center border-dashed">
        <div class="mb-4 rounded-full bg-muted p-4">
          <ClipboardList class="h-8 w-8 text-muted-foreground" />
        </div>
        <p class="text-lg font-medium">Sin actividad</p>
        <p class="text-sm text-muted-foreground">No hay fichajes para este día.</p>
      </Card>
    </div>
  </AppLayout>
</template>

<script setup>
import { router } from '@inertiajs/vue3';
import { ClipboardList } from 'lucide-vue-next';
import AppLayout from '@/Layouts/AppLayout.vue';
import TimeEntryCard from '@/Components/TimeEntryCard.vue';
import Card from '@/Components/ui/Card.vue';
import Input from '@/Components/ui/Input.vue';

defineProps({
    summary: Object,
    selectedDate: String,
});

function changeDate(event) {
    router.get('/daily-summary', { date: event.target.value }, {
        preserveState: true,
        preserveScroll: true,
    });
}
</script>
