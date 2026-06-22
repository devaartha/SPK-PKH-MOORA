<?= view('templates/v_header'); ?>

<div class="d-flex min-vh-100" style="overflow-x: hidden;">
    
    <div style="width: 260px; min-width: 260px; background-color: #0b2f83;" class="d-flex flex-column">
        <?= view('templates/v_sidebar'); ?>
    </div>

    <div class="flex-grow-1 d-flex flex-column" style="background-color: #f8fafc; min-width: 0;">
        
        <?= view('templates/v_topbar'); ?>

        <div class="container-fluid py-4 px-4">
            
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm d-flex align-items-center mb-4" role="alert" style="border-radius: 10px; background-color: #e3fcef; color: #14a367;">
                    <div class="p-2 rounded-3 text-white d-flex align-items-center justify-content-center me-3" style="background-color: #14a367; width: 32px; height: 32px;">
                        <i class="fas fa-check-circle fs-5"></i>
                    </div>
                    <div class="fw-semibold small">
                        <?= session()->getFlashdata('success'); ?>
                    </div>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close" style="padding: 1.25rem;"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm d-flex align-items-center mb-4" role="alert" style="border-radius: 10px; background-color: #ffeaf0; color: #de2c61;">
                    <div class="p-2 rounded-3 text-white d-flex align-items-center justify-content-center me-3" style="background-color: #de2c61; width: 32px; height: 32px;">
                        <i class="fas fa-exclamation-circle fs-5"></i>
                    </div>
                    <div class="fw-semibold small">
                        <?= session()->getFlashdata('error'); ?>
                    </div>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close" style="padding: 1.25rem;"></button>
                </div>
            <?php endif; ?>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-1" style="background: none; padding: 0;">
                            <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-muted">Proses Analisis</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Input Penilaian</li>
                        </ol>
                    </nav>
                    <h2 class="h4 fw-bold mb-1">Data Penilaian</h2>
                    <small class="text-muted">Kelola penilaian parameter kriteria untuk setiap warga penerima bantuan.</small>
                </div>
                <a href="<?= base_url('penilaian/tambah'); ?>" class="btn btn-primary d-flex align-items-center gap-2 px-3 py-2 fw-semibold" style="background-color: #0b2f83; border: none; border-radius: 8px; font-size: 0.9rem;">
                    <i class="fas fa-plus fs-6"></i> Tambah Data Penilaian
                </a>
            </div>

            <div class="card border-0 shadow-sm" style="border-radius: 14px; background-color: #ffffff;">
                <div class="card-header bg-white border-0 pt-4 pb-2 px-4 d-flex align-items-center gap-2">
                    <div class="p-2 rounded-3 text-primary d-flex align-items-center justify-content-center" style="background-color: #e8f0fe; width: 36px; height: 36px;">
                        <i class="fas fa-table text-primary" style="color: #0b2f83 !important; font-size: 1.1rem;"></i>
                    </div>
                    <h5 class="fw-bold mb-0 text-dark" style="font-size: 1.05rem; letter-spacing: -0.3px; color: #0b2f83 !important;">Data Penilaian</h5>
                </div>
                
                <div class="card-body px-4 pb-4 pt-3">
                    <div class="table-responsive">
                        <table class="table align-middle custom-penilaian-table mb-0">
                            <thead>
                                <tr>
                                    <th class="text-secondary fw-bold text-uppercase text-center ps-2" style="font-size: 0.75rem; letter-spacing: 0.5px; width: 10%; border-bottom: 2px solid #edf2f7;">No</th>
                                    <th class="text-secondary fw-bold text-uppercase ps-3" style="font-size: 0.75rem; letter-spacing: 0.5px; width: 70%; border-bottom: 2px solid #edf2f7;">Warga</th>
                                    <th class="text-secondary fw-bold text-uppercase text-center pe-2" style="font-size: 0.75rem; letter-spacing: 0.5px; width: 20%; border-bottom: 2px solid #edf2f7;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($list_penilaian)): ?>
                                    <?php $no = 1; foreach ($list_penilaian as $p): ?>
                                        <tr>
                                            <td class="text-center text-muted small fw-semibold"><?= $no++; ?></td>
                                            <td class="ps-3 fw-semibold text-secondary" style="font-size: 0.9rem; color: #334155 !important;">
                                                <?= $p['nama_alternatif']; ?>
                                            </td>
                                            <td class="text-center">
                                                <div class="d-flex justify-content-center gap-2">
                                                    <a href="<?= base_url('penilaian/edit/' . $p['id_alternatif']); ?>" class="btn btn-sm btn-light border-0 text-primary btn-action-edit" style="border-radius: 8px; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; background-color: #f1f5f9;">
                                                        <i class="fas fa-pen" style="font-size: 0.82rem;"></i>
                                                    </a>
                                                    <button type="button" class="btn btn-sm btn-light border-0 text-danger btn-action-delete" style="border-radius: 8px; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; background-color: #f1f5f9;" data-bs-toggle="modal" data-bs-target="#modalHapusPenilaian<?= $p['id_alternatif']; ?>">
                                                        <i class="fas fa-trash-can" style="font-size: 0.82rem;"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>

                                        <div class="modal fade" id="modalHapusPenilaian<?= $p['id_alternatif']; ?>" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
                                                <div class="modal-content border-0 shadow" style="border-radius: 12px;">
                                                    <div class="modal-body p-4 text-center">
                                                        <div class="text-danger mb-3">
                                                            <i class="fas fa-exclamation-circle fa-3x"></i>
                                                        </div>
                                                        <h5 class="fw-bold text-dark mb-2">Hapus Penilaian?</h5>
                                                        <p class="text-muted small mb-4">Apakah Anda yakin ingin menghapus semua parameter penilaian untuk warga <strong><?= $p['nama_alternatif']; ?></strong>?</p>
                                                        <div class="d-flex gap-2 justify-content-center">
                                                            <button type="button" class="btn btn-light border px-4 fw-semibold text-secondary" data-bs-dismiss="modal" style="border-radius: 8px; font-size: 0.85rem;">Batal</button>
                                                            <a href="<?= base_url('penilaian/delete/' . $p['id_alternatif']); ?>" class="btn btn-danger px-4 fw-semibold" style="border-radius: 8px; font-size: 0.85rem;">Ya, Hapus</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-5">
                                            <div class="mb-2 text-secondary" style="opacity: 0.4;">
                                                <i class="fas fa-folder-open fa-3x"></i>
                                            </div>
                                            <span class="fw-medium small d-block mb-1">Belum ada warga yang dinilai</span>
                                            <small class="text-muted text-xs">Silakan tambahkan data melalui menu "+ Tambah Data Penilaian" di atas.</small>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
    .custom-penilaian-table td { padding-top: 14px; padding-bottom: 14px; border-bottom: 1px solid #f1f5f9 !important; }
    .btn-action-edit:hover { background-color: #e8f0fe !important; color: #0b2f83 !important; }
    .btn-action-delete:hover { background-color: #ffeaf0 !important; color: #de2c61 !important; }
</style>

<?= view('templates/v_footer'); ?>