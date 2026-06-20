<?= $this->extend('App\Modules\Generator\Views\layout\main') ?>

<?= $this->section('title') ?>Edit Module<?= $this->endSection() ?>

<?= $this->section('page-header') ?>
<div class="row align-items-center">
    <div class="col">
        <h2 class="page-title">Edit Module: <?= esc($module['module_name']) ?></h2>
        <div class="page-subtitle">
            Regenerate modul dengan penyesuaian kolom
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="ti ti-alert-circle me-2"></i> <?= session()->getFlashdata('error') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <ul class="mb-0">
            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                <li><?= esc($error) ?></li>
            <?php endforeach; ?>
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <form action="<?= site_url('generator/modules/update/' . $module['module_name']) ?>" method="POST" id="updateForm">
            <?= csrf_field() ?>
            
            <div class="alert alert-info">
                <i class="ti ti-info-circle me-2"></i>
                <strong>Info:</strong> Modul ini terhubung ke tabel <code><?= esc($module['table_name']) ?></code>.
                Perubahan pada konfigurasi kolom akan meng-generate ulang controller dan views.
            </div>

            <!-- Kolom Preview -->
            <div class="mb-4">
                <label class="form-label">Current Columns Configuration</label>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered" id="columnsTable">
                        <thead class="table-light">
                            <tr>
                                <th>Column Name</th>
                                <th>Type</th>
                                <th>Nullable</th>
                                <th>Default</th>
                                <th>Primary Key</th>
                                <th>Include in Form</th>
                            </tr>
                        </thead>
                        <tbody id="columnsBody">
                            <!-- Will be populated by JavaScript -->
                        </tbody>
                    </table>
                </div>
                <input type="hidden" name="columns" id="columnsJson" value='<?= esc($module['columns_config'], 'attr') ?>'>
            </div>

            <!-- Options -->
            <div class="mb-4">
                <label class="form-label">Generation Options</label>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="generate_web" 
                                   <?= $generate_web ? 'checked' : '' ?>>
                            <span class="form-check-label">
                                <i class="ti ti-layout-grid me-1"></i> Generate Web UI (Controller + Views)
                            </span>
                        </label>
                    </div>
                    <div class="col-md-6">
                        <label class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="generate_api" 
                                   <?= $generate_api ? 'checked' : '' ?>>
                            <span class="form-check-label">
                                <i class="ti ti-api me-1"></i> Generate RESTful API Controller
                            </span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="form-footer">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="ti ti-refresh me-2"></i> Regenerate Module
                </button>
                <a href="<?= site_url('generator/modules') ?>" class="btn btn-secondary btn-lg">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('js') ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const columnsBody = document.getElementById('columnsBody');
    const columnsJson = document.getElementById('columnsJson');
    
    let selectedColumns = <?= $module['columns_config'] ?>;

    // Render columns table
    function renderColumnsTable(columns) {
        columnsBody.innerHTML = '';
        
        columns.forEach((column, index) => {
            const row = document.createElement('tr');
            
            // Skip timestamps by default
            const isTimestamp = ['created_at', 'updated_at', 'deleted_at'].includes(column.name);
            const isChecked = !isTimestamp && !column.primary ? 'checked' : '';
            const isDisabled = isTimestamp || column.primary ? 'disabled' : '';
            
            row.innerHTML = `
                <td><code>${column.name}</code></td>
                <td><span class="badge bg-blue-lt">${column.type}</span></td>
                <td>${column.nullable ? '<i class="ti ti-check text-green"></i>' : '<i class="ti ti-x text-red"></i>'}</td>
                <td>${column.default !== null ? column.default : '<span class="text-muted">NULL</span>'}</td>
                <td>${column.primary ? '<span class="badge bg-yellow">PK</span>' : '-'}</td>
                <td>
                    <label class="form-check">
                        <input class="form-check-input column-checkbox" type="checkbox" 
                               data-index="${index}" ${isChecked} ${isDisabled}>
                    </label>
                </td>
            `;
            
            columnsBody.appendChild(row);
        });

        // Add event listeners to checkboxes
        document.querySelectorAll('.column-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', updateColumnsJson);
        });

        updateColumnsJson();
    }

    // Update hidden JSON field
    function updateColumnsJson() {
        const filteredColumns = selectedColumns.filter((column, index) => {
            const checkbox = document.querySelector(`.column-checkbox[data-index="${index}"]`);
            return checkbox ? checkbox.checked : false;
        });
        
        columnsJson.value = JSON.stringify(filteredColumns);
    }

    // Initial render
    renderColumnsTable(selectedColumns);

    // Validate form before submit
    document.getElementById('updateForm').addEventListener('submit', function(e) {
        if (!columnsJson.value || columnsJson.value === '[]') {
            e.preventDefault();
            alert('Please select at least one column for the form');
            return false;
        }
    });
});
</script>
<?= $this->endSection() ?>
