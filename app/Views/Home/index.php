<?= view('templates/v_header'); ?>

<div class="d-flex min-vh-100" style="overflow-x: hidden;">
    
    <div style="width: 260px; min-width: 260px; background-color: #0b2f83;" class="d-flex flex-column">
        <?= view('templates/v_sidebar'); ?>
    </div>

    <div class="flex-grow-1 d-flex flex-column" style="background-color: #f8fafc; min-width: 0;">
        
        <?= view('templates/v_topbar'); ?>

        <div class="container-fluid py-4 px-4">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="h4 fw-bold mb-1">Overview Dashboard</h2>
                    <small class="text-muted">Sistem Pendukung Keputusan Pemilihan Calon Penerima PKH.</small>
                </div>
                <button class="btn btn-primary d-flex align-items-center gap-2 px-3 py-2 fw-semibold" style="background-color: #0b2f83; border: none; border-radius: 8px;">
                    <i class="fas fa-sync-alt"></i> Refresh Data
                </button>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm p-3 bg-white" style="border-radius: 12px;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-uppercase fw-bold text-muted" style="font-size: 0.75rem;">Total Keluarga Penerima</small>
                                <h3 class="fw-bold my-1"><?= number_format($total_keluarga); ?></h3>
                                <small class="text-success fw-semibold"><i class="fas fa-arrow-up"></i> +12% dari semester lalu</small>
                            </div>
                            <div class="p-3 rounded-circle text-primary" style="background-color: #edf2ff;">
                                <i class="fas fa-users fa-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm p-3 bg-white" style="border-radius: 12px;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-uppercase fw-bold text-muted" style="font-size: 0.75rem;">Total Kriteria</small>
                                <h3 class="fw-bold my-1"><?= $total_kriteria; ?></h3>
                                <small class="text-muted">Metode: Multi-Objective Optimization</small>
                            </div>
                            <div class="p-3 rounded-circle text-success" style="background-color: #e3fcef;">
                                <i class="fas fa-list-check fa-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm p-3 bg-white" style="border-radius: 12px;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-uppercase fw-bold text-muted" style="font-size: 0.75rem;">Peringkat 1 Saat Ini</small>
                                <h3 class="fw-bold my-1 text-truncate" style="max-width: 180px;"><?= $top_alternatif; ?></h3>
                                <small class="text-muted">Skor Akhir: <strong class="text-dark"><?= $top_skor; ?></strong></small>
                            </div>
                            <div class="p-3 rounded-circle text-danger" style="background-color: #ffeaf0;">
                                <i class="fas fa-trophy fa-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4" style="border-radius: 14px;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0" style="color: #0b2f83;">Top 5 Calon Penerima - Hasil Analisis MOORA</h5>
                        <small class="text-muted"><i class="fas fa-circle text-primary me-1"></i> Skor Optimasi</small>
                    </div>
                    
                    <div class="d-flex align-items-end justify-content-between px-5 pt-3" style="height: 240px; border-bottom: 2px solid #edf2f7;">
                        <div class="d-flex flex-column align-items-center" style="width: 12%;">
                            <div class="bg-primary w-100 rounded-top" style="height: 210px; background-color: #0b2f83 !important;"></div>
                        </div>
                        <div class="d-flex flex-column align-items-center" style="width: 12%;">
                            <div class="bg-primary w-100 rounded-top" style="height: 180px; background-color: #0b2f83 !important;"></div>
                        </div>
                        <div class="d-flex flex-column align-items-center" style="width: 12%;">
                            <div class="bg-primary w-100 rounded-top" style="height: 150px; background-color: #0b2f83 !important;"></div>
                        </div>
                        <div class="d-flex flex-column align-items-center" style="width: 12%;">
                            <div class="bg-primary w-100 rounded-top" style="height: 110px; background-color: #0b2f83 !important;"></div>
                        </div>
                        <div class="d-flex flex-column align-items-center" style="width: 12%;">
                            <div class="bg-primary w-100 rounded-top" style="height: 90px; background-color: #0b2f83 !important;"></div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between px-5 mt-2 text-muted fw-semibold" style="font-size: 0.85rem;">
                        <div style="width: 12%;" class="text-center">Siti Aminah</div>
                        <div style="width: 12%;" class="text-center">Ani</div>
                        <div style="width: 12%;" class="text-center">Citra</div>
                        <div style="width: 12%;" class="text-center">Dedi</div>
                        <div style="width: 12%;" class="text-center">Eka</div>
                    </div>

                    <div class="alert alert-success d-flex align-items-center gap-3 mt-4 border-0 p-3" style="background-color: #e3fcef; border-radius: 10px; color: #14a367;">
                        <div class="p-2 bg-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; color: #14a367;">
                            <i class="fas fa-check-circle fa-lg"></i>
                        </div>
                        <div class="flex-grow-1">
                            <strong style="font-size: 0.9rem;">Summary Keputusan</strong>
                            <p class="mb-0 small text-secondary">Berdasarkan data kriteria sosial ekonomi, <strong>Siti Aminah</strong> direkomendasikan sebagai penerima bantuan PKH utama dengan nilai preferensi tertinggi.</p>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-sm btn-outline-secondary bg-white text-dark py-2 px-3 fw-semibold">Lihat Detail</button>
                            <button class="btn btn-sm text-white py-2 px-3 fw-semibold" style="background-color: #14a367;"><i class="fas fa-print me-1"></i> Cetak Laporan</button>
                        </div>
                    </div>

                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm" style="border-radius: 14px; min-height: 410px;">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <h5 class="fw-bold text-dark mb-1" style="color: #0b2f83 !important;">Tren Penerima Bantuan</h5>
                                    <p class="text-muted small mb-0">Total akumulasi warga yang mendapatkan bantuan tiap bulan & tahun</p>
                                </div>
                                <select class="form-select form-select-sm border-0 bg-light fw-semibold text-secondary" style="width: 130px; border-radius: 6px;">
                                    <option>Tahun 2026</option>
                                    <option>Tahun 2025</option>
                                </select>
                            </div>
                            <div style="position: relative; height: 290px;">
                                <canvas id="chartBatangPenerima"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm" style="border-radius: 14px; min-height: 410px;">
                        <div class="card-body p-4">
                            <h5 class="fw-bold text-dark mb-1" style="color: #0b2f83 !important;">Rasio Penerima Bantuan</h5>
                            <p class="text-muted small mb-4">Persentase total warga penerima vs bukan penerima saat ini</p>
                            
                            <div style="position: relative; height: 210px;" class="mb-4 d-flex justify-content-center">
                                <canvas id="chartLingkaranPenerima"></canvas>
                            </div>
                            
                            <div class="d-flex justify-content-around text-center small mt-2">
                                <div>
                                    <span class="d-inline-block rounded-circle me-1" style="width: 10px; height: 10px; background-color: #0b2f83;"></span>
                                    <span class="text-muted">Menerima (65%)</span>
                                </div>
                                <div>
                                    <span class="d-inline-block rounded-circle me-1" style="width: 10px; height: 10px; background-color: #e2e8f0;"></span>
                                    <span class="text-muted">Tidak (35%)</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-md-5">
                    <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
                        <div class="card-body p-4">
                            <h6 class="fw-bold text-dark mb-3"><i class="fas fa-info-circle text-muted me-2"></i>Informasi Sampel Kriteria</h6>
                            <div class="d-flex flex-column gap-2">
                                <div class="d-flex justify-content-between align-items-center p-2 rounded" style="background-color: #f8fafc;">
                                    <span class="small fw-semibold text-secondary">Penghasilan Bulanan</span>
                                    <span class="badge bg-danger-subtle text-danger px-2 py-1">Cost (15%)</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center p-2 rounded" style="background-color: #f8fafc;">
                                    <span class="small fw-semibold text-secondary">Jumlah Tanggungan Anak</span>
                                    <span class="badge bg-success-subtle text-success px-2 py-1">Benefit (15%)</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center p-2 rounded" style="background-color: #f8fafc;">
                                    <span class="small fw-semibold text-secondary">Status Kepemilikan Rumah</span>
                                    <span class="badge bg-danger-subtle text-danger px-2 py-1">Cost (10%)</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="card border-0 shadow-sm text-white h-100" style="border-radius: 12px; background: linear-gradient(135deg, #0b2f83 0%, #16409e 100%);">
                        <div class="card-body p-4 d-flex flex-column justify-content-center">
                            <h6 class="fw-bold mb-1">Evaluasi Validasi Data</h6>
                            <p class="small text-white-50 mb-0" style="line-height: 1.5;">Evaluasi data kemiskinan dan kelayakan sistematis berkala diproses menggunakan pembobotan MOORA yang tervalidasi disetiap klaster wilayah desa.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
    /* Styling pelengkap visual badge kriteria */
    .bg-success-subtle { background-color: #d1fae5 !important; }
    .text-success { color: #065f46 !important; }
    .bg-danger-subtle { background-color: #fee2e2 !important; }
    .text-danger { color: #991b1b !important; }
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // 1. INJEKSI GRAFIK BATANG (Tren Per Tahun & Bulan)
    const ctxBar = document.getElementById('chartBatangPenerima').getContext('2d');
    new Chart(ctxBar, {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            datasets: [{
                label: 'Warga Menerima Bantuan ',
                data: [115, 140, 125, 160, 185, 205, 180, 165, 195, 220, 210, 235], 
                backgroundColor: '#0b2f83',
                borderRadius: 5,
                borderSkipped: false,
                barThickness: 16
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { color: '#94a3b8', font: { size: 11 } }
                },
                y: {
                    grid: { color: '#f1f5f9' },
                    ticks: { color: '#94a3b8', font: { size: 11 } },
                    border: { dash: [5, 5] }
                }
            }
        }
    });

    // 2. INJEKSI GRAFIK LINGKARAN (Doughnut Rasio Total Warga)
    const ctxPie = document.getElementById('chartLingkaranPenerima').getContext('2d');
    new Chart(ctxPie, {
        type: 'doughnut',
        data: {
            labels: ['Menerima Bantuan', 'Tidak Menerima'],
            datasets: [{
                data: [975, 525], 
                backgroundColor: ['#0b2f83', '#e2e8f0'],
                borderWidth: 3,
                borderColor: '#ffffff',
                hoverOffset: 3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            cutout: '76%'
        }
    });
</script>

<?= view('templates/v_footer'); ?>