<?php

namespace App\Service;

use App\Repository\UserParentRepository;
use Firebase\JWT\JWT;
use Exception;
use Dompdf\Options;
use Dompdf\Dompdf;

class UserParentService
{
    private UserParentRepository $userParentRepository;
    private string $secretKey = "b304029283e37042858444a7064d7c6b"; 

    public function __construct(UserParentRepository $userParentRepository)
    {
        $this->userParentRepository = $userParentRepository;
    }

    public function login(string $whatsapp, string $password): string
    {
        $user = $this->userParentRepository->findByWhatsApp($whatsapp);

        if ($user == null || !password_verify($password, $user->password)) {
            throw new Exception("Nomor WhatsApp atau kata sandi salah.");
        }

        $payload = [
            'iss' => 'sdn-sukamulya-ppdb',
            'iat' => time(),
            'exp' => time() + (60 * 60 * 24),
            'uid' => $user->id,
            'nama' => $user->nama_siswa,
            'role' => 'parent'
        ];

        return JWT::encode($payload, $this->secretKey, 'HS256');
    }

    public function createAccount(string $whatsapp, string $password, string $namaSiswa): void
    {
        $user = $this->userParentRepository->findByWhatsApp($whatsapp);

        if ($user !== null) {
            throw new Exception("Nomor WhatsApp sudah terdaftar.");
        }

        $this->userParentRepository->save($whatsapp, $password, $namaSiswa);
    }

    public function getStatusPendaftaran(int $userId): object
    {
        $user = $this->userParentRepository->findById($userId);
        if (!$user) throw new Exception("Data pendaftar tidak ditemukan.");

        // A. Cek Kelengkapan Formulir (Logic dari isFormulirLengkap)
        $isFormLengkap = (
            $user->nama_siswa && $user->nik_siswa && $user->tempat_lahir_siswa && $user->tanggal_lahir_siswa && $user->agama_siswa &&
            $user->nama_bapak && $user->pendidikan_bapak && $user->pekerjaan_bapak && $user->penghasilan_bapak &&
            $user->nama_ibu && $user->pendidikan_ibu && $user->pekerjaan_ibu && $user->penghasilan_ibu &&
            $user->alamat_lengkap && $user->rt && $user->rw && $user->kecamatan && $user->kode_pos && $user->tinggal_bersama
        );

        // B. Cek Kelengkapan Berkas (Logic dari getStatusBerkas)
        $isBerkasLengkap = (
            $user->file_akte_kelahiran &&
            $user->file_kk &&
            $user->file_pas_foto &&
            $user->file_ktp_orang_tua
        );

        // Tahap 1: Formulir
        if (!$isFormLengkap) {
            return (object) [
                'tahap' => 'Isi Formulir',
                'status' => 'Formulir Belum Lengkap',
                'deskripsi' => 'Silakan lengkapi data identitas siswa dan data orang tua/wali pada menu Data Calon Siswa.'
            ];
        }

        // Tahap 2: Berkas
        if (!$isBerkasLengkap) {
            return (object) [
                'tahap' => 'Unggah Berkas',
                'status' => 'Unggah Berkas',
                'deskripsi' => 'Data formulir sudah lengkap. Silakan unggah dokumen persyaratan pada menu Unggah Dokumen.'
            ];
        }

        // Tahap 3: Verifikasi
        if ($user->status_verifikasi === 'Pending') {
            return (object) [
                'tahap' => 'Verifikasi',
                'status' => 'Menunggu Verifikasi',
                'deskripsi' => 'Tim admin sedang memeriksa kelengkapan berkas Ananda. Mohon cek secara berkala.'
            ];
        }

        // Tahap 4: Hasil Seleksi
        if ($user->status_verifikasi === 'Verified') {
            return (object) [
                'tahap' => 'Hasil Seleksi',
                'status' => 'Terverifikasi & Diterima',
                'deskripsi' => 'Selamat! Ananda telah dinyatakan lolos seleksi dan diterima di SDN Suka Mulya.'
            ];
        }

        return (object) [
            'tahap' => 'Hasil Seleksi',
            'status' => 'Ditolak',
            'deskripsi' => 'Maaf, berkas pendaftaran Ananda belum dapat kami terima. Silakan hubungi admin.'
        ];
    }

    // app/Service/UserParentService.php

