<?php

namespace App\Controllers;

use App\Models\AlternatifModel; 
use App\Models\KriteriaModel;
use App\Models\SubKriteriaModel;

class Penilaian extends BaseController
{
    protected $alternatifModel;
    protected $kriteriaModel;
    protected $subKriteriaModel;

    public function __construct()
    {
        $this->alternatifModel = new AlternatifModel();
        $this->kriteriaModel = new KriteriaModel();
        $this->subKriteriaModel = new SubKriteriaModel();
    }

    // Halaman Utama: Daftar Alternatif Telah Dinilai
    public function index()
    {
        // Mengambil seluruh data dari tabel alternatif agar sinkron dengan Data Warga/Alternatif
        $dataAlternatif = $this->alternatifModel->findAll();

        $data = [
            'list_penilaian' => $dataAlternatif 
        ];

        return view('penilaian/index', $data);
    }

    // Halaman Form Input / Tambah Penilaian
    public function tambah($id_alternatif = null)
    {
        // 1. Ambil data kriteria beserta sub-kriterianya untuk pilihan parameter (X)
        $kriteria = $this->kriteriaModel->findAll();
        $kriteria_with_sub = [];
        
        foreach ($kriteria as $k) {
            $k['sub_kriteria'] = $this->subKriteriaModel->where('id_kriteria', $k['id_kriteria'])->findAll();
            $kriteria_with_sub[] = $k;
        }

        // 2. Siapkan data alternatif untuk dilempar ke View
        $data = [
            'list_alternatif' => $this->alternatifModel->findAll(), // Dropdown select alternatif
            'id_terpilih'     => $id_alternatif,                    // Jika ada ID dikirim dari data alternatif
            'alternatif_aktif'=> $id_alternatif ? $this->alternatifModel->find($id_alternatif) : null,
            'list_kriteria'   => $kriteria_with_sub
        ];

        return view('penilaian/tambah', $data);
    }

    // Halaman Form Edit Penilaian
    public function edit($id = null)
    {
        // 1. Ambil data alternatif/warga berdasarkan ID
        $alternatifaktif = $this->alternatifModel->find($id);

        if (!$alternatifaktif) {
            return redirect()->to(base_url('penilaian'))->with('error', 'Data warga tidak ditemukan.');
        }

        // 2. Ambil data kriteria beserta sub-kriterianya menggunakan model
        $kriteria = $this->kriteriaModel->findAll();
        $kriteria_with_sub = [];
        
        foreach ($kriteria as $k) {
            $k['sub_kriteria'] = $this->subKriteriaModel->where('id_kriteria', $k['id_kriteria'])->findAll();
            $kriteria_with_sub[] = $k;
        }

        // 3. Ambil nilai lama dari tabel penilaian melalui Query Builder
        $db = \Config\Database::connect();
        $penilaianLama = $db->table('penilaian')
                            ->where('id_alternatif', $id)
                            ->get()
                            ->getResultArray();

        // Format data penilaian lama menjadi array asosiatif: [id_kriteria => id_sub]
        $nilai_lama = [];
        foreach ($penilaianLama as $p) {
            $nilai_lama[$p['id_kriteria']] = $p['id_sub'];
        }

        // 4. Siapkan paket data untuk view edit.php
        $data = [
            'alternatif_aktif' => $alternatifaktif,
            'list_kriteria'    => $kriteria_with_sub,
            'nilai_lama'       => $nilai_lama
        ];

        return view('penilaian/edit', $data);
    }

    // FUNGSI BARU: Memproses Penghapusan Nilai Kriteria Warga
    public function delete($id = null)
    {
        if ($id === null) {
            return redirect()->to(base_url('penilaian'))->with('error', 'ID Alternatif tidak valid.');
        }

        $db = \Config\Database::connect();
        
        // Menghapus semua baris kriteria (C1-C10) yang dimiliki oleh id_alternatif ini di tabel penilaian
        $db->table('penilaian')
           ->where('id_alternatif', $id)
           ->delete();

        return redirect()->to(base_url('penilaian'))->with('success', 'Data penilaian alternatif berhasil dikosongkan!');
    }

    // Fungsi memproses penyimpanan parameter penilaian ke database
    public function save()
    {
        $id_alternatif = $this->request->getPost('id_alternatif');
        $id_sub        = $this->request->getPost('id_sub'); // Berupa array berisi id_sub yang dipilih

        if (!$id_alternatif || empty($id_sub)) {
            return redirect()->back()->with('error', 'Harap pilih alternatif dan parameter kriteria dengan lengkap!');
        }

        // Proses loop simpan data parameter kriteria ke tabel penilaian diletakkan di sini
        // ...

        return redirect()->to(base_url('penilaian'))->with('success', 'Data penilaian alternatif berhasil disimpan!');
    }
}