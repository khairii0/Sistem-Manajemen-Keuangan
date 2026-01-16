<?php

namespace App\Controllers;

use App\Models\SiswaModel;

class SiswaController extends BaseController
{
    public function index()
    {
        $model = new SiswaModel();
        $data['siswa'] = $model->findAll();

        return view('admin/siswa/index', $data);
    }

    public function create()
    {
        return view('admin/siswa/create');
    }

    public function store()
    {
        $model = new SiswaModel();
        $model->save([
            'nis'        => $this->request->getPost('nis'),
            'nama_siswa' => $this->request->getPost('nama_siswa'),
            'kelas'      => $this->request->getPost('kelas'),
            'alamat'     => $this->request->getPost('alamat'),
        ]);

        return redirect()->to('/siswa')->with('success', 'Data siswa berhasil ditambahkan');
    }

    public function edit($id)
    {
        $model = new SiswaModel();
        $data['siswa'] = $model->find($id);

        return view('admin/siswa/edit', $data);
    }

    public function update($id)
    {
        $model = new SiswaModel();
        $model->update($id, [
            'nis'        => $this->request->getPost('nis'),
            'nama_siswa' => $this->request->getPost('nama_siswa'),
            'kelas'      => $this->request->getPost('kelas'),
            'alamat'     => $this->request->getPost('alamat'),
        ]);

        return redirect()->to('/siswa')->with('success', 'Data siswa berhasil diperbarui');
    }

    public function destroy($id)
    {
        $model = new SiswaModel();
        $model->delete($id);

        return redirect()->to('/siswa')->with('success', 'Data siswa berhasil dihapus');
    }
}
