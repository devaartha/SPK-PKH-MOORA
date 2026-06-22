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
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-1" style="background: none; padding: 0;">
                            <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-muted">Proses Analisis</a></li>
                            <li class="breadcrumb-item"><a href="<?= base_url('penilaian'); ?>" class="text-decoration-none text-muted">Input Penilaian</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Edit Penilaian</li>
                        </ol>
                    </nav>
                    <h2 class="h4 fw-bold mb-1">Form Penilaian Warga</h2>
                    <small class="text-muted">Evaluasi parameter kelayakan bantuan sosial berdasarkan 10 kriteria utama.</small>
                </div>
                <a href="<?= base_url('penilaian'); ?>" class="btn btn-light border d-flex align-items-center gap-2 px-3 py-2 fw-semibold text-secondary" style="border-radius: 8px; font-size: 0.9rem; background-color: #ffffff;">
                    <i class="fas fa-arrow-left fs-6"></i> Kembali ke Daftar
                </a>
            </div>

            <form action="<?= base_url('penilaian/update'); ?>" method="post">
                <?= csrf_field(); ?>

                <div class="card border-0 shadow-sm mb-4" style="border-radius: 14px; background-color: #ffffff;">
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <div class="p-3 rounded-circle text-primary d-flex align-items-center justify-content-center" style="background-color: #e8f0fe; width: 56px; height: 56px;">
                                    <i class="fas fa-user-gear fs-4" style="color: #0b2f83;"></i>
                                </div>
                            </div>
                            <div class="col">
                                <label class="text-secondary fw-bold text-uppercase mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">Nama Calon Penerima</label>
                                <h5 class="fw-bold text-dark mb-0" style="color: #0b2f83 !important;"><?= $alternatif_aktif['nama_alternatif']; ?></h5>
                                <input type="hidden" name="id_alternatif" value="<?= $alternatif_aktif['id_alternatif']; ?>">
                            </div>
                            <div class="col-auto text-end">
                                <span class="badge px-3 py-2 fw-bold text-secondary border" style="background-color: #f8fafc; border-radius: 8px; font-size: 0.85rem; color: #475569 !important;">
                                    ID: A-<?= sprintf("%03d", $alternatif_aktif['id_alternatif']); ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm" style="border-radius: 14px; background-color: #ffffff;">
                    <div class="card-header bg-white border-0 pt-4 pb-2 px-4">
                        <h6 class="fw-bold mb-0 text-dark text-uppercase" style="font-size: 0.85rem; letter-spacing: 0.5px; color: #0b2f83 !important;">Input Parameter Kriteria (X)</h6>
                    </div>
                    
                    <div class="card-body p-4 pt-2">
                        <div class="row g-4">
                            <?php if (!empty($list_kriteria)): ?>
                                <?php foreach ($list_kriteria as $k): ?>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label fw-semibold text-dark mb-2" style="font-size: 0.9rem;">
                                                <?= $k['id_kriteria']; ?> - <?= $k['nama_kriteria']; ?> 
                                                <span class="text-muted small fw-normal">(<?= ucfirst($k['sifat_kriteria'] ?? 'Cost'); ?>)</span>
                                            </label>
                                            <select name="id_sub[<?= $k['id_kriteria']; ?>]" class="form-select shadow-none border" style="border-radius: 8px; padding: 0.6rem 1rem; font-size: 0.9rem; color: #334155;" required>
                                                <option value="">-- Pilih Nilai Parameter --</option>
                                                <?php foreach ($k['sub_kriteria'] as $sub): ?>
                                                    <?php 
                                                        // Logika pencocokan selected jika data penilaian dikirim berwujud array asosiatif (id_kriteria => id_sub)
                                                        $selected = '';
                                                        if (isset($nilai_lama[$k['id_kriteria']]) && $nilai_lama[$k['id_kriteria']] == $sub['id_sub']) {
                                                            $selected = 'selected';
                                                        }
                                                    ?>
                                                    <option value="<?= $sub['id_sub']; ?>" <?= $selected; ?>>
                                                        <?= $sub['nama_sub']; ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>

                        <div class="mt-5 pt-3 border-top d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold shadow-sm d-flex align-items-center gap-2" style="background-color: #0b2f83; border: none; border-radius: 8px; font-size: 0.9rem;">
                                <i class="fas fa-save"></i> Perbarui Data Penilaian
                            </button>
                        </div>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

<?= view('templates/v_footer'); ?>