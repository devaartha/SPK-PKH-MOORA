<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AlternatifModel;

class Warga extends BaseController
{
    protected $alternatifModel;

    public function __construct()
    {
        $this->alternatifModel = new AlternatifModel();
    }

    public function index()
    {
        $data = [
            'title'     => 'Data Calon Penerima',
            'warga'     => $this->alternatifModel->findAll(),
            'kode_baru' => $this->alternatifModel->generateKode()
        ];

        return view('warga/index', $data);
    }

    public function simpan()
    {
        $keterangan = $this->request->getPost('keterangan') ?: '';

        $this->alternatifModel->save([
            'kode_alternatif' => $this->request->getPost('kode_alternatif'),
            'nik'             => $this->request->getPost('nik'),
            'nama_alternatif' => $this->request->getPost('nama_alternatif'),
            'alamat'          => $this->request->getPost('alamat'),
            'keterangan'      => $keterangan, 
        ]);

        session()->setFlashdata('pesan', 'Data warga berhasil ditambahkan!');
        return redirect()->to(base_url('warga'));
    }

    public function edit($id)
    {
        $dataWarga = $this->alternatifModel->find($id);
        return $this->response->setJSON($dataWarga);
    }

    public function update()
    {
        $id = $this->request->getPost('id_alternatif');
        $keterangan = $this->request->getPost('keterangan') ?: '';

        $this->alternatifModel->update($id, [
            'nik'             => $this->request->getPost('nik'),
            'nama_alternatif' => $this->request->getPost('nama_alternatif'),
            'alamat'          => $this->request->getPost('alamat'),
            'keterangan'      => $keterangan,
        ]);

        session()->setFlashdata('pesan', 'Data warga berhasil diperbarui!');
        return redirect()->to(base_url('warga'));
    }

    // ==========================================
    // FUNGSI BARU: PROSES HAPUS DATA (DELETE)
    // ==========================================
    public function hapus($id)
    {
        // Menghapus data berdasarkan ID Utama (id_alternatif)
        $this->alternatifModel->delete($id);

        // Mengirimkan notifikasi flashdata sukses ke halaman view
        session()->setFlashdata('pesan', 'Data warga berhasil dihapus!');
        return redirect()->to(base_url('warga'));
    }
}