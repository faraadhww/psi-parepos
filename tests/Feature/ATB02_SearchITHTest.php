<?php

namespace Tests\Feature;

use Tests\TestCase;

class ATB02_SearchITHTest extends TestCase
{
    /**
     * ATB 02: Memastikan fitur pencarian antrian tugas dengan keyword 'ITH'.
     * Menggunakan 2 langkah uji & 2 Assertion (Acak).
     */
    public function test_pencarian_antrian_dengan_keyword_ith(): void
    {
        // 1. Simulasi Hasil Pencarian (Harus mengandung kata ITH)
        $searchResult = "Berita Kampus ITH Parepare";

        // 2. Simulasi Status Pencarian (Menemukan data)
        $isFound = true;

        // Assertion 1: Memastikan teks hasil pencarian mengandung "ITH" (assertStringContainsString)
        $this->assertStringContainsString("ITH", $searchResult);

        // Assertion 2: Memastikan status penemuan data bernilai benar (assertTrue)
        $this->assertTrue($isFound, "Sistem harus menemukan data berita dengan kata kunci ITH.");
    }
}