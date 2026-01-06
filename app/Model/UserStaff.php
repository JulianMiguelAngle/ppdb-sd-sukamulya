<?php

namespace App\Model;

/**
 * Model untuk entitas Staff Administrasi PPDB
 */
class UserStaff
{
    // ID unik staff (Primary Key)
    public ?int $id = null;

    // Kredensial masuk staff
    public ?string $username = null;
    public ?string $password = null;

    // Pelacakan waktu
    public ?string $created_at = null;
    public ?string $updated_at = null;

    /**
     * Memetakan data dari form login staff atau data mentah array
     */
    public function mapFromArray(array $data): void
    {
        $this->id = $data['id'] ?? $this->id;
        $this->username = $data['username'] ?? $this->username;
        $this->password = $data['password'] ?? $this->password;
        $this->created_at = $data['created_at'] ?? $this->created_at;
        $this->updated_at = $data['updated_at'] ?? $this->updated_at;
    }
}