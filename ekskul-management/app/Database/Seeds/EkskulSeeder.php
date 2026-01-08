<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class EkskulSeeder extends Seeder
{
    public function run()
    {
        // Insert sample ekskul data
        $data = [
            [
                'kode_ekskul'  => 'PRM',
                'nama_ekskul'  => 'Pramuka',
                'deskripsi'     => 'Kegiatan kepramukaan untuk membina karakter disiplin dan kepemimpinan',
                'guru_id'      => null, // Will set later
                'kuota'         => 50,
                'status'        => 'aktif',
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'kode_ekskul'  => 'BSK',
                'nama_ekskul'  => 'Basket',
                'deskripsi'     => 'Olahraga bola basket untuk meningkatkan kesehatan dan kerjasama tim',
                'guru_id'      => null, // Will set later
                'kuota'         => 30,
                'status'        => 'aktif',
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'kode_ekskul'  => 'STI',
                'nama_ekskul'  => 'Seni Tari',
                'deskripsi'     => 'Ekstrakurikuler seni tradisional dan modern',
                'guru_id'      => null, // Will set later
                'kuota'         => 25,
                'status'        => 'aktif',
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'kode_ekskul'  => 'PMR',
                'nama_ekskul'  => 'PMR',
                'deskripsi'     => 'Palang Merah Remaja untuk pelatihan pertolongan pertama',
                'guru_id'      => null, // Will set later
                'kuota'         => 40,
                'status'        => 'aktif',
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('ekskul')->insertBatch($data);
    }
}
