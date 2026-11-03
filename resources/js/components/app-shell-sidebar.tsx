import { ChartColumn, History, Lock, Plus, Settings } from 'lucide-react';
import type { LucideIcon } from 'lucide-react';
import { cn } from '@/lib/utils';

export type ShellNavKey =
    | 'catat'
    | 'riwayat'
    | 'laporan'
    | 'tutup-periode'
    | 'pengaturan';

const items: { key: ShellNavKey; label: string; icon: LucideIcon }[] = [
    { key: 'catat', label: 'Catat cepat', icon: Plus },
    { key: 'riwayat', label: 'Riwayat', icon: History },
    { key: 'laporan', label: 'Laporan', icon: ChartColumn },
    { key: 'tutup-periode', label: 'Tutup periode', icon: Lock },
    { key: 'pengaturan', label: 'Pengaturan', icon: Settings },
];

export default function AppShellSidebar({ active }: { active: ShellNavKey }) {
    return (
        <aside className="sticky top-0 hidden h-dvh w-[220px] shrink-0 flex-col justify-between border border-line bg-surface p-5 lg:flex">
            <div className="flex w-full flex-col gap-[6px]">
                <span className="text-[18px] leading-[22px] font-semibold text-ink">
                    Catatan Kas
                </span>

                <span
                    aria-hidden="true"
                    className="h-3 w-px shrink-0 bg-surface"
                />

                <nav className="flex w-full flex-col gap-[6px]">
                    {items.map(({ key, label, icon: Icon }) => {
                        const isActive = key === active;
                        const isDisabled = key === 'pengaturan';

                        return (
                            <span
                                key={key}
                                aria-current={isActive ? 'page' : undefined}
                                aria-disabled={isDisabled || undefined}
                                className={cn(
                                    'flex items-center gap-[10px] rounded-control px-3 py-2.5',
                                    isActive && 'bg-mid',
                                    isDisabled && 'cursor-not-allowed',
                                )}
                            >
                                <Icon
                                    className={cn(
                                        'size-4 shrink-0',
                                        isActive ? 'text-ink' : 'text-line',
                                    )}
                                />
                                <span
                                    className={cn(
                                        'text-sm leading-[17px]',
                                        isActive
                                            ? 'font-medium text-ink'
                                            : 'font-normal text-sub',
                                    )}
                                >
                                    {label}
                                </span>
                            </span>
                        );
                    })}
                </nav>
            </div>

            <div className="flex w-full items-center gap-[6px]">
                <span className="size-2 rounded-mark bg-sub" />
                <span className="text-[13px] leading-4 text-sub">
                    Tersinkron
                </span>
            </div>
        </aside>
    );
}
