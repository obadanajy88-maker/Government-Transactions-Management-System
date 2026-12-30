import { AppContent } from '@/components/app-content';
import { AppShell } from '@/components/app-shell';
import { AppSidebar } from '@/components/app-sidebar';
import { AppSidebarHeader } from '@/components/app-sidebar-header';
import type { BreadcrumbItem } from '@/types';

export default function AppSidebarLayout({ children, breadcrumbs = [] }: { children: React.ReactNode; breadcrumbs?: BreadcrumbItem[] }) {
    return (
        <AppShell variant="sidebar">
            <a className="masar-skip-link" href="#app-content">انتقل إلى المحتوى</a>
            <AppSidebar />
            <AppContent variant="sidebar" id="app-content" tabIndex={-1}>
                <AppSidebarHeader breadcrumbs={breadcrumbs} />
                {children}
                <footer className="border-border text-muted-foreground mt-auto border-t px-4 py-4 text-xs sm:px-7">
                    MASAR · مشروع جامعي تجريبي
                </footer>
            </AppContent>
        </AppShell>
    );
}
