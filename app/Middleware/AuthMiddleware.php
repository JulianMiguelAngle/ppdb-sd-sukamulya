<?php

namespace App\Middleware;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Exception;

class AuthMiddleware
{
    private string $secretKey = "b304029283e37042858444a7064d7c6b";

    /**
     * Menjalankan pengecekan otentikasi
     */
    public function before(): void
    {
        $token = $_COOKIE['X-PPDB-TOKEN'] ?? null;

        if ($token == null) {
            header("Location: /masuk");
            exit();
        }

        try {
            $decoded = JWT::decode($token, new Key($this->secretKey, 'HS256'));

            $_REQUEST['user_auth'] = (array) $decoded;

        } catch (Exception $e) {
            setcookie("X-PPDB-TOKEN", "", time() - 3600, "/");
            header("Location: /masuk");
            exit();
        }
    }
}