    public function getStudentSummary(int $userId): object
    {
        $user = $this->userParentRepository->findById($userId);
        if (!$user) throw new Exception("Data siswa tidak ditemukan.");

        // Logika penomoran pendaftaran (Mockup sesuai desain PPDB-2025-001)
        $registrationId = "PPDB-2025-" . str_pad($user->id, 3, '0', STR_PAD_LEFT);

        return (object) [
            'registration_id' => $registrationId,
            'nama_lengkap' => $user->nama_siswa ?? '-',
            'nisn' => $user->nik_siswa ?? '-',
            'jenis_kelamin' => $user->jenis_kelamin ?? '-',
            'sekolah_asal' => $user->sekolah_asal ?? '-',
            'jalur' => $user->jalur_pendaftaran ?? '-',
            'foto' => $user->file_pas_foto ?? '/assets/images/placeholder-avatar.png',
            'is_verified' => ($user->status_verifikasi !== 'Pending')
        ];
    }

    public function getFormDataStage1(int $userId): ?object
    {
        $user = $this->userParentRepository->findById($userId);
        if (!$user) return null;

        return (object) [
            'nama_siswa' => $user->nama_siswa ?? "",
            'nik_siswa' => $user->nik_siswa ?? "",
            'tempat_lahir_siswa' => $user->tempat_lahir_siswa ?? "",
            'tanggal_lahir_siswa' => $user->tanggal_lahir_siswa ?? "",
            'agama_siswa' => $user->agama_siswa ?? "",
            'jenis_kelamin' => $user->jenis_kelamin ?? "",
        ];
    }

    public function getFormDataStage2(int $userId): ?object
    {
        $user = $this->userParentRepository->findById($userId);
        if (!$user) return null;

        return (object) [
            'alamat_lengkap' => $user->alamat_lengkap ?? "",
            'rt' => $user->rt ?? "", // Terpisah
            'rw' => $user->rw ?? "", // Terpisah
            'kecamatan' => $user->kecamatan ?? "",
            'kode_pos' => $user->kode_pos ?? "",
            'tinggal_bersama' => $user->tinggal_bersama ?? ""
        ];
    }

    public function updateStage1(int $userId, array $request): void
    {
        // 1. Cari data user yang ada
        $user = $this->userParentRepository->findById($userId);
        if (!$user) {
            throw new Exception("Data pendaftar tidak ditemukan.");
        }

        // 2. Map data dari form ke properti objek UserParent
        $user->nama_siswa = $request['nama_siswa'] ?? $user->nama_siswa;
        $user->nik_siswa = $request['nik_siswa'] ?? $user->nik_siswa;
        $user->jenis_kelamin = $request['jenis_kelamin'] ?? $user->jenis_kelamin;
        $user->tempat_lahir_siswa = $request['tempat_lahir_siswa'] ?? $user->tempat_lahir_siswa;
        $user->tanggal_lahir_siswa = !empty($request['tanggal_lahir_siswa']) ? $request['tanggal_lahir_siswa'] : null;
        $user->agama_siswa = $request['agama_siswa'] ?? $user->agama_siswa;

        // 3. Panggil fungsi update di repository
        $this->userParentRepository->updateStage1($user);
    }

    public function updateStage2(int $userId, array $request): void
    {
        $user = $this->userParentRepository->findById($userId);
        if (!$user) {
            throw new \Exception("Data tidak ditemukan.");
        }

        // Mapping data alamat secara langsung dari request
        $user->alamat_lengkap = $request['alamat_lengkap'] ?? $user->alamat_lengkap;
        $user->rt = $request['rt'] ?? $user->rt; // Terpisah
        $user->rw = $request['rw'] ?? $user->rw; // Terpisah
        $user->kecamatan = $request['kecamatan'] ?? $user->kecamatan;
        $user->kode_pos = $request['kode_pos'] ?? $user->kode_pos;
        $user->tinggal_bersama = $request['tinggal_bersama'] ?? $user->tinggal_bersama;

        // Simpan perubahan ke repository
        $this->userParentRepository->updateStage2($user);
    }

    public function getFormDataStage3(int $userId): ?object
    {
        $user = $this->userParentRepository->findById($userId);
        if (!$user) return null;

        return (object) [
            // Data Ibu
            'nama_ibu' => $user->nama_ibu ?? "",
            'tanggal_lahir_ibu' => $user->tanggal_lahir_ibu ?? "",
            'pendidikan_ibu' => $user->pendidikan_ibu ?? "",
            'pekerjaan_ibu' => $user->pekerjaan_ibu ?? "",
            'penghasilan_ibu' => $user->penghasilan_ibu ?? "",
            // Data Bapak
            'nama_bapak' => $user->nama_bapak ?? "",
            'tanggal_lahir_bapak' => $user->tanggal_lahir_bapak ?? "",
            'pendidikan_bapak' => $user->pendidikan_bapak ?? "",
            'pekerjaan_bapak' => $user->pekerjaan_bapak ?? "",
            'penghasilan_bapak' => $user->penghasilan_bapak ?? "",
            // Data Wali
            'nama_wali' => $user->nama_wali ?? "",
            'tanggal_lahir_wali' => $user->tanggal_lahir_wali ?? "",
            'pendidikan_wali' => $user->pendidikan_wali ?? "",
            'pekerjaan_wali' => $user->pekerjaan_wali ?? "",
            'penghasilan_wali' => $user->penghasilan_wali ?? "",
            'hubungan_wali' => $user->hubungan_wali ?? ""
        ];
    }

