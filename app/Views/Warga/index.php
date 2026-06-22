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
                            <li class="breadcrumb-item active small" aria-current="page" style="color: #0b2f83;">Data Warga</li>
                        </ol>
                    </nav>
                    <h3 class="fw-bold mb-1" style="color: #0f172a; letter-spacing: -0.5px;">Data Warga Penerima Bantuan PKH Desa Banjarasem</h3>
                    <p class="text-muted mb-0" style="font-size: 0.88rem;">Kelola data Penduduk Calon Penerima Bantuan Program Keluarga Harapan (PKH).</p>
                </div>
                
                <button type="button" class="btn btn-primary btn-sm fw-semibold px-3 py-2 border-0 shadow-sm d-flex align-items-center gap-2" style="border-radius: 8px; background-color: #0b2f83;" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    <i class="fas fa-plus"></i> Tambah Data Warga
                </button>
            </div>

            <?php if (session()->getFlashdata('pesan')) : ?>
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-3" role="alert" style="border-radius: 8px;">
                    <i class="fas fa-check-circle me-2"></i> <?= session()->getFlashdata('pesan'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="row">
                <div class="col-12">
                    <div class="card border-0 shadow-sm" style="border-radius: 16px; background-color: #ffffff;">
                        <div class="card-body p-4">
                            
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="text-muted small">Menampilkan <span class="fw-bold text-dark"><?= count($warga); ?></span> data warga terdaftar</div>
                                <div class="position-relative" style="width: 250px;">
                                    <input type="text" class="form-control form-control-sm ps-4" placeholder="Cari nama atau ID..." style="border-radius: 6px; font-size: 0.85rem;">
                                    <i class="fas fa-search position-absolute text-muted" style="left: 10px; top: 30%; font-size: 0.8rem;"></i>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0" style="border-color: #f1f5f9;">
                                    <thead>
                                        <tr style="background-color: #f8fafc;">
                                            <th class="py-3 px-3" style="width: 100px; font-size: 0.82rem; font-weight: 700; color: #475569;">ID WARGA</th>
                                            <th class="py-3" style="font-size: 0.82rem; font-weight: 700; color: #475569;">NIK</th>
                                            <th class="py-3" style="font-size: 0.82rem; font-weight: 700; color: #475569;">NAMA LENGKAP</th>
                                            <th class="py-3" style="font-size: 0.82rem; font-weight: 700; color: #475569;">ALAMAT / BANJAR</th>
                                            <th class="py-3" style="font-size: 0.82rem; font-weight: 700; color: #475569;">KETERANGAN</th>
                                            <th class="py-3 text-center" style="width: 180px; font-size: 0.82rem; font-weight: 700; color: #475569;">AKSI</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($warga)) : ?>
                                            <tr>
                                                <td colspan="6" class="text-center py-4 text-muted">Belum ada data alternatif warga di database.</td>
                                            </tr>
                                        <?php else : ?>
                                            <?php foreach ($warga as $row) : ?>
                                                <tr>
                                                    <td class="px-3 fw-bold text-secondary"><?= $row['kode_alternatif']; ?></td>
                                                    <td class="text-dark fw-semibold" style="font-size: 0.88rem;"><?= $row['nik']; ?></td>
                                                    <td>
                                                        <h6 class="fw-bold text-dark mb-0" style="font-size: 0.9rem;"><?= $row['nama_alternatif']; ?></h6>
                                                    </td>
                                                    <td class="text-secondary small"><?= $row['alamat']; ?></td>
                                                    <td class="text-muted small"><?= $row['keterangan'] ?: '-'; ?></td>
                                                    <td class="text-center">
                                                        <div class="d-flex justify-content-center gap-1">
                                                            <button type="button" class="btn btn-sm btn-light text-secondary border btn-edit" title="Edit warga" style="border-radius: 6px; font-size: 0.78rem;" data-id="<?= $row['id_alternatif']; ?>">
                                                                <i class="fas fa-edit"></i>
                                                            </button>
                                                            
                                                            <button type="button" class="btn btn-sm btn-light text-danger border btn-hapus" title="Hapus warga" style="border-radius: 6px; font-size: 0.78rem;" data-id="<?= $row['id_alternatif']; ?>" data-nama="<?= $row['nama_alternatif']; ?>">
                                                                <i class="fas fa-trash-alt"></i>
                                                            </button>

                                                           
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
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

