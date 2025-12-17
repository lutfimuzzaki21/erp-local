<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="container-fluid d-flex align-items-center justify-content-center" style="min-height: 80vh;">
    <div class="text-center">
        <div class="mb-4">
            <i class="bi bi-lock-fill" style="font-size: 120px; color: #dc3545;"></i>
        </div>
        
        <h1 class="display-4 text-danger mb-3">Akses Ditolak</h1>
        <h4 class="text-muted mb-4">Anda Tidak Memiliki Izin</h4>
        
        <div class="card mx-auto shadow-sm" style="max-width: 600px;">
            <div class="card-body p-5">
                <div class="alert alert-danger d-flex align-items-center" role="alert">
                    <i class="bi bi-exclamation-octagon-fill me-3" style="font-size: 2rem;"></i>
                    <div class="text-start">
                        <strong class="d-block mb-1">Tidak Ada Akses</strong>
                        <span>Anda tidak memiliki permission untuk mengakses halaman atau fitur ini.</span>
                    </div>
                </div>
                
                <div class="my-4 p-4 bg-light rounded">
                    <p class="text-muted mb-3">
                        <i class="bi bi-info-circle-fill me-2 text-primary"></i>
                        Kemungkinan penyebab:
                    </p>
                    <ul class="list-unstyled text-start text-muted small">
                        <li class="mb-2"><i class="bi bi-dot"></i> Role Anda tidak memiliki permission yang diperlukan</li>
                        <li class="mb-2"><i class="bi bi-dot"></i> Akses dibatasi untuk admin/owner saja</li>
                        <li class="mb-2"><i class="bi bi-dot"></i> Fitur ini belum diaktifkan untuk akun Anda</li>
                    </ul>
                </div>
                
                <div class="d-grid gap-2 mt-4">
                    <a href="<?= base_url() ?>" class="btn btn-primary btn-lg">
                        <i class="bi bi-house-door me-2"></i>
                        Kembali ke Dashboard
                    </a>
                    <button onclick="window.history.back()" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-2"></i>
                        Kembali ke Halaman Sebelumnya
                    </button>
                </div>
                
                <hr class="my-4">
                
                <div class="text-center">
                    <p class="text-muted small mb-2">
                        <i class="bi bi-person-badge me-1"></i>
                        <strong>Role Anda:</strong> 
                        <span class="badge bg-info"><?= session('user.role') ?? 'Unknown' ?></span>
                    </p>
                    <p class="text-muted small">
                        <i class="bi bi-envelope me-1"></i>
                        Butuh akses? Hubungi administrator sistem untuk mendapatkan permission yang sesuai.
                    </p>
                </div>
            </div>
        </div>
        
        <div class="mt-4">
            <a href="<?= base_url('auth/logout') ?>" class="btn btn-link text-danger">
                <i class="bi bi-box-arrow-right me-1"></i>
                Logout dari Sistem
            </a>
        </div>
    </div>
</div>

<?= $this->endSection() ?>