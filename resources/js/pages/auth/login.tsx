import { Head } from '@inertiajs/react';
import { LogIn, Wallet } from 'lucide-react';

type Props = {
    googleRedirectUrl: string;
};

export default function Login({ googleRedirectUrl }: Props) {
    return (
        <>
            <Head title="Masuk" />

            <div className="flex min-h-svh items-center justify-center bg-white lg:bg-surface lg:p-6">
                <div className="flex w-full flex-col items-center justify-center gap-5 p-6 lg:w-[400px] lg:rounded-card lg:border lg:border-line lg:bg-white lg:p-8">
                    <div className="flex size-12 items-center justify-center rounded-mark bg-mid text-sub lg:hidden">
                        <Wallet className="size-6" aria-hidden="true" />
                    </div>

                    <h1 className="text-2xl font-semibold text-ink">
                        Catatan Kas
                    </h1>

                    <p className="w-[300px] text-center text-sm text-sub lg:w-full">
                        Catat pemasukan dan pengeluaran dalam hitungan detik.
                    </p>

                    <a
                        href={googleRedirectUrl}
                        className="flex w-full items-center justify-center gap-[10px] rounded-control border border-ink px-5 py-[14px] text-sm font-medium text-ink"
                    >
                        <LogIn className="size-[18px]" aria-hidden="true" />
                        Lanjutkan dengan Google
                    </a>

                    <p className="hidden w-full text-center text-xs text-sub lg:block">
                        Masuk tanpa password. Setelah masuk, kamu langsung ke
                        layar Catat cepat.
                    </p>

                    <p className="w-full text-center text-xs text-sub lg:hidden">
                        Masuk tanpa password.
                    </p>
                </div>
            </div>
        </>
    );
}
