<?php

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific PHPUnit test
| case class. By default, that class is "PHPUnit\Framework\TestCase". Of course, you may
| need to change it using the "pest()" function to bind a different classes or traits.
|
*/

use App\Models\User;

pest()->extend(Tests\TestCase::class)
    ->use(Illuminate\Foundation\Testing\RefreshDatabase::class)
    ->in('Feature');


/**
 * Helper: Login sebagai user dengan role tertentu.
 * Membuat user baru di database, lalu "bertindak sebagai" user tersebut.
 *
 * Contoh penggunaan dalam test:
 *   $user = loginAs('student');
 *   $this->get('/dashboard')->assertOk();
 */
function loginAs(string $role = 'student'): User
{
    // Buat user baru menggunakan Factory
    $user = User::factory()->create(['role' => $role]);

    // Jadikan user ini sebagai "pengguna aktif" dalam test
    test()->actingAs($user);

    return $user;
}

/**
 * Helper: Buat user dengan role instructor.
 * Shortcut agar test lebih ringkas.
 */
function createInstructor(array $attributes = []): User
{
    return User::factory()->create(
        array_merge(['role' => 'instructor'], $attributes)
    );
}

/**
 * Helper: Buat user dengan role student.
 */
function createStudent(array $attributes = []): User
{
    return User::factory()->create(
        array_merge(['role' => 'student'], $attributes)
    );
}
