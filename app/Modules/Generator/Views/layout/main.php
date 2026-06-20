<!doctype html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge"/>
    <title><?= $this->renderSection('title') ? $this->renderSection('title') . ' - ' : '' ?>CRUD Generator</title>
    
    <!-- Tabler UI CSS (CDN for efficiency, can be downloaded locally) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta20/dist/css/tabler.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    
    <!-- Custom CSS for Generator -->
    <style>
        .generator-sidebar { background-color: #f8f9fa; }
        .generator-card { transition: transform 0.2s; }
        .generator-card:hover { transform: translateY(-2px); }
    </style>
    
    <?= $this->renderSection('css') ?>
</head>

<body>
    <div class="page">
        <!-- Sidebar -->
        <aside class="navbar navbar-vertical navbar-expand-lg generator-sidebar">
            <div class="container-fluid">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-menu">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <h1 class="navbar-brand navbar-brand-autodark">
                    <a href="<?= site_url('generator/dashboard') ?>" class="d-flex align-items-center">
                        <i class="ti ti-code fs-2 me-2 text-primary"></i>
                        <span class="fw-bold">Generator</span>
                    </a>
                </h1>
                
                <div class="collapse navbar-collapse" id="sidebar-menu">
                    <ul class="navbar-nav pt-lg-3">
                        <li class="nav-item">
                            <a class="nav-link <?= uri_string() === 'generator/dashboard' ? 'active' : '' ?>" href="<?= site_url('generator/dashboard') ?>">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <i class="ti ti-dashboard"></i>
                                </span>
                                <span class="nav-link-title">Dashboard</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= uri_string() === 'generator/modules' ? 'active' : '' ?>" href="<?= site_url('generator/modules') ?>">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <i class="ti ti-packages"></i>
                                </span>
                                <span class="nav-link-title">Manage Modules</span>
                            </a>
                        </li>
                        <li class="nav-item mt-3">
                            <div class="nav-label">Settings</div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= site_url('generator/settings') ?>">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <i class="ti ti-settings"></i>
                                </span>
                                <span class="nav-link-title">Configuration</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-danger" href="#" onclick="confirmDisable()">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <i class="ti ti-power"></i>
                                </span>
                                <span class="nav-link-title">Disable Generator</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="page-wrapper">
            <!-- Page Header -->
            <header class="navbar navbar-expand-md d-print-none">
                <div class="container-fluid">
                    <div class="navbar-nav flex-row order-md-last">
                        <div class="nav-item dropdown">
                            <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown">
                                <span class="avatar avatar-sm bg-primary text-white">
                                    <i class="ti ti-user"></i>
                                </span>
                                <div class="d-none d-xl-block ps-2">
                                    <div>Super Admin</div>
                                    <div class="mt-1 small text-muted">Developer</div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Body -->
            <div class="page-body">
                <div class="container-fluid">
                    <div class="page-header d-print-none">
                        <?= $this->renderSection('page-header') ?>
                    </div>
                </div>
                
                <div class="container-fluid">
                    <?= $this->renderSection('content') ?>
                </div>
            </div>

            <!-- Footer -->
            <footer class="footer footer-transparent d-print-none">
                <div class="container-fluid">
                    <div class="row text-center align-items-center flex-row-reverse">
                        <div class="col-lg-auto ms-lg-auto">
                            <ul class="list-inline list-inline-dots mb-0">
                                <li class="list-inline-item">
                                    <span class="text-muted">v1.0.0 Enterprise</span>
                                </li>
                            </ul>
                        </div>
                        <div class="col-12 col-lg-auto mt-3 mt-lg-0">
                            <ul class="list-inline list-inline-dots mb-0">
                                <li class="list-inline-item">
                                    &copy; <?= date('Y') ?> CRUD Generator. All rights reserved.
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <!-- Tabler UI JS -->
    <script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta20/dist/js/tabler.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        function confirmDisable() {
            Swal.fire({
                title: 'Disable Generator?',
                text: "Ini akan menonaktifkan akses ke generator. Anda dapat mengaktifkannya kembali melalui config file.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, Disable it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Redirect ke controller settings untuk disable
                    window.location.href = '<?= site_url('generator/settings/disable') ?>';
                }
            });
        }
    </script>
    
    <?= $this->renderSection('js') ?>
</body>
</html>
