/**
 * Halaman Detail Kursus — info lengkap, kurikulum, dan sidebar enrollment.
 * Layout 2 kolom: konten (2/3) + sidebar (1/3).
 */

import { Head, Link, useForm, usePage } from '@inertiajs/react';
import {
    Award,
    BookOpen,
    CheckCircle2,
    Clock,
    Lock,
    PlayCircle,
    User,
} from 'lucide-react';
// Wayfinder imports: fungsi dari Controller yang relevan
import { index as coursesIndex } from '@/actions/App/Http/Controllers/CourseController';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Separator } from '@/components/ui/separator';

import AppLayout from '@/layouts/app-layout';
import type {Course, Lesson, PageProps} from '@/types/models';

interface Props {
    course: { data: Course };
    lessons: { data: Lesson[] };
    isEnrolled: boolean;
    completedLessonIds: number[];
    certificate: { id: number; certificate_number: string } | null;
}

export default function CourseShow({
    course,
    lessons,
    isEnrolled,
    completedLessonIds = [],
    certificate,
}: Props) {
    // Akses shared props (auth user, flash messages)
    const { auth } = usePage<PageProps>().props;

    // useForm dari Inertia — untuk POST request enrollment
    const { post, processing } = useForm({});

    // Cek apakah user ini adalah instructor dari kursus ini
    const isInstructor = auth?.user
        ? course.data.instructor?.id === auth.user.id
        : false;

    /** Handle klik tombol Enroll. */
    const handleEnroll = () => {
        // POST ke route enroll (akan dibuat di Modul 4)
        post(`/courses/${course.data.slug}/enroll`);
    };

    return (
        <AppLayout>
            <Head title={course.data.title} />

            <div className="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
                {/* === Breadcrumb Navigation === */}
                <nav className="mb-6 text-sm text-muted-foreground">
                    <Link
                        href={coursesIndex.url()}
                        className="hover:text-foreground"
                    >
                        Courses
                    </Link>
                    <span className="mx-2">/</span>
                    <span className="text-foreground">{course.data.title}</span>
                </nav>

                <div className="grid grid-cols-1 gap-8 lg:grid-cols-3">
                    {/* ======= KOLOM UTAMA (2/3) ======= */}
                    <div className="space-y-6 lg:col-span-2">
                        {/* Header */}
                        <div>
                            <h1 className="text-3xl font-bold tracking-tight">
                                {course.data.title}
                            </h1>
                            <div className="mt-3 flex items-center gap-4 text-sm text-muted-foreground">
                                <div className="flex items-center gap-1.5">
                                    <User className="h-4 w-4" />
                                    {course.data.instructor?.name}
                                </div>
                                <div className="flex items-center gap-1.5">
                                    <BookOpen className="h-4 w-4" />
                                    {lessons.data.length} lessons
                                </div>
                                {course.data.published_at && (
                                    <div className="flex items-center gap-1.5">
                                        <Clock className="h-4 w-4" />
                                        Published {course.data.published_at}
                                    </div>
                                )}
                            </div>
                        </div>

                        {/* About */}
                        <Card>
                            <CardHeader>
                                <CardTitle>About this Course</CardTitle>
                            </CardHeader>
                            <CardContent>
                                <p className="leading-relaxed whitespace-pre-wrap text-muted-foreground">
                                    {course.data.description}
                                </p>
                            </CardContent>
                        </Card>

                        {/* Curriculum */}
                        <Card>
                            <CardHeader>
                                <CardTitle className="flex items-center justify-between">
                                    Curriculum
                                    <Badge variant="outline">
                                        {lessons.data.length} lessons
                                    </Badge>
                                </CardTitle>
                            </CardHeader>
                            <CardContent>
                                <div className="divide-y">
                                    {lessons.data.map((lesson, index) => (
                                        <div
                                            key={lesson.id}
                                            className="flex items-center justify-between py-3"
                                        >
                                            <div className="flex items-center gap-3">
                                                {/* Nomor atau checkmark */}
                                                <span className="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-primary/10 text-sm font-semibold text-primary">
                                                    {completedLessonIds.includes(
                                                        lesson.id,
                                                    ) ? (
                                                        <CheckCircle2 className="h-5 w-5 text-green-600" />
                                                    ) : (
                                                        index + 1
                                                    )}
                                                </span>
                                                <span className="font-medium">
                                                    {lesson.title}
                                                </span>
                                            </div>

                                            {/* Link Watch atau Lock icon */}
                                            {isEnrolled || isInstructor ? (
                                                <Link
                                                    href={`/courses/${course.data.slug}/lessons/${lesson.id}`}
                                                    className="flex items-center gap-1.5 text-sm font-medium text-primary hover:underline"
                                                >
                                                    <PlayCircle className="h-4 w-4" />
                                                    Watch
                                                </Link>
                                            ) : (
                                                <div className="flex items-center gap-1.5 text-sm text-muted-foreground">
                                                    <Lock className="h-3.5 w-3.5" />
                                                    Locked
                                                </div>
                                            )}
                                        </div>
                                    ))}
                                </div>
                            </CardContent>
                        </Card>
                    </div>

                    {/* ======= SIDEBAR (1/3) ======= */}
                    <div className="lg:col-span-1">
                        <Card className="sticky top-6">
                            <CardContent className="space-y-4 pt-6">
                                {/* Harga */}
                                <div className="text-center">
                                    <p className="text-4xl font-bold">
                                        ${course.data.price}
                                    </p>
                                </div>

                                <Separator />

                                {/* Status / Action */}
                                {isInstructor ? (
                                    <div className="rounded-lg bg-blue-50 p-4 text-center dark:bg-blue-950">
                                        <CheckCircle2 className="mx-auto mb-2 h-8 w-8 text-blue-600" />
                                        <p className="font-semibold text-blue-800 dark:text-blue-200">
                                            You are teaching this course
                                        </p>
                                    </div>
                                ) : isEnrolled ? (
                                    <>
                                        <div className="rounded-lg bg-green-50 p-4 text-center dark:bg-green-950">
                                            <CheckCircle2 className="mx-auto mb-2 h-8 w-8 text-green-600" />
                                            <p className="font-semibold text-green-800 dark:text-green-200">
                                                You are enrolled!
                                            </p>
                                            <p className="mt-1 text-sm text-green-600 dark:text-green-400">
                                                Click any lesson to start
                                                learning.
                                            </p>
                                        </div>
                                        {/* Badge sertifikat jika sudah selesai */}
                                        {certificate && (
                                            <div className="rounded-lg bg-amber-50 p-4 text-center dark:bg-amber-950">
                                                <Award className="mx-auto mb-2 h-8 w-8 text-amber-600" />
                                                <p className="font-semibold text-amber-800 dark:text-amber-200">
                                                    Certificate Earned!
                                                </p>
                                                <p className="mt-1 text-xs text-amber-600">
                                                    #
                                                    {
                                                        certificate.certificate_number
                                                    }
                                                </p>
                                            </div>
                                        )}
                                    </>
                                ) : (
                                    <div className="space-y-3">
                                        {auth?.user ? (
                                            <Button
                                                className="w-full"
                                                size="lg"
                                                onClick={handleEnroll}
                                                disabled={processing}
                                            >
                                                {processing
                                                    ? 'Enrolling...'
                                                    : 'Enroll Now'}
                                            </Button>
                                        ) : (
                                            <Link
                                                href="/login"
                                                className="block"
                                            >
                                                <Button
                                                    className="w-full"
                                                    size="lg"
                                                    variant="default"
                                                >
                                                    Login to Enroll
                                                </Button>
                                            </Link>
                                        )}
                                        <p className="text-center text-xs text-muted-foreground">
                                            Full access to all lessons
                                        </p>
                                    </div>
                                )}

                                <Separator />

                                {/* Course Info */}
                                <div className="space-y-3 text-sm">
                                    <div className="flex justify-between">
                                        <span className="text-muted-foreground">
                                            Instructor
                                        </span>
                                        <span className="font-medium">
                                            {course.data.instructor?.name}
                                        </span>
                                    </div>
                                    <div className="flex justify-between">
                                        <span className="text-muted-foreground">
                                            Lessons
                                        </span>
                                        <span className="font-medium">
                                            {lessons.data.length}
                                        </span>
                                    </div>
                                </div>
                            </CardContent>
                        </Card>
                    </div>
                </div>
            </div>
        </AppLayout>
    );
}
