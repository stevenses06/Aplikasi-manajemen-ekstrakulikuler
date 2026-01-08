<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class JurusanSeeder extends Seeder
{
    public function run()
    {
        // Insert sample jurusan data
        $data = [
            [
                'kode_jurusan' => 'IPA',
                'nama_jurusan' => 'Ilmu Pengetahuan Alam',
            ],
            [
                'kode_jurusan' => 'IPS',
                'nama_jurusan' => 'Ilmu Pengetahuan Sosial',
            ],
            [
                'kode_jurusan' => 'TKJ',
                'nama_jurusan' => 'Teknik Komputer Jaringan',
            ],
            [
                'kode_jurusan' => 'AK',
                'nama_jurusan' => 'Akuntansi',
            ],
        ];

        $this->db->table('jurusan')->insertBatch($data);
    }
}
