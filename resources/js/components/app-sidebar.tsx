import { NavMain } from '@/components/nav-main';
import { NavUser } from '@/components/nav-user';
import { Sidebar, SidebarContent, SidebarFooter, SidebarHeader, SidebarMenu, SidebarMenuButton, SidebarMenuItem } from '@/components/ui/sidebar';
import type { NavItem, SharedData } from '@/types';
import { Link, usePage } from '@inertiajs/react';
import { ClipboardList, FilePlus2, LayoutGrid, Settings } from 'lucide-react';
import AppLogo from './app-logo';

export function AppSidebar() {
    const { user } = usePage<SharedData>().props.auth;
    const items: NavItem[] = [{ title: 'لوحة التحكم', url: '/dashboard', icon: LayoutGrid }];
    if (user.role === 'citizen') {
        items.push({ title: 'معاملة جديدة', url: '/citizen/transactions/create', icon: FilePlus2, fullPage: true });
    } else if (user.role === 'employee' || user.role === 'manager') {
        items.push({ title: 'المعاملات الواردة', url: '/employee/transactions', icon: ClipboardList, fullPage: true });
    }
    items.push({ title: 'إعدادات الحساب', url: '/settings/profile', icon: Settings });

    return (
        <Sidebar side="right" collapsible="icon" className="border-sidebar-border">
            <SidebarHeader className="border-sidebar-border border-b p-3">
                <SidebarMenu>
                    <SidebarMenuItem>
                        <SidebarMenuButton size="lg" tooltip="لوحة التحكم" asChild>
                            <Link href="/dashboard"><AppLogo /></Link>
                        </SidebarMenuButton>
                    </SidebarMenuItem>
                </SidebarMenu>
            </SidebarHeader>
            <SidebarContent className="pt-3">
                <NavMain items={items} />
            </SidebarContent>
            <SidebarFooter className="border-sidebar-border border-t p-3">
                <NavUser />
            </SidebarFooter>
        </Sidebar>
    );
}
