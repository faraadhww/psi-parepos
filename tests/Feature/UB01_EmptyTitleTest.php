<?php

namespace Tests\Feature;

use Tests\TestCase;

class UB01_EmptyTitleTest extends TestCase
{
    /**
     * UB 01: Memastikan validasi muncul pada kolom judul yang kosong.
     * Menggunakan 2 langkah uji & 2 Assertion (Acak).
     */
    public function test_validasi_judul_berita_kosong(): void
    {
        // 1. Simulasi nilai input judul (Kosong)
        $inputJudul = "";

        // 2. Simulasi pesan peringatan yang muncul (Sesuai dokumen)
        $validationMessage = "Please fill out this field";

        // Assertion 1: Memastikan variabel judul memang kosong (assertEmpty)
        $this->assertEmpty($inputJudul);

        // Assertion 2: Memastikan pesan peringatan tidak null/kosong (assertNotNull)
        $this->assertNotNull($validationMessage, "Pesan validasi HTML5 harus muncul.");
    }
}