<?php

namespace App\Modules\Generator\Controllers;

use App\Controllers\BaseController;
use App\Modules\Generator\Models\GeneratedModuleModel;

/**
 * Controller untuk Dashboard Generator.
 */
class DashboardController extends BaseController
{
    protected GeneratedModuleModel $moduleModel;

    public function __construct()
    {
        $this->moduleModel = new GeneratedModuleModel();
    }

    /**
     * Tampilkan dashboard utama.
     */
    public function index()
    {
        // Statistik modul
        $totalModules = $this->moduleModel->countAllResults();
        $modulesWithApi = $this->moduleModel->where('has_api', 1)->countAllResults();
        $modulesWithWeb = $this->moduleModel->where('has_web', 1)->countAllResults();

        // Daftar modul terbaru
        $recentModules = $this->moduleModel
            ->orderBy('created_at', 'DESC')
            ->findAll(5);

        $data = [
            'total_modules'      => $totalModules,
            'modules_with_api'   => $modulesWithApi,
            'modules_with_web'   => $modulesWithWeb,
            'recent_modules'     => $recentModules,
        ];

        return view('App\Modules\Generator\Views\dashboard\index', $data);
    }
}
