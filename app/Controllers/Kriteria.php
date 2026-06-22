<?php

namespace App\Controllers;

// Memanggil Model Kriteria agar bisa berinteraksi dengan database spk_moora
use App\Models\KriteriaModel;

class Kriteria extends BaseController
{
    protected $kriteriaModel;

    public function __construct()
    {
        // Inisialisasi KriteriaModel ke dalam properti kelas
        $this->kriteriaModel = new KriteriaModel();
    }

    public function index()
    {
        // Mengambil data kriteria secara dinamis langsung dari database spk_moora
        $data['kriteria'] = $this->kriteriaModel->findAll();

        return view('Kriteria/index', $data);
    }

    /**
     * Fungsi untuk memproses penyimpanan data kriteria baru (Create)
     */
    public function simpan()
    {
        // 1. Jalankan validasi input form
        if (!$this->validate([
            'kode_kriteria' => 'required|is_unique[kriteria.kode_kriteria]',
            'nama_kriteria' => 'required',
            'bobot'         => 'required|numeric',
            'jenis'         => 'required|in_list[benefit,cost]'
        ])) {
            // Jika validasi gagal, kembali ke form dengan membawa inputan sebelumnya dan pesan error
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan! Periksa kembali inputan Anda atau pastikan Kode Kriteria belum pernah terdaftar.');
        }

        // 2. Jika validasi berhasil, simpan data ke tabel kriteria
        $this->kriteriaModel->insert([
            'kode_kriteria' => $this->request->getPost('kode_kriteria'),
            'nama_kriteria' => $this->request->getPost('nama_kriteria'),
            'bobot'         => $this->request->getPost('bobot'),
            'jenis'         => $this->request->getPost('jenis'),
        ]);

        // 3. Alihkan halaman kembali ke index kriteria dengan flashdata sukses
        return redirect()->to(base_url('kriteria'))->with('pesan', 'Data kriteria baru berhasil ditambahkan!');
    }

    /**
     * Fungsi untuk mengambil data kriteria berdasarkan ID (untuk Edit via AJAX)
     * Ditambahkan untuk mendukung fitur modal edit otomatis
     */
    public function edit($id)
    {
        // Mengambil data kriteria spesifik berdasarkan primary key (id_kriteria)
        $data = $this->kriteriaModel->find($id);

        // Mengembalikan data dalam bentuk format JSON ke AJAX script di View
        return $this->response->setJSON($data);
    }

    /**
     * Fungsi untuk memproses pembaharuan/perubahan data kriteria (Update)
     */
    public function update()
    {
        // Ambil id kriteria dari input hidden modal edit
        $id = $this->request->getPost('id_kriteria');

        // 1. Jalankan validasi input form edit
        // Menggunakan aturan is_unique dengan mengabaikan ID yang sedang diedit agar kode tidak bentrok dengan dirinya sendiri
        if (!$this->validate([
            'kode_kriteria' => "required|is_unique[kriteria.kode_kriteria,id_kriteria,{$id}]",
            'nama_kriteria' => 'required',
            'bobot'         => 'required|numeric',
            'jenis'         => 'required|in_list[benefit,cost]'
        ])) {
            return redirect()->back()->withInput()->with('error', 'Gagal mengubah data! Periksa kembali inputan Anda atau pastikan Kode Kriteria tidak duplikat.');
        }

        // 2. Jika lolos validasi, lakukan proses update berdasarkan ID kriteria
        $this->kriteriaModel->update($id, [
            'kode_kriteria' => $this->request->getPost('kode_kriteria'),
            'nama_kriteria' => $this->request->getPost('nama_kriteria'),
            'bobot'         => $this->request->getPost('bobot'),
            'jenis'         => $this->request->getPost('jenis'),
        ]);

        // 3. Kembalikan ke halaman kriteria dengan flashdata sukses
        return redirect()->to(base_url('kriteria'))->with('pesan', 'Data kriteria berhasil diperbarui!');
    }

    /**
     * Fungsi untuk memproses penghapusan data kriteria (Delete)
     * Ditambahkan untuk mendukung tombol hapus bersistem SweetAlert2
     */
    public function hapus($id)
    {
        // 1. Cek terlebih dahulu apakah data dengan ID tersebut eksis di database
        $kriteria = $this->kriteriaModel->find($id);

        if (!$kriteria) {
            // Jika tidak ditemukan, kembalikan ke halaman utama dengan pesan error
            return redirect()->to(base_url('kriteria'))->with('error', 'Data kriteria gagal dihapus atau tidak ditemukan!');
        }

        // 2. Jika data ada, eksekusi perintah delete
        $this->kriteriaModel->delete($id);

        // 3. Alihkan kembali ke halaman utama kriteria dengan membawa flashdata sukses
        return redirect()->to(base_url('kriteria'))->with('pesan', 'Data kriteria berhasil dihapus!');
    }
}