import AppLogo from '@/components/app-logo';

interface AuthLayoutProps {
    children: React.ReactNode;
    title: string;
    description: string;
}

export default function AuthSimpleLayout({ children, title, description }: AuthLayoutProps) {
    return (
        <main className="bg-background grid min-h-svh place-items-center px-4 py-8">
            <section aria-labelledby="auth-page-title" className="bg-card border-border grid w-full max-w-[30rem] gap-6 rounded-[var(--masar-radius)] border p-5 shadow-sm sm:p-8">
                <a href={route('home')} className="w-fit rounded-md"><AppLogo /></a>
                <header className="space-y-2">
                    <h1 id="auth-page-title" className="text-2xl font-bold">{title}</h1>
                    <p className="text-muted-foreground text-sm leading-6">{description}</p>
                </header>
                {children}
            </section>
        </main>
    );
}
