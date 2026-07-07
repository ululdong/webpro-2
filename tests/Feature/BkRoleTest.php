<?php

namespace Tests\Feature;

use App\Models\Bk;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class BkRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_role_can_be_created_with_admin_value(): void
    {
        $admin = Bk::create([
            'nama' => 'Admin BK',
            'nip' => '19800101',
            'email' => 'admin@example.com',
            'jabatan' => 'Admin BK',
            'password' => Hash::make('password123'),
        ]);

        $this->actingAs($admin, 'bk');

        $response = $this->post(route('bk.konselor.store'), [
            'nama' => 'Konselor Baru',
            'nip' => '19800102',
            'email' => 'konselor@example.com',
            'jabatan' => 'ADMIN',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('bk', [
            'email' => 'konselor@example.com',
            'jabatan' => 'ADMIN',
        ]);
    }
}
