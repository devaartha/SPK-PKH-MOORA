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

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-1" style="background: none; padding: 0;">
                            <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-muted">Data Utama</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Sub Kriteria</li>
                        </ol>
                    </nav>
                    <h2 class="h4 fw-bold mb-1">Manajemen Sub Kriteria</h2>
                    <small class="text-muted">Kelola parameter nilai dan bobot detail untuk masing-masing kriteria matriks MOORA.</small>
                </div>
                <button type="button" class="btn btn-primary d-flex align-items-center gap-2 px-3 py-2 fw-semibold" style="background-color: #0b2f83; border: none; border-radius: 8px; font-size: 0.9rem;" data-bs-toggle="modal" data-bs-target="#modalTambahSub">
                    <i class="fas fa-plus fs-6"></i> Tambah Sub Kriteria
                </button>
            </div>

            <div class="row g-4">
                <?php if (!empty($subkriteria_group)): ?>
                    <?php foreach ($subkriteria_group as $nama_kriteria => $subs): ?>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm custom-sub-card" style="border-radius: 14px; background-color: #ffffff; transition: all 0.3s ease;">
                                
                                <div class="card-header bg-white border-0 pt-4 pb-2 px-4 d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="p-2 rounded-3 text-warning d-flex align-items-center justify-content-center" style="background-color: #fff9db; width: 36px; height: 36px;">
                                            <i class="fas fa-folder-open fs-5"></i>
                                        </div>
                                        <h5 class="fw-bold mb-0 text-dark style-kriteria-title" style="font-size: 1rem; letter-spacing: -0.3px; color: #0b2f83 !important;"><?= $nama_kriteria; ?></h5>
                                    </div>
                                    <span class="badge rounded-pill px-3 py-1.5 fw-bold text-secondary" style="font-size: 0.72rem; background-color: #f1f5f9; letter-spacing: 0.3px;"><?= count($subs); ?> Batasan</span>
                                </div>
                                
                                <div class="card-body px-4 pb-4 pt-2">
                                    <div class="table-responsive">
                                        <table class="table align-middle custom-sub-table mb-0">
                                            <thead>
                                                <tr>
                                                    <th class="text-secondary fw-bold text-uppercase ps-1" style="font-size: 0.7rem; letter-spacing: 0.5px; width: 60%; border-bottom: 2px solid #edf2f7;">Sub Kriteria / Parameter</th>
                                                    <th class="text-secondary fw-bold text-uppercase text-center" style="font-size: 0.7rem; letter-spacing: 0.5px; width: 22%; border-bottom: 2px solid #edf2f7;">Nilai / Skor</th>
                                                    <th class="text-secondary fw-bold text-uppercase text-end pe-1" style="font-size: 0.7rem; letter-spacing: 0.5px; width: 18%; border-bottom: 2px solid #edf2f7;">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($subs as $s): ?>
                                                    <tr>
                                                        <td class="ps-1 fw-semibold text-secondary" style="font-size: 0.88rem; color: #475569 !important;">
                                                            <?= $s['ket_sub']; ?>
                                                        </td>
                                                        
                                                        <td class="text-center">
                                                            <?php if ($s['nilai'] >= 5): ?>
                                                                <span class="badge fw-bold px-2.5 py-1.5 rounded-3" style="background-color: #ffeaf0; color: #de2c61; font-size: 0.85rem; min-width: 35px; display: inline-block;"><?= $s['nilai']; ?></span>
                                                            <?php elseif ($s['nilai'] >= 3): ?>
                                                                <span class="badge fw-bold px-2.5 py-1.5 rounded-3" style="background-color: #fff4e6; color: #fcc419; font-size: 0.85rem; min-width: 35px; display: inline-block;"><?= $s['nilai']; ?></span>
                                                            <?php else: ?>
                                                                <span class="badge fw-bold px-2.5 py-1.5 rounded-3" style="background-color: #e3fcef; color: #14a367; font-size: 0.85rem; min-width: 35px; display: inline-block;"><?= $s['nilai']; ?></span>
                                                            <?php endif; ?>
                                                        </td>
                                                        
                                                        <td class="text-end pe-1">
                                                            <div class="d-flex justify-content-end gap-1">
                                                                <button type="button" class="btn btn-sm btn-light p-1.5 border-0 text-muted sub-action-btn" title="Edit" style="border-radius: 6px; width: 28px; height: 28px; display: flex; align-items: center; justify-content: center; background-color: #f8fafc;" data-bs-toggle="modal" data-bs-target="#modalEditSub<?= $s['id_sub']; ?>">
                                                                    <i class="fas fa-pen" style="font-size: 0.78rem;"></i>
                                                                </button>
                                                                <button type="button" class="btn btn-sm btn-light p-1.5 border-0 text-danger sub-action-btn-del" title="Hapus" style="border-radius: 6px; width: 28px; height: 28px; display: flex; align-items: center; justify-content: center; background-color: #f8fafc;" data-bs-toggle="modal" data-bs-target="#modalHapusSub<?= $s['id_sub']; ?>">
                                                                    <i class="fas fa-trash-can" style="font-size: 0.78rem;"></i>
                                                                </button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center py-5 text-muted">
                        <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" alt="Empty" style="width: 80px; opacity: 0.5;" class="mb-3">
                        <p class="small mb-0">Belum ada data sub kriteria terdaftar.</p>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>
