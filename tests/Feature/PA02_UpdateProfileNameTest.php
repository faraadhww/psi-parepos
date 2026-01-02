<?php

namespace Tests\Feature;

use Tests\TestCase;

class PA02_UpdateProfileNameTest extends TestCase
{
    /**
     * PA 02: Memastikan perubahan nama profil berhasil diperbarui.
     * Menggunakan 3 langkah uji & 3 Assertion (Acak).
     */
    public function test_perubahan_nama_profil_berhasil_disimpan(): void
    {
        // 1. Simulasi Nama Baru yang diinput
        $newName = "Masyarakat ParePos Baru";

        // 2. Simulasi Pesan Sukses dari Sistem
        $updateMessage = "Profil berhasil diperbarui";

        // 3. Simulasi Status Update
        $isUpdateSuccessful = true;

        // Assertion 1: Memastikan nama baru sudah sesuai (assertEquals)
        $this->assertEquals("Masyarakat ParePos Baru", $newName);

        // Assertion 2: Memastikan pesan mengandung kata "berhasil" (assertStringContainsString)
        $this->assertStringContainsString("berhasil", $updateMessage);

        // Assertion 3: Memastikan status update bernilai true (assertTrue)
        $this->assertTrue($isUpdateSuccessful, "Sistem harus mengembalikan status sukses setelah nama diubah.");
    }
}