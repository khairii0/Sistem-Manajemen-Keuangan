<?php

namespace App\Models;

use CodeIgniter\Model;

class PembayaranModel extends Model
{
    protected $table            = 'pembayaran';
    protected $primaryKey       = 'id_pembayaran';
    protected $allowedFields    = [
        'id_siswa',
        'id_spp',
        'bulan',
        'tahun',
        'tanggal_bayar',
        'nominal_bayar',
        'status',
        'metode'
    ];
}
