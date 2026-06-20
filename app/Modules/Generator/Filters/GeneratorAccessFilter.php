<?php

namespace App\Modules\Generator\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;
use Config\Services;
use App\Modules\Generator\Config\GeneratorConfig;

/**
 * Filter untuk membatasi akses ke Generator CRUD.
 * Hanya bisa diakses jika:
 * 1. Generator diaktifkan (enabled = true)
 * 2. Environment sesuai yang diizinkan
 * 3. User memiliki role yang diizinkan (super_admin)
 * 4. IP address sesuai whitelist (jika diatur)
 */
class GeneratorAccessFilter implements FilterInterface
{
    /**
     * Memeriksa apakah request diizinkan sebelum diproses.
     *
     * @param RequestInterface $request
     * @param array|null       $arguments
     *
     * @return void|RedirectResponse
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $config = new GeneratorConfig();

        // 1. Cek Kill Switch
        if (!$config->enabled) {
            // Jika production, kembalikan 404 agar tidak terdeteksi
            if (ENVIRONMENT === 'production') {
                return Services::response()->setStatusCode(404)->setBody('Not Found');
            }
            // Jika development, tampilkan pesan jelas
            return redirect()->to('/')->with('error', 'CRUD Generator sedang dinonaktifkan oleh administrator.');
        }

        // 2. Cek Environment
        if (!in_array(ENVIRONMENT, $config->allowedEnvironments, true)) {
            if (ENVIRONMENT === 'production') {
                return Services::response()->setStatusCode(404)->setBody('Not Found');
            }
            return redirect()->to('/')->with('error', 'CRUD Generator hanya dapat diakses pada environment: ' . implode(', ', $config->allowedEnvironments));
        }

        // 3. Cek Role User (Asumsi: ada session 'user_role' atau method di model user)
        // Anda perlu menyesuaikan ini dengan sistem autentikasi Anda.
        // Contoh sederhana menggunakan session:
        $session = Services::session();
        $userRole = $session->get('user_role'); // Ganti dengan key session role Anda
        
        // Jika tidak ada session role, coba ambil dari service auth (jika ada)
        if (empty($userRole)) {
             // Fallback: asumsikan ada helper/function get_user_role()
             // Atau lempar error jika belum login
             if (!$session->has('logged_in') || !$session->get('logged_in')) {
                 return redirect()->to('/login')->with('error', 'Silakan login sebagai Super Admin untuk mengakses Generator.');
             }
             // Jika sistem auth Anda berbeda, sesuaikan logika pengambilan role di sini.
             // Untuk sekarang, kita anggap gagal jika tidak ditemukan.
             return redirect()->to('/')->with('error', 'Role user tidak terdeteksi. Pastikan sistem autentikasi berjalan.');
        }

        if (!in_array($userRole, $config->allowedRoles, true)) {
            return redirect()->to('/')->with('error', 'Akses ditolak. Hanya Super Admin yang dapat mengakses CRUD Generator.');
        }

        // 4. Cek IP Whitelist (Opsional)
        if (!empty($config->allowedIPs)) {
            $clientIP = $request->getIPAddress();
            if (!in_array($clientIP, $config->allowedIPs, true)) {
                if (ENVIRONMENT === 'production') {
                    return Services::response()->setStatusCode(404)->setBody('Not Found');
                }
                return redirect()->to('/')->with('error', 'Akses ditolak. IP Address Anda tidak terdaftar dalam whitelist generator.');
            }
        }

        // Lolos semua pemeriksaan
        return null;
    }

    /**
     * Tidak ada aksi setelah request diproses.
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}
