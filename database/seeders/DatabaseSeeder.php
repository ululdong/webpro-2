<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Bk;
use App\Models\Siswa;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Bk::firstOrCreate(
            ['email' => 'bk@cepu.test'],
            [
                'nama' => 'Konselor BK',
                'nip' => 'BK-001',
                'telepon' => '081200000001',
                'jabatan' => 'Konselor BK',
                'fakultas' => 'Umum',
                'password' => Hash::make('password'),
            ]
        );

        Bk::firstOrCreate(
            ['email' => 'adminbk@cepu.test'],
            [
                'nama' => 'Admin BK',
                'nip' => 'BK-002',
                'telepon' => '081200000002',
                'jabatan' => 'ADMIN',
                'fakultas' => null,
                'password' => Hash::make('password'),
            ]
        );

        Siswa::firstOrCreate(
            ['email' => 'siswa@cepu.test'],
            [
                'nama' => 'Siswa Demo',
                'nim' => 'SIS-001',
                'telepon' => '081200000003',
                'fakultas' => 'Teknik',
                'password' => Hash::make('password'),
            ]
        );

        \Illuminate\Support\Facades\DB::table('fakultas')
            ->whereIn('nama', ['Umum', 'Lainnya'])
            ->delete();

        \Illuminate\Support\Facades\DB::table('fakultas')->upsert([
            ['nama' => 'Teknik'],
            ['nama' => 'Sains & Ilmu'],
            ['nama' => 'Bisnis'],
            ['nama' => 'Hukum'],
            ['nama' => 'Kedokteran'],
            ['nama' => 'Pendidikan'],
        ], ['nama']);
    }
}
