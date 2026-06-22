<?= view('templates/v_header'); ?>

<div class="d-flex min-vh-100" style="overflow-x: hidden; background-color: #f8fafc;">
    
    <div style="width: 260px; min-width: 260px; background-color: #0b2f83;" class="d-flex flex-column">
        <?= view('templates/v_sidebar'); ?>
    </div>

    <div class="flex-grow-1 d-flex flex-column" style="min-width: 0;">
        
        <?= view('templates/v_topbar'); ?>

        <div class="container-fluid py-4 px-4">
            
            <div class="mb-4 d-flex justify-content-between align-items-center">
                <div>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-1" style="background: none; padding: 0;">
                            <li class="breadcrumb-item active small" aria-current="page" style="color: #0b2f83;">Kriteria</li>
                        </ol>
                    </nav>
                    <h3 class="fw-bold mb-1" style="color: #0f172a; letter-spacing: -0.5px;">Data Kriteria</h3>
                    <p class="text-muted mb-0" style="font-size: 0.88rem;">Kelola parameter kriteria untuk perhitungan SPK Metode MOORA.</p>
                </div>
                
                <button type="button" class="btn btn-primary btn-sm fw-semibold px-3 py-2 border-0 shadow-sm d-flex align-items-center gap-2" style="border-radius: 8px; background-color: #0b2f83;" data-bs-toggle="modal" data-bs-target="#modalTambahKriteria">
                    <i class="fas fa-plus"></i> Tambah Kriteria
                </button>
            </div>

            <?php if (session()->getFlashdata('pesan')) : ?>
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-3" role="alert" style="border-radius: 8px;">
                    <i class="fas fa-check-circle me-2"></i> <?= session()->getFlashdata('pesan'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')) : ?>
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-3" role="alert" style="border-radius: 8px;">
                    <i class="fas fa-exclamation-circle me-2"></i> <?= session()->getFlashdata('error'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="row">
                <div class="col-12">
                    <div class="card border-0 shadow-sm" style="border-radius: 16px; background-color: #ffffff;">
                        <div class="card-body p-4">
                            
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0" style="border-color: #f1f5f9;">
                                    <thead>
                                        <tr style="background-color: #f8fafc;">
                                            <th class="py-3 px-3" style="font-size: 0.82rem; font-weight: 700; color: #475569;">KODE</th>
                                            <th class="py-3" style="font-size: 0.82rem; font-weight: 700; color: #475569;">NAMA KRITERIA</th>
                                            <th class="py-3" style="font-size: 0.82rem; font-weight: 700; color: #475569;">BOBOT (DESIMAL)</th>
                                            <th class="py-3" style="font-size: 0.82rem; font-weight: 700; color: #475569;">JENIS ATRIBUT</th>
                                            <th class="py-3 text-end px-3" style="width: 120px; font-size: 0.82rem; font-weight: 700; color: #475569;">AKSI</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($kriteria) && is_array($kriteria)) : ?>
                                            <?php foreach ($kriteria as $k) : ?>
                                                <tr>
                                                    <td class="fw-bold text-dark px-3" style="font-size: 0.9rem;"><?= $k['kode_kriteria']; ?></td>
                                                    <td class="fw-semibold text-secondary" style="font-size: 0.9rem;"><?= $k['nama_kriteria']; ?></td>
                                                    <td class="text-dark fw-bold" style="font-size: 0.9rem;"><?= number_format($k['bobot'], 2); ?></td>
                                                    <td>
                                                        <?php if (strtolower($k['jenis']) == 'benefit') : ?>
                                                            <span class="badge bg-success-subtle text-success fw-bold px-2 py-1" style="font-size: 0.75rem; border-radius: 4px;">BENEFIT</span>
                                                        <?php else : ?>
                                                            <span class="badge bg-danger-subtle text-danger fw-bold px-2 py-1" style="font-size: 0.75rem; border-radius: 4px;">COST</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td class="text-end px-3">
                                                        <div class="d-flex justify-content-end gap-1">
                                                            <button type="button" class="btn btn-sm btn-light text-secondary border btn-edit" title="Edit" style="border-radius: 6px; font-size: 0.78rem;" data-id="<?= $k['id_kriteria']; ?>">
                                                                <i class="fas fa-edit"></i>
                                                            </button>
                                                            <button type="button" class="btn btn-sm btn-light text-danger border btn-hapus" title="Hapus" style="border-radius: 6px; font-size: 0.78rem;" data-id="<?= $k['id_kriteria']; ?>" data-nama="<?= $k['nama_kriteria']; ?>">
                                                                <i class="fas fa-trash-alt"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else : ?>
                                            <tr>
                                                <td colspan="5" class="text-center py-4 text-muted">Belum ada data kriteria di database.</td>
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
    </div>
</div>

<div class="modal fade" id="modalTambahKriteria" data-bs-backdrop="static" tabindex="-1" aria-labelledby="modalTambahKriteriaLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header px-4 pt-4 pb-0 border-bottom-0">
                <h5 class="modal-title fw-bold text-dark" id="modalTambahKriteriaLabel">Tambah Data Kriteria</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form action="<?= base_url('kriteria/simpan'); ?>" method="post">
                <?= csrf_field(); ?>
                
                <div class="modal-body px-4 py-3">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Kode Kriteria</label>
                        <input type="text" name="kode_kriteria" class="form-control rounded-3" placeholder="Contoh: C11..." required autocomplete="off">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Nama Kriteria</label>
                        <input type="text" name="nama_kriteria" class="form-control rounded-3" placeholder="Masukkan nama kriteria..." required autocomplete="off">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Bobot (Desimal)</label>
                        <input type="number" step="0.01" min="0" max="1" name="bobot" class="form-control rounded-3" placeholder="Contoh: 0.15..." required autocomplete="off">
                    </div>
                    
                    <div class="mb-2">
                        <label class="form-label small fw-bold text-secondary">Jenis Atribut</label>
                        <select name="jenis" class="form-select rounded-3" required>
                            <option value="" disabled selected>-- Pilih Jenis Atribut --</option>
                            <option value="cost">Cost</option>
                            <option value="benefit">Benefit</option>
                        </select>
                    </div>
                </div>
                
                <div class="modal-footer px-4 pb-4 pt-0 border-top-0 d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-light border px-4 py-2 rounded-3 small fw-semibold text-secondary" data-bs-dismiss="modal" style="background-color: #ffffff;">Batal</button>
                    <button type="submit" class="btn btn-primary px-4 py-2 rounded-3 small fw-semibold border-0" style="background-color: #0b2f83;">Simpan Kriteria</button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade" id="modalEditKriteria" data-bs-backdrop="static" tabindex="-1" aria-labelledby="modalEditKriteriaLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header px-4 pt-4 pb-0 border-bottom-0">
                <h5 class="modal-title fw-bold text-dark" id="modalEditKriteriaLabel">Ubah Data Kriteria</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form action="<?= base_url('kriteria/update'); ?>" method="post">
                <?= csrf_field(); ?>
                
                <input type="hidden" name="id_kriteria" id="edit_id_kriteria">
                
                <div class="modal-body px-4 py-3">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Kode Kriteria</label>
                        <input type="text" name="kode_kriteria" id="edit_kode_kriteria" class="form-control rounded-3" required autocomplete="off">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Nama Kriteria</label>
                        <input type="text" name="nama_kriteria" id="edit_nama_kriteria" class="form-control rounded-3" required autocomplete="off">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Bobot (Desimal)</label>
                        <input type="number" step="0.01" min="0" max="1" name="bobot" id="edit_bobot" class="form-control rounded-3" required autocomplete="off">
                    </div>
                    
                    <div class="mb-2">
                        <label class="form-label small fw-bold text-secondary">Jenis Atribut</label>
                        <select name="jenis" id="edit_jenis" class="form-select rounded-3" required>
                            <option value="cost">Cost</option>
                            <option value="benefit">Benefit</option>
                        </select>
                    </div>
                </div>
                
                <div class="modal-footer px-4 pb-4 pt-0 border-top-0 d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-light border px-4 py-2 rounded-3 small fw-semibold text-secondary" data-bs-dismiss="modal" style="background-color: #ffffff;">Batal</button>
                    <button type="submit" class="btn btn-primary px-4 py-2 rounded-3 small fw-semibold border-0" style="background-color: #0b2f83;">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .table hover tbody tr:hover {
        background-color: #f8fafc;
        transition: background-color 0.15s ease;
    }
    .form-control::placeholder {
        color: #a1a1aa;
        font-size: 0.9rem;
    }
    .bg-success-subtle { background-color: #d1fae5 !important; }
    .text-success { color: #065f46 !important; }
    .bg-danger-subtle { background-color: #fee2e2 !important; }
    .text-danger { color: #991b1b !important; }
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function() {
        // 1. MEKANISME AJAX EDIT
        $('.btn-edit').on('click', function() {
            const id = $(this).data('id');
            $.ajax({
                url: '<?= base_url('kriteria/edit'); ?>/' + id,
                type: 'GET',
                dataType: 'JSON',
                success: function(data) {
                    if(data) {
                        $('#edit_id_kriteria').val(data.id_kriteria);
                        $('#edit_kode_kriteria').val(data.kode_kriteria);
                        $('#edit_nama_kriteria').val(data.nama_kriteria);
                        $('#edit_bobot').val(data.bobot);
                        $('#edit_jenis').val(data.jenis.toLowerCase());
                        $('#modalEditKriteria').modal('show');
                    }
                },
                error: function() {
                    alert('Gagal mengambil data dari server.');
                }
            });
        });

        // 2. MEKANISME SWEETALERT HAPUS (BARU)
        $('.btn-hapus').on('click', function() {
            const id = $(this).data('id');
            const nama = $(this).data('nama');

            Swal.fire({
                title: 'Apakah Anda Yakin?',
                text: "Kriteria \"" + nama + "\" akan dihapus permanen dari sistem!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                background: '#ffffff',
                customClass: {
                    popup: 'rounded-4 shadow'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Alihkan halaman ke fungsi hapus di Controller
                    window.location.href = '<?= base_url('kriteria/hapus'); ?>/' + id;
                }
            });
        });
    });
</script>

<?= view('templates/v_footer'); ?>