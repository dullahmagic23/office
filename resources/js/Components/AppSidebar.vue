<script setup lang="ts">
import { computed } from 'vue';
import { Sidebar, SidebarContent, SidebarFooter, SidebarHeader, SidebarMenu, SidebarMenuButton, SidebarMenuItem } from '@/components/ui/sidebar';
import { type NavItem } from '@/types';
import { Link, usePage } from '@inertiajs/vue3';
import { LayoutGrid } from 'lucide-vue-next';
import ApplicationLogo from './ApplicationLogo.vue';


const mainNavItems: NavItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
        icon: LayoutGrid,
    },
];

const page = usePage();
interface Auth {
    user: {
        roles: string[];
    };
}

const auth = page.props.auth as Auth;
const isAdmin = computed(() => auth.user.roles.includes('admin'));
const isTeacher = computed(() => auth.user.roles.includes('teacher'));
const isAccountant = computed(() => auth.user.roles.includes('accountant'));
const isLibrarian = computed(() => auth.user.roles.includes('librarian'));
const isParent = computed(() => auth.user.roles.includes('guardian'));
const isSuperAdmin = computed(()=> auth.user.roles.includes('super_admin'))
</script>

<template>
    <Sidebar collapsible="icon" variant="inset" class="h-screen overflow-y-auto">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="route('dashboard')">
                            <ApplicationLogo/>
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
                <SidebarContent class="h-full overflow-y-auto">
                    <NavMain :items="mainNavItems" />
                    <!-- Conditional rendering based on the user's role -->
                    <!-- Admin's menu -->


                    <!-- Accountants menu (optional) -->
                </SidebarContent>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarFooter>
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
