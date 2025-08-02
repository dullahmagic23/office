<script setup lang="ts">
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Link, usePage } from '@inertiajs/vue3';
import { computed, watch, ref } from 'vue';

defineProps<{
    title?: string;
    description?: string;
}>();

const page = usePage();
const isLoading = ref(false);

// Watch for navigation to show loading state
watch(() => page.props.value, (newProps, oldProps) => {
  if (newProps?.processing) {
    isLoading.value = true;
  } else {
    // Add a small delay to avoid flickering
    setTimeout(() => {
      isLoading.value = false;
    }, 200);
  }
}, { deep: true });

const companyName = computed(() => {
  return page.props.value.company?.name || 'PRINTING';
});
</script>

<template>
        <div class="flex min-h-svh flex-col items-center justify-center gap-6 bg-gradient-to-b from-muted/50 to-muted p-6 md:p-10">
        <div class="flex w-full max-w-md flex-col gap-6">
            <Link :href="route('home')" class="flex items-center gap-2 self-center font-medium group transition-all duration-200">
                <div class="flex h-10 w-10 items-center justify-center bg-primary/5 rounded-full group-hover:scale-110 transition-all duration-200">
                    <AppLogoIcon class="size-8 fill-current text-primary dark:text-primary" />
                </div>
                <span class="text-xl font-semibold text-gray-800 dark:text-white group-hover:text-primary transition-colors">{{ $page?.props?.company?.name || 'PRINTING' }}</span>
            </Link>

            <div class="flex flex-col gap-6">
                <Card class="rounded-xl shadow-lg border border-gray-200/50 dark:border-gray-800/50 backdrop-blur-sm bg-white/90 dark:bg-gray-950/90">
                    <CardHeader class="px-10 pt-8 pb-0 text-center">
                        <CardTitle class="text-2xl font-bold text-gray-900 dark:text-white">{{ title }}</CardTitle>
                        <CardDescription class="text-gray-500 dark:text-gray-400 mt-2">
                            {{ description }}
                        </CardDescription>
                    </CardHeader>
                    <CardContent class="px-10 py-8">
                        <slot />
                    </CardContent>
                </Card>
                <!-- Loading overlay -->
                <div v-if="isLoading" class="absolute inset-0 bg-white/50 dark:bg-black/50 backdrop-blur-sm rounded-xl flex items-center justify-center z-10">
                    <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-primary"></div>
                </div>
            </div>
        </div>
        <!-- Animated background elements -->
        <div class="fixed inset-0 -z-10 overflow-hidden">
            <div class="absolute -top-[40%] -right-[40%] h-[80%] w-[80%] rounded-full bg-primary/5 blur-3xl"></div>
            <div class="absolute -bottom-[30%] -left-[30%] h-[60%] w-[60%] rounded-full bg-secondary/5 blur-3xl"></div>
        </div>
    </div>
</template>

<style scoped>
/* Subtle entrance animation */
.card-enter-active, .card-leave-active {
  transition: all 0.3s ease;
}
.card-enter-from, .card-leave-to {
  opacity: 0;
  transform: translateY(20px);
}
</style>
