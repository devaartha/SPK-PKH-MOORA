<?php

namespace App\Controllers;

use App\Models\SubKriteriaModel; // Kunci Penyembuh Error
use App\Models\KriteriaModel;    // Kunci Penyembuh Error

class SubKriteria extends BaseController
{
    protected $subKriteriaModel;
    protected $kriteriaModel;

    public function __construct()
    {
        $this->subKriteriaModel = new SubKriteriaModel();
        $this->kriteriaModel = new KriteriaModel();
    }

    public function index()
    {
        // 1. Ambil data kriteria induk murni untuk dropdown isi modal
        $dataKriteria = $this->kriteriaModel->findAll();

        // 2. Ambil data sub kriteria dan join ke tabel kriteria induk
        $all_sub = $this->subKriteriaModel
                        ->select('sub_kriteria.*, kriteria.nama_kriteria')
                        ->join('kriteria', 'kriteria.id_kriteria = sub_kriteria.id_kriteria')
                        ->findAll();
        
        // 3. Kelompokkan data (Grouping) berdasarkan nama kriteria untuk layouting view
        $subkriteria_group = [];
        foreach ($all_sub as $row) {
            $subkriteria_group[$row['nama_kriteria']][] = [
                'id_sub'   => $row['id_sub'],
                'ket_sub'  => $row['nama_sub'],
                'nilai'    => $row['bobot_sub']
            ];
        }

        // 4. Bungkus semua data array untuk dilempar ke view
        $data = [
            'subkriteria_group' => $subkriteria_group,
            'list_kriteria'     => $dataKriteria // Variabel dropdown pengisi modal
        ];

        return view('subkriteria/index', $data);
    }

    // Fungsi untuk memproses penyimpanan data dari form modal tambah
    public function save()
    {
        // Validasi input sederhana
        if (!$this->validate([
            'id_kriteria' => 'required',
            'ket_sub'     => 'required',
            'nilai'       => 'required|numeric'
        ])) {
            return redirect()->to(base_url('subkriteria'))->withInput();
        }

        // Simpan ke database sesuai nama kolom table sub_kriteria
        $this->subKriteriaModel->save([
            'id_kriteria' => $this->request->getPost('id_kriteria'),
            'nama_sub'    => $this->request->getPost('ket_sub'),
            'bobot_sub'   => $this->request->getPost('nilai')
        ]);

        // Berikan notifikasi flashdata sukses tambah data
        return redirect()->to(base_url('subkriteria'))->with('success', 'Data sub kriteria berhasil ditambahkan!');
    }

    // Fungsi memproses perubahan data dari form modal edit
    public function update()
    {
        // 1. Ambil primary key id_sub yang dikirim via input hidden
        $id_sub = $this->request->getPost('id_sub');

        // 2. Jalankan validasi input form edit
        if (!$this->validate([
            'id_kriteria' => 'required',
            'ket_sub'     => 'required',
            'nilai'       => 'required|numeric'
        ])) {
            return redirect()->to(base_url('subkriteria'))->withInput();
        }

        // 3. Siapkan array data baru disesuaikan dengan struktur kolom database (nama_sub & bobot_sub)
        $dataUpdate = [
            'id_kriteria' => $this->request->getPost('id_kriteria'),
            'nama_sub'    => $this->request->getPost('ket_sub'),  // Struktur kolom SQL Anda
            'bobot_sub'   => $this->request->getPost('nilai')     // Struktur kolom SQL Anda
        ];

        // 4. Eksekusi pembaruan data berdasarkan id_sub
        $this->subKriteriaModel->update($id_sub, $dataUpdate);

        // 5. Berikan notifikasi flashdata sukses update data
        return redirect()->to(base_url('subkriteria'))->with('success', 'Data sub kriteria berhasil diperbarui!');
    }

    // ==========================================
    // BARU DITAMBAHKAN: FUNGSI HAPUS DATA SUB
    // ==========================================
    public function delete($id = null)
    {
        // 1. Periksa apakah ID sub kriteria yang dikirim valid dan ada di database
        if ($id != null) {
            // 2. Eksekusi penghapusan data berdasarkan id_sub
            $this->subKriteriaModel->delete($id);
            
            // 3. Berikan notifikasi flashdata sukses hapus data
            return redirect()->to(base_url('subkriteria'))->with('success', 'Data sub kriteria berhasil dihapus!');
        }

        // Jika ID kosong, kembalikan ke halaman manajemen sub kriteria
        return redirect()->to(base_url('subkriteria'));
    }
}