import { ChartColumn, Ellipsis, History, Plus } from 'lucide-react';
import type { LucideIcon } from 'lucide-react';
import { cn } from '@/lib/utils';
import type { ShellNavKey } from '@/components/app-shell-sidebar';

const items: { key: ShellNavKey; label: string; icon: LucideIcon }[] = [
    { key: 'catat', label: 'Catat', icon: Plus },
    { key: 'riwayat', label: 'Riwayat', icon: History },
    { key: 'laporan', label: 'Laporan', icon: ChartColumn },
    { key: 'pengaturan', label: 'Lainnya', icon: Ellipsis },
];

export default function AppShellBottomNav({ active }: { active: ShellNavKey }) {
    return (
        <nav
            aria-label="Navigasi utama"
            className="sticky bottom-0 flex items-start justify-between border border-line bg-surface px-[28px] py-[10px] lg:hidden"
        >
            {items.map(({ key, label, icon: Icon }) => {
                const isActive = key === active;

                return (
                    <span
                        key={key}
                        aria-current={isActive ? 'page' : undefined}
                        className="flex flex-col items-center gap-1"
                    >
                        <Icon
                            className={cn(
                                'size-[22px]',
                                isActive ? 'text-ink' : 'text-line',
                            )}
                        />
                        <span
                            className={cn(
                                'text-[11px] leading-[13px]',
                                isActive ? 'text-ink' : 'text-sub',
                            )}
                        >
                            {label}
                        </span>
                    </span>
                );
            })}
        </nav>
    );
}
