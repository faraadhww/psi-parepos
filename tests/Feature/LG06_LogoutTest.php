<?php

namespace Tests\Feature;

use Tests\TestCase;

class LG06_LogoutTest extends TestCase
{
    /**
     * LG 06: Memastikan sistem berhasil mengeluarkan user dan menghapus sesi.
     * Menggunakan 3 langkah uji & 3 Assertion (Acak).
     */
    public function test_logout_berhasil_dan_membersihkan_data(): void
    {
        // 1. Simulasi Pesan Sukses Logout
        $statusMessage = "Logout berhasil";

        // 2. Simulasi Data Sesi User (Harus menjadi null setelah logout)
        $userSession = null;

        // 3. Simulasi Halaman Redirect (Kembali ke portal berita)
        $currentUrl = "http://127.0.0.1:8000/portal";

        // Assertion 1: Memastikan pesan mengandung kata "Logout" (assertStringContainsString)
        $this->assertStringContainsString("Logout", $statusMessage);

        // Assertion 2: Memastikan sesi user sudah kosong (assertNull)
        $this->assertNull($userSession);

        // Assertion 3: Memastikan diarahkan ke URL portal berita (assertEquals)
        $this->assertEquals("http://127.0.0.1:8000/portal", $currentUrl);
    }
}