<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\GajiModel;
use App\Models\SppModel;
use App\Models\LaporanModel;
use App\Models\PembayaranModel;

class KepsekDashboardController extends BaseController
{
    protected $user, $gaji, $spp, $laporan, $pembayaran;

    public function __construct()
    {
        $this->user       = new UserModel();
        $this->gaji       = new GajiModel();
        $this->spp        = new SppModel();
        $this->laporan    = new LaporanModel();
        $this->pembayaran = new PembayaranModel();
    }

    public function index()
    {
        if (!session()->get('loggedin')) {
            return redirect()->to('/login')->with('error', 'Silahkan login terlebih dahulu');
        }

        $data = [
            'email' => session()->get('email'),
            'nama'  => session()->get('nama'),
            'role'  => session()->get('role'),
        ];

        /* ==================== TOTAL PEMASUKAN ==================== */
        $totalSpp      = $this->getTotalPembayaranSpp();
        $totalLapMasuk = $this->getTotalPemasukanLaporan();

        $data['totalPembayaranSpp']    = $totalSpp;
        $data['totalPemasukanLaporan'] = $totalLapMasuk;
        $data['totalPemasukan']        = $totalSpp + $totalLapMasuk;

        /* ==================== TOTAL PENGELUARAN ==================== */
        $totalGaji      = $this->getTotalGaji();
        $totalLapKeluar = $this->getTotalPengeluaranLaporan();

        $data['totalGaji']               = $totalGaji;
        $data['totalPengeluaranLaporan'] = $totalLapKeluar;
        $data['totalPengeluaran']        = $totalGaji + $totalLapKeluar;

        /* ==================== TOTAL TRANSAKSI ==================== */
        $data['totalTransaksi'] = $data['totalPemasukan'] + $data['totalPengeluaran'];

        /* ==================== SALDO ==================== */
        $data['saldoSekolah'] = $data['totalPemasukan'] - $data['totalPengeluaran'];

        /* ==================== DATA SISTEM ==================== */
        $data['totalUser']         = $this->user->countAllResults();
        $data['jumlahSpp']         = $this->spp->countAllResults();
        $data['jumlahPembayaran']  = $this->pembayaran->countAllResults();
        $data['jumlahGaji']        = $this->gaji->countAllResults();

        /* ==================== PERSENTASE (DUMMY) ==================== */
        $data['persentasePemasukan']   = 12.5;
        $data['persentasePengeluaran'] = 8.3;
        $data['persentaseUser']        = 5.2;
        $data['persentaseLaporan']     = 15.7;

        /* ==================== RINGKASAN 30 HARI ==================== */
        $data['SemuaPemasukan']   = $this->getSemuaPemasukan();
        $data['SemuaPengeluaran'] = $this->getSemuaPengeluaran();

        /* ==================== DATA TERBARU ==================== */
        $data['transaksiTerbaru'] = $this->getTransaksiTerbaru();

        $data['latestSpp'] = $this->spp
            ->select('tahun_ajaran, nominal')
            ->orderBy('id_spp', 'DESC')
            ->limit(5)
            ->findAll();

        $data['latestLaporan'] = $this->laporan->orderBy('created_at', 'DESC')->limit(5)->find();

        return view('admin/dashboard', $data);
    }

    public function getLiveData()
    {
        return $this->response->setJSON([
            'success'   => true,
            'totalSpp'  => $this->getTotalPembayaranSpp(),
            'totalGaji' => $this->getTotalGaji(),
            'totalUser' => $this->user->countAllResults()
        ]);
    }


    /* ==================== HELPER PEMASUKAN ==================== */

    private function getTotalPembayaranSpp()
    {
        $row = $this->pembayaran->selectSum('nominal_bayar')->first();
        return (float) ($row['nominal_bayar'] ?? 0);
    }

    private function getTotalPemasukanLaporan()
    {
        $row = $this->laporan
            ->where('jenis_laporan', 'Masuk')
            ->selectSum('total_pemasukan')
            ->first();

        return (float) ($row['total_pemasukan'] ?? 0);
    }

    /* ==================== HELPER PENGELUARAN ==================== */

    private function getTotalGaji()
    {
        $row = $this->gaji->selectSum('total_gaji')->first();
        return (float) ($row['total_gaji'] ?? 0);
    }

    private function getTotalPengeluaranLaporan()
    {
        $row = $this->laporan
            ->where('jenis_laporan', 'Keluar')
            ->selectSum('total_pengeluaran')
            ->first();

        return (float) ($row['total_pengeluaran'] ?? 0);
    }

    /* ==================== SEMUA PEMASUKAN ==================== */

    private function getSemuaPemasukan()
    {
        return $this->getTotalPembayaranSpp() + $this->getTotalPemasukanLaporan();
    }

    private function getSemuaPengeluaran()
    {
        return $this->getTotalGaji() + $this->getTotalPengeluaranLaporan();
    }

    /* ==================== TRANSAKSI TERBARU ==================== */

    private function getTransaksiTerbaru()
    {
        $transaksi = [];

        $pembayaran = $this->pembayaran
            ->orderBy('tanggal_bayar', 'DESC')
            ->limit(3)
            ->find();

        foreach ($pembayaran as $p) {
            $transaksi[] = [
                'tipe' => 'pemasukan',
                'kategori' => 'Pembayaran SPP',
                'jumlah' => (float)$p['nominal_bayar'],
                'tanggal' => $p['tanggal_bayar'],
                'keterangan' => $p['keterangan'] ?? 'Pembayaran SPP'
            ];
        }

        $gaji = $this->gaji
            ->orderBy('created_at', 'DESC')
            ->limit(3)
            ->find();

        foreach ($gaji as $g) {
            $transaksi[] = [
                'tipe' => 'pengeluaran',
                'kategori' => 'Gaji',
                'jumlah' => (float)$g['total_gaji'],
                'tanggal' => $g['created_at'],
                'keterangan' => $g['keterangan'] ?? 'Pembayaran Gaji'
            ];
        }

        $laporan = $this->laporan
            ->orderBy('tanggal_dibuat', 'DESC')
            ->limit(4)
            ->find();

        foreach ($laporan as $l) {
            $transaksi[] = [
                'tipe' => $l['jenis_laporan'] === 'Masuk' ? 'pemasukan' : 'pengeluaran',
                'kategori' => 'Laporan',
                'jumlah' => $l['jenis_laporan'] === 'Masuk'
                    ? (float)$l['total_pemasukan']
                    : (float)$l['total_pengeluaran'],
                'tanggal' => $l['tanggal_dibuat'],
                'keterangan' => $l['jenis_laporan'] === 'Masuk'
                    ? ($l['keterangan_masuk'] ?? '-')
                    : ($l['keterangan_keluar'] ?? '-')
            ];
        }

        return $transaksi;
    }
}
