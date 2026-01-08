<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddUsernameToSiswaTable extends Migration
{
    public function up()
    {
        $this->forge->addColumn('siswa', [
            'username' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'unique'     => true,
                'after'      => 'nama_lengkap',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('siswa', 'username');
    }
}
