<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SiswaSeeder extends Seeder
{
    public function run()
    {
        // Insert sample siswa data
        $data = [
            [
                'nis'           => '2024001',
                'nama_lengkap'  => 'Ahmad Rizki',
                'username'      => 'siswa',
                'jenis_kelamin' => 'L',
                'rombel_id'     => null, // Will set later after rombel exists
                'tahun_masuk'   => 2024,
                'status'        => 'aktif',
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'nis'           => '2024002',
                'nama_lengkap'  => 'Siti Nurhaliza',
                'username'      => 'siti',
                'jenis_kelamin' => 'P',
                'rombel_id'     => null, // Will set later after rombel exists
                'tahun_masuk'   => 2024,
                'status'        => 'aktif',
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('siswa')->insertBatch($data);
    }
}
