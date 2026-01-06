<?php

namespace App\Middleware;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Firebase\JWT\ExpiredException;
use Exception;

class StaffAuthMiddleware
{
    // Sebaiknya gunakan secret key yang berbeda untuk staff agar lebih aman
    private string $secretKey = "8076466db927ee32ac7176c0b46695d7097a80bdbf379670";

    /**
     * Menjalankan pengecekan otentikasi khusus Staff
     */
    public function before(): void
    {
        // Menggunakan nama cookie yang berbeda (X-STAFF-TOKEN)
        $token = $_COOKIE['X-STAFF-TOKEN'] ?? null;

        if ($token == null) {
            header("Location: /staff/masuk"); // Redirect ke login staff
            exit();
        }

        try {
            $decoded = JWT::decode($token, new Key($this->secretKey, 'HS256'));

            // Menyimpan ke request dengan key berbeda agar tidak bentrok (staff_auth)
            $_REQUEST['staff_auth'] = (array) $decoded;

        } catch (ExpiredException $e) {
            // Jika token kadaluarsa
            $this->clearStaffSession();
        } catch (Exception $e) {
            // Jika token tidak valid
            $this->clearStaffSession();
        }
    }

    /**
     * Membersihkan cookie staff dan redirect ke login staff
     */
    private function clearStaffSession(): void
    {
        setcookie("X-STAFF-TOKEN", "", time() - 3600, "/");
        header("Location: /staff/masuk");
        exit();
    }
}