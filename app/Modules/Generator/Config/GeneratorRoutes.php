<?php

namespace App\Modules\Generator\Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Konfigurasi Routes untuk Modul Generator.
 * File ini harus di-load di app/Config/Routes.php
 */
class GeneratorRoutes extends BaseConfig
{
    /**
     * Daftarkan semua routes untuk modul generator.
     * Panggil method ini dari Routes.php utama.
     */
    public static function register(): void
    {
        $routes = \Config\Services::routes();
        
        // Group routes untuk generator dengan filter keamanan
        $routes->group('generator', ['filter' => 'generator_access'], function($routes) {
            
            // Setup Wizard (Halaman 1)
            $routes->get('setup', 'SetupController@index');
            $routes->post('setup/connect', 'SetupController@connect');
            
            // Dashboard
            $routes->get('dashboard', 'DashboardController@index');
            
            // Manage Modules
            $routes->get('modules', 'ModulesController@index');
            $routes->get('modules/create', 'ModulesController@create');
            $routes->post('modules/store', 'ModulesController@store');
            $routes->get('modules/edit/(:segment)', 'ModulesController@edit/$1');
            $routes->post('modules/update/(:segment)', 'ModulesController@update/$1');
            $routes->post('modules/delete/(:segment)', 'ModulesController@delete/$1');
            
            // AJAX Endpoint
            $routes->get('modules/get-table-columns', 'ModulesController@getTableColumns');
            
            // Settings (untuk disable/enable generator)
            $routes->get('settings', 'SettingsController@index');
            $routes->post('settings/disable', 'SettingsController@disable');
            $routes->post('settings/enable', 'SettingsController@enable');
            $routes->post('settings/uninstall', 'SettingsController@uninstall');
        });
    }
}