    public function updateStage3(int $userId, array $request): void
    {
        $user = $this->userParentRepository->findById($userId);
        if (!$user) throw new \Exception("Data pendaftar tidak ditemukan.");

        // Data Ibu
        $user->nama_ibu = !empty($request['nama_ibu']) ? $request['nama_ibu'] : null;
        $user->tanggal_lahir_ibu = !empty($request['tanggal_lahir_ibu']) ? $request['tanggal_lahir_ibu'] : null;
        $user->pendidikan_ibu = !empty($request['pendidikan_ibu']) ? $request['pendidikan_ibu'] : null;
        $user->pekerjaan_ibu = !empty($request['pekerjaan_ibu']) ? $request['pekerjaan_ibu'] : null;
        $user->penghasilan_ibu = !empty($request['penghasilan_ibu']) ? $request['penghasilan_ibu'] : null;

        // Data Bapak
        $user->nama_bapak = !empty($request['nama_bapak']) ? $request['nama_bapak'] : null;
        $user->tanggal_lahir_bapak = !empty($request['tanggal_lahir_bapak']) ? $request['tanggal_lahir_bapak'] : null;
        $user->pendidikan_bapak = !empty($request['pendidikan_bapak']) ? $request['pendidikan_bapak'] : null;
        $user->pekerjaan_bapak = !empty($request['pekerjaan_bapak']) ? $request['pekerjaan_bapak'] : null;
        $user->penghasilan_bapak = !empty($request['penghasilan_bapak']) ? $request['penghasilan_bapak'] : null;

        // Data Wali
        $user->nama_wali = !empty($request['nama_wali']) ? $request['nama_wali'] : null;
        $user->tanggal_lahir_wali = !empty($request['tanggal_lahir_wali']) ? $request['tanggal_lahir_wali'] : null;
        $user->pendidikan_wali = !empty($request['pendidikan_wali']) ? $request['pendidikan_wali'] : null;
        $user->pekerjaan_wali = !empty($request['pekerjaan_wali']) ? $request['pekerjaan_wali'] : null;
        $user->penghasilan_wali = !empty($request['penghasilan_wali']) ? $request['penghasilan_wali'] : null;
        $user->hubungan_wali = !empty($request['hubungan_wali']) ? $request['hubungan_wali'] : null;

        $this->userParentRepository->updateStage3($user);
    }

    public function getFormDataStage4(int $userId): ?object
    {
        $user = $this->userParentRepository->findById($userId);
        if (!$user) return null;

        return (object) [
            'sekolah_asal' => $user->sekolah_asal ?? "",
            'tahun_lulus_asal' => $user->tahun_lulus_asal ?? "",
            'alamat_sekolah_asal' => $user->alamat_sekolah_asal ?? "",
            'jalur_pendaftaran' => $user->jalur_pendaftaran ?? ""
        ];
    }

    public function updateStage4(int $userId, array $request): void
    {
        $user = $this->userParentRepository->findById($userId);
        if (!$user) {
            throw new Exception("Data pendaftar tidak ditemukan.");
        }

        // Mapping data dari request ke model property
        $user->sekolah_asal = !empty($request['sekolah_asal']) ? $request['sekolah_asal'] : null;
        $user->tahun_lulus_asal = !empty($request['tahun_lulus_asal']) ? $request['tahun_lulus_asal'] : null;
        $user->alamat_sekolah_asal = !empty($request['alamat_sekolah_asal']) ? $request['alamat_sekolah_asal'] : null;
        $user->jalur_pendaftaran = !empty($request['jalur_pendaftaran']) ? $request['jalur_pendaftaran'] : null;

        $this->userParentRepository->updateStage4($user);
    }

    public function getDocument(int $userId): ?object
    {
        $user = $this->userParentRepository->findById($userId);
        if (!$user) return null;

        return (object) [
            'file_akte_kelahiran' => $user->file_akte_kelahiran ?? "",
            'file_kk' => $user->file_kk ?? "",
            'file_pas_foto' => $user->file_pas_foto ?? "",
            'file_ktp_orang_tua' => $user->file_ktp_orang_tua ?? ""
        ];
    }

