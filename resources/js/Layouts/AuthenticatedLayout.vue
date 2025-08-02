<script setup>
import { ref, onMounted, watch, nextTick, onUnmounted } from 'vue';
import { useAppearance } from '@/composables/useAppearance';
import AppearanceTabs from '@/Components/AppearanceTabs.vue';
const { appearance, updateAppearance } = useAppearance();
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import NavLink from '@/Components/NavLink.vue';
import { Link, router } from '@inertiajs/vue3';
import Notification from '@/Components/Notification.vue';
import NotificationBell from '@/Components/NotificationBell.vue';
import CommandDialog from '@/Components/ui/command/CommandDialog.vue';
import CommandInput from '@/Components/ui/command/CommandInput.vue';
import CommandGroup from '@/Components/ui/command/CommandGroup.vue';
import CommandItem from '@/Components/ui/command/CommandItem.vue';
import { Inertia } from '@inertiajs/inertia';

const sidebarOpen = ref(false);
const peopleOpen = ref(false);
const operationsOpen = ref(false);
const financeOpen = ref(false);
const reportsOpen = ref(false);
const biOpen = ref(false);
const comm = ref(false);
const whatsappOpen = ref(false);
const contactsOpen = ref(false);
const messagesOpen = ref(false);

const showSearch = ref(false);
const search = ref('');
const results = ref({ clients: [], orders: [], invoices: [], employees: [], payments: [], users: [] });
const isSearching = ref(false);
let debounceTimeout = null;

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

watch(search, (q) => {
    clearTimeout(debounceTimeout);
    if (!q) {
        results.value = { clients: [], orders: [], invoices: [], employees: [], payments: [], users: [] };
        return;
    }
    debounceTimeout = setTimeout(async () => {
        isSearching.value = true;
        try {
            const res = await fetch(`/search?q=${encodeURIComponent(q)}`);
            if (res.ok) {
                results.value = await res.json();
            } else {
                console.error('Search request failed:', res.status);
                // Keep previous results instead of clearing them on error
            }
        } catch (error) {
            console.error('Search request error:', error);
            // Keep previous results instead of clearing them on network error
        } finally {
            isSearching.value = false;
        }
    }, 200);
});

// Clean up the debounce timeout when component is unmounted
onUnmounted(() => {
    clearTimeout(debounceTimeout);
});

// Persist dropdown state in sessionStorage
onMounted(() => {
    peopleOpen.value = sessionStorage.getItem('sidebar-peopleOpen') === 'true';
    operationsOpen.value = sessionStorage.getItem('sidebar-operationsOpen') === 'true';
    financeOpen.value = sessionStorage.getItem('sidebar-financeOpen') === 'true';
    reportsOpen.value = sessionStorage.getItem('sidebar-reportsOpen') === 'true';
    biOpen.value = sessionStorage.getItem('sidebar-biOpen') === 'true';
    contactsOpen.value = sessionStorage.getItem('sidebar-contactsOpen') === 'true';
    comm.value = sessionStorage.getItem('sidebar-commOpen') === 'true';
    whatsappOpen.value = sessionStorage.getItem('sidebar-whatsappOpen') === 'true';
    messagesOpen.value = sessionStorage.getItem('sidebar-messagesOpen') === 'true';

    // Restore scroll position after a longer delay to ensure dropdowns work
    const savedScrollTop = sessionStorage.getItem('sidebar-scrollTop');
    if (savedScrollTop) {
        setTimeout(() => {
            const sidebarNav = document.querySelector('.sidebar-nav');
            if (sidebarNav) {
                sidebarNav.scrollTop = parseInt(savedScrollTop);
            }
        }, 200);
    }
});

// Save scroll position before navigation
const saveScrollPosition = () => {
    const sidebarNav = document.querySelector('.sidebar-nav');
    if (sidebarNav) {
        sessionStorage.setItem('sidebar-scrollTop', sidebarNav.scrollTop.toString());
    }
};

// Add scroll event listener to save position
onMounted(() => {
    const sidebarNav = document.querySelector('.sidebar-nav');
    if (sidebarNav) {
        sidebarNav.addEventListener('scroll', () => {
            sessionStorage.setItem('sidebar-scrollTop', sidebarNav.scrollTop.toString());
        });
    }
});

// Save scroll position before navigation using Inertia router
router.on('start', () => {
    saveScrollPosition();
});

watch(peopleOpen, val => sessionStorage.setItem('sidebar-peopleOpen', val));
watch(operationsOpen, val => sessionStorage.setItem('sidebar-operationsOpen', val));
watch(financeOpen, val => sessionStorage.setItem('sidebar-financeOpen', val));
watch(reportsOpen, val => sessionStorage.setItem('sidebar-reportsOpen', val));
watch(biOpen, val => sessionStorage.setItem('sidebar-biOpen', val));
watch(comm, val => sessionStorage.setItem('sidebar-commOpen', val));
watch(whatsappOpen, val => sessionStorage.setItem('sidebar-whatsappOpen', val));
watch(contactsOpen, val => sessionStorage.setItem('sidebar-contactsOpen', val));
watch(messagesOpen, val => sessionStorage.setItem('sidebar-messagesOpen', val));
</script>

