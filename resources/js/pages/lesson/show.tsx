/**
 * Halaman Lesson — tempat belajar.
 *
 * Layout 2 kolom:
 * - Kiri (2/3): Video + Konten + Navigasi prev/next
 * - Kanan (1/3): Sidebar progress + daftar lesson
 */

import { Head, Link, router } from '@inertiajs/react';
import {
    Award,
    CheckCircle2,
    ChevronLeft,
    ChevronRight,
    Circle,
    PlayCircle,
} from 'lucide-react';
import { useState } from 'react';
// Wayfinder imports
import { show as courseShow } from '@/actions/App/Http/Controllers/CourseController';
import { show as lessonShow } from '@/actions/App/Http/Controllers/LessonController';

import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import AppLayout from '@/layouts/app-layout';
import type { Course, Lesson } from '@/types/models';

interface Props {
    course: { data: Course };
    lesson: { data: Lesson };
    lessons: { data: Lesson[] };
    completedLessonIds: number[];
    progressPercent: number;
    certificate: { id: number; certificate_number: string } | null;
    prevLesson: { data: Lesson } | null;
    nextLesson: { data: Lesson } | null;
}

// ─── Helper: Tombol navigasi prev/next ───────────────────────────────────────
interface NavButtonProps {
    href?: string;
    direction: 'prev' | 'next';
}

function NavButton({ href, direction }: NavButtonProps) {
    const isPrev = direction === 'prev';
    const label = isPrev ? 'Previous' : 'Next';
    const icon = isPrev ? (
        <ChevronLeft className="h-4 w-4" />
    ) : (
        <ChevronRight className="h-4 w-4" />
    );

    const content = (
        <Button variant="outline" size="sm" className="gap-1" disabled={!href}>
            {isPrev && icon}
            {label}
            {!isPrev && icon}
        </Button>
    );

    return href ? <Link href={href}>{content}</Link> : content;
}
// ─────────────────────────────────────────────────────────────────────────────

