<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class KelasSeeder extends Seeder
{
    public function run()
    {
        // Insert sample kelas data
        $data = [
            ['nama_kelas' => 'X'],
            ['nama_kelas' => 'XI'],
            ['nama_kelas' => 'XII'],
        ];

        $this->db->table('kelas')->insertBatch($data);
    }
}
