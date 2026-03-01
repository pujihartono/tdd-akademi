/**
 * Halaman Katalog Kursus — menampilkan semua kursus published.
 * Data diterima dari CourseController::index() via Inertia.
 */

import { Head, Link } from '@inertiajs/react';
import { BookOpen, GraduationCap, User } from 'lucide-react';

// Import Wayfinder: fungsi show() dari CourseController
// Auto-generated oleh Wayfinder saat npm run dev berjalan
import { show } from '@/actions/App/Http/Controllers/CourseController';
import { Badge } from '@/components/ui/badge';
import {
    Card,
    CardContent,
    CardFooter,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import AppLayout from '@/layouts/app-layout';
import type {Course, PaginatedData} from '@/types/models';

/** Props yang diterima dari Controller (harus cocok dengan Inertia::render). */
interface Props {
    courses: PaginatedData<Course>;
}

export default function CourseIndex({ courses }: Props) {
    return (
        <AppLayout>
            <Head title="Course Catalog" />

            <div className="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
                {/* === Header Halaman === */}
                <div className="mb-8">
                    <h1 className="text-3xl font-bold tracking-tight">
                        Course Catalog
                    </h1>
                    <p className="mt-2 text-muted-foreground">
                        Explore our courses and start learning today.
                    </p>
                </div>

                {/* === Grid Kartu Kursus === */}
                {courses.data.length === 0 ? (
                    // State kosong: belum ada kursus
                    <Card>
                        <CardContent className="flex flex-col items-center py-12">
                            <GraduationCap className="mb-4 h-12 w-12 text-muted-foreground" />
                            <p className="text-lg font-medium text-muted-foreground">
                                No courses available yet.
                            </p>
                        </CardContent>
                    </Card>
                ) : (
                    <div className="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                        {courses.data.map((course) => (
                            <Link
                                key={course.id}
                                // Wayfinder: generate URL type-safe dari controller
                                href={show.url({ course: course.slug })}
                                className="group"
                            >
                                <Card className="h-full transition-all duration-200 group-hover:-translate-y-1 group-hover:shadow-lg">
                                    <CardHeader className="pb-3">
                                        <div className="flex items-start justify-between gap-2">
                                            <CardTitle className="line-clamp-2 text-lg leading-snug group-hover:text-primary">
                                                {course.title}
                                            </CardTitle>
                                            <Badge
                                                variant="secondary"
                                                className="shrink-0"
                                            >
                                                ${course.price}
                                            </Badge>
                                        </div>
                                    </CardHeader>

                                    <CardContent className="pb-3">
                                        {/* line-clamp-3 = maksimal 3 baris, sisanya di-truncate */}
                                        <p className="line-clamp-3 text-sm text-muted-foreground">
                                            {course.description}
                                        </p>
                                    </CardContent>

                                    <CardFooter className="flex items-center justify-between border-t pt-4 text-sm text-muted-foreground">
                                        <div className="flex items-center gap-1.5">
                                            <User className="h-4 w-4" />
                                            <span>
                                                {course.instructor?.name}
                                            </span>
                                        </div>
                                        {course.lessons_count !== undefined && (
                                            <div className="flex items-center gap-1.5">
                                                <BookOpen className="h-4 w-4" />
                                                <span>
                                                    {course.lessons_count}{' '}
                                                    lessons
                                                </span>
                                            </div>
                                        )}
                                    </CardFooter>
                                </Card>
                            </Link>
                        ))}
                    </div>
                )}

                {/* === Pagination === */}
                {courses.meta.last_page > 1 && (
                    <div className="mt-8 flex justify-center gap-2">
                        {courses.links.prev && (
                            <Link
                                href={courses.links.prev}
                                className="rounded-md border px-4 py-2 text-sm hover:bg-accent"
                            >
                                ← Previous
                            </Link>
                        )}
                        <span className="rounded-md bg-primary px-4 py-2 text-sm text-primary-foreground">
                            Page {courses.meta.current_page} of{' '}
                            {courses.meta.last_page}
                        </span>
                        {courses.links.next && (
                            <Link
                                href={courses.links.next}
                                className="rounded-md border px-4 py-2 text-sm hover:bg-accent"
                            >
                                Next →
                            </Link>
                        )}
                    </div>
                )}
            </div>
        </AppLayout>
    );
}
