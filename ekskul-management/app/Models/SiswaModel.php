<?php

namespace App\Models;

use CodeIgniter\Model;

class SiswaModel extends Model
{
    protected $table = 'siswa';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nis', 'nama_lengkap', 'username', 'kelas_id', 'jurusan_id', 'rombel_id'];
    protected $useTimestamps = true;
    protected $useSoftDeletes = true;
}
