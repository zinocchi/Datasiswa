<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kelas;

class KelasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'nama_kelas' => 'X RPL 1',
                'wali_kelas' => 'Budi Santoso',
                'ruang_kelas' => 'Ruang 101',
            ],
            [
                'nama_kelas' => 'X RPL 2',
                'wali_kelas' => 'Siti Aminahphp ',
                'ruang_kelas' => 'Ruang 102', 
            ],
            [
                'nama_kelas' => 'XI RPL 1',
                'wali_kelas' => 'Andi Wijaya',
                'ruang_kelas' => 'Ruang 201',
            ],
            [
                'nama_kelas' => 'XI RPL 2',
                'wali_kelas' => 'Nurhayati',
                'ruang_kelas' => 'Ruang 202',
            ],
            [
                'nama_kelas' => 'XII RPL 1',
                'wali_kelas' => 'Rudi Hartono',
                'ruang_kelas' => 'Ruang 301',
            ],
        ];

        Kelas::insert($data);
    }
}
