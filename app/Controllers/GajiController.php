<?php

namespace App\Controllers;

use App\Models\GajiModel;
use App\Models\PegawaiModel;
use Dompdf\Dompdf;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class GajiController extends BaseController
{

    protected $gajiModel;


    public function __construct()
    {
        $this->gajiModel = new GajiModel();
    }

    public function index()
    {
        $model = new GajiModel();

        $field   = $this->request->getGet('field');
        $keyword = $this->request->getGet('keyword');

        // Base query + join pegawai
        $builder = $model->getGajiWithPegawai();

        // Filter dinamis sesuai field
        if (!empty($field) && $keyword !== null && $keyword !== '') {

            switch ($field) {

                case 'nip':
                    $builder->like('pegawai.nip', $keyword);
                    break;

                case 'nama_pegawai':
                    $builder->like('pegawai.nama_pegawai', $keyword);
                    break;

                case 'bulan':
                    $builder->where('gaji.bulan', $keyword);
                    break;

                case 'tahun':
                    if (is_numeric($keyword)) {
                        $builder->where('gaji.tahun', (int)$keyword);
                    }
                    break;

                case 'jumlah_gaji':
                    if (is_numeric($keyword)) {
                        $builder->where('gaji.jumlah_gaji', (int)$keyword);
                    }
                    break;

                case 'status_gaji':
                    $builder->where('gaji.status_gaji', $keyword);
                    break;

                case 'tanggal_dibayar':
                    $builder->where('gaji.tanggal_dibayar', $keyword);
                    break;
            }
        }

        $data = [
            'gaji'    => $builder->orderBy('gaji.tanggal_dibayar', 'DESC')->findAll(),
            'field'   => $field,
            'keyword' => $keyword
        ];

        // Cek role user
        $role = session()->get('role'); // admin / kepsek

        if ($role === 'kepsek') {
            return view('kepsek/gaji/index', $data);
        }

        return view('admin/gaji/index', $data);
    }



    public function create()
    {
        $pegawai = (new PegawaiModel())->findAll();
        return view('admin/gaji/create', compact('pegawai'));
    }

    public function store()
    {
        $model = new GajiModel();
        $data = $this->request->getPost();

        $data['total_gaji'] = $data['gaji_pokok'] + $data['tunjangan'] - $data['potongan'];

        $model->save($data);
        return redirect()->to('admin/gaji')->with('success', 'Data gaji berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $model = new GajiModel();
        $data['gaji'] = $model->find($id);
        $data['pegawai'] = (new PegawaiModel())->findAll();
        return view('admin/gaji/edit', $data);
    }

    public function update($id)
    {
        $model = new GajiModel();
        $data = $this->request->getPost();
        $data['total_gaji'] = $data['gaji_pokok'] + $data['tunjangan'] - $data['potongan'];

        $model->update($id, $data);
        return redirect()->to('admin/gaji')->with('success', 'Data gaji berhasil diperbarui!');
    }

    public function delete($id)
    {
        $model = new GajiModel();
        $model->delete($id);
        return redirect()->to('admin/gaji')->with('success', 'Data gaji berhasil dihapus!');
    }



    public function exportPdf()
    {
        $gaji = $this->gajiModel->findAll();
        $html = view('admin/gaji/pdf', ['gaji' => $gaji]);

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        $dompdf->stream('laporan_gaji_' . date('Ymd') . '.pdf', ['Attachment' => true]);
    }

    // Export Excel
    public function exportExcel()
    {
        $gaji = $this->gajiModel->findAll();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Gaji');

        // Header
        $sheet->setCellValue('A1', 'NO')
            ->setCellValue('B1', 'NIP')
            ->setCellValue('C1', 'NAMA PEGAWAI')
            ->setCellValue('D1', 'BULAN / TAHUN')
            ->setCellValue('E1', 'TOTAL GAJI')
            ->setCellValue('F1', 'STATUS');

        // Data
        $rowNum = 2;
        $no = 1;
        foreach ($gaji as $row) {
            $sheet->setCellValue('A' . $rowNum, $no++)
                ->setCellValue('B' . $rowNum, $row['nip'])
                ->setCellValue('C' . $rowNum, $row['nama_pegawai'])
                ->setCellValue('D' . $rowNum, $row['bulan'] . ' / ' . $row['tahun'])
                ->setCellValue('E' . $rowNum, $row['total_gaji'])
                ->setCellValue('F' . $rowNum, $row['status_pembayaran']);
            $rowNum++;
        }

        // Auto size column
        foreach (range('A', 'F') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Output Excel
        $writer = new Xlsx($spreadsheet);
        $fileName = 'laporan_gaji_' . date('Ymd') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $fileName . '"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }
}
