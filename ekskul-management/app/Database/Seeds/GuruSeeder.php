<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class GuruSeeder extends Seeder
{
    public function run()
    {
        // Insert sample guru data
        $data = [
            [
                'nip'           => '198001012024001',
                'nama_lengkap'  => 'Budi Santoso, S.Pd',
                'jenis_kelamin' => 'L',
                'tempat_lahir'  => 'Jakarta',
                'tanggal_lahir' => '1980-01-01',
                'agama'        => 'Islam',
                'alamat'        => 'Jl. Pendidikan No. 123 Jakarta',
                'no_telp'       => '081234567890',
                'email'         => 'budi@sekolah.sch.id',
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'nip'           => '198502152024002',
                'nama_lengkap'  => 'Siti Aminah, S.Pd',
                'jenis_kelamin' => 'P',
                'tempat_lahir'  => 'Bandung',
                'tanggal_lahir' => '1985-02-15',
                'agama'        => 'Islam',
                'alamat'        => 'Jl. Guru No. 456 Bandung',
                'no_telp'       => '082234567891',
                'email'         => 'siti@sekolah.sch.id',
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('guru')->insertBatch($data);
    }
}
