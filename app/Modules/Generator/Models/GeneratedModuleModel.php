<?php

namespace App\Modules\Generator\Models;

use CodeIgniter\Model;

class GeneratedModuleModel extends Model
{
    protected $table            = 'generated_modules';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'module_name',
        'table_name',
        'controller_name',
        'model_name',
        'has_api',
        'has_web',
        'columns_config',
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Cek apakah modul dengan nama tertentu sudah ada.
     */
    public function isModuleExists(string $moduleName): bool
    {
        return $this->where('module_name', $moduleName)->countAllResults() > 0;
    }

    /**
     * Ambil detail modul beserta konfigurasi kolomnya (decoded JSON).
     */
    public function getModuleWithConfig(string $moduleName): ?array
    {
        $module = $this->where('module_name', $moduleName)->first();
        if ($module && !empty($module['columns_config'])) {
            $module['columns_config'] = json_decode($module['columns_config'], true);
        }
        return $module;
    }
}