    /**
     * Memproses file upload dan update database
     */
    public function updateDocument(int $userId, array $files): void
    {
        $user = $this->userParentRepository->findById($userId);
        if (!$user) throw new Exception("Data pendaftar tidak ditemukan.");

        $uploadDir = __DIR__ . '/../../public/uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $fields = ['file_akte_kelahiran', 'file_kk', 'file_pas_foto', 'file_ktp_orang_tua'];

        foreach ($fields as $field) {
            if (isset($files[$field]) && $files[$field]['error'] === UPLOAD_ERR_OK) {
                $file = $files[$field];
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                
                // Nama File: DOC-ID-FIELD-TIME.EXT
                $newFileName = "DOC-" . $userId . "-" . $field . "-" . time() . "." . $ext;
                
                if (move_uploaded_file($file['tmp_name'], $uploadDir . $newFileName)) {
                    $user->$field = $newFileName;
                }
            }
        }

        $this->userParentRepository->updateDocument($user);
    }

    public function getRegistrationResultStatus(int $userId): object
    {
        $user = $this->userParentRepository->findById($userId);
        if (!$user) throw new Exception("Data pendaftar tidak ditemukan.");

        // 1. Cek Kelengkapan (Gunakan properti dari Model UserParent)
        $isFormLengkap = (
            $user->nama_siswa && $user->nik_siswa && $user->tempat_lahir_siswa && 
            $user->tanggal_lahir_siswa && $user->agama_siswa && $user->nama_bapak && 
            $user->nama_ibu && $user->alamat_lengkap && $user->rt && $user->rw && 
            $user->kecamatan && $user->kode_pos && $user->tinggal_bersama
        );

        $isBerkasLengkap = (
            $user->file_akte_kelahiran && $user->file_kk && 
            $user->file_pas_foto && $user->file_ktp_orang_tua
        );

        // 2. Logika Penentuan Status Hasil Akhir
        if (!$isFormLengkap || !$isBerkasLengkap) {
            return (object) [
                'label' => 'Data Masih Kosong',
                'view' => 'incomplete', // image_4979c2.png
                'can_print' => false
            ];
        }

        if ($user->status_verifikasi === 'Pending') {
            return (object) [
                'label' => 'Menunggu Verifikasi',
                'view' => 'pending', // image_497c6f.png
                'can_print' => false
            ];
        }

        if ($user->status_verifikasi === 'Verified') {
            return (object) [
                'label' => 'Sudah Diverifikasi Diterima',
                'view' => 'accepted', // image_497ca9.png
                'can_print' => true
            ];
        }

        // Default: Rejected
        return (object) [
            'label' => 'Sudah Diverifikasi Ditolak',
            'view' => 'rejected',
            'can_print' => false
        ];
    }

    /**
     * Logika Cetak PDF (Hanya jika status 'Verified')
     */
    public function getBuktiPendaftaran(int $userId): void
    {
        $status = $this->getRegistrationResultStatus($userId);
        if (!$status->can_print) {
            throw new Exception("Mohon maaf, bukti pendaftaran belum dapat dicetak.");
        }

        $summary = $this->getStudentSummary($userId);
        
        // Header Mockup PDF A4
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="Bukti_'.$summary->registration_id.'.pdf"');
        echo "DOKUMEN PDF A4: BUKTI PENDAFTARAN {$summary->registration_id}"; 
        exit();
    }

    public function generatePdfProof(int $userId): void
    {
        // 1. Validasi apakah pendaftar berhak mencetak (Status: Verified)
        $status = $this->getRegistrationResultStatus($userId);
        if (!$status->can_print) {
            throw new Exception("Bukti pendaftaran belum tersedia untuk dicetak.");
        }

        // 2. Ambil data lengkap siswa dan ringkasan
        $user = $this->userParentRepository->findById($userId);
        $summary = $this->getStudentSummary($userId);

        // 3. Konfigurasi Dompdf
        $options = new Options();
        $options->set('isRemoteEnabled', true); // Penting untuk memuat gambar/logo
        $options->set('defaultFont', 'Arial');
        
        $dompdf = new Dompdf($options);

        // 4. Load Template HTML (Kita kirim data $user dan $summary ke template)
        // Gunakan output buffering untuk menangkap html dari file view
        ob_start();
        require VIEW_PATH . 'Parent/Registration Proof/pdf_template.php';
        $html = ob_get_clean();

        // 5. Render ke PDF
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // 6. Output ke Browser (Download)
        $dompdf->stream("Bukti_Pendaftaran_" . $summary->registration_id . ".pdf", [
            "Attachment" => true // Langsung download
        ]);
        exit();
    }

    public function logout(): void {
    // Menghapus cookie pendaftar/orang tua
        setcookie("X-PPDB-TOKEN", "", time() - 3600, "/");
    }
}