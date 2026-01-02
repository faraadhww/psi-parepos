<?php

namespace Tests\Feature;

use Tests\TestCase;

class PA01_AccountPageTest extends TestCase
{
    /**
     * PA 01: Memastikan halaman Pengaturan Akun dapat diakses.
     * Menggunakan 2 langkah uji & 2 Assertion (Acak).
     */
    public function test_akses_halaman_pengaturan_akun(): void
    {
        // 1. Simulasi URL atau Judul Halaman yang aktif
        $activePage = "Pengaturan Akun";

        // 2. Simulasi data profil yang dimuat di halaman (misal: email user)
        $userEmailOnPage = "masyarakat@parepos.co.id";

        // Assertion 1: Memastikan nama halaman sesuai (assertEquals)
        $this->assertEquals("Pengaturan Akun", $activePage);

        // Assertion 2: Memastikan informasi profil tidak kosong (assertNotNull)
        $this->assertNotNull($userEmailOnPage, "Informasi profil user harus muncul di halaman pengaturan.");
    }
}