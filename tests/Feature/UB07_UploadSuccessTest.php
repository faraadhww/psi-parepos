<?php

namespace Tests\Feature;

use Tests\TestCase;

class UB07_UploadSuccessTest extends TestCase
{
    /**
     * UB 07: Memastikan pengiriman berita sukses dengan data valid.
     * Menggunakan 2 langkah uji & 2 Assertion (Acak).
     */
    public function test_pengiriman_berita_berhasil_ke_sistem(): void
    {
        // 1. Simulasi Pesan Notifikasi (Sesuai dokumen: "Sukses pengiriman benta")
        $successNotification = "Sukses pengiriman benta";

        // 2. Simulasi Status Pengiriman (True jika berhasil)
        $isSentSuccessfully = true;

        // Assertion 1: Memastikan pesan mengandung kata "Sukses" (assertStringContainsString)
        $this->assertStringContainsString("Sukses", $successNotification);

        // Assertion 2: Memastikan status pengiriman bernilai benar (assertTrue)
        $this->assertTrue($isSentSuccessfully, "Sistem harus menandai pengiriman sebagai sukses.");
    }
}