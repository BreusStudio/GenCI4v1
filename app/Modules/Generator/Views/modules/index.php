<?= $this->extend('App\Modules\Generator\Views\layout\main') ?>

<?= $this->section('title') ?>Manage Modules<?= $this->endSection() ?>

<?= $this->section('page-header') ?>
<div class="row align-items-center">
    <div class="col">
        <h2 class="page-title">Manage Modules</h2>
        <div class="page-subtitle">
            Daftar semua modul yang telah di-generate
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

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-vcenter card-table datatable" id="modulesTable">
                <thead>
                    <tr>
                        <th>Module Name</th>
                        <th>Table Name</th>
                        <th>Controller</th>
                        <th>Model</th>
                        <th>Features</th>
                        <th>Created At</th>
                        <th>Updated At</th>
                        <th class="w-1">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($modules)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">
                                <i class="ti ti-inbox fs-1 mb-3 d-block"></i>
                                Belum ada modul yang di-generate.
                                <br>
                                <a href="<?= site_url('generator/modules/create') ?>" class="btn btn-sm btn-primary mt-2">
                                    <i class="ti ti-plus"></i> Create Your First Module
                                </a>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($modules as $module): ?>
                            <tr>
                                <td>
                                    <span class="fw-bold text-primary"><?= esc($module['module_name']) ?></span>
                                </td>
                                <td>
                                    <code><?= esc($module['table_name']) ?></code>
                                </td>
                                <td>
                                    <small><?= esc($module['controller_name']) ?></small>
                                </td>
                                <td>
                                    <small><?= esc($module['model_name']) ?></small>
                                </td>
                                <td>
                                    <?php if ($module['has_api']): ?>
                                        <span class="badge bg-green-lt">API</span>
                                    <?php endif; ?>
                                    <?php if ($module['has_web']): ?>
                                        <span class="badge bg-blue-lt">Web UI</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-muted small">
                                    <?= date('d M Y, H:i', strtotime($module['created_at'])) ?>
                                </td>
                                <td class="text-muted small">
                                    <?= $module['updated_at'] ? date('d M Y, H:i', strtotime($module['updated_at'])) : '-' ?>
                                </td>
                                <td>
                                    <div class="btn-list flex-nowrap">
                                        <a href="<?= site_url('generator/modules/edit/' . $module['module_name']) ?>" 
                                           class="btn btn-sm btn-icon btn-outline-info" 
                                           title="Edit/Regenerate">
                                            <i class="ti ti-edit"></i>
                                        </a>
                                        <form action="<?= site_url('generator/modules/delete/' . $module['module_name']) ?>" 
                                              method="POST" 
                                              class="d-inline"
                                              onsubmit="return confirm('Are you sure you want to delete this module? This action cannot be undone.')">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-icon btn-outline-danger" title="Delete">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        </form>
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

<?= $this->endSection() ?>

<?= $this->section('js') ?>
<script>
    // Initialize DataTable if available
    if (typeof DataTable !== 'undefined') {
        new DataTable('#modulesTable', {
            order: [[5, 'desc']], // Sort by Created At descending
            pageLength: 10,
            language: {
                search: 'Search modules:',
                zeroRecords: 'No modules found'
            }
        });
    }
</script>
<?= $this->endSection() ?>
