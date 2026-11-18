<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import {
    Boxes,
    Briefcase,
    Building2,
    ExternalLink,
    FileText,
    Handshake,
    Image,
    LayoutGrid,
    Menu,
    Newspaper,
    Palette,
    PanelBottom,
} from '@lucide/vue';
import { computed } from 'vue';
import AppLogo from '@/components/AppLogo.vue';
import NavFooter from '@/components/NavFooter.vue';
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
import { dashboard, home } from '@/routes';
import { index as collectionsIndex } from '@/routes/admin/collections';
import { index as mediaIndex } from '@/routes/admin/media';
import { index as pagesIndex } from '@/routes/admin/pages';
import { edit as settingsEdit } from '@/routes/admin/settings';
import type { NavItem } from '@/types';

const canManageSettings = computed(
    () => usePage().props.auth.can.manageSettings,
);

const contentNavItems: NavItem[] = [
    { title: 'Dashboard', href: dashboard(), icon: LayoutGrid },
    { title: 'Pages', href: pagesIndex(), icon: FileText },
    { title: 'Projects', href: collectionsIndex('projects'), icon: Briefcase },
    {
        title: 'News & notices',
        href: collectionsIndex('posts'),
        icon: Newspaper,
    },
    { title: 'Brands', href: collectionsIndex('brands'), icon: Boxes },
    { title: 'Clients', href: collectionsIndex('clients'), icon: Handshake },
    { title: 'Media library', href: mediaIndex(), icon: Image },
];

const settingsNavItems: NavItem[] = [
    { title: 'Company info', href: settingsEdit('site'), icon: Building2 },
    { title: 'Theme', href: settingsEdit('theme'), icon: Palette },
    { title: 'Navigation', href: settingsEdit('navigation'), icon: Menu },
    { title: 'Footer', href: settingsEdit('footer'), icon: PanelBottom },
];

const footerNavItems: NavItem[] = [
    { title: 'View website', href: home.url(), icon: ExternalLink },
];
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
            <NavMain label="Content" :items="contentNavItems" />
            <NavMain
                v-if="canManageSettings"
                label="Website settings"
                :items="settingsNavItems"
            />
        </SidebarContent>

        <SidebarFooter>
            <NavFooter :items="footerNavItems" />
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
