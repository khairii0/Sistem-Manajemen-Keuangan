<?php

namespace App\Models;

use CodeIgniter\Model;

class LaporanModel extends Model
{
    protected $table            = 'laporan';
    protected $primaryKey       = 'id_laporan';
    protected $allowedFields    = [
        'jenis_laporan',
        'periode',
        'total_pemasukan',
        'keterangan_masuk',
        'total_pengeluaran',
        'keterangan_keluar',
        'dibuat_oleh',
        'tanggal_dibuat'
    ];

    protected $useTimestamps = false;

    protected $validationRules = [
        'jenis_laporan' => 'required|in_list[Masuk,Keluar]',
        'periode' => 'required|max_length[50]',
        'total_pemasukan' => 'permit_empty|decimal',
        'total_pengeluaran' => 'permit_empty|decimal',
        'dibuat_oleh' => 'permit_empty|integer',
        'tanggal_dibuat' => 'permit_empty|valid_date'
    ];

    protected $validationMessages = [
        'jenis_laporan' => [
            'required' => 'Jenis laporan harus diisi',
            'in_list' => 'Jenis laporan harus Masuk atau Keluar'
        ],
        'periode' => [
            'required' => 'Periode harus diisi',
            'max_length' => 'Periode maksimal 50 karakter'
        ],
    ];

    /**
     * Get laporan dengan join user
     */
    public function getLaporanWithUser()
    {
        return $this->select('laporan.*, users.nama as nama_user')
            ->join('users', 'users.id_user = laporan.dibuat_oleh', 'left')
            ->orderBy('laporan.tanggal_dibuat', 'DESC');
    }

    /**
     * Get laporan by jenis
     */
    public function getByJenis($jenis)
    {
        return $this->where('jenis_laporan', $jenis)
            ->orderBy('tanggal_dibuat', 'DESC')
            ->findAll();
    }

    /**
     * Get total pemasukan
     */
    public function getTotalPemasukan()
    {
        return $this->selectSum('total_pemasukan')
            ->where('jenis_laporan', 'Masuk')
            ->first();
    }

    /**
     * Get total pengeluaran
     */
    public function getTotalPengeluaran()
    {
        return $this->selectSum('total_pengeluaran')
            ->where('jenis_laporan', 'Keluar')
            ->first();
    }

    /**
     * Get laporan by periode
     */
    public function getByPeriode($periode)
    {
        return $this->where('periode', $periode)
            ->orderBy('tanggal_dibuat', 'DESC')
            ->findAll();
    }
}
