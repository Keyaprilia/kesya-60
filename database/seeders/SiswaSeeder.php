<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        $siswas = [
            [
                'name' => 'Key Arilia',
                'username' => '060408',
                'kelas' => 'XIIRPL2',
                'role' => 'siswa',
                'password' => 'password',
            ],
            [
                'name' => 'Putra Adi',
                'username' => '100002',
                'kelas' => 'XITKJ2',
                'role' => 'siswa',
                'password' => 'password',
            ],
            [
                'name' => 'Keyza Nafisha',
                'username' => '100003',
                'kelas' => 'XMM1',
                'role' => 'siswa',
                'password' => 'password',
            ],
            [
                'name' => 'Al-Fakhri Firdaus',
                'username' => '100004',
                'kelas' => 'XIIRPL2',
                'role' => 'siswa',
                'password' => 'password',
            ],
            [
                'name' => 'Maura Shakira',
                'username' => '100005',
                'kelas' => 'XMP1',
                'role' => 'siswa',
                'password' => 'password',
            ],
        ];

        foreach ($siswas as $siswa) {
            User::updateOrCreate(
                ['username' => $siswa['username']],
                [
                    'name' => $siswa['name'],
                    'kelas' => $siswa['kelas'],
                    'role' => $siswa['role'],
                    'password' => $siswa['password'],
                ]
            );
        }
    }
}
