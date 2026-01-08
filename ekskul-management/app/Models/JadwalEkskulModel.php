<?php

namespace App\Models;

use CodeIgniter\Model;

class JadwalEkskulModel extends Model
{
    protected $table = 'jadwal_ekskul';
    protected $primaryKey = 'id';
    protected $allowedFields = ['ekskul_id', 'hari', 'waktu', 'tempat'];
    protected $useTimestamps = true;
    protected $useSoftDeletes = true;
}
