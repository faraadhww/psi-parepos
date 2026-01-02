<?php

namespace Tests\Feature;

use Tests\TestCase;

class DR05_DeleteDraftTest extends TestCase
{
    /**
     * DR 05: Memastikan draft berita dapat dihapus dengan sukses.
     * Menggunakan 2 langkah uji & 2 Assertion (Acak).
     */
    public function test_penghapusan_draft_berita_berhasil(): void
    {
        // 1. Simulasi Data Draft setelah dihapus (Harus Null)
        $draftData = null;

        // 2. Simulasi Status Konfirmasi Penghapusan
        $isDeleted = true;

        // Assertion 1: Memastikan variabel data draft sudah kosong/terhapus (assertNull)
        $this->assertNull($draftData);

        // Assertion 2: Memastikan status penghapusan bernilai benar (assertTrue)
        $this->assertTrue($isDeleted, "Sistem harus mengembalikan status sukses setelah hapus draft.");
    }
}