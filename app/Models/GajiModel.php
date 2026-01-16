<?php

namespace App\Models;
use CodeIgniter\Model;

class GajiModel extends Model
{
    protected $table = 'gaji';
    protected $primaryKey = 'id_gaji';
    protected $allowedFields = [
        'id_pegawai','bulan','tahun','gaji_pokok','tunjangan','potongan',
        'total_gaji','tanggal_dibayar','status_pembayaran'
    ];

    public function getGajiWithPegawai()
    {
        return $this->select('gaji.*, pegawai.nama_pegawai, pegawai.nip')
                    ->join('pegawai', 'pegawai.id_pegawai = gaji.id_pegawai');
    }
}
