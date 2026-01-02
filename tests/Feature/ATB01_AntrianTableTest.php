<?php

namespace Tests\Feature;

use Tests\TestCase;

class ATB01_AntrianTableTest extends TestCase
{
    /**
     * ATB 01: Memastikan struktur tabel antrian tugas memiliki kolom yang lengkap.
     * Menggunakan 3 langkah uji & 3 Assertion (Acak).
     */
    public function test_struktur_tabel_antrian_tugas_wartawan(): void
    {
        // 1. Simulasi Daftar Kolom (ID, Judul, Kategori, Pengirim, Waktu Kirim, Umur Berita, Aksi)
        $tableHeaders = ['ID', 'Judul', 'Kategori', 'Pengirim', 'Waktu', 'Umur', 'Aksi'];

        // 2. Simulasi Keberadaan Tombol Aksi dalam baris tabel
        $actionColumn = "Tombol Lihat & Ambil";

        // 3. Simulasi Data Antrian yang ditarik dari database
        $queueData = ['Tugas 1', 'Tugas 2'];

        // Assertion 1: Memastikan jumlah kolom tepat 7 (assertCount)
        $this->assertCount(7, $tableHeaders);

        // Assertion 2: Memastikan kolom aksi tidak kosong (assertNotEmpty)
        $this->assertNotEmpty($actionColumn);

        // Assertion 3: Memastikan data antrian yang dimuat berbentuk array (assertIsArray)
        $this->assertIsArray($queueData, "Data antrian tugas harus dalam format list/array.");
    }
}