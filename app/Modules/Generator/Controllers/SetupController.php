<?php

namespace App\Modules\Generator\Controllers;

use App\Controllers\BaseController;
use App\Modules\Generator\Config\GeneratorConfig;
use App\Modules\Generator\Models\GeneratedModuleModel;
use App\Modules\Generator\Models\GeneratorMenuModel;
use CodeIgniter\Database\BaseConnection;
use Config\Database;

/**
 * Controller untuk Setup Wizard (Halaman 1).
 * Menangani deteksi dan konfigurasi database.
 */
class SetupController extends BaseController
{
    protected GeneratedModuleModel $moduleModel;
    protected GeneratorMenuModel $menuModel;
    protected BaseConnection $db;
    protected GeneratorConfig $config;

    public function __construct()
    {
        $this->moduleModel = new GeneratedModuleModel();
        $this->menuModel   = new GeneratorMenuModel();
        $this->db          = Database::connect();
        $this->config      = new GeneratorConfig();
    }

    /**
     * Tampilkan halaman setup wizard.
     */
    public function index()
    {
        // Cek apakah tabel generator sudah ada (sudah di-migrate)
        $tableExists = $this->db->tableExists($this->config->modulesTable);

        $data = [
            'is_connected' => $tableExists,
            'db_info'      => [
                'database' => $this->db->getDatabase(),
                'hostname' => $this->db->getHostname(),
            ],
        ];

        return view('App\Modules\Generator\Views\setup\index', $data);
    }

    /**
     * Proses koneksi dan migrasi database.
     */
    public function connect()
    {
        if ($this->request->getMethod() !== 'post') {
            return redirect()->back()->with('error', 'Method not allowed');
        }

        try {
            // 1. Test koneksi dasar
            $this->db->connect();
            if (!$this->db->connID) {
                throw new \Exception('Gagal terhubung ke database. Periksa konfigurasi .env');
            }

            // 2. Cek apakah tabel sudah ada
            if ($this->db->tableExists($this->config->modulesTable)) {
                return redirect()->to('/generator/dashboard')->with('success', 'Database sudah terkonfigurasi.');
            }

            // 3. Jalankan migration secara programatis
            // Dalam CI4, kita bisa memanggil migrate via CLI atau library MigrationRunner
            $migrate = \Config\Services::migrations();
            
            // Namespace migration kita
            $namespace = 'App\Modules\Generator';
            
            // Jalankan migration terbaru untuk namespace ini
            if (!$migrate->latest([$namespace])) {
                $errors = $migrate->getError();
                throw new \Exception('Migration gagal: ' . implode(', ', $errors));
            }

            // 4. Jika sukses, redirect ke dashboard
            return redirect()->to('/generator/dashboard')->with('success', 'Database berhasil dikonfigurasi dan tabel dibuat!');

        } catch (\Exception $e) {
            log_message('error', '[Generator Setup] ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
}
