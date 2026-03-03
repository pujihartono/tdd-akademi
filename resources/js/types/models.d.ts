/**
 * Type definitions untuk aplikasi Akademi.
 *
 * File ini adalah "kontrak" antara backend (Laravel) dan frontend (React).
 * Setiap kali backend mengirim data via Inertia, frontend tahu
 * persis bentuk data yang diterima berkat types ini.
 */

/** Data auth user dari Inertia shared props. */
export interface AuthUser {
    id: number;
    name: string;
    email: string;
}

/**
 * Props global yang tersedia di setiap halaman via Inertia.
 * Digunakan dengan: usePage<PageProps>().props
 */
export interface PageProps {
    auth: {
        user: AuthUser | null; // null jika belum login (guest)
    };
    flash?: {
        success?: string;
        error?: string;
    };
    [key: string]: unknown; // Izinkan props tambahan
}

/** Data instruktur (subset dari User, tanpa data sensitif). */
export interface Instructor {
    id: number;
    name: string;
    role: 'student' | 'instructor';
}

/** Data kursus dari CourseResource. */
export interface Course {
    id: number;
    title: string;
    slug: string;
    description: string;
    price: string; // String karena cast 'decimal:2'
    published_at: string | null;
    instructor?: Instructor;
    lessons_count?: number;
}

/** Data lesson dari LessonResource. */
export interface Lesson {
    comments: any[];
    id: number;
    title: string;
    video_url: string | null;
    content: string | null;
}

/** Wrapper untuk data yang dipaginasi oleh Laravel. */
export interface PaginatedData<T> {
    data: T[];
    links: {
        first: string;
        last: string;
        prev: string | null;
        next: string | null;
    };
    meta: {
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
    };
}
