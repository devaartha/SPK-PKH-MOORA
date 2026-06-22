<?php

namespace App\Models;

use CodeIgniter\Model;

class AlternatifModel extends Model
{
    // Mengubungkan model ke tabel 'alternatif' di database spk_moora Anda
    protected $table            = 'alternatif';
    protected $primaryKey       = 'id_alternatif';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    
    // Daftarkan semua kolom yang ada di database alternatif Anda
    protected $allowedFields    = ['kode_alternatif', 'nik', 'nama_alternatif', 'alamat', 'keterangan'];

    // Mengaktifkan pencatatan waktu otomatis jika kolom created_at & updated_at ada
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    /**
     * Fungsi Otomatis Generator Kode Alternatif (A-001, A-002, dst.)
     */
    public function generateKode()
    {
        $builder = $this->db->table($this->table);
        $builder->selectMax('kode_alternatif');
        $query = $builder->get()->getRowArray();
        
        // Jika tabel masih kosong, mulai dari A-001
        if ($query['kode_alternatif'] == null) {
            return "A-001";
        }
        
        // Jika sudah ada data, ambil angka setelah 'A-', lalu naikkan 1 angka
        $substr = (int) substr($query['kode_alternatif'], 2);
        $substr++;
        
        // Format kembali menjadi A-XXX (misal A-004)
        return "A-" . sprintf("%03s", $substr);
    }
}