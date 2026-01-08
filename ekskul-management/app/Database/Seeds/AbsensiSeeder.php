<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AbsensiSeeder extends Seeder
{
    public function run()
    {
        // Insert sample absensi data
        $data = [
            [
                'siswa_id'        => 1, // Ahmad Rizki
                'jadwal_ekskul_id' => null, // Will set later
                'tanggal'         => '2025-01-06',
                'status'          => 'hadir',
                'keterangan'       => 'Hadir tepat waktu',
                'nilai'           => 85,
                'created_at'      => date('Y-m-d H:i:s'),
                'updated_at'      => date('Y-m-d H:i:s'),
            ],
            [
                'siswa_id'        => 1, // Ahmad Rizki
                'jadwal_ekskul_id' => null, // Will set later
                'tanggal'         => '2025-01-07',
                'status'          => 'hadir',
                'keterangan'       => 'Hadir dan aktif',
                'nilai'           => 90,
                'created_at'      => date('Y-m-d H:i:s'),
                'updated_at'      => date('Y-m-d H:i:s'),
            ],
            [
                'siswa_id'        => 1, // Ahmad Rizki
                'jadwal_ekskul_id' => null, // Will set later
                'tanggal'         => '2025-01-08',
                'status'          => 'izin',
                'keterangan'       => 'Izin karena sakit',
                'nilai'           => 75,
                'created_at'      => date('Y-m-d H:i:s'),
                'updated_at'      => date('Y-m-d H:i:s'),
            ],
            [
                'siswa_id'        => 1, // Ahmad Rizki
                'jadwal_ekskul_id' => null, // Will set later
                'tanggal'         => '2025-01-09',
                'status'          => 'hadir',
                'keterangan'       => 'Hadir dan mengikuti semua kegiatan',
                'nilai'           => 88,
                'created_at'      => date('Y-m-d H:i:s'),
                'updated_at'      => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('absensi')->insertBatch($data);
    }
}
