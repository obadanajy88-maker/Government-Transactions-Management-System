import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/app-layout';
import type { SharedData } from '@/types';
import { Head, Link, usePage } from '@inertiajs/react';
import { ArrowLeft, ClipboardList, FilePlus2, LayoutGrid, Settings } from 'lucide-react';

const dashboards = {
    citizen: {
        title: 'لوحة المواطن',
        description: 'اختر نوع المعاملة وانتقل إلى نموذج الخدمة.',
        action: 'إرسال معاملة جديدة',
        href: '/citizen/transactions/create',
        icon: FilePlus2,
    },
    employee: {
        title: 'لوحة الموظف',
        description: 'اطّلع على المعاملات الواردة وتابع إجراءات معالجتها.',
        action: 'عرض المعاملات',
        href: '/employee/transactions',
        icon: ClipboardList,
    },
    manager: {
        title: 'لوحة المدير',
        description: 'راجع قائمة المعاملات وحالاتها من لوحة المعالجة.',
        action: 'إدارة المعاملات',
        href: '/employee/transactions',
        icon: ClipboardList,
    },
};

export default function DashboardOverview() {
    const { user } = usePage<SharedData>().props.auth;
    const dashboard = user.role ? dashboards[user.role] : undefined;
    const title = dashboard?.title ?? 'لوحة التحكم';
    const name = user.full_name || user.name;
    const ActionIcon = dashboard?.icon ?? LayoutGrid;

    return (
        <AppLayout breadcrumbs={[{ title, href: '/dashboard' }]}>
            <Head title={title} />
            <div className="mx-auto grid w-full max-w-6xl gap-5 p-4 sm:gap-7 sm:p-7">
                <header className="bg-card border-border flex flex-wrap items-center justify-between gap-5 rounded-[var(--masar-radius)] border p-5 shadow-sm sm:p-8">
                    <div className="min-w-0 space-y-2">
                        <p className="text-primary text-sm font-semibold">مرحباً، <bdi>{name}</bdi></p>
                        <h1 className="text-2xl font-bold sm:text-3xl">{title}</h1>
                        <p className="text-muted-foreground text-sm">{dashboard?.description ?? 'يمكنك إدارة بيانات حسابك من الإعدادات.'}</p>
                    </div>
                    <span className="bg-accent text-accent-foreground grid size-14 place-items-center rounded-xl">
                        <LayoutGrid aria-hidden="true" size={25} />
                    </span>
                </header>

                <div className="grid gap-4 sm:grid-cols-2">
                    {dashboard && (
                        <section className="bg-card border-border grid justify-items-start gap-4 rounded-[var(--masar-radius)] border p-5 shadow-sm">
                            <ActionIcon aria-hidden="true" className="text-primary" />
                            <h2 className="text-lg font-bold">{dashboard.action}</h2>
                            <Button asChild>
                                <a href={dashboard.href}>فتح الصفحة <ArrowLeft aria-hidden="true" /></a>
                            </Button>
                        </section>
                    )}
                    <section className="bg-card border-border grid justify-items-start gap-4 rounded-[var(--masar-radius)] border p-5 shadow-sm">
                        <Settings aria-hidden="true" className="text-primary" />
                        <h2 className="text-lg font-bold">إعدادات الحساب</h2>
                        <Button variant="outline" asChild>
                            <Link href={route('profile.edit')}>فتح الإعدادات <ArrowLeft aria-hidden="true" /></Link>
                        </Button>
                    </section>
                </div>
            </div>
        </AppLayout>
    );
}
