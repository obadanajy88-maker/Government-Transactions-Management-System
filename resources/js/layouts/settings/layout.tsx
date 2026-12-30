import Heading from '@/components/heading';
import { cn } from '@/lib/utils';
import { Link, usePage } from '@inertiajs/react';

const navigation = [
    { title: 'الملف الشخصي', url: '/settings/profile' },
    { title: 'كلمة المرور', url: '/settings/password' },
    { title: 'المظهر', url: '/settings/appearance' },
];

export default function SettingsLayout({ children }: { children: React.ReactNode }) {
    const currentPath = usePage().url.split('?')[0];

    return (
        <div className="mx-auto grid w-full max-w-6xl gap-5 p-4 sm:gap-7 sm:p-7">
            <Heading title="إعدادات الحساب" description="حدّث بياناتك وكلمة المرور وتفضيلات العرض." />
            <div className="grid items-start gap-5 md:grid-cols-[12rem_minmax(0,1fr)]">
                <nav aria-label="أقسام إعدادات الحساب" className="border-border bg-card flex flex-wrap gap-1 rounded-xl border p-2 md:flex-col">
                    {navigation.map((item) => (
                        <Link
                            key={item.url}
                            href={item.url}
                            aria-current={currentPath === item.url ? 'page' : undefined}
                            className={cn(
                                'hover:bg-accent rounded-lg px-3 py-2 text-sm font-medium',
                                currentPath === item.url && 'bg-accent text-accent-foreground',
                            )}
                        >
                            {item.title}
                        </Link>
                    ))}
                </nav>
                <div className="border-border bg-card min-w-0 space-y-8 rounded-[var(--masar-radius)] border p-4 shadow-sm sm:p-6">
                    {children}
                </div>
            </div>
        </div>
    );
}
