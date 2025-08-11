<script setup lang="ts">
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import { SidebarTrigger } from '@/Components/ui/sidebar';
import CommandDialog from '@/Components/ui/command/CommandDialog.vue';
import CommandInput from '@/Components/ui/command/CommandInput.vue';
import CommandGroup from '@/Components/ui/command/CommandGroup.vue';
import CommandItem from '@/Components/ui/command/CommandItem.vue';
import { ref, onMounted, onUnmounted } from 'vue';
import { Inertia } from '@inertiajs/inertia';
// import type { BreadcrumbItemType } from '@/types';

defineProps<{
    breadcrumbs?: any[];
}>();

const showSearch = ref(false);

function openSearch() { showSearch.value = true; }
function closeSearch() { showSearch.value = false; }
function handleSelect(route) {
    closeSearch();
    if (route) Inertia.visit(route);
}

function onKeydown(e) {
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
        e.preventDefault();
        openSearch();
    }
}
onMounted(() => { window.addEventListener('keydown', onKeydown); });
onUnmounted(() => { window.removeEventListener('keydown', onKeydown); });
</script>

<template>
    <header
        class="flex h-16 shrink-0 items-center gap-2 border-b border-sidebar-border/70 px-6 transition-[width,height] ease-linear group-has-[[data-collapsible=icon]]/sidebar-wrapper:h-12 md:px-4"
    >
        <div class="flex items-center gap-2 flex-1">
            <SidebarTrigger class="-ml-1" />
            <template v-if="breadcrumbs.length > 0">
                <Breadcrumbs :breadcrumbs="breadcrumbs" />
            </template>
        </div>
        <div class="flex items-center ml-auto">
            <button @click="openSearch" class="ml-4 px-3 py-1 rounded bg-gray-100 hover:bg-gray-200 text-gray-700 border border-gray-300 flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <span>Search</span>
                <span class="ml-2 text-xs bg-gray-200 px-1 rounded">Ctrl+K</span>
            </button>
        </div>
        <CommandDialog v-model="showSearch">
            <CommandInput placeholder="Search clients, orders, invoices..." />
            <CommandGroup heading="Quick Links">
                <CommandItem @select="() => handleSelect('/clients')">Clients</CommandItem>
                <CommandItem @select="() => handleSelect('/orders')">Orders</CommandItem>
                <CommandItem @select="() => handleSelect('/invoices')">Invoices</CommandItem>
                <!-- Add more quick links as needed -->
            </CommandGroup>
            <!-- TODO: Dynamically render search results for clients, orders, invoices, etc. -->
        </CommandDialog>
    </header>
</template>
