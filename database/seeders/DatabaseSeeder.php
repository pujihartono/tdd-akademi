<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    use WithoutModelEvents; // Nonaktifkan events saat seeding (lebih cepat)

    public function run(): void
    {
        // === 1. Buat Instruktur ===
        $instructor = User::create([
            'name' => 'Rumah Coding',
            'email' => 'admin@rumahcoding.co.id',
            'password' => bcrypt('password'),
            'role' => 'instructor',
        ]);

        // === 2. Buat 5 Siswa ===
        $students = User::factory()->count(5)->create([
            'role' => 'student',
            'password' => bcrypt('password'), // Semua pakai password "password"
        ]);

        // === 3. Buat 2 Kursus (published) ===
        $course1 = Course::create([
            'instructor_id' => $instructor->id,
            'title' => 'Laravel 12 Masterclass',
            'slug' => 'laravel-12-masterclass',
            'description' => 'Learn Laravel 12 from scratch to advanced level.',
            'price' => 49.99,
            'published_at' => now(), // Sudah dipublish
        ]);

        $course2 = Course::create([
            'instructor_id' => $instructor->id,
            'title' => 'React & Inertia JS',
            'slug' => 'react-inertia-js',
            'description' => 'Build modern SPAs with React, Inertia and Laravel.',
            'price' => 59.99,
            'published_at' => now(),
        ]);

        // === 4. Buat Lessons ===
        Lesson::create([
            'course_id' => $course1->id,
            'title' => 'Introduction to Laravel 12',
            'video_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
            'content' => 'Overview of Laravel 12 features and what we will build.',
            'order' => 1,
        ]);
        Lesson::create([
            'course_id' => $course1->id,
            'title' => 'Routing and Controllers',
            'video_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
            'content' => 'Deep dive into routing, named routes, and resource controllers.',
            'order' => 2,
        ]);
        Lesson::create([
            'course_id' => $course2->id,
            'title' => 'React Fundamentals',
            'video_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
            'content' => 'JSX, components, props, and hooks.',
            'order' => 1,
        ]);
        Lesson::create([
            'course_id' => $course2->id,
            'title' => 'Inertia.js Deep Dive',
            'video_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
            'content' => 'How Inertia bridges Laravel and React.',
            'order' => 2,
        ]);

        // === 5. Enroll semua siswa ke kursus pertama ===
        foreach ($students as $student) {
            Enrollment::create([
                'user_id' => $student->id,
                'course_id' => $course1->id,
            ]);
        }
    }
}
