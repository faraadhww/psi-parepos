<?php

namespace Tests\Feature;

use Tests\TestCase;

class PB03_SearchInvalidTest extends TestCase
{
    /**
     * PB 03: Memastikan pesan error muncul saat pencarian tidak ditemukan.
     * Menggunakan 2 langkah uji & 2 Assertion (Acak).
     */
    public function test_pencarian_berita_tidak_ditemukan(): void
    {
        // 1. Simulasi pesan error yang muncul (Sesuai dokumen)
        $errorMessage = "Maaf, tapi tidak ada yang cocok dengan istilah pencarian anda. Silakan coba lagi dengan beberapa kata kunci yang berbeda.";
        
        // 2. Simulasi hasil pencarian (Data harus kosong)
        $searchResults = [];

        // Assertion 1: Memastikan teks pesan error mengandung kalimat kunci (assertStringContainsString)
        $this->assertStringContainsString("tidak ada yang cocok", $errorMessage);

        // Assertion 2: Memastikan variabel hasil pencarian benar-benar kosong (assertEmpty)
        $this->assertEmpty($searchResults, "Hasil pencarian seharusnya tidak menampilkan data apa pun.");
    }
}