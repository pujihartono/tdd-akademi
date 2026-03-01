<?php

// Smoke Test = test paling dasar untuk memastikan
// aplikasi bisa berjalan tanpa error fatal.
// Jalankan ini setiap kali ada perubahan besar.

it('can load the landing page', function () {
    // Kirim GET request ke halaman utama
    // assertStatus(200) = pastikan halaman tampil sukses
    $this->get('/')->assertStatus(200);
});

it('can load the login page', function () {
    $this->get('/login')->assertStatus(200);
});

it('can load the register page', function () {
    $this->get('/register')->assertStatus(200);
});

it('redirects guest from dashboard to login', function () {
    // Guest (belum login) tidak boleh akses dashboard
    // Harus di-redirect ke halaman login
    $this->get('/dashboard')->assertRedirect('/login');
});
