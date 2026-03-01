/**
 * Halaman Katalog Kursus (placeholder).
 * Di Modul 3, halaman ini akan diisi dengan data kursus dari database.
 *
 * Setiap file di folder pages/ = satu halaman di aplikasi.
 * Nama folder dan file harus sesuai dengan parameter di Inertia::render().
 * Contoh: Inertia::render('course/index') → pages/course/index.tsx
 */

// AppLayout = layout utama dengan sidebar (sudah ada dari starter kit)
// Head = komponen Inertia untuk mengatur <title> halaman
import { Head } from '@inertiajs/react';
import AppLayout from '@/layouts/app-layout';


export default function CourseIndex() {
    return (
        <AppLayout>
            {/* Set judul tab browser */}
            <Head title="Course Catalog" />

            <div className="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
                <h1 className="text-3xl font-bold tracking-tight">
                    Course Catalog
                </h1>
                <p className="mt-2 text-muted-foreground">
                    Halaman ini akan menampilkan daftar kursus. Kita akan
                    membangunnya di Modul 3!
                </p>
            </div>
        </AppLayout>
    );
}
