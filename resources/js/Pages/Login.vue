<template>
  <div class="flex h-screen items-center justify-center bg-background p-4">
    <Card class="w-full max-w-sm border-none shadow-xl">
      <div class="flex flex-col space-y-2 text-center p-6 pb-2">
        <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-primary/10">
          <Clock class="h-6 w-6 text-primary" />
        </div>
        <h1 class="text-2xl font-semibold tracking-tight">PandaClock</h1>
        <p class="text-sm text-muted-foreground">Ingresa tus credenciales para continuar</p>
      </div>

      <div class="p-6 pt-0">
        <div v-if="flash.success" class="mb-4 rounded-md bg-green-50 p-3 text-sm text-green-600 dark:bg-green-900/20 dark:text-green-400">
          {{ flash.success }}
        </div>

        <form @submit.prevent="submit" class="space-y-4">
          <div class="space-y-2">
            <label for="email" class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">Email</label>
            <Input
              id="email"
              type="email"
              v-model="form.email"
              placeholder="tu@email.com"
              autocomplete="email"
              autofocus
              :class="{ 'border-destructive': form.errors.email }"
            />
            <p v-if="form.errors.email" class="text-[0.8rem] font-medium text-destructive">
              {{ form.errors.email }}
            </p>
          </div>

          <div class="space-y-2">
            <div class="flex items-center justify-between">
              <label for="password" class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">Contraseña</label>
            </div>
            <Input
              id="password"
              type="password"
              v-model="form.password"
              autocomplete="current-password"
                 :class="{ 'border-destructive': form.errors.password }"
            />
            <p v-if="form.errors.password" class="text-[0.8rem] font-medium text-destructive">
              {{ form.errors.password }}
            </p>
          </div>

          <div class="flex items-center space-x-2">
             <input type="checkbox" id="remember" v-model="form.remember" class="h-4 w-4 rounded border-gray-300 text-primary focus:ring-primary">
            <label for="remember" class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70 cursor-pointer">Recordarme</label>
          </div>

          <Button type="submit" class="w-full" :disabled="form.processing">
            <span v-if="form.processing">Iniciando...</span>
            <span v-else>Iniciar Sesión</span>
          </Button>
        </form>
      </div>
    </Card>
  </div>
</template>

<script setup>
import { useForm, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { Clock } from 'lucide-vue-next';
import Button from '@/Components/ui/Button.vue';
import Input from '@/Components/ui/Input.vue';
import Card from '@/Components/ui/Card.vue';

const page = usePage();
const flash = computed(() => page.props.flash || {});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

function submit() {
    form.post('/login', {
        onFinish: () => form.reset('password'),
    });
}
</script>
