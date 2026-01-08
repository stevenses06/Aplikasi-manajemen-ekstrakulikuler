<?php

namespace App\Models;

use CodeIgniter\Model;

class AbsensiModel extends Model
{
    protected $table = 'absensi';
    protected $primaryKey = 'id';
    protected $allowedFields = ['siswa_id', 'jadwal_ekskul_id', 'tanggal', 'status', 'keterangan', 'nilai'];
    protected $useTimestamps = true;
    protected $useSoftDeletes = true;
}