</div>

<div class="modal fade" id="modalTambahSub" tabindex="-1" aria-labelledby="modalTambahSubLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 14px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
            
            <div class="modal-header border-0 pt-4 px-4 pb-2">
                <div class="d-flex align-items-center gap-2">
                    <div class="p-2 rounded-3 text-primary d-flex align-items-center justify-content-center" style="background-color: #e8f0fe; width: 36px; height: 36px;">
                        <i class="fas fa-layer-group" style="color: #0b2f83; font-size: 1.1rem;"></i>
                    </div>
                    <h5 class="modal-title fw-bold text-dark" id="modalTambahSubLabel" style="font-size: 1.1rem; letter-spacing: -0.3px;">Tambah Sub Kriteria</h5>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form action="<?= base_url('subkriteria/save'); ?>" method="post">
                <?= csrf_field(); ?>
                
                <div class="modal-body px-4 py-3">
                    
                    <div class="mb-3">
                        <label for="id_kriteria" class="form-label fw-bold text-secondary mb-1.5" style="font-size: 0.75rem; letter-spacing: 0.3px; text-transform: uppercase;">Kriteria Induk</label>
                        <select class="form-select text-dark shadow-none" id="id_kriteria" name="id_kriteria" style="border-radius: 8px; font-size: 0.88rem; padding: 10px 12px;" required>
                            <option value="" selected disabled>-- Pilih Kriteria Induk --</option>
                            <?php if(!empty($list_kriteria)): ?>
                                <?php foreach($list_kriteria as $k): ?>
                                    <option value="<?= $k['id_kriteria']; ?>">
                                        <?= $k['kode_kriteria']; ?> - <?= $k['nama_kriteria']; ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="ket_sub" class="form-label fw-bold text-secondary mb-1.5" style="font-size: 0.75rem; letter-spacing: 0.3px; text-transform: uppercase;">Sub Kriteria / Parameter</label>
                        <input type="text" class="form-control text-dark shadow-none" id="ket_sub" name="ket_sub" placeholder="Contoh: < 8 meter persegi (Sangat Sempit)" style="border-radius: 8px; font-size: 0.88rem; padding: 10px 12px;" required>
                    </div>

                    <div class="mb-2">
                        <label for="nilai" class="form-label fw-bold text-secondary mb-1.5" style="font-size: 0.75rem; letter-spacing: 0.3px; text-transform: uppercase;">Nilai / Skor</label>
                        <select class="form-select text-dark shadow-none" id="nilai" name="nilai" style="border-radius: 8px; font-size: 0.88rem; padding: 10px 12px;" required>
                            <option value="" selected disabled>-- Pilih Skor Nilai --</option>
                            <option value="5">5 (Sangat Tinggi)</option>
                            <option value="4">4 (Tinggi)</option>
                            <option value="3">3 (Cukup)</option>
                            <option value="2">2 (Rendah)</option>
                            <option value="1">1 (Sangat Rendah)</option>
                        </select>
                    </div>

                </div>
                
                <div class="modal-footer border-0 pb-4 px-4 pt-2 d-flex gap-2">
                    <button type="button" class="btn btn-light border fw-semibold flex-grow-1 py-2.5" data-bs-dismiss="modal" style="border-radius: 8px; font-size: 0.88rem;">Batal</button>
                    <button type="submit" class="btn text-white fw-semibold flex-grow-1 py-2.5" style="background-color: #0b2f83; border-radius: 8px; font-size: 0.88rem;">Simpan Parameter</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php if (!empty($subkriteria_group)): ?>
    <?php foreach ($subkriteria_group as $nama_kriteria => $subs): ?>
        <?php foreach ($subs as $s): ?>
            <div class="modal fade" id="modalEditSub<?= $s['id_sub']; ?>" tabindex="-1" aria-labelledby="modalEditSubLabel<?= $s['id_sub']; ?>" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content" style="border-radius: 14px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                        
                        <div class="modal-header border-0 pt-4 px-4 pb-2">
                            <div class="d-flex align-items-center gap-2">
                                <div class="p-2 rounded-3 text-warning d-flex align-items-center justify-content-center" style="background-color: #fff9db; width: 36px; height: 36px;">
                                    <i class="fas fa-pen-to-square" style="color: #fcc419; font-size: 1.1rem;"></i>
                                </div>
                                <h5 class="modal-title fw-bold text-dark" id="modalEditSubLabel<?= $s['id_sub']; ?>" style="font-size: 1.1rem; letter-spacing: -0.3px;">Edit Sub Kriteria</h5>
                            </div>
                            <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        
                        <form action="<?= base_url('subkriteria/update'); ?>" method="post">
                            <?= csrf_field(); ?>
                            
                            <input type="hidden" name="id_sub" value="<?= $s['id_sub']; ?>">
                            
                            <div class="modal-body px-4 py-3">
                                
                                <div class="mb-3">
                                    <label class="form-label fw-bold text-secondary mb-1.5" style="font-size: 0.75rem; letter-spacing: 0.3px; text-transform: uppercase;">Kriteria Induk</label>
                                    <select class="form-select text-dark shadow-none" name="id_kriteria" style="border-radius: 8px; font-size: 0.88rem; padding: 10px 12px;" required>
                                        <option value="" disabled>-- Pilih Kriteria Induk --</option>
                                        <?php if(!empty($list_kriteria)): ?>
                                            <?php foreach($list_kriteria as $k): ?>
                                                <option value="<?= $k['id_kriteria']; ?>" <?= ($k['nama_kriteria'] == $nama_kriteria) ? 'selected' : ''; ?>>
                                                    <?= $k['kode_kriteria']; ?> - <?= $k['nama_kriteria']; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold text-secondary mb-1.5" style="font-size: 0.75rem; letter-spacing: 0.3px; text-transform: uppercase;">Sub Kriteria / Parameter</label>
                                    <input type="text" class="form-control text-dark shadow-none" name="ket_sub" value="<?= $s['ket_sub']; ?>" style="border-radius: 8px; font-size: 0.88rem; padding: 10px 12px;" required>
                                </div>

                                <div class="mb-2">
                                    <label class="form-label fw-bold text-secondary mb-1.5" style="font-size: 0.75rem; letter-spacing: 0.3px; text-transform: uppercase;">Nilai / Skor</label>
                                    <select class="form-select text-dark shadow-none" name="nilai" style="border-radius: 8px; font-size: 0.88rem; padding: 10px 12px;" required>
                                        <option value="" disabled>-- Pilih Skor Nilai --</option>
                                        <option value="5" <?= ($s['nilai'] == 5) ? 'selected' : ''; ?>>5 (Sangat Tinggi)</option>
                                        <option value="4" <?= ($s['nilai'] == 4) ? 'selected' : ''; ?>>4 (Tinggi)</option>
                                        <option value="3" <?= ($s['nilai'] == 3) ? 'selected' : ''; ?>>3 (Cukup)</option>
                                        <option value="2" <?= ($s['nilai'] == 2) ? 'selected' : ''; ?>>2 (Rendah)</option>
                                        <option value="1" <?= ($s['nilai'] == 1) ? 'selected' : ''; ?>>1 (Sangat Rendah)</option>
                                    </select>
                                </div>

                            </div>
                            
                            <div class="modal-footer border-0 pb-4 px-4 pt-2 d-flex gap-2">
                                <button type="button" class="btn btn-light border fw-semibold flex-grow-1 py-2.5" data-bs-dismiss="modal" style="border-radius: 8px; font-size: 0.88rem;">Batal</button>
                                <button type="submit" class="btn text-white fw-semibold flex-grow-1 py-2.5" style="background-color: #0b2f83; border-radius: 8px; font-size: 0.88rem;">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endforeach; ?>
