<?php

namespace App\Controllers;

use App\Models\SppModel;

class SppController extends BaseController
{
    protected $sppModel;

    public function __construct()
    {
        $this->sppModel = new SppModel();
    }

    public function index()
    {
        // Validasi: Admin dan Kepsek bisa view
        $this->validateCrudAccess('view');

        $field = $this->request->getGet('field') ?? 'tahun_ajaran';
        $keyword = $this->request->getGet('keyword') ?? '';

        // Query dasar
        $sppModel = $this->sppModel;

        // Jika ada keyword pencarian
        if (!empty($keyword)) {
            if ($field === 'tahun_ajaran') {
                // Filter berdasarkan tahun ajaran (LIKE)
                $sppModel->like('tahun_ajaran', $keyword);
            } elseif ($field === 'nominal') {
                // Filter berdasarkan nominal (exact atau LIKE tergantung kebutuhan)
                // Jika ingin mencari nominal yang mengandung angka tertentu
                $sppModel->like('nominal', $keyword);
                // Atau jika ingin exact match, gunakan where:
                // $sppModel->where('nominal', $keyword);
            }
        }

        // Ambil data dengan filter
        $spp = $sppModel->findAll();

        $data = [
            'title' => 'Data SPP',
            'spp' => $spp,
            'field' => $field,
            'keyword' => $keyword,
            'user' => [
                'nama' => session()->get('nama'),
                'role' => session()->get('role')
            ]
        ];

        // Tampilan berbeda berdasarkan role
        $view = session()->get('role') === 'admin' ? 'admin/spp/index' : 'kepsek/spp/index';
        return view($view, $data);
    }

    public function create()
    {
        // Validasi: Hanya Admin yang bisa create
        $this->validateCrudAccess('create');

        $data = [
            'title' => 'Tambah SPP',
            'user' => [
                'nama' => session()->get('nama'),
                'role' => session()->get('role')
            ]
        ];

        return view('admin/spp/create', $data);
    }

    public function store()
    {
        // Validasi: Hanya Admin yang bisa store
        $this->validateCrudAccess('create');

        // Validation rules
        $rules = [
            'tahun_ajaran' => 'required',
            'nominal' => 'required|numeric'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->sppModel->save([
            'tahun_ajaran' => $this->request->getPost('tahun_ajaran'),
            'nominal' => $this->request->getPost('nominal')
        ]);

        return redirect()->to(session()->get('role') === 'admin' ? 'admin/spp' : '/spp')
            ->with('success', 'Data SPP berhasil ditambahkan');
    }

    public function edit($id)
    {
        // Validasi: Hanya Admin yang bisa edit
        $this->validateCrudAccess('edit');

        $data = [
            'title' => 'Edit SPP',
            'spp' => $this->sppModel->find($id),
            'user' => [
                'nama' => session()->get('nama'),
                'role' => session()->get('role')
            ]
        ];

        return view('admin/spp/edit', $data);
    }

    public function update($id)
    {
        $this->validateCrudAccess('edit');

        $rules = [
            'tahun_ajaran' => 'required',
            'nominal'      => 'required|numeric'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('validation', $this->validator);
        }

        $this->sppModel->update($id, [
            'tahun_ajaran' => $this->request->getPost('tahun_ajaran'),
            'nominal'      => $this->request->getPost('nominal')
        ]);

        return redirect()->to('/admin/spp')->with('success', 'Data SPP berhasil diupdate');
    }


    public function delete($id)
    {
        // Validasi: Hanya Admin yang bisa delete
        $this->validateCrudAccess('delete');

        $this->sppModel->delete($id);

        return redirect()->to(session()->get('role') === 'admin' ? '/admin/spp' : '/spp')
            ->with('success', 'Data SPP berhasil dihapus');
    }
}
