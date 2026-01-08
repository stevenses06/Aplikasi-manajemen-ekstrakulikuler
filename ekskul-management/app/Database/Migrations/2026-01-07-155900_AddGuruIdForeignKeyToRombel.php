<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddGuruIdForeignKeyToRombel extends Migration
{
    public function up()
    {
        $this->db->query(
            'ALTER TABLE `rombel` '
            . 'ADD CONSTRAINT `fk_rombel_guru_id` '
            . 'FOREIGN KEY (`guru_id`) REFERENCES `guru`(`id`) '
            . 'ON DELETE SET NULL ON UPDATE SET NULL'
        );
    }

    public function down()
    {
        $this->db->query('ALTER TABLE `rombel` DROP FOREIGN KEY `fk_rombel_guru_id`');
    }
}
