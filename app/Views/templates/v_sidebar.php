<div class="d-flex flex-column h-100 justify-content-between" style="min-height: 100vh;">
    
    <div>
        <div class="px-4 py-4 text-white border-bottom" style="border-color: rgba(255, 255, 255, 0.1) !important;">
            <h4 class="fw-bold mb-0" style="letter-spacing: -0.5px; font-size: 1.35rem;">SPK MOORA</h4>
            <p class="mb-0 opacity-75 small" style="font-size: 0.75rem;">Program Keluarga Harapan</p>
        </div>

        <div class="py-3 px-3">
            <ul class="nav flex-column gap-1">
                
                <li class="nav-item">
                    <a href="<?= base_url('dashboard'); ?>" class="nav-link text-white d-flex align-items-center gap-3 px-3 py-2.5 rounded-3 <?= url_is('dashboard') || url_is('home') || url_is('/') ? 'active-style-link shadow-sm' : 'opacity-75 style-nav-link'; ?>">
                        <i class="fas fa-chart-pie" style="width: 20px;"></i>
                        <span class="small fw-semibold">Dashboard</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= base_url('warga'); ?>" class="nav-link text-white d-flex align-items-center gap-3 px-3 py-2.5 rounded-3 <?= url_is('warga') ? 'active-style-link shadow-sm' : 'opacity-75 style-nav-link'; ?>">
                        <i class="fas fa-users" style="width: 20px;"></i>
                        <span class="small fw-semibold">Data Warga</span>
                    </a>
                </li>

                <li class="nav-item mt-3 mb-1 px-3">
                    <span class="text-white-50 fw-bold tracking-wider" style="font-size: 0.68rem; letter-spacing: 0.8px;">DATA UTAMA</span>
                </li>

                <li class="nav-item">
                    <a href="<?= base_url('kriteria'); ?>" class="nav-link text-white d-flex align-items-center gap-3 px-3 py-2.5 rounded-3 <?= url_is('kriteria') ? 'active-style-link shadow-sm' : 'opacity-75 style-nav-link'; ?>">
                        <i class="fas fa-list-check" style="width: 20px;"></i>
                        <span class="small fw-semibold">Kriteria</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= base_url('subkriteria'); ?>" class="nav-link text-white d-flex align-items-center gap-3 px-3 py-2.5 rounded-3 <?= url_is('subkriteria') ? 'active-style-link shadow-sm' : 'opacity-75 style-nav-link'; ?>">
                        <i class="fas fa-network-wired" style="width: 20px;"></i>
                        <span class="small fw-semibold">Sub Kriteria</span>
                    </a>
                </li>

                <li class="nav-item mt-3 mb-1 px-3">
                    <span class="text-white-50 fw-bold tracking-wider" style="font-size: 0.68rem; letter-spacing: 0.8px;">PROSES ANALISIS</span>
                </li>

                <li class="nav-item">
                    <a href="<?= base_url('penilaian'); ?>" class="nav-link text-white d-flex align-items-center gap-3 px-3 py-2.5 rounded-3 <?= url_is('penilaian') ? 'active-style-link shadow-sm' : 'opacity-75 style-nav-link'; ?>">
                        <i class="fas fa-file-signature" style="width: 20px;"></i>
                        <span class="small fw-semibold">Input Penilaian</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= base_url('perankingan'); ?>" class="nav-link text-white d-flex align-items-center gap-3 px-3 py-2.5 rounded-3 <?= url_is('perankingan') ? 'active-style-link shadow-sm' : 'opacity-75 style-nav-link'; ?>">
                        <i class="fas fa-trophy" style="width: 20px;"></i>
                        <span class="small fw-semibold">Perankingan</span>
                    </a>
                </li>

            </ul>
        </div>
    </div>

    <div class="p-3 border-top" style="border-color: rgba(255, 255, 255, 0.1) !important; background-color: rgba(0, 0, 0, 0.15);">
        <div class="d-flex align-items-center justify-content-between">
            
            <div class="d-flex align-items-center gap-2" style="min-width: 0;">
                <div class="bg-white rounded-circle d-flex align-items-center justify-content-center text-primary fw-bold shadow-sm" style="width: 38px; height: 38px; min-width: 38px;">
                    <i class="fas fa-user-shield"></i>
                </div>
                <div style="min-width: 0; line-height: 1.2;">
                    <h6 class="text-white fw-bold mb-0 text-truncate" style="font-size: 0.85rem;">Admin Desa</h6>
                    <span class="text-white-50 p-0" style="font-size: 0.72rem;">Administrator</span>
                </div>
            </div>

            <a href="<?= base_url('auth/logout'); ?>" class="btn btn-sm btn-logout-sidebar d-flex align-items-center justify-content-center" title="Keluar Aplikasi">
                <i class="fas fa-sign-out-alt text-white"></i>
            </a>

        </div>
    </div>

</div>

<style>
    .style-nav-link:hover {
        background-color: rgba(255, 255, 255, 0.08);
        opacity: 1 !important;
        transition: all 0.2s ease;
    }
    
    .active-style-link {
        background-color: rgba(255, 255, 255, 0.15) !important;
        border-left: 4px solid #38bdf8;
        opacity: 1 !important;
    }

    /* Efek hover khusus tombol logout di sisi samping */
    .btn-logout-sidebar {
        width: 32px;
        height: 32px;
        border-radius: 6px;
        background-color: rgba(255, 255, 255, 0.1);
        transition: all 0.2s ease;
    }
    .btn-logout-sidebar:hover {
        background-color: #ef4444 !important;
        box-shadow: 0 0 8px rgba(239, 68, 68, 0.4);
    }
</style>