<?php endif; ?>

<?php if (!empty($subkriteria_group)): ?>
    <?php foreach ($subkriteria_group as $nama_kriteria => $subs): ?>
        <?php foreach ($subs as $s): ?>
            <div class="modal fade" id="modalHapusSub<?= $s['id_sub']; ?>" tabindex="-1" aria-labelledby="modalHapusSubLabel<?= $s['id_sub']; ?>" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-sm">
                    <div class="modal-content" style="border-radius: 14px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                        
                        <div class="modal-body text-center p-4">
                            <div class="d-inline-flex p-3 rounded-circle text-danger mb-3" style="background-color: #ffeaf0;">
                                <i class="fas fa-trash-can fs-3"></i>
                            </div>
                            
                            <h5 class="fw-bold text-dark mb-2" style="letter-spacing: -0.3px;">Hapus Data?</h5>
                            <p class="text-muted small mb-4">Apakah Anda yakin ingin menghapus parameter <span class="fw-bold text-dark">"<?= $s['ket_sub']; ?>"</span>? Tindakan ini tidak dapat dibatalkan.</p>
                            
                            <form action="<?= base_url('subkriteria/delete/' . $s['id_sub']); ?>" method="post">
                                <?= csrf_field(); ?>
                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-light border fw-semibold w-100 py-2" data-bs-dismiss="modal" style="border-radius: 8px; font-size: 0.85rem;">Batal</button>
                                    <button type="submit" class="btn btn-danger fw-semibold w-100 py-2" style="border-radius: 8px; font-size: 0.85rem;">Ya, Hapus</button>
                                </div>
                            </form>
                        </div>
                        
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endforeach; ?>
<?php endif; ?>

<style>
    .custom-sub-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.04) !important;
    }
    .custom-sub-table th {
        padding-top: 12px;
        padding-bottom: 12px;
    }
    .custom-sub-table td {
        padding-top: 14px;
        padding-bottom: 14px;
        border-bottom: 1px solid #f8fafc !important;
    }
    .custom-sub-table tbody tr:hover {
        background-color: #fdfdfd;
    }
    .sub-action-btn:hover {
        background-color: #edf2ff !important;
        color: #0b2f83 !important;
    }
    .sub-action-btn-del:hover {
        background-color: #ffeaf0 !important;
        color: #de2c61 !important;
    }
</style>

<?= view('templates/v_footer'); ?>