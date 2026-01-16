<?php

namespace App\Models;

use CodeIgniter\Model;

class SiswaModel extends Model
{
    protected $table            = 'siswa';
    protected $primaryKey       = 'id_siswa';
    protected $useAutoIncrement = true;

    protected $allowedFields = [
        'nis',
        'nama_siswa',
        'kelas',
        'alamat'
    ];

    protected $useTimestamps = true; // otomatis isi created_at & updated_at
}
