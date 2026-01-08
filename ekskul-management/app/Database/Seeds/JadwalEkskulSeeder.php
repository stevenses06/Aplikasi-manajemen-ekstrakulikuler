<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class JadwalEkskulSeeder extends Seeder
{
    public function run()
    {
        // Insert sample jadwal ekskul data
        $data = [
            [
                'ekskul_id'   => 1, // Pramuka
                'hari'         => 'senin',
                'jam_mulai'    => '15:00:00',
                'jam_selesai'  => '17:00:00',
                'tempat'       => 'Lapangan',
                'status'       => 'aktif',
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'ekskul_id'   => 2, // Basket
                'hari'         => 'selasa',
                'jam_mulai'    => '16:00:00',
                'jam_selesai'  => '18:00:00',
                'tempat'       => 'Lapangan Basket',
                'status'       => 'aktif',
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'ekskul_id'   => 3, // Seni Tari
                'hari'         => 'rabu',
                'jam_mulai'    => '14:00:00',
                'jam_selesai'  => '16:00:00',
                'tempat'       => 'Aula Sekolah',
                'status'       => 'aktif',
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'ekskul_id'   => 4, // PMR
                'hari'         => 'kamis',
                'jam_mulai'    => '15:00:00',
                'jam_selesai'  => '17:00:00',
                'tempat'       => 'Lab PMR',
                'status'       => 'aktif',
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('jadwal_ekskul')->insertBatch($data);
    }
}
