<?php

namespace App\Modules\Generator\Config;

use CodeIgniter\Config\BaseConfig;

class GeneratorConfig extends BaseConfig
{
    /**
     * Apakah generator diaktifkan?
     * Set false untuk menonaktifkan akses ke generator (Kill Switch).
     */
    public bool $enabled = true;

    /**
     * Environment yang diizinkan untuk mengakses generator.
     * Default: 'development' saja demi keamanan.
     * Isi array dengan environment yang diinginkan, misal: ['development', 'staging']
     */
    public array $allowedEnvironments = ['development'];

    /**
     * Role user yang diizinkan mengakses generator.
     * Default: 'super_admin'.
     */
    public array $allowedRoles = ['super_admin'];

    /**
     * Daftar IP yang diizinkan mengakses generator (opsional).
     * Kosongkan untuk mengizinkan semua IP (tetap dibatasi oleh role & environment).
     * Contoh: ['127.0.0.1', '::1', '192.168.1.100']
     */
    public array $allowedIPs = [];

    /**
     * Nama tabel untuk menyimpan metadata modul yang di-generate.
     */
    public string $modulesTable = 'generated_modules';

    /**
     * Nama tabel untuk menyimpan konfigurasi menu sidebar.
     */
    public string $menuTable = 'generator_menus';

    /**
     * Path direktori untuk menyimpan modul yang di-generate.
     * Relatif terhadap root aplikasi (app/).
     */
    public string $generatedModulesPath = APPPATH . 'Modules/';

    /**
     * Template engine yang digunakan (misal: 'simple', 'advanced').
     * Bisa dikembangkan nanti untuk memilih gaya kode.
     */
    public string $templateEngine = 'simple';

    /**
     * Apakah fitur API RESTful otomatis diaktifkan saat generate?
     */
    public bool $generateApiByDefault = true;

    /**
     * Apakah fitur UI Web otomatis diaktifkan saat generate?
     */
    public bool $generateWebByDefault = true;
}
