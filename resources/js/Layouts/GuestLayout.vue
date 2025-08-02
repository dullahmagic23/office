<script setup>
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Link } from '@inertiajs/vue3';
import Notification from '@/Components/Notification.vue';
</script>

<template>
    <div
        class="flex min-h-screen flex-col items-center bg-gray-100 pt-6 sm:justify-center sm:pt-0"
    >
        <div>

        </div>

        <div
            class="mt-6 w-full overflow-hidden bg-white px-6 py-4 shadow-md sm:max-w-md sm:rounded-lg"
        >
            <Notification v-if="$page.props.success" :message="$page.props.success" type="success" />
            <Notification v-if="$page.props.error" :message="$page.props.error" type="error" />
            <slot />
        </div>
    </div>
</template>
