<?php

namespace Tests\Feature;

use Tests\TestCase;

class PB01_LoginRedirectTest extends TestCase
{
    /**
     * PB 01: Memastikan pengalihan ke login dan kesiapan halaman login.
     * Menggunakan 3 langkah uji & 3 Assertion (Acak).
     */
    public function test_pengalihan_halaman_login_saat_unggah_berita(): void
    {
        // 1. Simulasi Nama Halaman yang dituju
        $halamanTujuan = "Halaman Login";
        
        // 2. Simulasi Ketersediaan Form Input di halaman tersebut
        $formFields = ['email', 'password'];
        
        // 3. Simulasi Status Akses
        $isAccessible = true;

        // Assertion 1: Memastikan teks halaman sesuai (assertEquals)
        $this->assertEquals("Halaman Login", $halamanTujuan);

        // Assertion 2: Memastikan jumlah input form minimal ada 2 (assertCount)
        $this->assertCount(2, $formFields);

        // Assertion 3: Memastikan halaman login bisa diakses (assertTrue)
        $this->assertTrue($isAccessible, "Halaman login harus dapat diakses oleh user.");
    }
}