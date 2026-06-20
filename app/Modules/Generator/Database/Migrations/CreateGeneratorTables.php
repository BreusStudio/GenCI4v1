<?php

namespace App\Modules\Generator\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

/**
 * Migration untuk membuat tabel metadata modul dan menu generator.
 */
class CreateGeneratorTables extends Migration
{
    public function up()
    {
        // 1. Tabel untuk menyimpan metadata modul yang di-generate
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'module_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'unique'     => true,
                'comment'    => 'Nama modul (snake_case), misal: users, products',
            ],
            'table_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'comment'    => 'Nama tabel database asli',
            ],
            'controller_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'comment'    => 'Nama file controller yang di-generate',
            ],
            'model_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'comment'    => 'Nama file model yang di-generate',
            ],
            'has_api' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
                'comment'    => 'Flag apakah API RESTful di-generate',
            ],
            'has_web' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
                'comment'    => 'Flag apakah UI Web di-generate',
            ],
            'columns_config' => [
                'type'       => 'TEXT',
                'null'       => true,
                'comment'    => 'JSON konfigurasi kolom tabel',
            ],
            'created_at' => [
                'type'       => 'DATETIME',
                'null'       => true,
            ],
            'updated_at' => [
                'type'       => 'DATETIME',
                'null'       => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('module_name');
        $this->forge->createTable('generated_modules');

        // 2. Tabel untuk menyimpan konfigurasi menu sidebar dinamis
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'module_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'comment'    => 'FK ke generated_modules.id',
            ],
            'menu_label' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'comment'    => 'Label menu yang ditampilkan di sidebar',
            ],
            'menu_icon' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
                'comment'    => 'Icon class (misal: ti ti-users)',
            ],
            'menu_route' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'comment'    => 'Route name atau URL path',
            ],
            'parent_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'default'    => null,
                'comment'    => 'Parent menu ID untuk submenu',
            ],
            'sort_order' => [
                'type'       => 'INT',
                'constraint' => 5,
                'default'    => 0,
                'comment'    => 'Urutan menu',
            ],
            'is_active' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
                'comment'    => 'Status aktif menu',
            ],
            'created_at' => [
                'type'       => 'DATETIME',
                'null'       => true,
            ],
            'updated_at' => [
                'type'       => 'DATETIME',
                'null'       => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('module_id');
        $this->forge->addForeignKey('module_id', 'generated_modules', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('generator_menus');
    }

    public function down()
    {
        $this->forge->dropTable('generator_menus');
        $this->forge->dropTable('generated_modules');
    }
}
