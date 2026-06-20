<?= $this->extend('App\Modules\Generator\Views\layout\main') ?>

<?= $this->section('title') ?>Create Module<?= $this->endSection() ?>

<?= $this->section('page-header') ?>
<div class="row align-items-center">
    <div class="col">
        <h2 class="page-title">Create New Module</h2>
        <div class="page-subtitle">
            Pilih tabel database untuk di-generate menjadi modul CRUD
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
        <form action="<?= site_url('generator/modules/store') ?>" method="POST" id="generateForm">
            <?= csrf_field() ?>
            
            <div class="row">
                <!-- Step 1: Pilih Tabel -->
                <div class="col-lg-6">
                    <div class="mb-3">
                        <label class="form-label required">Select Database Table</label>
                        <select class="form-select form-select-lg" name="table_name" id="tableSelect" required>
                            <option value="">-- Choose Table --</option>
                            <?php foreach ($tables as $table): ?>
                                <option value="<?= esc($table) ?>"><?= esc($table) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">Pilih tabel yang ingin di-generate menjadi modul CRUD</small>
                    </div>
                </div>

                <!-- Step 2: Nama Modul -->
                <div class="col-lg-6">
                    <div class="mb-3">
                        <label class="form-label required">Module Name</label>
                        <input type="text" class="form-control form-control-lg" name="module_name" id="moduleName" 
                               placeholder="e.g., users, products" required pattern="[a-z_]+" 
                               title="Use lowercase letters and underscores only">
                        <small class="text-muted">Gunakan snake_case (huruf kecil dan underscore)</small>
                    </div>
                </div>
            </div>

            <!-- Step 3: Preview Kolom -->
            <div class="mb-4" id="columnsPreview" style="display: none;">
                <label class="form-label">Table Columns Preview</label>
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
                <input type="hidden" name="columns" id="columnsJson">
            </div>

            <!-- Step 4: Options -->
            <div class="mb-4">
                <label class="form-label">Generation Options</label>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="generate_web" checked>
                            <span class="form-check-label">
                                <i class="ti ti-layout-grid me-1"></i> Generate Web UI (Controller + Views)
                            </span>
                        </label>
                    </div>
                    <div class="col-md-6">
                        <label class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="generate_api" checked>
                            <span class="form-check-label">
                                <i class="ti ti-api me-1"></i> Generate RESTful API Controller
                            </span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="form-footer">
                <button type="submit" class="btn btn-primary btn-lg" id="generateBtn" disabled>
                    <i class="ti ti-code me-2"></i> Generate Module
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
    const tableSelect = document.getElementById('tableSelect');
    const moduleName = document.getElementById('moduleName');
    const columnsPreview = document.getElementById('columnsPreview');
    const columnsBody = document.getElementById('columnsBody');
    const columnsJson = document.getElementById('columnsJson');
    const generateBtn = document.getElementById('generateBtn');
    
    let selectedColumns = [];

    // Auto-generate module name from table name
    tableSelect.addEventListener('change', function() {
        const tableName = this.value;
        if (tableName) {
            moduleName.value = tableName;
            loadColumns(tableName);
        } else {
            columnsPreview.style.display = 'none';
            generateBtn.disabled = true;
        }
    });

    // Load columns via AJAX
    function loadColumns(tableName) {
        fetch('<?= site_url('generator/modules/get-table-columns') ?>?table=' + encodeURIComponent(tableName))
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    selectedColumns = data.columns;
                    renderColumnsTable(data.columns);
                    columnsPreview.style.display = 'block';
                    generateBtn.disabled = false;
                } else {
                    alert('Error loading columns: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to load columns');
            });
    }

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

    // Validate form before submit
    document.getElementById('generateForm').addEventListener('submit', function(e) {
        if (!columnsJson.value || columnsJson.value === '[]') {
            e.preventDefault();
            alert('Please select at least one column for the form');
            return false;
        }
    });
});
</script>
<?= $this->endSection() ?>
