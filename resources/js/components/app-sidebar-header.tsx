import { Breadcrumbs } from '@/components/breadcrumbs';
import { SidebarTrigger } from '@/components/ui/sidebar';
import type { BreadcrumbItem } from '@/types';

export function AppSidebarHeader({ breadcrumbs = [] }: { breadcrumbs?: BreadcrumbItem[] }) {
    return (
        <header className="border-border bg-card flex min-h-16 shrink-0 items-center gap-3 border-b px-4 sm:px-7">
            <SidebarTrigger aria-label="تبديل القائمة الجانبية" />
            <Breadcrumbs breadcrumbs={breadcrumbs} />
        </header>
    );
}
