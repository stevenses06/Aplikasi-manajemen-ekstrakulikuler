<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateJadwalEkskulTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'ekskul_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'hari' => [
                'type'       => 'ENUM',
                'constraint' => ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu'],
            ],
            'jam_mulai' => [
                'type'       => 'TIME',
            ],
            'jam_selesai' => [
                'type'       => 'TIME',
            ],
            'tempat' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => true,
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['aktif', 'tidak aktif'],
                'default'    => 'aktif',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'deleted_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('ekskul_id', 'ekskul', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('jadwal_ekskul');
    }

    public function down()
    {
        $this->forge->dropTable('jadwal_ekskul');
    }
}