<div class="modal fade" id="modalTambah" data-bs-backdrop="static" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header px-4 pt-4 pb-0 border-bottom-0">
                <h5 class="modal-title fw-bold text-dark" id="modalTambahLabel">Tambah Data Calon Penerima</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form action="<?= base_url('warga/simpan'); ?>" method="post">
                <?= csrf_field(); ?>
                
                <div class="modal-body px-4 py-3">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">ID Warga (Otomatis)</label>
                        <input type="text" name="kode_alternatif" class="form-control rounded-3 bg-light fw-bold text-primary" value="<?= $kode_baru; ?>" readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Nomor Induk Kependudukan (NIK)</label>
                        <input type="number" name="nik" class="form-control rounded-3" placeholder="Masukkan 16 digit NIK..." required autocomplete="off">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Nama Lengkap</label>
                        <input type="text" name="nama_alternatif" class="form-control rounded-3" placeholder="Masukkan nama lengkap..." required autocomplete="off">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Alamat / Banjar Dinas</label>
                        <textarea name="alamat" class="form-control rounded-3" rows="3" placeholder="Contoh: Banjar Dinas Mekarsari, Desa Banjarasem..." required></textarea>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-bold text-secondary">Keterangan Tambahan (Opsional)</label>
                        <input type="text" name="keterangan" class="form-control rounded-3" placeholder="Catatan tambahan..." autocomplete="off">
                    </div>
                </div>
                
                <div class="modal-footer px-4 pb-4 pt-0 border-top-0 d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-light border px-4 py-2 rounded-3 small fw-semibold text-secondary" data-bs-dismiss="modal" style="background-color: #ffffff;">Batal</button>
                    <button type="submit" class="btn btn-primary px-4 py-2 rounded-3 small fw-semibold border-0" style="background-color: #0b2f83;">Simpan Data Warga</button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade" id="modalEdit" data-bs-backdrop="static" tabindex="-1" aria-labelledby="modalEditLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header px-4 pt-4 pb-0 border-bottom-0">
                <h5 class="modal-title fw-bold text-dark" id="modalEditLabel">Ubah Data Calon Penerima</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form action="<?= base_url('warga/update'); ?>" method="post">
                <?= csrf_field(); ?>
                
                <input type="hidden" name="id_alternatif" id="edit_id">

                <div class="modal-body px-4 py-3">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">ID Warga (Permanen)</label>
                        <input type="text" name="kode_alternatif" id="edit_kode" class="form-control rounded-3 bg-light fw-bold" style="color: #0b2f83;" readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Nomor Induk Kependudukan (NIK)</label>
                        <input type="number" name="nik" id="edit_nik" class="form-control rounded-3" placeholder="Masukkan 16 digit NIK..." required autocomplete="off">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Nama Lengkap</label>
                        <input type="text" name="nama_alternatif" id="edit_nama" class="form-control rounded-3" placeholder="Masukkan nama lengkap..." required autocomplete="off">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Alamat / Banjar Dinas</label>
                        <textarea name="alamat" id="edit_alamat" class="form-control rounded-3" rows="3" placeholder="Contoh: Banjar Dinas Mekarsari, Desa Banjarasem..." required></textarea>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-bold text-secondary">Keterangan Tambahan (Opsional)</label>
                        <input type="text" name="keterangan" id="edit_keterangan" class="form-control rounded-3" placeholder="Catatan tambahan..." autocomplete="off">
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
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    
    // 1. PROSES AJAX AMBIL DATA WARGA KE FORM EDIT
    $('.btn-edit').on('click', function() {
        const id = $(this).data('id');
        
        $.ajax({
            url: "<?= base_url('warga/edit'); ?>/" + id,
            type: "GET",
            dataType: "JSON",
            success: function(data) {
                if(data) {
                    $('#edit_id').val(data.id_alternatif);
                    $('#edit_kode').val(data.kode_alternatif);
                    $('#edit_nik').val(data.nik);
                    $('#edit_nama').val(data.nama_alternatif);
                    $('#edit_alamat').val(data.alamat);
                    $('#edit_keterangan').val(data.keterangan);
                    
                    $('#modalEdit').modal('show');
                } else {
                    alert('Data tidak ditemukan.');
                }
            },
            error: function() {
                alert('Gagal mengambil data dari server database.');
            }
        });
    });

    // 2. PROSES KONFIRMASI HAPUS DATA WARGA (SWEETALERT2)
    $('.btn-hapus').on('click', function() {
        const id = $(this).data('id');
        const nama = $(this).data('nama');
        
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data warga atas nama \"" + nama + "\" akan dihapus permanen dari sistem!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e11d48', // Warna merah cerah ala Bootstrap/Tailwind
            cancelButtonColor: '#64748b',  // Warna Slate grey
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            border: 'none'
        }).then((result) => {
            if (result.isConfirmed) {
                // Mengalihkan halaman langsung ke rute hapus di controller
                window.location.href = "<?= base_url('warga/hapus'); ?>/" + id;
            }
        });
    });

});
</script>

<?= view('templates/v_footer'); ?>