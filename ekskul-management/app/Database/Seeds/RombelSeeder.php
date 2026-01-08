<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RombelSeeder extends Seeder
{
    public function run()
    {
        // Insert sample rombel data
        $data = [
            [
                'nama_rombel'   => 'X IPA 1',
                'kelas_id'      => 1,
                'jurusan_id'    => 1,
                'tahun_ajaran'  => '2024/2025',
                'semester'      => 'ganjil',
            ],
            [
                'nama_rombel'   => 'XI IPS 1',
                'kelas_id'      => 2,
                'jurusan_id'    => 2,
                'tahun_ajaran'  => '2024/2025',
                'semester'      => 'ganjil',
            ],
            [
                'nama_rombel'   => 'XII TKJ 1',
                'kelas_id'      => 3,
                'jurusan_id'    => 3,
                'tahun_ajaran'  => '2024/2025',
                'semester'      => 'ganjil',
            ],
        ];

        $this->db->table('rombel')->insertBatch($data);
    }
}
