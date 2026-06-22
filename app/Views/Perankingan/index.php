<?= view('templates/v_header'); ?>

<div class="d-flex min-vh-100" style="overflow-x: hidden; background-color: #f8fafc;">
    
    <!-- SIDEBAR UTAMA -->
    <div style="width: 260px; min-width: 260px; background-color: #0b2f83;" class="d-flex flex-column">
        <?= view('templates/v_sidebar'); ?>
    </div>

    <!-- KONTEN UTAMA -->
    <div class="flex-grow-1 d-flex flex-column" style="min-width: 0;">
        
        <?= view('templates/v_topbar'); ?>

        <div class="container-fluid py-4 px-4">
            
            <!-- HEADER HALAMAN -->
            <div class="mb-4 d-flex justify-content-between align-items-center">
                <div>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-1" style="background: none; padding: 0;">
                            <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-muted small">Proses Analisis</a></li>
                            <li class="breadcrumb-item active small" aria-current="page" style="color: #0b2f83;">Hasil Perankingan</li>
                        </ol>
                    </nav>
                    <h3 class="fw-bold mb-1" style="color: #0f172a; letter-spacing: -0.5px;">Hasil Akhir Perankingan MOORA</h3>
                    <p class="text-muted mb-0" style="font-size: 0.88rem;">Daftar 10 besar prioritas keluarga penerima Program Keluarga Harapan (PKH).</p>
                </div>
                
                <!-- AKSI CETAK ATAU UNDUH LAPORAN -->
                <div class="d-flex gap-2">
                    <button class="btn btn-white btn-sm fw-semibold text-secondary px-3 py-2 border shadow-sm bg-white" style="border-radius: 8px;">
                        <i class="fas fa-print me-1"></i> Cetak Dokumen
                    </button>
                    <button class="btn btn-primary btn-sm fw-semibold px-3 py-2 shadow-sm" style="background-color: #0b2f83; border: none; border-radius: 8px;">
                        <i class="fas fa-file-excel me-1"></i> Export Excel
                    </button>
                </div>
            </div>

            <!-- CARD UTAMA TABEL PERANKINGAN -->
            <div class="card border-0 shadow-sm" style="border-radius: 16px; background-color: #ffffff;">
                <div class="card-body p-4">
                    
                    <!-- KOTAK INFORMASI AMBANG BATAS / NOTIFIKASI -->
                    <div class="p-3 mb-4 rounded-3 d-flex align-items-center gap-3" style="background-color: #eff6ff; border: 1px solid #bfdbfe;">
                        <div class="text-primary fs-4 ps-1">
                            <i class="fas fa-circle-check text-primary"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0.5 text-dark" style="font-size: 0.88rem;">Optimalisasi Berhasil Dihitung</h6>
                            <p class="text-muted mb-0" style="font-size: 0.78rem;">Data di bawah merupakan hasil kalkulasi matriks normalisasi dikali bobot kriteria $[y_i = \sum (x_{ij} \cdot w_j) - \sum (x_{ij} \cdot w_j)]$.</p>
                        </div>
                    </div>

                    <!-- TABEL RESPONSIF -->
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="border-color: #f1f5f9;">
                            <thead>
                                <tr style="background-color: #f8fafc;">
                                    <th class="text-center py-3 fw-bold text-secondary" style="font-size: 0.82rem; width: 80px; border-radius: 8px 0 0 8px;">RANK</th>
                                    <th class="py-3 fw-bold text-secondary" style="font-size: 0.82rem; width: 120px;">ID WARGA</th>
                                    <th class="py-3 fw-bold text-secondary" style="font-size: 0.82rem;">NAMA KEPALA KELUARGA</th>
                                    <th class="text-center py-3 fw-bold text-secondary" style="font-size: 0.82rem; width: 140px;">NILAI OPTIMAL ($Y_i$)</th>
                                    <th class="text-center py-3 fw-bold text-secondary" style="font-size: 0.82rem; width: 180px; border-radius: 0 8px 8px 0;">STATUS KELAYAKAN</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- DATA RANK 1 (Siti Aminah sesuai form sebelumnya) -->
                                <tr>
                                    <td class="text-center">
                                        <span class="badge-rank rank-1">1</span>
                                    </td>
                                    <td class="fw-semibold text-dark" style="font-size: 0.88rem;">A-001</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2.5">
                                            <div class="fw-bold text-dark" style="font-size: 0.9rem;">Siti Aminah</div>
                                        </div>
                                    </td>
                                    <td class="text-center fw-bold text-primary" style="font-size: 0.9rem;">0.3842</td>
                                    <td class="text-center">
                                        <span class="badge w-100 py-2 custom-badge-penerima">Sangat Layak (Prioritas)</span>
                                    </td>
                                </tr>

                                <!-- DATA RANK 2 -->
                                <tr>
                                    <td class="text-center">
                                        <span class="badge-rank rank-2">2</span>
                                    </td>
                                    <td class="fw-semibold text-dark" style="font-size: 0.88rem;">A-005</td>
                                    <td class="fw-bold text-dark" style="font-size: 0.9rem;">I Ketut Suarta</td>
                                    <td class="text-center fw-bold text-dark" style="font-size: 0.9rem;">0.3615</td>
                                    <td class="text-center">
                                        <span class="badge w-100 py-2 custom-badge-penerima">Sangat Layak (Prioritas)</span>
                                    </td>
                                </tr>

                                <!-- DATA RANK 3 -->
                                <tr>
                                    <td class="text-center">
                                        <span class="badge-rank rank-3">3</span>
                                    </td>
                                    <td class="fw-semibold text-dark" style="font-size: 0.88rem;">A-003</td>
                                    <td class="fw-bold text-dark" style="font-size: 0.9rem;">Ahmad Dahlan</td>
                                    <td class="text-center fw-bold text-dark" style="font-size: 0.9rem;">0.3120</td>
                                    <td class="text-center">
                                        <span class="badge w-100 py-2 custom-badge-penerima">Sangat Layak (Prioritas)</span>
                                    </td>
                                </tr>

                                <!-- DATA RANK 4 -->
                                <tr>
                                    <td class="text-center">
                                        <span class="badge-rank rank-normal">4</span>
                                    </td>
                                    <td class="fw-semibold text-muted" style="font-size: 0.88rem;">A-012</td>
                                    <td class="text-secondary fw-semibold" style="font-size: 0.9rem;">Budi Santoso</td>
                                    <td class="text-center fw-semibold text-dark" style="font-size: 0.9rem;">0.2845</td>
                                    <td class="text-center">
                                        <span class="badge w-100 py-2 custom-badge-penerima">Layak Dapat</span>
                                    </td>
                                </tr>

                                <!-- DATA RANK 5 -->
                                <tr>
                                    <td class="text-center">
                                        <span class="badge-rank rank-normal">5</span>
                                    </td>
                                    <td class="fw-semibold text-muted" style="font-size: 0.88rem;">A-008</td>
                                    <td class="text-secondary fw-semibold" style="font-size: 0.9rem;">Ni Wayan Sari</td>
                                    <td class="text-center fw-semibold text-dark" style="font-size: 0.9rem;">0.2711</td>
                                    <td class="text-center">
                                        <span class="badge w-100 py-2 custom-badge-penerima">Layak Dapat</span>
                                    </td>
                                </tr>

                                <!-- DATA RANK 6 -->
                                <tr>
                                    <td class="text-center">
                                        <span class="badge-rank rank-normal">6</span>
                                    </td>
                                    <td class="fw-semibold text-muted" style="font-size: 0.88rem;">A-002</td>
                                    <td class="text-secondary fw-semibold" style="font-size: 0.9rem;">Made Wijaya</td>
                                    <td class="text-center fw-semibold text-dark" style="font-size: 0.9rem;">0.2590</td>
                                    <td class="text-center">
                                        <span class="badge w-100 py-2 custom-badge-penerima">Layak Dapat</span>
                                    </td>
                                </tr>

                                <!-- DATA RANK 7 -->
                                <tr>
                                    <td class="text-center">
                                        <span class="badge-rank rank-normal">7</span>
                                    </td>
                                    <td class="fw-semibold text-muted" style="font-size: 0.88rem;">A-015</td>
                                    <td class="text-secondary fw-semibold" style="font-size: 0.9rem;">Suryadi</td>
                                    <td class="text-center fw-semibold text-dark" style="font-size: 0.9rem;">0.2433</td>
                                    <td class="text-center">
                                        <span class="badge w-100 py-2 custom-badge-penerima">Layak Dapat</span>
                                    </td>
                                </tr>

                                <!-- DATA RANK 8 -->
                                <tr>
                                    <td class="text-center">
                                        <span class="badge-rank rank-normal">8</span>
                                    </td>
                                    <td class="fw-semibold text-muted" style="font-size: 0.88rem;">A-009</td>
                                    <td class="text-secondary fw-semibold" style="font-size: 0.9rem;">Rahmat Hidayat</td>
                                    <td class="text-center fw-semibold text-dark" style="font-size: 0.9rem;">0.2110</td>
                                    <td class="text-center">
                                        <span class="badge w-100 py-2 custom-badge-penerima">Layak Dapat</span>
                                    </td>
                                </tr>

                                <!-- DATA RANK 9 -->
                                <tr>
                                    <td class="text-center">
                                        <span class="badge-rank rank-normal">9</span>
                                    </td>
                                    <td class="fw-semibold text-muted" style="font-size: 0.88rem;">A-004</td>
                                    <td class="text-secondary fw-semibold" style="font-size: 0.9rem;">Sri Wahyuni</td>
                                    <td class="text-center fw-semibold text-dark" style="font-size: 0.9rem;">0.1985</td>
                                    <td class="text-center">
                                        <span class="badge w-100 py-2 custom-badge-penerima">Layak Dapat</span>
                                    </td>
                                </tr>

                                <!-- DATA RANK 10 -->
                                <tr>
                                    <td class="text-center">
                                        <span class="badge-rank rank-normal">10</span>
                                    </td>
                                    <td class="fw-semibold text-muted" style="font-size: 0.88rem;">A-020</td>
                                    <td class="text-secondary fw-semibold" style="font-size: 0.9rem;">Gede Putra</td>
                                    <td class="text-center fw-semibold text-dark" style="font-size: 0.9rem;">0.1820</td>
                                    <td class="text-center">
                                        <span class="badge w-100 py-2 custom-badge-penerima">Layak Dapat</span>
                                    </td>
                                </tr>

                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<!-- STYLE KHUSUS HALAMAN PERANKINGAN -->
<style>
    /* Desain Dasar Badge Angka Rank */
    .badge-rank {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        font-weight: 800;
        border-radius: 50%;
        font-size: 0.88rem;
    }
    
    /* Pewarnaan Khusus 3 Besar */
    .rank-1 {
        background-color: #fef3c7;
        color: #d97706;
        border: 2px solid #fbbf24;
    }
    .rank-2 {
        background-color: #e2e8f0;
        color: #475569;
        border: 2px solid #cbd5e1;
    }
    .rank-3 {
        background-color: #ffedd5;
        color: #ea580c;
        border: 2px solid #fdba74;
    }
    .rank-normal {
        background-color: #f1f5f9;
        color: #64748b;
        border: 1px solid #e2e8f0;
    }

    /* Badge Kelayakan */
    .custom-badge-penerima {
        background-color: #dcfce7 !important;
        color: #15803d !important;
        font-size: 0.78rem;
        font-weight: 700;
        border-radius: 6px;
        letter-spacing: -0.1px;
    }

    /* Efek hover baris tabel */
    .table tbody tr {
        transition: background-color 0.15s ease;
    }
    .table tbody tr:hover {
        background-color: #f8fafc;
    }
</style>

<?= view('templates/v_footer'); ?>