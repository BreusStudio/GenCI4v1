<?php

namespace App\Modules\Generator\Controllers;

use App\Controllers\BaseController;
use App\Modules\Generator\Config\GeneratorConfig;

/**
 * Controller untuk pengaturan generator (disable/enable/uninstall).
 */
class SettingsController extends BaseController
{
    protected GeneratorConfig $config;

    public function __construct()
    {
        $this->config = new GeneratorConfig();
    }

    /**
     * Tampilkan halaman settings.
     */
    public function index()
    {
        $data = [
            'is_enabled' => $this->config->enabled,
            'environment' => ENVIRONMENT,
            'allowed_environments' => $this->config->allowedEnvironments,
            'allowed_roles' => $this->config->allowedRoles,
        ];

        return view('App\Modules\Generator\Views\settings\index', $data);
    }

    /**
     * Disable generator (Kill Switch).
     */
    public function disable()
    {
        if ($this->request->getMethod() !== 'post') {
            return redirect()->back()->with('error', 'Method not allowed');
        }

        // Update file config secara programatis
        $configPath = APPPATH . 'Modules/Generator/Config/GeneratorConfig.php';
        
        if (!file_exists($configPath)) {
            return redirect()->back()->with('error', 'Config file not found');
        }

        $content = file_get_contents($configPath);
        
        // Ganti nilai enabled menjadi false
        $content = preg_replace('/public bool \$enabled = true;/', 'public bool $enabled = false;', $content);
        
        if (file_put_contents($configPath, $content) !== false) {
            log_message('info', '[Generator] Disabled by user: ' . session()->get('user_id', 'unknown'));
            return redirect()->to('/generator/setup')->with('success', 'Generator berhasil dinonaktifkan. Akses ditolak hingga diaktifkan kembali.');
        }

        return redirect()->back()->with('error', 'Gagal menonaktifkan generator. Periksa izin file.');
    }

    /**
     * Enable generator.
     */
    public function enable()
    {
        if ($this->request->getMethod() !== 'post') {
            return redirect()->back()->with('error', 'Method not allowed');
        }

        $configPath = APPPATH . 'Modules/Generator/Config/GeneratorConfig.php';
        
        if (!file_exists($configPath)) {
            return redirect()->back()->with('error', 'Config file not found');
        }

        $content = file_get_contents($configPath);
        $content = preg_replace('/public bool \$enabled = false;/', 'public bool $enabled = true;', $content);
        
        if (file_put_contents($configPath, $content) !== false) {
            log_message('info', '[Generator] Enabled by user: ' . session()->get('user_id', 'unknown'));
            return redirect()->to('/generator/dashboard')->with('success', 'Generator berhasil diaktifkan.');
        }

        return redirect()->back()->with('error', 'Gagal mengaktifkan generator.');
    }

    /**
     * Uninstall generator (hapus semua file dan tabel).
     * PERINGATAN: Ini akan menghapus semua modul yang telah di-generate juga!
     */
    public function uninstall()
    {
        if ($this->request->getMethod() !== 'post') {
            return redirect()->back()->with('error', 'Method not allowed');
        }

        // Konfirmasi tambahan diperlukan di view
        $confirm = $this->request->getPost('confirm_uninstall');
        
        if ($confirm !== 'YES_UNINSTALL_GENERATOR') {
            return redirect()->back()->with('error', 'Konfirmasi uninstall tidak valid.');
        }

        try {
            $db = \Config\Database::connect();
            $forge = \Config\Database::forge();

            // 1. Hapus tabel generator
            if ($db->tableExists('generated_modules')) {
                $forge->dropTable('generated_modules');
            }
            if ($db->tableExists('generator_menus')) {
                $forge->dropTable('generator_menus');
            }

            // 2. Hapus direktori modul generator
            $generatorDir = APPPATH . 'Modules/Generator';
            if (is_dir($generatorDir)) {
                $this->deleteDirectory($generatorDir);
            }

            // 3. Hapus routes dari konfigurasi (manual instruction needed)
            // User perlu menghapus baris register di Routes.php secara manual

            log_message('critical', '[Generator] Uninstalled by user: ' . session()->get('user_id', 'unknown'));

            return redirect()->to('/')->with('success', 'Generator berhasil di-uninstall. Jangan lupa hapus referensi routes di app/Config/Routes.php');

        } catch (\Exception $e) {
            log_message('error', '[Generator Uninstall] ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal uninstall: ' . $e->getMessage());
        }
    }

    /**
     * Helper: Hapus direktori rekursif.
     */
    private function deleteDirectory(string $dir): void
    {
        if (!is_dir($dir)) {
            return;
        }

        $files = array_diff(scandir($dir), ['.', '..']);
        foreach ($files as $file) {
            $path = $dir . '/' . $file;
            is_dir($path) ? $this->deleteDirectory($path) : unlink($path);
        }
        rmdir($dir);
    }
}
