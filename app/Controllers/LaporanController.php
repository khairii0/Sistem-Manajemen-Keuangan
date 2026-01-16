<?php

namespace App\Controllers;

use App\Models\LaporanModel;
use App\Models\UserModel;
use Dompdf\Dompdf;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class LaporanController extends BaseController
{
    protected $laporanModel;
    protected $userModel;

    public function __construct()
    {
        $this->laporanModel = new LaporanModel();
        $this->userModel = new UserModel();
    }

    public function index()
    {
        // Validasi role
        $this->validateCrudAccess('view');

        $q = $this->request->getGet('q');

        // ===== BUILDER UTAMA =====
        $builder = $this->laporanModel->getLaporanWithUser();

        if (!empty($q)) {
            $builder->groupStart()
                ->like('jenis_laporan', $q)
                ->orLike('periode', $q)
                ->orLike('keterangan_masuk', $q)
                ->orLike('keterangan_keluar', $q)
                ->groupEnd();
        }

        // Ambil data laporan
        $laporan = $builder->orderBy('id_laporan', 'DESC')->findAll();

        // ===== TOTAL (BERDASARKAN FILTER) =====
        $totalPemasukan = 0;
        $totalPengeluaran = 0;

        foreach ($laporan as $row) {
            if ($row['jenis_laporan'] === 'masuk') {
                $totalPemasukan += (int) $row['nominal'];
            } elseif ($row['jenis_laporan'] === 'keluar') {
                $totalPengeluaran += (int) $row['nominal'];
            }
        }

        $data = [
            'title'            => 'Data Laporan Keuangan',
            'laporan'          => $laporan,
            'q'                => $q,
            'totalPemasukan'   => $totalPemasukan,
            'totalPengeluaran' => $totalPengeluaran,
            'totalLaporan'     => count($laporan),
            'user' => [
                'nama' => session()->get('nama'),
                'role' => session()->get('role')
            ]
        ];

        $role = session()->get('role');

        return ($role === 'kepsek')
            ? view('kepsek/laporan/index', $data)
            : view('admin/laporan/index', $data);
    }


    public function create()
    {
        // Validasi: Hanya Admin yang bisa create
        $this->validateCrudAccess('create');

        $data = [
            'title' => 'Tambah Laporan Keuangan',
            'users' => $this->userModel->findAll(),
            'jenis_laporan_options' => ['Masuk', 'Keluar'],
            'user' => [
                'nama' => session()->get('nama'),
                'role' => session()->get('role')
            ]
        ];

        return view('admin/laporan/create', $data);
    }

    public function store()
    {
        // Validasi: Hanya Admin yang bisa store
        $this->validateCrudAccess('create');

        $jenisLaporan = $this->request->getPost('jenis_laporan');

        // Validation rules umum
        $rules = [
            'jenis_laporan' => 'required|in_list[Masuk,Keluar]',
            'periode' => 'required',
        ];

        // Rules tambahan berdasarkan jenis laporan
        if ($jenisLaporan === 'Masuk') {
            $rules['total_pemasukan'] = 'required|numeric|greater_than[0]';
            $rules['keterangan_masuk'] = 'required';
        } else {
            $rules['total_pengeluaran'] = 'required|numeric|greater_than[0]';
            $rules['keterangan_keluar'] = 'required';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Siapkan data
        $data = [
            'jenis_laporan' => $jenisLaporan,
            'periode' => $this->request->getPost('periode'),
            'dibuat_oleh' => session()->get('id_user'),
            'tanggal_dibuat' => date('Y-m-d H:i:s')
        ];

        // Set data berdasarkan jenis laporan
        if ($jenisLaporan === 'Masuk') {
            $data['total_pemasukan'] = $this->request->getPost('total_pemasukan');
            $data['keterangan_masuk'] = $this->request->getPost('keterangan_masuk');
            $data['total_pengeluaran'] = 0;
            $data['keterangan_keluar'] = '';
        } else {
            $data['total_pengeluaran'] = $this->request->getPost('total_pengeluaran');
            $data['keterangan_keluar'] = $this->request->getPost('keterangan_keluar');
            $data['total_pemasukan'] = 0;
            $data['keterangan_masuk'] = '';
        }

        try {
            $this->laporanModel->insert($data);
            return redirect()->to(session()->get('role') === 'admin' ? 'admin/laporan' : '/laporan')
                ->with('success', 'Data laporan berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        // Validasi: Hanya Admin yang bisa edit
        $this->validateCrudAccess('edit');

        $laporan = $this->laporanModel->find($id);

        if (!$laporan) {
            return redirect()->back()->with('error', 'Data laporan tidak ditemukan!');
        }

        $data = [
            'title' => 'Edit Laporan Keuangan',
            'laporan' => $laporan,
            'users' => $this->userModel->findAll(),
            'jenis_laporan_options' => ['Masuk', 'Keluar'],
            'user' => [
                'nama' => session()->get('nama'),
                'role' => session()->get('role')
            ]
        ];

        return view('admin/laporan/edit', $data);
    }

    public function update($id)
    {
        // Validasi: Hanya Admin yang bisa update
        $this->validateCrudAccess('edit');

        // Cek apakah data ada
        $laporan = $this->laporanModel->find($id);
        if (!$laporan) {
            return redirect()->back()->with('error', 'Data laporan tidak ditemukan!');
        }

        $jenisLaporan = $this->request->getPost('jenis_laporan');

        // Validation rules
        $rules = [
            'jenis_laporan' => 'required|in_list[Masuk,Keluar]',
            'periode'        => 'required',
        ];

        if ($jenisLaporan === 'Masuk') {
            $rules['total_pemasukan']  = 'required|numeric|greater_than[0]';
            $rules['keterangan_masuk'] = 'required';
        } else {
            $rules['total_pengeluaran']  = 'required|numeric|greater_than[0]';
            $rules['keterangan_keluar']  = 'required';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Siapkan data dasar
        $data = [
            'jenis_laporan' => $jenisLaporan,
            'periode'       => $this->request->getPost('periode'),
            'dibuat_oleh'   => session()->get('id_user'),
        ];

        // Set khusus berdasarkan jenis laporan
        if ($jenisLaporan === 'Masuk') {
            $data['total_pemasukan']  = $this->request->getPost('total_pemasukan');
            $data['keterangan_masuk'] = $this->request->getPost('keterangan_masuk');

            // Reset field keluar
            $data['total_pengeluaran']  = null;
            $data['keterangan_keluar']  = null;
        } else {
            $data['total_pengeluaran']  = $this->request->getPost('total_pengeluaran');
            $data['keterangan_keluar']  = $this->request->getPost('keterangan_keluar');

            // Reset field masuk
            $data['total_pemasukan']  = null;
            $data['keterangan_masuk'] = null;
        }

        try {
            $this->laporanModel->update($id, $data);

            $redirect = session()->get('role') === 'admin'
                ? 'admin/laporan'
                : '/laporan';

            return redirect()->to($redirect)->with('success', 'Data laporan berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }


    public function delete($id)
    {
        // Validasi: Hanya Admin yang bisa delete
        $this->validateCrudAccess('delete');

        // Cek apakah data ada
        $laporan = $this->laporanModel->find($id);
        if (!$laporan) {
            return redirect()->back()->with('error', 'Data laporan tidak ditemukan!');
        }

        try {
            $this->laporanModel->delete($id);
            return redirect()->to(session()->get('role') === 'admin' ? '/admin/laporan' : '/laporan')
                ->with('success', 'Data laporan berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->to(session()->get('role') === 'admin' ? 'admin/laporan' : '/laporan')
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function detail($id)
    {
        // Validasi: Admin dan Kepsek bisa view detail
        $this->validateCrudAccess('view');

        $laporan = $this->laporanModel->getLaporanWithUser()
            ->where('laporan.id_laporan', $id)
            ->first();

        if (!$laporan) {
            return redirect()->back()->with('error', 'Data laporan tidak ditemukan');
        }

        $data = [
            'title' => 'Detail Laporan Keuangan',
            'laporan' => $laporan,
            'user' => [
                'nama' => session()->get('nama'),
                'role' => session()->get('role')
            ]
        ];

        // Tampilan berbeda berdasarkan role
        $userRole = session()->get('role');

        if ($userRole === 'admin') {
            return view('admin/laporan/detail', $data);
        } elseif ($userRole === 'kepsek') {
            return view('kepsek/laporan/detail', $data);
        }
    }

    // Method untuk export PDF (sementara redirect ke detail)
    public function exportPdf()
    {
        $laporan = $this->laporanModel->findAll();


        $html = view('admin/laporan/pdf', [
            'laporan' => $laporan
        ]);

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        $dompdf->stream('laporan-keuangan.pdf', ['Attachment' => true]);
    }

    public function exportExcel()
    {
        $laporan = $this->laporanModel->findAll();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Header
        $sheet->setCellValue('A1', 'No');
        $sheet->setCellValue('B1', 'Jenis');
        $sheet->setCellValue('C1', 'Periode');
        $sheet->setCellValue('D1', 'Keterangan');
        $sheet->setCellValue('E1', 'Total');
        $sheet->setCellValue('F1', 'Dibuat Oleh');
        $sheet->setCellValue('G1', 'Tanggal');

        $row = 2;
        $no = 1;
        foreach ($laporan as $l) {
            $sheet->setCellValue('A' . $row, $no++);
            $sheet->setCellValue('B' . $row, $l['jenis_laporan']);
            $sheet->setCellValue('C' . $row, $l['periode']);
            $sheet->setCellValue(
                'D' . $row,
                $l['jenis_laporan'] == 'Masuk'
                    ? $l['keterangan_masuk']
                    : $l['keterangan_keluar']
            );

            $total = $l['jenis_laporan'] == 'Masuk'
                ? $l['total_pemasukan']
                : $l['total_pengeluaran'];

            $sheet->setCellValue('E' . $row, $total);
            $sheet->setCellValue('F' . $row, $l['nama_user'] ?? 'System');
            $sheet->setCellValue('G' . $row, $l['tanggal_dibuat']);

            $row++;
        }

        $writer = new Xlsx($spreadsheet);

        $filename = 'laporan-keuangan.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment;filename=\"$filename\"");
        $writer->save("php://output");
        exit;
    }
}
