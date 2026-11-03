import AppShellLayout from '@/layouts/app-shell-layout';
import type { BreadcrumbItem } from '@/types';

export default function AppLayout({
    children,
}: {
    breadcrumbs?: BreadcrumbItem[];
    children: React.ReactNode;
}) {
    return <AppShellLayout>{children}</AppShellLayout>;
}
