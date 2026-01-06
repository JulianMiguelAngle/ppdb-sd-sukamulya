<?php

namespace App\Repository;

use App\Model\UserParent;
use PDO;

class UserParentRepository
{
    private PDO $connection;

    public function __construct(PDO $connection)
    {
        $this->connection = $connection;
    }

    public function findByWhatsApp(string $whatsapp): ?UserParent
    {
        $statement = $this->connection->prepare("SELECT * FROM parents WHERE whatsapp = ?");
        $statement->execute([$whatsapp]);

        try {
            if ($row = $statement->fetch()) {
                // $user = new UserParent();
                // $user->id = $row['id'];
                // $user->whatsapp = $row['whatsapp'];
                // $user->password = $row['password'];
                // $user->nama_siswa = $row['nama_siswa'];
                // $user->status_verifikasi = $row['status_verifikasi'];
                // return $user;
                $user = new UserParent();
            
                // Teknik "Hydration": Mengisi semua properti model secara otomatis
                foreach ($row as $key => $value) {
                    if (property_exists($user, $key)) {
                        $user->$key = $value;
                    }
                }
                return $user;
            } else {
                return null;
            }
        } finally {
            $statement->closeCursor();
        }
    }

    public function findById(int $id): ?UserParent
    {
        $statement = $this->connection->prepare("SELECT * FROM parents WHERE id = ?");
        $statement->execute([$id]);

        try {
            if ($row = $statement->fetch(PDO::FETCH_ASSOC)) {
                $user = new UserParent();
                foreach ($row as $key => $value) {
                    if (property_exists($user, $key)) {
                        $user->$key = $value;
                    }
                }
                return $user;
            }
            return null;
        } finally {
            $statement->closeCursor();
        }
    }

    public function save(string $whatsapp, string $password, string $namaSiswa): void
    {
        try {
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

            $statement = $this->connection->prepare("INSERT INTO parents (whatsapp, password, nama_siswa, status_verifikasi) VALUES (?, ?, ?, 'pending')");
            $statement->execute([$whatsapp, $hashedPassword, $namaSiswa]);

        } finally {
            $statement->closeCursor();
        }
        
    }

