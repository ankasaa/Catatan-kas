import { usePage } from '@inertiajs/react';
import AppShellBottomNav from '@/components/app-shell-bottom-nav';
import AppShellSidebar from '@/components/app-shell-sidebar';
import type { ShellNavKey } from '@/components/app-shell-sidebar';

const prefixes: { key: ShellNavKey; prefix: string }[] = [
    { key: 'riwayat', prefix: '/riwayat' },
    { key: 'laporan', prefix: '/laporan' },
    { key: 'tutup-periode', prefix: '/tutup-periode' },
    { key: 'pengaturan', prefix: '/pengaturan' },
];

function activeKeyFromUrl(url: string): ShellNavKey {
    const path = url.split('?')[0] ?? '';

    return (
        prefixes.find(({ prefix }) => path.startsWith(prefix))?.key ?? 'catat'
    );
}

export default function AppShellLayout({
    children,
}: {
    children: React.ReactNode;
}) {
    const { url } = usePage();
    const active = activeKeyFromUrl(url);

    return (
        <div className="flex min-h-dvh bg-white">
            <AppShellSidebar active={active} />

            <div className="flex min-w-0 flex-1 flex-col">
                <main className="flex-1 p-4 lg:p-8">{children}</main>
                <AppShellBottomNav active={active} />
            </div>
        </div>
    );
}
