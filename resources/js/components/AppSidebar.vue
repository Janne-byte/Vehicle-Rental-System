<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import {
    Building2,
    Car,
    IdCard,
    LayoutGrid,
    Tags,
    UserCheck,
} from '@lucide/vue';
import { computed } from 'vue';
import AppLogo from '@/components/AppLogo.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { dashboard } from '@/routes';
import { index as branchesIndex } from '@/routes/admin/branches';
import { index as vehicleTypesIndex } from '@/routes/admin/vehicle-types';
import { edit as customerProfile } from '@/routes/customer/profile';
import { index as customersIndex } from '@/routes/customers';
import { index as vehiclesIndex } from '@/routes/vehicles';
import type { NavItem } from '@/types';

const page = usePage();
const role = computed(() => page.props.auth.user.role);

// Each role sees only the screens it can use.
const mainNavItems = computed<NavItem[]>(() => {
    const items: NavItem[] = [
        { title: 'Dashboard', href: dashboard(), icon: LayoutGrid },
    ];

    if (role.value === 'admin' || role.value === 'staff') {
        items.push(
            { title: 'Vehicles', href: vehiclesIndex(), icon: Car },
            { title: 'Customers', href: customersIndex(), icon: UserCheck },
        );
    }

    if (role.value === 'customer') {
        items.push({
            title: 'My profile',
            href: customerProfile(),
            icon: IdCard,
        });
    }

    return items;
});

const adminNavItems = computed<NavItem[]>(() =>
    role.value === 'admin'
        ? [
              { title: 'Branches', href: branchesIndex(), icon: Building2 },
              { title: 'Vehicle types', href: vehicleTypesIndex(), icon: Tags },
          ]
        : [],
);
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="dashboard()">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" />
            <NavMain
                v-if="adminNavItems.length"
                :items="adminNavItems"
                label="Administration"
            />
        </SidebarContent>

        <SidebarFooter>
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
