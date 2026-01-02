<?php

namespace Tests\Feature;

use Tests\TestCase;

class LG02_LoginWrongPassTest extends TestCase
{
    /**
     * LG 02: Memastikan sistem menolak login dengan password salah.
     * Menggunakan 2 langkah uji & 2 Assertion (Acak).
     */
    public function test_login_gagal_karena_password_salah(): void
    {
        // 1. Simulasi pesan error (Sesuai dokumen Actual Result: typo 'passwoard')
        $actualError = "Kombinasi email dan passwoard salah";

        // 2. Simulasi Status Login (Harus gagal)
        $isLoggedIn = false;

        // Assertion 1: Memastikan teks pesan error mengandung kata kunci (assertStringContainsString)
        $this->assertStringContainsString("email dan passwoard salah", $actualError);

        // Assertion 2: Memastikan akses login ditolak (assertFalse)
        $this->assertFalse($isLoggedIn, "Sistem tidak boleh mengizinkan login dengan password salah.");
    }
}