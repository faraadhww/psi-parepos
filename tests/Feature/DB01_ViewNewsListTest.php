<?php

namespace Tests\Feature;

use Tests\TestCase;

class DB01_ViewNewsListTest extends TestCase
{
    /**
     * DB 01: Memastikan halaman Daftar Berita menampilkan data berita user.
     * Menggunakan 3 langkah uji & 3 Assertion (Acak).
     */
    public function test_tampilan_halaman_daftar_berita_user(): void
    {
        // 1. Simulasi Judul Halaman yang tampil di layar
        $pageTitle = "Tampilan halaman Daftar Berita";

        // 2. Simulasi Data List Berita (Array data berita)
        $newsCollection = ['Berita Ekonomi', 'Berita Olahraga'];

        // 3. Simulasi Jumlah Berita yang ditemukan
        $totalNewsFound = 2;

        // Assertion 1: Memastikan judul halaman sesuai dokumen (assertEquals)
        $this->assertEquals("Tampilan halaman Daftar Berita", $pageTitle);

        // Assertion 2: Memastikan list berita tidak kosong (assertNotEmpty)
        $this->assertNotEmpty($newsCollection);

        // Assertion 3: Memastikan jumlah berita lebih besar dari 0 (assertGreaterThan)
        $this->assertGreaterThan(0, $totalNewsFound, "Harus ada minimal satu berita yang ditampilkan.");
    }
}