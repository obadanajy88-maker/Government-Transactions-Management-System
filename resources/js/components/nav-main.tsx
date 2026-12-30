import { SidebarGroup, SidebarMenu, SidebarMenuButton, SidebarMenuItem } from '@/components/ui/sidebar';
import type { NavItem } from '@/types';
import { Link, usePage } from '@inertiajs/react';

export function NavMain({ items }: { items: NavItem[] }) {
    const { url } = usePage();
    const path = url.split('?')[0];
    return (
        <nav aria-label="التنقل الرئيسي">
            <SidebarGroup className="px-2 py-0">
                <SidebarMenu>
                    {items.map((item) => {
                        const current = item.url === path || (item.url === '/settings/profile' && path.startsWith('/settings/'));
                        const label = <>{item.icon && <item.icon aria-hidden="true" />}<span>{item.title}</span></>;
                        return (
                            <SidebarMenuItem key={item.url}>
                                <SidebarMenuButton asChild isActive={current} tooltip={item.title}>
                                    {item.fullPage ? (
                                        <a href={item.url} aria-current={current ? 'page' : undefined}>{label}</a>
                                    ) : (
                                        <Link href={item.url} aria-current={current ? 'page' : undefined}>{label}</Link>
                                    )}
                                </SidebarMenuButton>
                            </SidebarMenuItem>
                        );
                    })}
                </SidebarMenu>
            </SidebarGroup>
        </nav>
    );
}
