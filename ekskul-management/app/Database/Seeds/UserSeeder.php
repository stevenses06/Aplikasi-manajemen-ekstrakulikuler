<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $data = [
            [
                'username'      => 'admin',
                'password_hash' => password_hash('admin123', PASSWORD_DEFAULT),
                'role'          => 'admin',
                'nama_lengkap'  => 'Administrator',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'username'      => 'guru',
                'password_hash' => password_hash('guru123', PASSWORD_DEFAULT),
                'role'          => 'guru',
                'nama_lengkap'  => 'Guru/Wali Kelas',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'username'      => 'instruktur',
                'password_hash' => password_hash('instruktur123', PASSWORD_DEFAULT),
                'role'          => 'instruktur',
                'nama_lengkap'  => 'Instruktur Ekskul',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'username'      => 'siswa',
                'password_hash' => password_hash('siswa123', PASSWORD_DEFAULT),
                'role'          => 'siswa',
                'nama_lengkap'  => 'Siswa',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
        ];

        $this->db->table('users')->insertBatch($data);
    }
}
