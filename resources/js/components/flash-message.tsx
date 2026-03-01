/**
 * FlashMessage — notifikasi sementara (success/error).
 *
 * Ditampilkan setelah aksi seperti enrollment berhasil/gagal.
 * Otomatis hilang setelah 5 detik.
 *
 * Cara kerja:
 * 1. Backend: return back()->with('success', 'Berhasil!')
 * 2. Middleware: share flash ke Inertia props
 * 3. Komponen ini: baca flash dari usePage() → tampilkan notifikasi
 */

import { usePage } from '@inertiajs/react';
import { CheckCircle2, XCircle } from 'lucide-react';
import { useEffect, useState } from 'react';

interface FlashData {
    success?: string;
    error?: string;
}

export default function FlashMessage() {
    const { flash } = usePage().props as { flash?: FlashData };

    // ✅ Hanya track apakah user/timer sudah dismiss
    const [dismissed, setDismissed] = useState(false);

    useEffect(() => {
        if (!(flash?.success || flash?.error)) return;

        // ✅ Reset dismissed saat flash baru masuk
        // Tidak ada setState sinkron — keduanya async via setTimeout
        const resetTimer = setTimeout(() => setDismissed(false), 0);
        const hideTimer = setTimeout(() => setDismissed(true), 5000);

        return () => {
            clearTimeout(resetTimer);
            clearTimeout(hideTimer);
        };
    }, [flash?.success, flash?.error]);

    // ✅ `visible` diderive — bukan dari state terpisah
    const visible = !dismissed && (!!flash?.success || !!flash?.error);

    if (!visible) return null;

    const isSuccess = !!flash?.success;
    const message = flash?.success ?? flash?.error;

    return (
        <div className="fixed top-4 right-4 z-50">
            <div
                className={`flex items-center gap-3 rounded-lg px-4 py-3 shadow-lg transition-all duration-300 ${
                    isSuccess
                        ? 'bg-green-50 text-green-800 dark:bg-green-950 dark:text-green-200'
                        : 'bg-red-50 text-red-800 dark:bg-red-950 dark:text-red-200'
                }`}
            >
                {isSuccess ? (
                    <CheckCircle2 className="h-5 w-5 text-green-600" />
                ) : (
                    <XCircle className="h-5 w-5 text-red-600" />
                )}

                <p className="text-sm font-medium">{message}</p>

                <button
                    onClick={() => setDismissed(true)}
                    className="ml-2 opacity-60 hover:opacity-100"
                >
                    ×
                </button>
            </div>
        </div>
    );
}
