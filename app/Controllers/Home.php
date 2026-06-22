<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        // Data ringkasan umum khusus untuk komponen dashboard utama
        $data['total_keluarga'] = 1500;
        $data['total_kriteria'] = 10; // Total 10 kriteria PKH sesuai skripsi Anda
        $data['top_alternatif'] = 'Siti Aminah';
        $data['top_skor']       = 0.892;

        return view('Home/index', $data);
    }
}