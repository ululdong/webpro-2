<?php

namespace Tests\Feature;

use Tests\TestCase;

class ProfilViewTest extends TestCase
{
    public function test_bk_profile_view_uses_nip_and_bk_routes(): void
    {
        $user = new class {
            public $nama = 'Test BK';
            public $email = 'bk@example.com';
            public $telepon = '08123456789';
            public $fakultas = 'FK';
            public $nip = '1987654321';
            public $nim = null;
        };

        $html = view('siswa.profil', ['user' => $user, 'modeBk' => true])->render();

        $this->assertStringContainsString('NIP', $html);
        $this->assertStringContainsString('action="/bk/profil"', $html);
        $this->assertStringContainsString('name="nip"', $html);
        $this->assertStringNotContainsString('name="nim"', $html);
    }
}
