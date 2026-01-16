<?php

namespace App\Controllers;

use App\Models\PembayaranModel;
use App\Models\SppModel;
use App\Models\SiswaModel;

class PembayaranController extends BaseController
{
    protected $pembayaranModel;
    protected $sppModel;
    protected $siswaModel;

    public function __construct()
    {
        $this->pembayaranModel = new PembayaranModel();
        $this->sppModel = new SppModel();
        $this->siswaModel = new SiswaModel();
    }

    public function index()
    {
        $field   = $this->request->getGet('field');
        $keyword = $this->request->getGet('keyword');

        $builder = $this->pembayaranModel
            ->select('pembayaran.*, siswa.nama_siswa')
            ->join('siswa', 'siswa.id_siswa = pembayaran.id_siswa');

        if ($field && $keyword !== '') {
            switch ($field) {

                case 'id_siswa':
                    // Filter berdasarkan NAMA siswa
                    $builder->like('siswa.nama_siswa', $keyword);
                    break;

                case 'bulan':
                    $builder->where('bulan', $keyword);
                    break;

                case 'tahun':
                    $builder->where('tahun', (int)$keyword);
                    break;

                case 'tanggal_bayar':
                    $builder->where('tanggal_bayar', $keyword);
                    break;

                case 'nominal_bayar':
                    $builder->where('nominal_bayar', (int)$keyword);
                    break;

                case 'status':
                    $builder->where('status', $keyword);
                    break;

                case 'metode':
                    $builder->where('metode', $keyword);
                    break;
            }
        }

        $data = [
            'pembayaran' => $builder->findAll(),
            'field'      => $field,
            'keyword'    => $keyword,
        ];

        return view('admin/pembayaran/index', $data);
    }


    public function create()
    {
        // Validasi: Hanya Admin yang bisa create
        $this->validateCrudAccess('create');

        $data = [
            'title' => 'Tambah Pembayaran',
            'spp' => $this->sppModel->findAll(),
            'siswa' => $this->siswaModel->findAll(),
            'bulan_list' => [
                'Januari',
                'Februari',
                'Maret',
                'April',
                'Mei',
                'Juni',
                'Juli',
                'Agustus',
                'September',
                'Oktober',
                'November',
                'Desember'
            ],
            'metode_list' => ['Tunai', 'Transfer', 'QRIS'],
            'user' => [
                'nama' => session()->get('nama'),
                'role' => session()->get('role')
            ]
        ];

        return view('admin/pembayaran/create', $data);
    }

    public function store()
    {
        // Validasi: Hanya Admin yang bisa store
        $this->validateCrudAccess('create');

        // Validation rules
        $rules = [
            'id_siswa' => 'required|numeric',
            'id_spp' => 'required|numeric',
            'bulan' => 'required',
            'tahun' => 'required|numeric|min_length[4]|max_length[4]',
            'tanggal_bayar' => 'required|valid_date',
            'nominal_bayar' => 'required|numeric|greater_than[0]',
            'metode' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'id_siswa' => $this->request->getPost('id_siswa'),
            'id_spp' => $this->request->getPost('id_spp'),
            'bulan' => $this->request->getPost('bulan'),
            'tahun' => $this->request->getPost('tahun'),
            'tanggal_bayar' => $this->request->getPost('tanggal_bayar'),
            'nominal_bayar' => $this->request->getPost('nominal_bayar'),
            'status' => 'Lunas', // Default status lunas
            'metode' => $this->request->getPost('metode'),
        ];

        $this->pembayaranModel->insert($data);

        return redirect()->to(session()->get('role') === 'admin' ? 'admin/pembayaran' : '/pembayaran')
            ->with('success', 'Data Pembayaran berhasil ditambahkan');
    }

    public function edit($id)
    {
        // Validasi: Hanya Admin yang bisa edit
        $this->validateCrudAccess('edit');

        $pembayaran = $this->pembayaranModel->find($id);

        if (!$pembayaran) {
            return redirect()->back()->with('error', 'Data pembayaran tidak ditemukan');
        }

        $data = [
            'title' => 'Edit Pembayaran',
            'pembayaran' => $pembayaran,
            'spp' => $this->sppModel->findAll(),
            'siswa' => $this->siswaModel->findAll(),
            'bulan_list' => [
                'Januari',
                'Februari',
                'Maret',
                'April',
                'Mei',
                'Juni',
                'Juli',
                'Agustus',
                'September',
                'Oktober',
                'November',
                'Desember'
            ],
            'status_list' => ['Lunas', 'Belum Lunas', 'Pending'],
            'metode_list' => ['Tunai', 'Transfer', 'QRIS'],
            'user' => [
                'nama' => session()->get('nama'),
                'role' => session()->get('role')
            ]
        ];

        return view('admin/pembayaran/edit', $data);
    }

    public function update($id)
    {
        // Validasi: Hanya Admin yang bisa update
        $this->validateCrudAccess('edit');

        // Cek apakah data ada
        $pembayaran = $this->pembayaranModel->find($id);
        if (!$pembayaran) {
            return redirect()->back()->with('error', 'Data pembayaran tidak ditemukan');
        }

        // Validation rules
        $rules = [
            'id_siswa' => 'required|numeric',
            'id_spp' => 'required|numeric',
            'bulan' => 'required',
            'tahun' => 'required|numeric|min_length[4]|max_length[4]',
            'tanggal_bayar' => 'required|valid_date',
            'nominal_bayar' => 'required|numeric|greater_than[0]',
            'status' => 'required|in_list[Lunas,Belum Lunas,Pending]',
            'metode' => 'required|in_list[Tunai,Transfer,QRIS]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'id_siswa' => $this->request->getPost('id_siswa'),
            'id_spp' => $this->request->getPost('id_spp'),
            'bulan' => $this->request->getPost('bulan'),
            'tahun' => $this->request->getPost('tahun'),
            'tanggal_bayar' => $this->request->getPost('tanggal_bayar'),
            'nominal_bayar' => $this->request->getPost('nominal_bayar'),
            'status' => $this->request->getPost('status'),
            'metode' => $this->request->getPost('metode'),
        ];

        $this->pembayaranModel->update($id, $data);

        return redirect()->to(session()->get('role') === 'admin' ? 'admin/pembayaran' : '/pembayaran')
            ->with('success', 'Data Pembayaran berhasil diupdate');
    }

    public function delete($id)
    {
        // Validasi: Hanya Admin yang bisa delete
        $this->validateCrudAccess('delete');

        // Cek apakah data ada
        $pembayaran = $this->pembayaranModel->find($id);
        if (!$pembayaran) {
            return redirect()->back()->with('error', 'Data pembayaran tidak ditemukan');
        }

        $this->pembayaranModel->delete($id);

        return redirect()->to(session()->get('role') === 'admin' ? 'admin/pembayaran' : '/pembayaran')
            ->with('success', 'Data Pembayaran berhasil dihapus');
    }

    public function search()
    {
        $keyword = $this->request->getGet('q');

        $model = new \App\Models\SiswaModel();

        $result = $model
            ->like('nama_siswa', $keyword)
            ->orderBy('nama_siswa', 'ASC')
            ->findAll(10); // batasi 10 hasil

        return $this->response->setJSON($result);
    }
}
