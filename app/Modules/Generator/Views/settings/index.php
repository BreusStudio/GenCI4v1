<?= $this->extend('App\Modules\Generator\Views\layout\main') ?>

<?= $this->section('title') ?>Settings<?= $this->endSection() ?>

<?= $this->section('page-header') ?>
<div class="row align-items-center">
    <div class="col">
        <h2 class="page-title">Generator Settings</h2>
        <div class="page-subtitle">
            Konfigurasi dan manajemen generator
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="ti ti-check me-2"></i> <?= session()->getFlashdata('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="ti ti-alert-circle me-2"></i> <?= session()->getFlashdata('error') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row">
    <!-- Status Card -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="mb-3">
                    <?php if ($is_enabled): ?>
                        <span class="badge bg-green badge-pill fs-3">Active</span>
                    <?php else: ?>
                        <span class="badge bg-red badge-pill fs-3">Disabled</span>
                    <?php endif; ?>
                </div>
                <h3>Generator Status</h3>
                <p class="text-muted">
                    <?php if ($is_enabled): ?>
                        Generator sedang aktif dan dapat diakses.
                    <?php else: ?>
                        Generator dinonaktifkan. Akses akan ditolak.
                    <?php endif; ?>
                </p>
            </div>
        </div>
    </div>

    <!-- Configuration Info -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Current Configuration</h3>
            </div>
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-4">Environment</dt>
                    <dd class="col-sm-8"><span class="badge bg-blue"><?= esc($environment) ?></span></dd>

                    <dt class="col-sm-4">Allowed Environments</dt>
                    <dd class="col-sm-8">
                        <?php foreach ($allowed_environments as $env): ?>
                            <span class="badge bg-yellow"><?= esc($env) ?></span>
                        <?php endforeach; ?>
                    </dd>

                    <dt class="col-sm-4">Allowed Roles</dt>
                    <dd class="col-sm-8">
                        <?php foreach ($allowed_roles as $role): ?>
                            <span class="badge bg-purple"><?= esc($role) ?></span>
                        <?php endforeach; ?>
                    </dd>
                </dl>
            </div>
        </div>
    </div>
</div>

<!-- Actions -->
<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title text-warning">
                    <i class="ti ti-power me-2"></i> Kill Switch
                </h3>
            </div>
            <div class="card-body">
                <p class="text-muted">
                    Nonaktifkan akses ke generator tanpa menghapus file. Berguna untuk deployment production.
                </p>
                
                <?php if ($is_enabled): ?>
                    <form action="<?= site_url('generator/settings/disable') ?>" method="POST" onsubmit="return confirm('Yakin ingin menonaktifkan generator?')">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-warning w-100">
                            <i class="ti ti-lock me-2"></i> Disable Generator
                        </button>
                    </form>
                <?php else: ?>
                    <form action="<?= site_url('generator/settings/enable') ?>" method="POST">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-success w-100">
                            <i class="ti ti-unlock me-2"></i> Enable Generator
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-danger">
            <div class="card-header bg-danger text-white">
                <h3 class="card-title">
                    <i class="ti ti-trash me-2"></i> Uninstall Generator
                </h3>
            </div>
            <div class="card-body">
                <p class="text-danger">
                    <strong>PERINGATAN:</strong> Ini akan menghapus semua file generator, tabel database, dan modul yang telah di-generate!
                </p>
                <p class="text-muted small">
                    Setelah uninstall, Anda perlu menghapus manual referensi routes di <code>app/Config/Routes.php</code>.
                </p>
                
                <form action="<?= site_url('generator/settings/uninstall') ?>" method="POST" 
                      onsubmit="return confirm('APAKAH ANDA YAKIN? Tindakan ini tidak dapat dibatalkan!')">
                    <?= csrf_field() ?>
                    <input type="hidden" name="confirm_uninstall" value="YES_UNINSTALL_GENERATOR">
                    <button type="submit" class="btn btn-danger w-100">
                        <i class="ti ti-alert-triangle me-2"></i> Uninstall Generator Permanently
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Documentation -->
<div class="card mt-4">
    <div class="card-header">
        <h3 class="card-title">How to Re-enable After Disable</h3>
    </div>
    <div class="card-body">
        <ol class="mb-0">
            <li>Buka file <code>app/Modules/Generator/Config/GeneratorConfig.php</code></li>
            <li>Ubah <code>public bool $enabled = false;</code> menjadi <code>public bool $enabled = true;</code></li>
            <li>Simpan file dan refresh halaman</li>
        </ol>
    </div>
</div>

<?= $this->endSection() ?>