    public function updateStage1(UserParent $user): void
    {
        try {
            $statement = $this->connection->prepare("UPDATE parents SET 
                nama_siswa = ?, 
                nik_siswa = ?, 
                jenis_kelamin = ?, 
                tempat_lahir_siswa = ?, 
                tanggal_lahir_siswa = ?, 
                agama_siswa = ?,
                updated_at = NOW()
                WHERE id = ?");

            $result = $statement->execute([
                $user->nama_siswa,
                $user->nik_siswa,
                $user->jenis_kelamin,
                $user->tempat_lahir_siswa,
                $user->tanggal_lahir_siswa,
                $user->agama_siswa,
                $user->id
            ]);

            if (!$result) {
                // Jika execute mengembalikan false, catat error pdo
                error_log("Gagal Update: " . print_r($statement->errorInfo(), true));
            }
        } catch (\PDOException $e) {
            error_log("Database Error: " . $e->getMessage());
            throw $e;
        }
    }

    public function updateStage2(UserParent $user): void
    {
        $statement = $this->connection->prepare("UPDATE parents SET 
            alamat_lengkap = ?, 
            rt = ?, 
            rw = ?, 
            kecamatan = ?, 
            kode_pos = ?, 
            tinggal_bersama = ?,
            updated_at = NOW()
            WHERE id = ?");

        $statement->execute([
            $user->alamat_lengkap,
            $user->rt,
            $user->rw,
            $user->kecamatan,
            $user->kode_pos,
            $user->tinggal_bersama,
            $user->id
        ]);
    }

    public function updateStage3(UserParent $user): void
    {
        $statement = $this->connection->prepare("UPDATE parents SET 
            nama_ibu = ?, tanggal_lahir_ibu = ?, pendidikan_ibu = ?, pekerjaan_ibu = ?, penghasilan_ibu = ?,
            nama_bapak = ?, tanggal_lahir_bapak = ?, pendidikan_bapak = ?, pekerjaan_bapak = ?, penghasilan_bapak = ?,
            nama_wali = ?, tanggal_lahir_wali = ?, pendidikan_wali = ?, pekerjaan_wali = ?, penghasilan_wali = ?, hubungan_wali = ?,
            updated_at = NOW()
            WHERE id = ?");

        $statement->execute([
            $user->nama_ibu, $user->tanggal_lahir_ibu, $user->pendidikan_ibu, $user->pekerjaan_ibu, $user->penghasilan_ibu,
            $user->nama_bapak, $user->tanggal_lahir_bapak, $user->pendidikan_bapak, $user->pekerjaan_bapak, $user->penghasilan_bapak,
            $user->nama_wali, $user->tanggal_lahir_wali, $user->pendidikan_wali, $user->pekerjaan_wali, $user->penghasilan_wali, $user->hubungan_wali,
            $user->id
        ]);
    }

    public function updateStage4(UserParent $user): void
    {
        try {
            $statement = $this->connection->prepare("UPDATE parents SET 
                sekolah_asal = ?, 
                tahun_lulus_asal = ?, 
                alamat_sekolah_asal = ?, 
                jalur_pendaftaran = ?,
                updated_at = NOW()
                WHERE id = ?");

            $statement->execute([
                $user->sekolah_asal,
                $user->tahun_lulus_asal,
                $user->alamat_sekolah_asal,
                $user->jalur_pendaftaran,
                $user->id
            ]);
        } catch (\PDOException $e) {
            error_log("Database Error Stage 4: " . $e->getMessage());
            throw $e;
        }
    }

    public function updateDocument(UserParent $user): void
    {
        $statement = $this->connection->prepare("UPDATE parents SET 
            file_akte_kelahiran = ?, 
            file_kk = ?, 
            file_pas_foto = ?, 
            file_ktp_orang_tua = ?,
            updated_at = NOW()
            WHERE id = ?");

        $statement->execute([
            $user->file_akte_kelahiran,
            $user->file_kk,
            $user->file_pas_foto,
            $user->file_ktp_orang_tua,
            $user->id
        ]);
    }

    public function countByCondition(string $whereClause = "", array $params = []): int
    {
        $sql = "SELECT COUNT(*) FROM parents";
        if (!empty($whereClause)) {
            $sql .= " WHERE " . $whereClause;
        }

        $statement = $this->connection->prepare($sql);
        $statement->execute($params);
        return (int) $statement->fetchColumn();
    }

    
    public function findAllWithFilter(string $whereClause, array $params): array
    {
        $sql = "SELECT id, nama_siswa as nama, nik_siswa as nik, jalur_pendaftaran as jalur, 
                status_verifikasi as verifikasi, 
                file_akte_kelahiran, file_kk, file_pas_foto
                FROM parents";
        
        if (!empty($whereClause)) {
            $sql .= " WHERE " . $whereClause;
        }

        $statement = $this->connection->prepare($sql);
        $statement->execute($params);

        $results = $statement->fetchAll(PDO::FETCH_ASSOC);

        // Map data tambahan (seperti status berkas) untuk kebutuhan view
        foreach ($results as &$row) {
            $isComplete = ($row['file_akte_kelahiran'] && $row['file_kk'] && $row['file_pas_foto']);
            $row['berkas'] = $isComplete ? 'Sudah Lengkap' : 'Belum Lengkap';
        }

        return $results;
    }

    public function updateVerificationStatus(int $userId, string $status): void
    {
        $statement = $this->connection->prepare("UPDATE parents SET status_verifikasi = ?, updated_at = NOW() WHERE id = ?");
        $statement->execute([$status, $userId]);
    }
}