<style scoped>
/* Custom scrollbar styles for the sidebar */
.scrollbar-thin::-webkit-scrollbar {
    width: 6px;
}

.scrollbar-thin::-webkit-scrollbar-track {
    background: #f3f4f6;
    border-radius: 3px;
}

.scrollbar-thin::-webkit-scrollbar-thumb {
    background: #d1d5db;
    border-radius: 3px;
}

.scrollbar-thin::-webkit-scrollbar-thumb:hover {
    background: #9ca3af;
}

/* Firefox scrollbar */
.scrollbar-thin {
    scrollbar-width: thin;
    scrollbar-color: #d1d5db #f3f4f6;
}
</style>

<template>
    <div>
        <Notification v-if="$page.props.success" :message="$page.props.success" type="success" />
        <Notification v-if="$page.props.error" :message="$page.props.error" type="error" />
    <div class="min-h-screen bg-gray-100 dark:bg-gray-900 flex">
            <!-- Sidebar -->
            <div
                :class="['fixed z-30 inset-y-0 left-0 w-64 transition duration-300 transform bg-white dark:bg-gray-900 border-r border-gray-200 dark:border-gray-800 flex flex-col', sidebarOpen ? 'translate-x-0' : '-translate-x-full', 'sm:translate-x-0']">
                <!-- Logo Header - Fixed -->
                <div class="flex-shrink-0 flex items-center h-16 px-4 border-b bg-white dark:bg-gray-900 border-gray-200 dark:border-gray-800">
                    <Link :href="route('dashboard')">
                    <ApplicationLogo class="block h-9 w-auto fill-current text-gray-800" />
                    </Link>
                </div>
                <!-- Navigation - Scrollable -->
                <nav
                    class="sidebar-nav flex-1 px-2 py-4 space-y-2 overflow-y-auto scrollbar-thin scrollbar-thumb-gray-300 dark:scrollbar-thumb-gray-700 scrollbar-track-gray-100 dark:scrollbar-track-gray-900 flex flex-col">
                    <NavLink :href="route('dashboard')" :active="route().current('dashboard')">
                        <span class="inline-flex items-center">
                            <svg class="w-5 h-5 mr-2 text-blue-500" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 12l2-2m0 0l7-7 7 7m-9 2v8m4-8v8m-4 0h4" />
                            </svg>
                            Dashboard
                        </span>
                    </NavLink>
                    <div class="my-1"></div>
                    <NavLink :href="route('notifications.index')" :active="route().current('notifications.index')">
                        <span class="inline-flex items-center">
                            <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                            Notifications
                        </span>
                    </NavLink>
                    <NavLink :href="route('calendar.index')" :active="route().current('calendar.index')">
                        <span class="inline-flex items-center">
                            <svg class="w-5 h-5 mr-2 text-pink-500" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <rect x="3" y="4" width="18" height="18" rx="2" />
                                <path d="M16 2v4M8 2v4M3 10h18" />
                            </svg>
                            Calendar
                        </span>
                    </NavLink>
                    <!--                    <NavLink :href="route('documents.index')" :active="route().current('documents.index')">-->
                    <!--                        <span class="inline-flex items-center">-->
                    <!--                            <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10M7 7v10a2 2 0 002 2h6a2 2 0 002-2V7M7 7h10"/></svg>-->
                    <!--                            Documents-->
                    <!--                        </span>-->
                    <!--                    </NavLink>-->
                    <!-- People Dropdown -->
                    <div>
                        <button @click="peopleOpen = !peopleOpen"
                            class="w-full flex items-center px-2 py-2 text-left text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800 rounded transition">
                            <svg class="w-5 h-5 mr-2 text-green-500" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-2a4 4 0 10-8 0 4 4 0 008 0z" />
                            </svg>
                            <span class="flex-1">People</span>
                            <svg :class="{ 'transform rotate-90': peopleOpen }"
                                class="w-4 h-4 ml-2 transition-transform" fill="none" stroke="currentColor"
                                stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                        <div v-show="peopleOpen" class="ml-8 flex flex-col space-y-1 mt-1">
                            <NavLink
                                v-if="$page.props.auth.user && $page.props.auth.user.permissions.includes('clients.view')"
                                :href="route('clients.index')" :active="route().current('clients.index')">
                                <span class="inline-flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-blue-400" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M5.121 17.804A13.937 13.937 0 0112 15c2.5 0 4.847.655 6.879 1.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    Clients
                                </span>
                            </NavLink>
                            <NavLink
                                v-if="$page.props.auth.user && $page.props.auth.user.permissions.includes('employees.view')"
                                :href="route('employees.index')" :active="route().current('employees.index')">
                                <span class="inline-flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-green-400" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M5.121 17.804A13.937 13.937 0 0112 15c2.5 0 4.847.655 6.879 1.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    Employees
                                </span>
                            </NavLink>
                            <NavLink
                                v-if="$page.props.auth.user && $page.props.auth.user.permissions.includes('users.view')"
                                :href="route('users.index')" :active="route().current('users.index')">
                                <span class="inline-flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                    Users
                                </span>
                            </NavLink>
                            <NavLink :href="route('vendors.index')" :active="route().current('vendors.index')">
                                <span class="inline-flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-indigo-500" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                    </svg>
                                    Vendors
                                </span>
                            </NavLink>
                            <NavLink :href="route('suppliers.index')" :active="route().current('suppliers.index')">
                                <span class="inline-flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-cyan-500" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3-1.343 3-3-1.343-3-3-3zm0 10c-4.418 0-8-1.79-8-4V6a2 2 0 012-2h12a2 2 0 012 2v8c0 2.21-3.582 4-8 4z" />
                                    </svg>
                                    Suppliers
                                </span>
                            </NavLink>
                        </div>
                    </div>
                    <!-- Operations Dropdown -->
                    <div>
                        <button @click="operationsOpen = !operationsOpen"
                            class="w-full flex items-center px-2 py-2 text-left text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800 rounded transition">
                            <svg class="w-5 h-5 mr-2 text-yellow-500" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 7v4a1 1 0 001 1h3m10-5h3a1 1 0 011 1v4a1 1 0 01-1 1h-3m-4 4v4m0 0H7a1 1 0 01-1-1v-4m8 5h4a1 1 0 001-1v-4m-5 5v-4" />
                            </svg>
                            <span class="flex-1">Operations</span>
                            <svg :class="{ 'transform rotate-90': operationsOpen }"
                                class="w-4 h-4 ml-2 transition-transform" fill="none" stroke="currentColor"
                                stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                        <div v-show="operationsOpen" class="ml-8 flex flex-col space-y-1 mt-1">
                            <NavLink :href="route('orders.index')" :active="route().current('orders.index')">
                                <span class="inline-flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-yellow-400" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3 7v4a1 1 0 001 1h3m10-5h3a1 1 0 011 1v4a1 1 0 01-1 1h-3m-4 4v4m0 0H7a1 1 0 01-1-1v-4m8 5h4a1 1 0 001-1v-4m-5 5v-4" />
                                    </svg>
                                    Orders
                                </span>
                            </NavLink>
                            <NavLink :href="route('services.index')" :active="route().current('services.index')">
                                <span class="inline-flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-purple-400" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 17v-2a4 4 0 018 0v2m-4-4V7a4 4 0 10-8 0v6m8 4v2a4 4 0 01-8 0v-2" />
                                    </svg>
                                    Services
                                </span>
                            </NavLink>
                            <NavLink :href="route('stationeries.index')"
                                :active="route().current('stationeries.index')">
                                <span class="inline-flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-pink-400" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M20 13V7a2 2 0 00-2-2H6a2 2 0 00-2 2v6m16 0v6a2 2 0 01-2 2H6a2 2 0 01-2-2v-6m16 0H4" />
                                    </svg>
                                    Stationeries
                                </span>
                            </NavLink>
                            <NavLink :href="route('units.index')" :active="route().current('units.index')">
                                <span class="inline-flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-green-400" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"
                                            fill="none" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h8M12 8v8" />
                                    </svg>
                                    Units
                                </span>
                            </NavLink>
                            <NavLink :href="route('categories.index')" :active="route().current('categories.index')">
                                <span class="inline-flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M4 6h16M4 12h16M4 18h16" />
                                    </svg>
                                    Categories
                                </span>
                            </NavLink>
                        </div>
                    </div>
                    <!-- Communication Dropdown -->
                    <div>
                        <button @click='comm = !comm'
                            class='w-full flex items-center px-2 py-2 text-left text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800 rounded transition'>
                            <svg class='w-5 h-5 mr-2 text-orange-600' fill='none' stroke='currentColor' stroke-width='2'
                                viewBox='0 0 24 24'>
                                <path stroke-linecap='round' stroke-linejoin='round'
                                    d='M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z' />
                            </svg>
                            <span class='flex-1'>SMS</span>
                            <svg :class="{ 'transform rotate-90': comm }" class='w-4 h-4 ml-2 transition-transform'
                                fill='none' stroke='currentColor' stroke-width='2' viewBox='0 0 24 24'>
                                <path stroke-linecap='round' stroke-linejoin='round' d='M9 5l7 7-7 7' />
                            </svg>
                        </button>
                        <div v-show='comm' class='ml-8 flex flex-col space-y-1 mt-1'>
                            <NavLink :href="route('messages.create')" :active="route().current('messages.create')">
                                <span class='inline-flex items-center'>
                                    <svg class='w-4 h-4 mr-2 text-orange-400' fill='none' stroke='currentColor'
                                        stroke-width='2' viewBox='0 0 24 24'>
                                        <path stroke-linecap='round' stroke-linejoin='round'
                                            d='M12 19l9 2-9-18-9 18 9-2zm0 0v-8' />
                                    </svg>
                                    Send Message
                                </span>
                            </NavLink>
                            <NavLink :href="route('messages.bulk')" :active="route().current('messages.bulk')">
                                <span class='inline-flex items-center'>
                                    <svg class='w-4 h-4 mr-2 text-orange-400' fill='none' stroke='currentColor'
                                        stroke-width='2' viewBox='0 0 24 24'>
                                        <path stroke-linecap='round' stroke-linejoin='round'
                                            d='M8.5 17.5l-5-3 5-3m7 6l5-3-5-3M3 17.5v-6l7 3-7 3zm18 0v-6l-7 3 7 3z' />
                                    </svg>
                                    Send Bulk Messages
                                </span>
                            </NavLink>
                            <NavLink :href="route('messages.index')" :active="route().current('messages.index')">
                                <span class='inline-flex items-center'>
                                    <svg class='w-4 h-4 mr-2 text-orange-400' fill='none' stroke='currentColor'
                                        stroke-width='2' viewBox='0 0 24 24'>
                                        <path stroke-linecap='round' stroke-linejoin='round'
                                            d='M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z' />
                                    </svg>
                                    Messages
                                </span>
                            </NavLink>
                        </div>
                    </div>

                    <!-- WhatsApp Dropdown -->
                    <div>
                        <button @click='whatsappOpen = !whatsappOpen'
                            class='w-full flex items-center px-2 py-2 text-left text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800 rounded transition'>
                            <svg class="w-5 h-5 mr-2 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.031-.967-.273-.099-.472-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.149-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.447-.52.149-.174.198-.298.298-.497.099-.198.05-.372-.025-.521-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.007-.372-.009-.571-.009-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.099 3.205 5.077 4.372.71.306 1.263.489 1.695.625.712.227 1.36.195 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.413-.074-.124-.272-.198-.57-.347zm-5.421 6.13h-.001a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.999-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.455 4.436-9.89 9.893-9.89 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.995c-.003 5.456-4.438 9.891-9.895 9.891zm8.413-18.306A11.815 11.815 0 0012.05 0C5.495 0 .06 5.435.058 12.086c0 2.13.557 4.213 1.615 6.044L0 24l6.063-1.593a11.93 11.93 0 005.978 1.527h.005c6.554 0 11.989-5.435 11.991-12.086a11.92 11.92 0 00-3.502-8.486z"/>
                            </svg>
                            <span class='flex-1'>WhatsApp</span>
                            <svg :class="{ 'transform rotate-90': whatsappOpen }"
                                class='w-4 h-4 ml-2 transition-transform' fill='none' stroke='currentColor'
                                stroke-width='2' viewBox='0 0 24 24'>
                                <path stroke-linecap='round' stroke-linejoin='round' d='M9 5l7 7-7 7' />
                            </svg>
                        </button>
                        <div v-show='whatsappOpen' class='ml-8 flex flex-col space-y-1 mt-1'>
                            <div>
                                <button @click="contactsOpen = !contactsOpen"
                                    class="w-full flex items-center px-2 py-2 text-left text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800 rounded transition">
                                    <svg class="w-4 h-4 mr-2 text-green-500" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="10" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01" />
                                    </svg>
                                    <span class="flex-1">Contacts</span>
                                    <svg :class="{ 'transform rotate-90': contactsOpen }"
                                        class="w-4 h-4 ml-2 transition-transform" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                    </svg>
                                </button>
                                <div v-show="contactsOpen" class="ml-8 flex flex-col space-y-1 mt-1">
                                    <NavLink :href="route('whatsapp.contacts.create')"
                                        :active="route().current('whatsapp.contacts.create')">
                                        <span class="inline-flex items-center">
                                            <svg class="w-4 h-4 mr-2 text-green-400" fill="none" stroke="currentColor"
                                                stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 4v16m8-8H4" />
                                            </svg>
                                            Add Contact
                                        </span>
                                    </NavLink>
                                    <NavLink :href="route('whatsapp.contacts.index')"
                                        :active="route().current('whatsapp.contacts.index')">
                                        <span class="inline-flex items-center">
                                            <svg class="w-4 h-4 mr-2 text-blue-400" fill="none" stroke="currentColor"
                                                stroke-width="2" viewBox="0 0 24 24">
                                                <circle cx="12" cy="12" r="10" />
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M8 16h8M8 12h8M8 8h8" />
                                            </svg>
                                            Manage Contacts
                                        </span>
                                    </NavLink>
                                </div>
                            </div>

                            <div>
                                <button @click="messagesOpen = !messagesOpen"
                                    class="w-full flex items-center px-2 py-2 text-left text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800 rounded transition">
                                    <svg class="w-4 h-4 mr-2 text-green-400" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <rect x="4" y="4" width="16" height="16" rx="2" />
                                        <path d="M8 12h8M12 8v8" />
                                    </svg>
                                    <span class="flex-1">Messages</span>
                                    <svg :class="{ 'transform rotate-90': messagesOpen }"
                                        class="w-4 h-4 ml-2 transition-transform" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                    </svg>
                                </button>
                                <div v-show="messagesOpen" class="ml-8 flex flex-col space-y-1 mt-1">
                                    <NavLink :href="route('whatsapp.create')"
                                        :active="route().current('whatsapp.create')">
                                        <span class='inline-flex items-center'>
                                            <svg class='w-4 h-4 mr-2 text-green-400' fill='none' stroke='currentColor'
                                                stroke-width='2' viewBox='0 0 24 24'>
                                                <path stroke-linecap='round' stroke-linejoin='round'
                                                    d='M12 19l9 2-9-18-9 18 9-2zm0 0v-8' />
                                            </svg>
                                            Send Message
                                        </span>
                                    </NavLink>
                                    <NavLink :href="route('whatsapp.bulk.create')"
                                        :active="route().current('whatsapp.bulk.create')">
                                        <span class='inline-flex items-center'>
                                            <svg class='w-4 h-4 mr-2 text-green-400' fill='none' stroke='currentColor'
                                                stroke-width='2' viewBox='0 0 24 24'>
                                                <path stroke-linecap='round' stroke-linejoin='round'
                                                    d='M8.5 17.5l-5-3 5-3m7 6l5-3-5-3M3 17.5v-6l7 3-7 3zm18 0v-6l-7 3 7 3z' />
                                            </svg>
                                            Send Bulk Messages
                                        </span>
                                    </NavLink>
                                    <NavLink :href="route('whatsapp.messages.index')"
                                        :active="route().current('whatsapp.messages.index')">
                                        <span class='inline-flex items-center'>
                                            <svg class='w-4 h-4 mr-2 text-green-400' fill='none' stroke='currentColor'
                                                stroke-width='2' viewBox='0 0 24 24'>
                                                <path stroke-linecap='round' stroke-linejoin='round'
                                                    d='M4 5h16a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1z' />
                                                <path stroke-linecap='round' stroke-linejoin='round'
                                                    d='M7 8h10M7 12h10M7 16h10' />
                                            </svg>
                                            Message Messages
                                        </span>
                                    </NavLink>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Finance Dropdown -->
                    <div>
                        <button @click="financeOpen = !financeOpen"
                            class="w-full flex items-center px-2 py-2 text-left text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800 rounded transition">
                            <svg class="w-5 h-5 mr-2 text-red-500" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3-1.343 3-3-1.343-3-3-3zm0 10c-4.418 0-8-1.79-8-4V6a2 2 0 012-2h12a2 2 0 012 2v8c0 2.21-3.582 4-8 4z" />
                            </svg>
                            <span class="flex-1">Finance</span>
                            <svg :class="{ 'transform rotate-90': financeOpen }"
                                class="w-4 h-4 ml-2 transition-transform" fill="none" stroke="currentColor"
                                stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                        <div v-show="financeOpen" class="ml-8 flex flex-col space-y-1 mt-1">
                            <NavLink :href="route('expenses.index')" :active="route().current('expenses.index')">
                                <span class="inline-flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-red-400" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3-1.343 3-3-1.343-3-3-3zm0 10c-4.418 0-8-1.79-8-4V6a2 2 0 012-2h12a2 2 0 012 2v8c0 2.21-3.582 4-8 4z" />
                                    </svg>
                                    Expenses
                                </span>
                            </NavLink>
                            <NavLink :href="route('purchases.index')" :active="route().current('purchases.index')">
                                <span class="inline-flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-purple-400" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                    </svg>
                                    Purchases
                                </span>
                            </NavLink>
                            <NavLink :href="route('payrolls.index')" :active="route().current('payrolls.index')">
                                <span class="inline-flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-teal-400" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3 17v-2a4 4 0 018 0v2m4-4V7a4 4 0 10-8 0v6m8 4v2a4 4 0 01-8 0v-2" />
                                    </svg>
                                    Payrolls
                                </span>
                            </NavLink>
                            <NavLink :href="route('bonuses.index')" :active="route().current('bonuses.index')">
                                <span class="inline-flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-indigo-400" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 17v-2a4 4 0 018 0v2m-4-4V7a4 4 0 10-8 0v6m8 4v2a4 4 0 01-8 0v-2" />
                                    </svg>
                                    Bonuses
                                </span>
                            </NavLink>
                            <NavLink :href="route('payments.index')" :active="route().current('payments.index')">
                                <span class="inline-flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-blue-400" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3-1.343 3-3-1.343-3-3-3zm0 10c-4.418 0-8-1.79-8-4V6a2 2 0 012-2h12a2 2 0 012 2v8c0 2.21-3.582 4-8 4z" />
                                    </svg>
                                    Payments
                                </span>
                            </NavLink>
                            <NavLink :href="route('invoices.index')" :active="route().current('invoices.index')">
                                <span class="inline-flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-orange-400" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 17v-2a4 4 0 018 0v2m-4-4V7a4 4 0 10-8 0v6m8 4v2a4 4 0 01-8 0v-2" />
                                    </svg>
                                    Invoices
                                </span>
                            </NavLink>
                        </div>
                    </div>
                    <!-- Reports Dropdown -->
                    <div>
                        <button @click="reportsOpen = !reportsOpen"
                            class="w-full flex items-center px-2 py-2 text-left text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800 rounded transition">
                            <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 17v-2a4 4 0 018 0v2m-4-4a4 4 0 00-4-4V7a4 4 0 018 0v2a4 4 0 00-4 4z" />
                            </svg>
                            <span class="flex-1">Reports</span>
                            <svg :class="{ 'transform rotate-90': reportsOpen }"
                                class="w-4 h-4 ml-2 transition-transform" fill="none" stroke="currentColor"
                                stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                        <div v-show="reportsOpen" class="ml-8 flex flex-col space-y-1 mt-1">
                            <NavLink :href="route('reports.index')" :active="route().current('reports.index')">
                                <span class="inline-flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-blue-400" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3 12l2-2m0 0l7-7 7 7m-9 2v8m4-8v8m-4 0h4" />
                                    </svg>
                                    Dashboard
                                </span>
                            </NavLink>
                            <NavLink :href="route('reports.purchases')" :active="route().current('reports.purchases')">
                                <span class="inline-flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-purple-400" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                    </svg>
                                    Purchases
                                </span>
                            </NavLink>
                            <NavLink :href="route('reports.expenses')" :active="route().current('reports.expenses')">
                                <span class="inline-flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-red-400" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3-1.343 3-3-1.343-3-3-3zm0 10c-4.418 0-8-1.79-8-4V6a2 2 0 012-2h12a2 2 0 012 2v8c0 2.21-3.582 4-8 4z" />
                                    </svg>
                                    Expenses
                                </span>
                            </NavLink>
                            <NavLink :href="route('reports.orders')" :active="route().current('reports.orders')">
                                <span class="inline-flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-yellow-400" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3 7v4a1 1 0 001 1h3m10-5h3a1 1 0 011 1v4a1 1 0 01-1 1h-3m-4 4v4m0 0H7a1 1 0 01-1-1v-4m8 5h4a1 1 0 001-1v-4m-5 5v-4" />
                                    </svg>
                                    Orders
                                </span>
                            </NavLink>
                            <NavLink :href="route('reports.stationeries')"
                                :active="route().current('reports.stationeries')">
                                <span class="inline-flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-pink-400" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M20 13V7a2 2 0 00-2-2H6a2 2 0 00-2 2v6m16 0v6a2 2 0 01-2 2H6a2 2 0 01-2-2v-6m16 0H4" />
                                    </svg>
                                    Stationeries
                                </span>
                            </NavLink>
                        </div>
                    </div>
                    <!-- Business Intelligence Dropdown -->
                    <div v-if="$page.props.auth.user && $page.props.auth.user.roles.includes('Admin')">
                        <button @click="biOpen = !biOpen"
                            class="w-full flex items-center px-2 py-2 text-left text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800 rounded transition">
                            <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                            <span class="flex-1">Business Intelligence</span>
                            <svg :class="{ 'transform rotate-90': biOpen }" class="w-4 h-4 ml-2 transition-transform"
                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                        <div v-show="biOpen" class="ml-8 flex flex-col space-y-1 mt-1">
                            <NavLink :href="route('bi.dashboard')" :active="route().current('bi.dashboard')">
                                <span class="inline-flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-purple-400" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3 12l2-2m0 0l7-7 7 7m-9 2v8m4-8v8m-4 0h4" />
                                    </svg>
                                    Dashboard
                                </span>
                            </NavLink>
                            <NavLink :href="route('bi.clients')" :active="route().current('bi.clients')">
                                <span class="inline-flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-blue-400" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M5.121 17.804A13.937 13.937 0 0112 15c2.5 0 4.847.655 6.879 1.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    Client Analytics
                                </span>
                            </NavLink>
                            <NavLink :href="route('bi.revenue')" :active="route().current('bi.revenue')">
                                <span class="inline-flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-green-400" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3-1.343 3-3-1.343-3-3-3zm0 10c-4.418 0-8-1.79-8-4V6a2 2 0 012-2h12a2 2 0 012 2v8c0 2.21-3.582 4-8 4z" />
                                    </svg>
                                    Revenue Analytics
                                </span>
                            </NavLink>
                            <NavLink :href="route('bi.employees')" :active="route().current('bi.employees')">
                                <span class="inline-flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-indigo-400" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-2a4 4 0 10-8 0 4 4 0 008 0z" />
                                    </svg>
                                    Employee Analytics
                                </span>
                            </NavLink>
                            <NavLink :href="route('bi.financial')" :active="route().current('bi.financial')">
                                <span class="inline-flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-red-400" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                    </svg>
                                    Financial Analytics
                                </span>
                            </NavLink>
                            <NavLink :href="route('bi.operational')" :active="route().current('bi.operational')">
                                <span class="inline-flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-yellow-400" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                    Operational Analytics
                                </span>
                            </NavLink>
                            <NavLink :href="route('bi.custom-reports')" :active="route().current('bi.custom-reports')">
                                <span class="inline-flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-cyan-400" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 17v-2a4 4 0 018 0v2m-4-4a4 4 0 00-4-4V7a4 4 0 018 0v2a4 4 0 00-4 4z" />
                                    </svg>
                                    Custom Reports
                                </span>
                            </NavLink>
                        </div>
                    </div>


                    <!-- Administration Section -->
                    <div class="mt-6 pt-6">
                        <div class="px-2 py-1 text-xs text-gray-400 dark:text-gray-500 uppercase tracking-wider">Administration</div>
                        <div class="flex flex-col space-y-1">
                            <NavLink v-if="$page.props.auth.user && $page.props.auth.user.roles.includes('Admin')"
                                :href="route('company.index')" :active="route().current('company.index')">
                                <span class="inline-flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-blue-700" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <rect x="4" y="4" width="16" height="16" rx="2" />
                                        <path d="M8 12h8M12 8v8" />
                                    </svg>
                                    Company
                                </span>
                            </NavLink>
                            <NavLink v-if="$page.props.auth.user && $page.props.auth.user.roles.includes('Admin')"
                                :href="route('payment-methods.index')"
                                :active="route().current('payment-methods.index')">
                                <span class="inline-flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-green-700" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <rect x="4" y="4" width="16" height="16" rx="2" />
                                        <path d="M8 12h8M12 8v8" />
                                    </svg>
                                    Payment Methods
                                </span>
                            </NavLink>
                            <NavLink :href="route('roles.index')" :active="route().current('roles.index')">
                                <span class="inline-flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-gray-700" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="10" />
                                        <path d="M12 6v6l4 2" />
                                    </svg>
                                    Roles
                                </span>
                            </NavLink>
                            <NavLink :href="route('permissions.index')" :active="route().current('permissions.index')">
                                <span class="inline-flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-yellow-700" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <rect x="4" y="4" width="16" height="16" rx="2" />
                                        <path d="M8 12h8M12 8v8" />
                                    </svg>
                                    Permissions
                                </span>
                            </NavLink>
                        </div>
                    </div>
                </nav>
                <!-- Sidebar overlay for mobile -->
                <div v-show="sidebarOpen" class="fixed inset-0 z-20 bg-black bg-opacity-30 dark:bg-opacity-60 sm:hidden"
                    @click="sidebarOpen = false"></div>
            </div>
            <!-- Main content -->
            <div class="flex-1 flex flex-col min-h-screen sm:ml-64 bg-gray-50 dark:bg-gray-950">
                <!-- Topbar for mobile -->
                <div
                    class="flex items-center h-16 px-4 py-4 bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-800 sm:hidden fixed top-0 left-0 right-0 z-40 justify-between">
                    <div class="flex items-center">
                        <button @click="sidebarOpen = !sidebarOpen"
                            class="text-gray-500 dark:text-gray-200 focus:outline-none focus:text-gray-700 dark:focus:text-white">
                            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                        <span class="ml-4 font-bold text-lg text-gray-800 dark:text-gray-100">{{ $page.props.company?.name || 'Admin Panel' }}</span>
                    </div>
                    <div class="flex items-center gap-4">
                        <NotificationBell />
                        <Dropdown align="right" width="48">
                            <template #trigger>
                                <span class="inline-flex rounded-md">
                                    <button type="button"
                                        class="flex items-center rounded-md border border-transparent bg-white dark:bg-gray-900 px-3 py-2 text-sm font-medium leading-4 text-gray-500 dark:text-gray-200 transition duration-150 ease-in-out hover:text-gray-700 dark:hover:text-white focus:outline-none">
                                        <span class="mr-2">{{ $page.props.auth.user.name }}</span>
                                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                            fill="currentColor">
                                            <path fill-rule="evenodd"
                                                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                </span>
                            </template>
                            <template #content>
                                <DropdownLink :href="route('profile.edit')">Profile</DropdownLink>
                                <DropdownLink :href="route('password.edit')">Change Password</DropdownLink>
                                <DropdownLink :href="route('logout')" method="post" as="button">Log Out</DropdownLink>
                            </template>
                        </Dropdown>
                    </div>
                </div>
                <!-- Page Heading - Fixed for desktop -->
                <header
                    class="bg-gradient-to-r from-white via-gray-50 to-gray-100 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 shadow-sm fixed top-0 left-0 right-0 z-30 sm:ml-64 flex items-center h-16 px-6 border-b border-gray-200 dark:border-gray-800 hidden sm:flex py-3"
                    style="backdrop-filter: blur(2px);">
                    <div class="flex-1 flex items-center gap-4">
                        <slot name="header" />
                    </div>
                    <div class="flex items-center ml-4 gap-4">
                        <AppearanceTabs />
                        <NotificationBell class="hover:bg-gray-100 dark:hover:bg-gray-800 rounded-full p-2 transition" />
                        <!-- Global Search Trigger -->
                        <button @click="openSearch"
                            class="px-4 py-2 rounded-lg bg-white dark:bg-gray-900 hover:bg-blue-50 dark:hover:bg-gray-800 text-blue-700 dark:text-blue-200 border border-gray-200 dark:border-gray-700 shadow-sm flex items-center gap-2 transition font-medium focus:ring-2 focus:ring-blue-200 dark:focus:ring-blue-900">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="8" />
                                <line x1="21" y1="21" x2="16.65" y2="16.65" />
                            </svg>
                            <span class="hidden sm:inline">Search</span>
                            <span class="ml-2 text-xs bg-blue-100 dark:bg-blue-900 dark:text-blue-200 text-blue-700 px-1.5 py-0.5 rounded">Ctrl+K</span>
                        </button>
                        <Dropdown align="right" width="48">
                            <template #trigger>
                                <span class="inline-flex rounded-md">
                                    <button type="button"
                                        class="flex items-center rounded-md border border-transparent bg-white dark:bg-gray-900 px-3 py-2 text-sm font-medium leading-4 text-gray-500 dark:text-gray-200 transition duration-150 ease-in-out hover:text-gray-700 dark:hover:text-white focus:outline-none">
                                        <span class="mr-2">{{ $page.props.auth.user.name }}</span>
                                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                            fill="currentColor">
                                            <path fill-rule="evenodd"
                                                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                </span>
                            </template>
                            <template #content>
                                <DropdownLink :href="route('profile.edit')">Profile</DropdownLink>
                                <DropdownLink :href="route('password.edit')">Change Password</DropdownLink>
                                <DropdownLink :href="route('logout')" method="post" as="button">Log Out</DropdownLink>
                            </template>
                        </Dropdown>
                    </div>
                </header>
                <!-- Global Search Dialog -->
                <CommandDialog v-model="showSearch">
                    <CommandInput v-model="search"
                        placeholder="Search clients, orders, invoices, employees, payments, users..."
                        style="border: 1px solid #e5e7eb; box-shadow: 0 1px 2px rgba(0,0,0,0.03); margin-bottom: 0.5rem;" />
                    <div v-if="isSearching && search" class="px-4 py-2 text-sm text-gray-500">
                        <div class="flex items-center">
                            <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-blue-500"
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                </path>
                            </svg>
                            Searching...
                        </div>
                    </div>
                    <CommandGroup heading="Clients" v-if="results.clients.length">
                        <CommandItem v-for="c in results.clients" :key="'client-' + c.id"
                            @select="() => handleSelect(`/clients/${c.id}/edit`)">
                            <span class="inline-flex items-center"><svg class="w-4 h-4 mr-2 text-blue-500" fill="none"
                                    stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="10" />
                                    <path d="M12 16v-4m0 0V8m0 4h4m-4 0H8" />
                                </svg>{{ c.name }}</span>
                        </CommandItem>
                    </CommandGroup>
                    <CommandGroup heading="Orders" v-if="results.orders.length">
                        <CommandItem v-for="o in results.orders" :key="'order-' + o.id"
                            @select="() => handleSelect(`/orders/${o.id}/edit`)">
                            <span class="inline-flex items-center"><svg class="w-4 h-4 mr-2 text-yellow-500" fill="none"
                                    stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <rect x="4" y="4" width="16" height="16" rx="2" />
                                    <path d="M8 12h8M12 8v8" />
                                </svg>Order #{{ o.id }} <span v-if="o.notes">- {{ o.notes }}</span></span>
                        </CommandItem>
                    </CommandGroup>
                    <CommandGroup heading="Invoices" v-if="results.invoices.length">
                        <CommandItem v-for="i in results.invoices" :key="'invoice-' + i.id"
                            @select="() => handleSelect(`/invoices/${i.id}/edit`)">
                            <span class="inline-flex items-center"><svg class="w-4 h-4 mr-2 text-green-500" fill="none"
                                    stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <rect x="4" y="4" width="16" height="16" rx="2" />
                                    <path d="M8 12h8M12 8v8" />
                                </svg>Invoice #{{ i.invoice_number }}</span>
                        </CommandItem>
                    </CommandGroup>
                    <CommandGroup heading="Employees" v-if="results.employees.length">
                        <CommandItem v-for="e in results.employees" :key="'employee-' + e.id"
                            @select="() => handleSelect(`/employees/${e.id}/edit`)">
                            <span class="inline-flex items-center"><svg class="w-4 h-4 mr-2 text-purple-500" fill="none"
                                    stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <circle cx="12" cy="8" r="4" />
                                    <path d="M6 20v-2a4 4 0 014-4h0a4 4 0 014 4v2" />
                                </svg>{{ e.name }} <span v-if="e.email" class="ml-2 text-xs text-gray-400">{{ e.email
                                    }}</span></span>
                        </CommandItem>
                    </CommandGroup>
                    <CommandGroup heading="Payments" v-if="results.payments.length">
                        <CommandItem v-for="p in results.payments" :key="'payment-' + p.id"
                            @select="() => handleSelect(`/payments/${p.id}/edit`)">
                            <span class="inline-flex items-center"><svg class="w-4 h-4 mr-2 text-pink-500" fill="none"
                                    stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <rect x="4" y="4" width="16" height="16" rx="2" />
                                    <path d="M8 12h8M12 8v8" />
                                </svg>Payment #{{ p.id }} - {{ p.amount }} TZS <span v-if="p.notes"
                                    class="ml-2 text-xs text-gray-400">{{ p.notes }}</span></span>
                        </CommandItem>
                    </CommandGroup>
                    <CommandGroup heading="Users" v-if="results.users.length">
                        <CommandItem v-for="u in results.users" :key="'user-' + u.id"
                            @select="() => handleSelect(`/users/${u.id}/edit`)">
                            <span class="inline-flex items-center"><svg class="w-4 h-4 mr-2 text-indigo-500" fill="none"
                                    stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <circle cx="12" cy="8" r="4" />
                                    <path d="M6 20v-2a4 4 0 014-4h0a4 4 0 014 4v2" />
                                </svg>{{ u.name }} <span v-if="u.email" class="ml-2 text-xs text-gray-400">{{ u.email
                                    }}</span></span>
                        </CommandItem>
                    </CommandGroup>
                    <CommandGroup
                        v-if="!isSearching && !results.clients.length && !results.orders.length && !results.invoices.length && !results.employees.length && !results.payments.length && !results.users.length && search">
                        <div class="px-4 py-2 text-gray-400">No results found.</div>
                    </CommandGroup>
                </CommandDialog>
                <!-- Page Content -->
                <main class="flex-1 pt-16 sm:pt-16 overflow-y-auto bg-gray-50 dark:bg-gray-950">
                    <slot />
                </main>
            </div>
        </div>
    </div>
</template>
