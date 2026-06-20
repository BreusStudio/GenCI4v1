<?php

namespace App\Modules\Generator\Controllers;

use App\Controllers\BaseController;
use App\Modules\Generator\Models\GeneratedModuleModel;
use App\Modules\Generator\Models\GeneratorMenuModel;
use App\Modules\Generator\Services\GeneratorService;
use CodeIgniter\Database\BaseConnection;
use Config\Database;

/**
 * Controller untuk mengelola modul yang di-generate.
 */
class ModulesController extends BaseController
{
    protected GeneratedModuleModel $moduleModel;
    protected GeneratorMenuModel $menuModel;
    protected BaseConnection $db;
    protected GeneratorService $generatorService;

    public function __construct()
    {
        $this->moduleModel      = new GeneratedModuleModel();
        $this->menuModel        = new GeneratorMenuModel();
        $this->db               = Database::connect();
        $this->generatorService = new GeneratorService();
    }

    /**
     * Daftar semua modul yang sudah di-generate.
     */
    public function index()
    {
        $modules = $this->moduleModel->orderBy('created_at', 'DESC')->findAll();

        $data = [
            'modules' => $modules,
        ];

        return view('App\Modules\Generator\Views\modules\index', $data);
    }

    /**
     * Form untuk membuat modul baru.
     */
    public function create()
    {
        // Ambil daftar tabel dari database
        $tables = $this->db->listTables();
        
        // Filter tabel sistem
        $tables = array_filter($tables, function($table) {
            return !in_array($table, ['migrations', 'generated_modules', 'generator_menus']);
        });

        $data = [
            'tables'          => $tables,
            'module_name'     => '',
            'selected_table'  => '',
            'columns'         => [],
            'generate_api'    => true,
            'generate_web'    => true,
        ];

        return view('App\Modules\Generator\Views\modules\create', $data);
    }