export default function LessonShow({
    course,
    lesson,
    lessons,
    completedLessonIds = [],
    progressPercent = 0,
    certificate,
    prevLesson,
    nextLesson,
}: Props) {
    const [processing, setProcessing] = useState(false);

    // Cek apakah lesson ini sudah diselesaikan
    const isCompleted = completedLessonIds.includes(lesson.data.id);

    /** Handle klik "Mark as Complete" */
    const handleComplete = () => {
        router.post(
            `/courses/${course.data.slug}/lessons/${lesson.data.id}/complete`,
            {},
            {
                preserveScroll: true,
                onStart: () => setProcessing(true),
                onFinish: () => setProcessing(false),
            },
        );
    };

    return (
        <AppLayout>
            <Head title={`${lesson.data.title} — ${course.data.title}`} />

            <div className="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                {/* === Breadcrumb === */}
                <nav className="mb-4 text-sm text-muted-foreground">
                    <Link
                        href={courseShow.url({ course: course.data.slug })}
                        className="hover:text-foreground"
                    >
                        {course.data.title}
                    </Link>
                    <span className="mx-2">/</span>
                    <span className="text-foreground">{lesson.data.title}</span>
                </nav>

                <div className="grid grid-cols-1 gap-8 lg:grid-cols-3">
                    {/* ======= KONTEN UTAMA (2/3) ======= */}
                    <div className="space-y-6 lg:col-span-2">
                        {/* Video Player */}
                        {lesson.data.video_url && (
                            <div className="aspect-video overflow-hidden rounded-lg bg-black">
                                <iframe
                                    src={lesson.data.video_url}
                                    title={lesson.data.title}
                                    className="h-full w-full"
                                    allowFullScreen
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                />
                            </div>
                        )}

                        {/* Konten Teks */}
                        {lesson.data.content && (
                            <Card>
                                <CardHeader>
                                    <CardTitle>{lesson.data.title}</CardTitle>
                                </CardHeader>
                                <CardContent>
                                    <div className="prose prose-sm dark:prose-invert max-w-none">
                                        <p className="leading-relaxed whitespace-pre-wrap">
                                            {lesson.data.content}
                                        </p>
                                    </div>
                                </CardContent>
                            </Card>
                        )}

                        {/* Tombol Mark Complete + Navigasi */}
                        <div className="flex flex-wrap items-center justify-between gap-4">
                            {/* Mark as Complete / Completed badge */}
                            {isCompleted ? (
                                <Badge
                                    variant="secondary"
                                    className="gap-1.5 px-4 py-2 text-sm"
                                >
                                    <CheckCircle2 className="h-4 w-4 text-green-600" />
                                    Completed
                                </Badge>
                            ) : (
                                <Button
                                    onClick={handleComplete}
                                    disabled={processing}
                                    className="gap-2"
                                >
                                    <CheckCircle2 className="h-4 w-4" />
                                    {processing
                                        ? 'Saving...'
                                        : 'Mark as Complete'}
                                </Button>
                            )}

                            {/* Prev / Next navigation */}
                            <div className="flex gap-2">
                                <NavButton
                                    direction="prev"
                                    href={
                                        prevLesson
                                            ? lessonShow.url({
                                                  course: course.data.slug,
                                                  lesson: prevLesson.data.id,
                                              })
                                            : undefined
                                    }
                                />
                                <NavButton
                                    direction="next"
                                    href={
                                        nextLesson
                                            ? lessonShow.url({
                                                  course: course.data.slug,
                                                  lesson: nextLesson.data.id,
                                              })
                                            : undefined
                                    }
                                />
                            </div>
                        </div>
                    </div>

                    {/* ======= SIDEBAR (1/3) ======= */}
                    <div className="space-y-4 lg:col-span-1">
                        {/* Progress Bar */}
                        <Card>
                            <CardContent className="pt-6">
                                <div className="mb-2 flex items-center justify-between text-sm">
                                    <span className="font-medium">
                                        Progress
                                    </span>
                                    <span className="text-muted-foreground">
                                        {progressPercent}%
                                    </span>
                                </div>
                                <div className="h-2.5 w-full overflow-hidden rounded-full bg-secondary">
                                    <div
                                        className="h-full rounded-full bg-primary transition-all duration-500"
                                        style={{ width: `${progressPercent}%` }}
                                    />
                                </div>

                                {/* Sertifikat badge */}
                                {certificate && (
                                    <div className="mt-4 rounded-lg bg-amber-50 p-3 text-center dark:bg-amber-950">
                                        <Award className="mx-auto mb-1 h-6 w-6 text-amber-600" />
                                        <p className="text-sm font-semibold text-amber-800 dark:text-amber-200">
                                            Certificate Earned!
                                        </p>
                                        <p className="text-xs text-amber-600">
                                            #{certificate.certificate_number}
                                        </p>
                                    </div>
                                )}
                            </CardContent>
                        </Card>

                        {/* Daftar Lesson */}
                        <Card>
                            <CardHeader className="pb-3">
                                <CardTitle className="text-base">
                                    Lessons
                                </CardTitle>
                            </CardHeader>
                            <CardContent>
                                <div className="space-y-1">
                                    {lessons.data.map((l) => {
                                        const isCurrent =
                                            l.id === lesson.data.id;
                                        const isDone =
                                            completedLessonIds.includes(l.id);

                                        return (
                                            <Link
                                                key={l.id}
                                                href={lessonShow.url({
                                                    course: course.data.slug,
                                                    lesson: l.id,
                                                })}
                                                className={`flex items-center gap-3 rounded-md px-3 py-2 text-sm transition-colors ${
                                                    isCurrent
                                                        ? 'bg-primary/10 font-medium text-primary'
                                                        : 'hover:bg-accent'
                                                }`}
                                            >
                                                <span className="flex h-6 w-6 shrink-0 items-center justify-center">
                                                    {isDone ? (
                                                        <CheckCircle2 className="h-5 w-5 text-green-600" />
                                                    ) : isCurrent ? (
                                                        <PlayCircle className="h-5 w-5 text-primary" />
                                                    ) : (
                                                        <Circle className="h-4 w-4 text-muted-foreground" />
                                                    )}
                                                </span>
                                                <span className="line-clamp-1">
                                                    {l.title}
                                                </span>
                                            </Link>
                                        );
                                    })}
                                </div>
                            </CardContent>
                        </Card>
                    </div>
                </div>
            </div>
        </AppLayout>
    );
}
