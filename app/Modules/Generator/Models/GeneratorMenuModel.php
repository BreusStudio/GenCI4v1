<?php

namespace App\Modules\Generator\Models;

use CodeIgniter\Model;

class GeneratorMenuModel extends Model
{
    protected $table            = 'generator_menus';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'module_id',
        'menu_label',
        'menu_icon',
        'menu_route',
        'parent_id',
        'sort_order',
        'is_active',
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Ambil semua menu aktif yang terurut berdasarkan sort_order.
     * Bisa difilter berdasarkan module_id jika perlu.
     */
    public function getActiveMenus(?int $moduleId = null): array
    {
        $builder = $this->where('is_active', 1)->orderBy('sort_order', 'ASC');
        
        if ($moduleId !== null) {
            $builder->where('module_id', $moduleId);
        }

        return $builder->findAll();
    }

    /**
     * Hapus menu berdasarkan module_id (digunakan saat modul dihapus).
     */
    public function deleteByModuleId(int $moduleId): bool
    {
        return $this->where('module_id', $moduleId)->delete() !== false;
    }
}
