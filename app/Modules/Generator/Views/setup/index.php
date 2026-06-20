<?= $this->extend('App\Modules\Generator\Views\layout\main') ?>

<?= $this->section('content') ?>
<div class="page page-center">
    <div class="container container-tight py-4">
        <div class="text-center mb-4">
            <h1 class="display-5 fw-bold text-primary">
                <i class="ti ti-code"></i> CRUD Generator
            </h1>
            <p class="text-muted">Enterprise-Grade Module Generator for CodeIgniter 4</p>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="ti ti-alert-circle me-2"></i> <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="ti ti-check me-2"></i> <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card card-md">
            <div class="card-body">
                <h2 class="card-title text-center mb-4">Database Configuration</h2>
                
                <div class="mb-4">
                    <div class="row g-2">
                        <div class="col">
                            <div class="card bg-light border-0">
                                <div class="card-body text-center">
                                    <div class="text-muted small">Database</div>
                                    <div class="fw-bold"><?= esc($db_info['database']) ?></div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card bg-light border-0">
                                <div class="card-body text-center">
                                    <div class="text-muted small">Host</div>
                                    <div class="fw-bold"><?= esc($db_info['hostname']) ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if ($is_connected): ?>
                    <div class="text-center">
                        <div class="mb-3">
                            <span class="badge bg-green text-green-fg">Connected & Configured</span>
                        </div>
                        <p class="text-muted">Tabel generator sudah tersedia. Anda dapat melanjutkan ke dashboard.</p>
                        <a href="<?= site_url('generator/dashboard') ?>" class="btn btn-primary w-100">
                            <i class="ti ti-dashboard me-2"></i> Go to Dashboard
                        </a>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info" role="alert">
                        <i class="ti ti-info-circle me-2"></i> 
                        Sistem akan membuat tabel yang diperlukan untuk menyimpan metadata modul dan konfigurasi menu.
                    </div>
                    
                    <form action="<?= site_url('generator/setup/connect') ?>" method="POST">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-primary w-100 btn-lg">
                            <i class="ti ti-database me-2"></i> Connect & Configure Database
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <div class="text-center mt-4">
            <small class="text-muted">
                Secure Access Only • Development Environment • Super Admin Required
            </small>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
