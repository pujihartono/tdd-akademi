/**
 * Dashboard — halaman utama setelah login.
 *
 * Menampilkan:
 * - Kursus yang di-enroll (sebagai siswa)
 * - Kursus yang diajar (sebagai instruktur)
 */

import { Head, Link, usePage } from '@inertiajs/react';
import { BookOpen, GraduationCap, PlusCircle } from 'lucide-react';
import {
    index as coursesIndex,
    show as courseShow,
} from '@/actions/App/Http/Controllers/CourseController';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';

// Wayfinder: import fungsi show dan index dari CourseController
import {
    Card,
    CardContent,
    CardFooter,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import AppLayout from '@/layouts/app-layout';
import type {Course, PageProps} from '@/types/models';

interface Props {
    enrolledCourses: { data: Course[] };
    teachingCourses: { data: Course[] };
}

export default function Dashboard({ enrolledCourses, teachingCourses }: Props) {
    // Ambil data auth user dari shared props
    const { auth } = usePage<PageProps>().props;

    return (
        <AppLayout>
            <Head title="Dashboard" />

            <div className="mx-auto max-w-7xl space-y-8 px-4 py-8 sm:px-6 lg:px-8">
                {/* === Sambutan === */}
                <div>
                    <h1 className="text-3xl font-bold tracking-tight">
                        Welcome back, {auth.user?.name}!
                    </h1>
                    <p className="mt-1 text-muted-foreground">
                        Here&apos;s your learning overview.
                    </p>
                </div>

                {/* === Kursus yang Di-enroll === */}
                <section>
                    <h2 className="mb-4 text-xl font-semibold">
                        My Enrolled Courses
                    </h2>
                    {enrolledCourses.data.length === 0 ? (
                        // Empty state: belum enroll kursus apapun
                        <Card>
                            <CardContent className="flex flex-col items-center py-12">
                                <GraduationCap className="mb-4 h-12 w-12 text-muted-foreground" />
                                <p className="mb-4 text-lg font-medium text-muted-foreground">
                                    No courses yet
                                </p>
                                <Link href={coursesIndex.url()}>
                                    <Button>
                                        <BookOpen className="mr-2 h-4 w-4" />
                                        Browse Courses
                                    </Button>
                                </Link>
                            </CardContent>
                        </Card>
                    ) : (
                        <div className="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                            {enrolledCourses.data.map((course) => (
                                <Link
                                    key={course.id}
                                    href={courseShow.url({
                                        course: course.slug,
                                    })}
                                >
                                    <Card className="h-full transition-colors hover:border-primary">
                                        <CardHeader className="pb-2">
                                            <CardTitle className="line-clamp-2 text-base">
                                                {course.title}
                                            </CardTitle>
                                        </CardHeader>
                                        <CardFooter className="flex justify-between text-sm text-muted-foreground">
                                            <span>
                                                {course.instructor?.name}
                                            </span>
                                            {course.lessons_count !==
                                                undefined && (
                                                <Badge variant="outline">
                                                    {course.lessons_count}{' '}
                                                    lessons
                                                </Badge>
                                            )}
                                        </CardFooter>
                                    </Card>
                                </Link>
                            ))}
                        </div>
                    )}
                </section>

                {/* === Kursus yang Diajar (hanya untuk instructor) === */}
                {teachingCourses.data.length > 0 && (
                    <section>
                        <h2 className="mb-4 text-xl font-semibold">
                            <PlusCircle className="mr-2 inline h-5 w-5" />
                            Courses You Teach
                        </h2>
                        <div className="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                            {teachingCourses.data.map((course) => (
                                <Link
                                    key={course.id}
                                    href={courseShow.url({
                                        course: course.slug,
                                    })}
                                >
                                    <Card className="h-full border-blue-200 transition-colors hover:border-blue-400 dark:border-blue-800">
                                        <CardHeader className="pb-2">
                                            <CardTitle className="line-clamp-2 text-base">
                                                {course.title}
                                            </CardTitle>
                                        </CardHeader>
                                        <CardFooter className="text-sm text-muted-foreground">
                                            <Badge variant="secondary">
                                                Instructor
                                            </Badge>
                                        </CardFooter>
                                    </Card>
                                </Link>
                            ))}
                        </div>
                    </section>
                )}
            </div>
        </AppLayout>
    );
}
