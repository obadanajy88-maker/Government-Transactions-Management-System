import { type Appearance, useAppearance } from '@/hooks/use-appearance';
import { cn } from '@/lib/utils';
import { Monitor, Moon, Sun } from 'lucide-react';
import type { HTMLAttributes } from 'react';

const tabs = [
    { value: 'light', icon: Sun, label: 'فاتح' },
    { value: 'dark', icon: Moon, label: 'داكن' },
    { value: 'system', icon: Monitor, label: 'حسب الجهاز' },
] as const satisfies readonly { value: Appearance; icon: typeof Sun; label: string }[];

export default function AppearanceToggleTab({ className, ...props }: HTMLAttributes<HTMLDivElement>) {
    const { appearance, updateAppearance } = useAppearance();

    return (
        <div role="group" aria-label="ألوان الواجهة" className={cn('bg-muted inline-flex flex-wrap gap-1 rounded-lg p-1', className)} {...props}>
            {tabs.map(({ value, icon: Icon, label }) => (
                <button
                    key={value}
                    type="button"
                    aria-pressed={appearance === value}
                    onClick={() => updateAppearance(value)}
                    className={cn(
                        'flex min-h-11 cursor-pointer items-center gap-2 rounded-md px-3 text-sm transition-colors',
                        appearance === value ? 'bg-card text-primary shadow-xs' : 'text-muted-foreground hover:bg-accent hover:text-accent-foreground',
                    )}
                >
                    <Icon aria-hidden="true" size={16} />
                    {label}
                </button>
            ))}
        </div>
    );
}
