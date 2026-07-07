<?php

namespace Tests\Feature;

use Tests\TestCase;

class BkMasterDataTest extends TestCase
{
    public function test_master_data_view_renders_admin_sections(): void
    {
        $html = view('bk.master-data', [
            'categories' => collect([]),
            'faculties' => collect([]),
            'isAdmin' => true,
        ])->render();

        $this->assertStringContainsString('Master Data', $html);
        $this->assertStringContainsString('Kategori Laporan', $html);
        $this->assertStringContainsString('Fakultas', $html);
    }

    public function test_status_form_does_not_show_dalam_tinjauan_option(): void
    {
        $laporan = new class {
            public $status = 'dikirim';
            public $id = 1;
            public $judul = 'Test';
            public $created_at;
            public $routeKeyName = 'id';
            public $prioritas = 'Sedang';
            public $pelapor;
            public $bk;
            public $kategori = 'Fisik';
            public $lokasi = '-';
            public $mode = 'teridentifikasi';
            public $jenis_korban = 'diri-sendiri';
            public $nama_korban = null;
            public $nama_pelaku = null;
            public $deskripsi_kejadian = 'Test';
            public $deskripsi_pelaku = null;
            public $file;
            public $catatan;
            public $warna_badge = 'primary';
            public $label_status = 'Dikirim';

            public function __construct()
            {
                $this->created_at = now();
                $this->pelapor = null;
                $this->bk = null;
                $this->file = collect([]);
                $this->catatan = collect([]);
            }
        };

        $html = view('bk.detail', [
            'laporan' => $laporan,
            'konselor' => collect([]),
            'isAdmin' => false,
            'pesanKasus' => collect([]),
        ])->render();

        $this->assertStringNotContainsString('Dalam Tinjauan', $html);
    }
}
