<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\Kelas;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kelasIds = Kelas::pluck('id')->toArray();

        if (empty($kelasIds)) {
            $this->command->warn('Tidak ada data kelas. Jalankan KelasSeeder dulu.');
            return;
        }

        $students = [
            [
                'nis' => '1001',
                'nama_lengkap' => 'Ahmad Fauzi',
                'jenis_kelamin' => 'L',
                'alamat' => 'Jl. Merdeka No. 12',
                'kelas_id' => $kelasIds[array_rand($kelasIds)], // random kelas
                'tanggal_lahir' => '2007-01-15',
                'email' => 'fauzi@example.com',
                'agama' => 'Islam',
                'no_hp' => '081234567890',
            ],
            [
                'nis' => '1002',
                'nama_lengkap' => 'Putri Lestari',
                'jenis_kelamin' => 'P',
                'alamat' => 'Jl. Mawar No. 5',
                'kelas_id' => $kelasIds[array_rand($kelasIds)],
                'tanggal_lahir' => '2007-02-20',
                'email' => 'putri@example.com',
                'agama' => 'Islam',
                'no_hp' => '081234567891',
            ],
            [
                'nis' => '1003',
                'nama_lengkap' => 'Rafi Pratama',
                'jenis_kelamin' => 'L',
                'alamat' => 'Jl. Kenanga No. 9',
                'kelas_id' => $kelasIds[array_rand($kelasIds)],
                'tanggal_lahir' => '2007-03-11',
                'email' => 'rafi@example.com',
                'agama' => 'Kristen',
                'no_hp' => '081234567892',
            ],
        ];

        Student::insert($students);
    }
}