    /**
     * Proses generate modul.
     */
    public function store()
    {
        if ($this->request->getMethod() !== 'post') {
            return redirect()->back()->with('error', 'Method not allowed');
        }

        // Validasi input
        $validation = \Config\Services::validation();
        $validation->setRules([
            'table_name'   => 'required|alpha_dash',
            'module_name'  => 'required|alpha_dash',
            'columns'      => 'required',
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $tableName   = $this->request->getPost('table_name');
        $moduleName  = $this->request->getPost('module_name');
        $columns     = json_decode($this->request->getPost('columns'), true);
        $generateApi = $this->request->getPost('generate_api') === 'on';
        $generateWeb = $this->request->getPost('generate_web') === 'on';

        // Cek apakah modul sudah ada
        if ($this->moduleModel->isModuleExists($moduleName)) {
            return redirect()->back()->with('error', 'Modul dengan nama "' . $moduleName . '" sudah ada.');
        }

        try {
            // Generate modul menggunakan service
            $result = $this->generatorService->generateModule([
                'table_name'   => $tableName,
                'module_name'  => $moduleName,
                'columns'      => $columns,
                'generate_api' => $generateApi,
                'generate_web' => $generateWeb,
            ]);

            if (!$result['success']) {
                throw new \Exception($result['message']);
            }

            // Simpan metadata modul ke database
            $this->moduleModel->insert([
                'module_name'       => $moduleName,
                'table_name'        => $tableName,
                'controller_name'   => ucfirst($moduleName) . 'Controller',
                'model_name'        => ucfirst($moduleName) . 'Model',
                'has_api'           => $generateApi ? 1 : 0,
                'has_web'           => $generateWeb ? 1 : 0,
                'columns_config'    => json_encode($columns),
            ]);

            // Simpan menu untuk modul ini
            $moduleId = $this->moduleModel->getInsertID();
            $this->menuModel->insert([
                'module_id'  => $moduleId,
                'menu_label' => ucwords(str_replace('_', ' ', $moduleName)),
                'menu_icon'  => 'ti ti-folder',
                'menu_route' => $moduleName . '/index',
                'sort_order' => $this->menuModel->countAllResults() + 1,
                'is_active'  => 1,
            ]);

            return redirect()->to('/generator/modules')->with('success', 'Modul "' . $moduleName . '" berhasil di-generate!');

        } catch (\Exception $e) {
            log_message('error', '[Generator] ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    /**
     * Form untuk edit modul (regenerate dengan penyesuaian).
     */
    public function edit(string $moduleName)
    {
        $module = $this->moduleModel->getModuleWithConfig($moduleName);

        if (!$module) {
            return redirect()->to('/generator/modules')->with('error', 'Modul tidak ditemukan.');
        }

        $data = [
            'module'         => $module,
            'generate_api'   => (bool) $module['has_api'],
            'generate_web'   => (bool) $module['has_web'],
        ];

        return view('App\Modules\Generator\Views\modules\edit', $data);
    }

    /**
     * Update/regenerate modul.
     */
    public function update(string $moduleName)
    {
        if ($this->request->getMethod() !== 'post') {
            return redirect()->back()->with('error', 'Method not allowed');
        }

        $module = $this->moduleModel->getModuleWithConfig($moduleName);

        if (!$module) {
            return redirect()->to('/generator/modules')->with('error', 'Modul tidak ditemukan.');
        }

        // Validasi input
        $validation = \Config\Services::validation();
        $validation->setRules([
            'columns' => 'required',
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $columns     = json_decode($this->request->getPost('columns'), true);
        $generateApi = $this->request->getPost('generate_api') === 'on';
        $generateWeb = $this->request->getPost('generate_web') === 'on';

        try {
            // Regenerate modul
            $result = $this->generatorService->generateModule([
                'table_name'   => $module['table_name'],
                'module_name'  => $moduleName,
                'columns'      => $columns,
                'generate_api' => $generateApi,
                'generate_web' => $generateWeb,
                'is_update'    => true,
            ]);

            if (!$result['success']) {
                throw new \Exception($result['message']);
            }

            // Update metadata
            $this->moduleModel->update($module['id'], [
                'has_api'        => $generateApi ? 1 : 0,
                'has_web'        => $generateWeb ? 1 : 0,
                'columns_config' => json_encode($columns),
            ]);

            return redirect()->to('/generator/modules')->with('success', 'Modul "' . $moduleName . '" berhasil di-update!');

        } catch (\Exception $e) {
            log_message('error', '[Generator Update] ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    /**
     * Hapus modul.
     */
    public function delete(string $moduleName)
    {
        if ($this->request->getMethod() !== 'post') {
            return redirect()->back()->with('error', 'Method not allowed');
        }

        $module = $this->moduleModel->getModuleWithConfig($moduleName);

        if (!$module) {
            return redirect()->to('/generator/modules')->with('error', 'Modul tidak ditemukan.');
        }

        try {
            // Hapus file-file modul
            $result = $this->generatorService->deleteModule($moduleName);

            if (!$result['success']) {
                throw new \Exception($result['message']);
            }

            // Hapus menu terkait
            $this->menuModel->deleteByModuleId($module['id']);

            // Hapus metadata dari database
            $this->moduleModel->delete($module['id']);

            return redirect()->to('/generator/modules')->with('success', 'Modul "' . $moduleName . '" berhasil dihapus!');

        } catch (\Exception $e) {
            log_message('error', '[Generator Delete] ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    /**
     * Endpoint AJAX untuk mendapatkan kolom dari tabel.
     */
    public function getTableColumns()
    {
        $tableName = $this->request->getGet('table');

        if (!$tableName) {
            return $this->response->setJSON(['success' => false, 'message' => 'Table name required']);
        }

        try {
            $columns = $this->db->getFieldData($tableName);
            
            $columnData = [];
            foreach ($columns as $column) {
                $columnData[] = [
                    'name'       => $column->name,
                    'type'       => $column->type,
                    'max_length' => $column->max_length,
                    'nullable'   => $column->nullable,
                    'default'    => $column->default,
                    'primary'    => $column->primary_key,
                ];
            }

            return $this->response->setJSON([
                'success' => true,
                'columns' => $columnData,
            ]);

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => $e->getMessage(),
            ]);
        }
    }
}
