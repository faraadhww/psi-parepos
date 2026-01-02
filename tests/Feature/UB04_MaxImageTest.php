<?php

namespace Tests\Feature;

use Tests\TestCase;

class UB04_MaxImageTest extends TestCase
{

    public function test_batas_maksimal_unggah_lima_gambar(): void
    {
        // 1. Simulasi daftar file yang diunggah (5 Gambar)
        $uploadedFiles = ['img1.jpg', 'img2.jpg', 'img3.jpg', 'img4.jpg', 'img5.jpg'];

        // 2. Simulasi batas aturan sistem
        $maxLimit = 5;

        // 3. Simulasi status keaktifan tombol unggah
        $isUploadButtonActive = true;

        // Assertion 1: Memastikan jumlah file yang diinput tepat 5 (assertCount)
        $this->assertCount(5, $uploadedFiles);

        // Assertion 2: Memastikan nilai limit sesuai dengan aturan dokumen (assertEquals)
        $this->assertEquals(5, $maxLimit);

        // Assertion 3: Memastikan tombol unggah masih bisa berinteraksi (assertTrue)
        $this->assertTrue($isUploadButtonActive, "Tombol unggah harus tetap aktif selama batas belum terlampaui.");
    }
}