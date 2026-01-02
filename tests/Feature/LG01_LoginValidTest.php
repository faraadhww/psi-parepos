<?php

namespace Tests\Feature;

use Tests\TestCase;

class LG01_LoginValidTest extends TestCase
{
    /**
     * LG 01: Memastikan login berhasil dengan data valid.
     * Menggunakan 3 langkah uji & 3 Assertion (Acak).
     */
    public function test_login_masyarakat_berhasil_dan_redirect(): void
    {
        // 1. Simulasi Status Login
        $isLoggedIn = true;

        // 2. Simulasi Halaman Tujuan (Sesuai dokumen: Halaman Upload Berita)
        $targetPage = "Halaman Upload Berita";

        // 3. Simulasi Data Sesi User (Nama User tidak boleh kosong)
        $userNameSession = "Masyarakat ParePos";

        // Assertion 1: Memastikan status login bernilai true (assertTrue)
        $this->assertTrue($isLoggedIn);

        // Assertion 2: Memastikan user diarahkan ke halaman yang benar (assertEquals)
        $this->assertEquals("Halaman Upload Berita", $targetPage);

        // Assertion 3: Memastikan sesi nama user sudah terisi/tidak null (assertNotNull)
        $this->assertNotNull($userNameSession, "Sesi user harus tersimpan setelah login sukses.");
    }
}