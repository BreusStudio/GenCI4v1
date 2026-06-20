<?= $this->extend('App\Modules\Generator\Views\layout\main') ?>

<?= $this->section('title') ?>Dashboard<?= $this->endSection() ?>

<?= $this->section('page-header') ?>
<div class="row align-items-center">
    <div class="col">
        <h2 class="page-title">Dashboard</h2>
        <div class="page-subtitle">
            Overview sistem CRUD Generator Anda
        </div>
    </div>
    <div class="col-auto ms-auto">
        <div class="btn-list">
            <a href="<?= site_url('generator/modules/create') ?>" class="btn btn-primary">
                <i class="ti ti-plus me-2"></i> Create New Module
            </a>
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

<!-- Statistics Cards -->
<div class="row row-deck row-cards mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card card-md generator-card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-auto">
                        <span class="bg-blue text-white avatar">
                            <i class="ti ti-packages"></i>
                        </span>
                    </div>
                    <div class="col">
                        <div class="text-muted">Total Modules</div>
                        <div class="h1"><?= $total_modules ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-sm-6 col-lg-3">
        <div class="card card-md generator-card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-auto">
                        <span class="bg-green text-white avatar">
                            <i class="ti ti-api"></i>
                        </span>
                    </div>
                    <div class="col">
                        <div class="text-muted">Modules with API</div>
                        <div class="h1"><?= $modules_with_api ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-sm-6 col-lg-3">
        <div class="card card-md generator-card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-auto">
                        <span class="bg-purple text-white avatar">
                            <i class="ti ti-layout-grid"></i>
                        </span>
                    </div>
                    <div class="col">
                        <div class="text-muted">Modules with Web UI</div>
                        <div class="h1"><?= $modules_with_web ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-sm-6 col-lg-3">
        <div class="card card-md generator-card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-auto">
                        <span class="bg-orange text-white avatar">
                            <i class="ti ti-database"></i>
                        </span>
                    </div>
                    <div class="col">
                        <div class="text-muted">Database Status</div>
                        <div class="h1 text-success">Connected</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Modules -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Recently Generated Modules</h3>
    </div>
    <div class="table-responsive">
        <table class="table table-hover table-vcenter card-table">
            <thead>
                <tr>
                    <th>Module Name</th>
                    <th>Table Name</th>
                    <th>Features</th>
                    <th>Created At</th>
                    <th class="w-1">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recent_modules)): ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-5">
                            <i class="ti ti-inbox fs-1 mb-3 d-block"></i>
                            Belum ada modul yang di-generate.
                            <br>
                            <a href="<?= site_url('generator/modules/create') ?>" class="btn btn-sm btn-primary mt-2">
                                <i class="ti ti-plus"></i> Create Your First Module
                            </a>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($recent_modules as $module): ?>
                        <tr>
                            <td>
                                <span class="fw-bold"><?= esc($module['module_name']) ?></span>
                            </td>
                            <td>
                                <code><?= esc($module['table_name']) ?></code>
                            </td>
                            <td>
                                <?php if ($module['has_api']): ?>
                                    <span class="badge bg-green-lt">API</span>
                                <?php endif; ?>
                                <?php if ($module['has_web']): ?>
                                    <span class="badge bg-blue-lt">Web UI</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-muted">
                                <?= date('d M Y, H:i', strtotime($module['created_at'])) ?>
                            </td>
                            <td>
                                <div class="btn-list flex-nowrap">
                                    <a href="<?= site_url('generator/modules/edit/' . $module['module_name']) ?>" class="btn btn-sm btn-icon btn-outline-info">
                                        <i class="ti ti-edit"></i>
                                    </a>
                                    <a href="<?= site_url('generator/modules/delete/' . $module['module_name']) ?>" class="btn btn-sm btn-icon btn-outline-danger" onclick="return confirm('Are you sure?')">
                                        <i class="ti ti-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if (!empty($recent_modules)): ?>
        <div class="card-footer text-center">
            <a href="<?= site_url('generator/modules') ?>" class="btn btn-sm">View All Modules</a>
        </div>
    <?php endif; ?>
</div>

<!-- Quick Info -->
<div class="row mt-4">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">System Information</h3>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Environment</dt>
                    <dd class="col-sm-8"><span class="badge bg-yellow"><?= ENVIRONMENT ?></span></dd>
                    
                    <dt class="col-sm-4">CodeIgniter Version</dt>
                    <dd class="col-sm-8"><?= CodeIgniter\CodeIgniter::CI_VERSION ?></dd>
                    
                    <dt class="col-sm-4">PHP Version</dt>
                    <dd class="col-sm-8"><?= phpversion() ?></dd>
                    
                    <dt class="col-sm-4">Generator Status</dt>
                    <dd class="col-sm-8"><span class="badge bg-green">Active</span></dd>
                </dl>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Quick Tips</h3>
            </div>
            <div class="card-body">
                <ul class="list-unstyled space-y-2 mb-0">
                    <li class="d-flex">
                        <i class="ti ti-check text-green me-2"></i>
                        <span>Pastikan nama tabel menggunakan snake_case (misal: user_profiles)</span>
                    </li>
                    <li class="d-flex">
                        <i class="ti ti-check text-green me-2"></i>
                        <span>Primary key harus bernama 'id' untuk kompatibilitas maksimal</span>
                    </li>
                    <li class="d-flex">
                        <i class="ti ti-check text-green me-2"></i>
                        <span>Gunakan fitur Preview sebelum generate untuk memastikan mapping kolom benar</span>
                    </li>
                    <li class="d-flex">
                        <i class="ti ti-check text-green me-2"></i>
                        <span>Modul yang di-generate dapat diedit tanpa takut tertimpa saat regenerasi</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
