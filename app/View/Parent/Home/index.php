<?php 
// Mengasumsikan data $user dikirim dari Controller melalui payload JWT
use App\Model\UserParent;
use App\View\Components\Sidebar;
require VIEW_PATH . 'header.php';

// $user = new UserParent();

// $regStatus = $user->getStatusPendaftaran();
// $currentStage = $user->getTahapPendaftaran();
?>

<div class="bg-primary-50 min-h-screen p-[24px] flex gap-[24px] font-plus-jakarta-sans">
    <?php Sidebar::render('parent', 'beranda'); ?>

    <div class="flex-1 p-[32px] bg-custom-neutral-base border-2 border-custom-neutral-100 rounded-[16px] flex flex-col gap-[36px] overflow-y-auto h-full">
        
        <div class="pb-[24px] flex flex-col gap-[24px] border-b-2 border-b-custom-neutral-100">
            <h1 class="text-h2-large font-semibold text-custom-neutral-950 leading-tight">
                Halo, Ayah/Bunda <?= $authData["nama"] ?? 'Pendaftar' ?>!
            </h1>
            <p class="text-body-medium text-custom-neutral-800">
                Selamat datang di Panel PPDB.
            </p>
        </div>

        <div class="flex flex-wrap gap-[36px]">
            
            <div class="flex flex-col gap-[36px] w-full lg:w-[450px]">
                <div class="flex flex-col gap-[36px] w-full lg:w-[450px]">
    
                    <div class="p-[24px] flex flex-col gap-[32px] bg-custom-neutral-base border-2 border-custom-neutral-100 rounded-[12px] shadow-sm">
                        <div class="flex flex-col gap-[16px]">
                            <h3 class="font-semibold text-custom-neutral-700 text-h3-large">
                                Status Pendaftaran:
                            </h3>
                            <div class="text-blue-500 text-label-medium font-semibold flex items-center gap-[10px]">
                                <svg class="w-[20px] h-[20px] animate-spin" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12 4V2M12 22V20M4 12H2M22 12H20M17.657 6.343L19.071 4.929M4.929 19.071L6.343 17.657M17.657 17.657L19.071 19.071M4.929 4.929L6.343 6.343" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                </svg>
                                <span><?= $registration->status ?></span>
                            </div>
                        </div>
                        <p class="text-body-medium text-custom-neutral-700 leading-relaxed">
                            <?= $registration->deskripsi ?>
                        </p>
                    </div>

                    <div class="p-[24px] flex flex-col gap-[32px] bg-custom-neutral-base border-2 border-custom-neutral-100 rounded-[12px] shadow-sm">
                        <div class="flex flex-col gap-[16px]">
                            <h3 class="font-semibold text-custom-neutral-700 text-h3-large">
                                Ringkasan Data Calon Siswa:
                            </h3>
                            <span class="text-label-medium text-custom-neutral-500 font-medium">
                                <?= $studentSummary->registration_id ?>
                            </span>
                        </div>

                        <div class="flex gap-[16px]">
                            <div class="w-[120px] aspect-[3/4] overflow-hidden rounded-[4px] border border-custom-neutral-100 bg-custom-neutral-50">
                                <img src="/uploads/<?= $studentSummary->foto ?>" 
                                    alt="Foto Profil Siswa" 
                                    class="w-full h-full object-cover">
                            </div>

                            <div class="flex-1 flex flex-col gap-[12px]">
                                <?php
                                $rows = [
                                    ['Label' => 'Nama Lengkap', 'Value' => $studentSummary->nama_lengkap],
                                    ['Label' => 'NISN', 'Value' => $studentSummary->nisn],
                                    ['Label' => 'Jenis Kelamin', 'Value' => $studentSummary->jenis_kelamin],
                                    ['Label' => 'Sekolah Asal', 'Value' => $studentSummary->sekolah_asal],
                                    ['Label' => 'Jalur Pendaftaran', 'Value' => $studentSummary->jalur],
                                ];

                                foreach ($rows as $row):
                                ?>
                                <div class="grid grid-cols-[120px_10px_1fr] gap-[12px] text-label-medium text-custom-neutral-500 font-medium">
                                    <span><?= $row['Label'] ?></span>
                                    <span>:</span>
                                    <span><?= $row['Value'] ?></span>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="flex flex-col gap-[16px]">
                            <?php 
                                use App\View\Components\Button;

                                // Button Edit hanya muncul jika belum diverifikasi admin (image_6a6c8d.png)
                                if (!$studentSummary->is_verified) {
                                    // Menggunakan komponen Button yang sudah dibuat sebelumnya
                                    // Parameter: Label, Type (outline), Size (medium), IsSubmit (false), Link/Href
                                    Button::render(
                                        "Edit Formulir'", 
                                        "secondary", 
                                        "small", 
                                        "button", 
                                        action: "window.location.href='/data-calon-siswa/tahap-1'"
                                    ); 
                                }
                            ?>
                            <p class="text-body-medium text-custom-neutral-700">
                                Ingin mengubah data? Klik 'Edit Formulir' sebelum diverifikasi admin.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-col gap-[36px] w-full lg:w-[450px]">
                <div class="p-[24px] border-2 border-custom-neutral-100 rounded-[12px] bg-white shadow-sm">
                    <div class="flex flex-col gap-[32px]">
                        <div class="flex flex-col gap-[16px]">
                            <h3 class="font-semibold text-custom-neutral-700 text-h3-large">
                                Tahapan Pendaftaran Anda:
                            </h3>
                        
                            <div class="flex flex-col gap-[16px]">
                                <?php
                                $stages = [
                                    "Isi Formulir", 
                                    "Unggah Berkas", 
                                    "Verifikasi", 
                                    "Hasil Seleksi"
                                ];

                                foreach ($stages as $index => $stageTitle):
                                    // Logika penentuan status visual tiap tahap
                                    $isDone = false;
                                    $isCurrent = ($registration->tahap === $stageTitle);
                                    
                                    // Menentukan apakah tahap ini sudah dilewati
                                    if ($registration->tahap === "Unggah Berkas" && $index < 1) $isDone = true;
                                    if ($registration->tahap === "Verifikasi" && $index < 2) $isDone = true;
                                    if ($registration->tahap === "Hasil Seleksi" && $index < 3) $isDone = true;
                                    if ($registration->tahap === "Hasil Seleksi" && $index === 3 && $registration->tahap !== 'Pending') $isDone = true;
                                ?>
                                    <div class="flex items-center gap-[10px]">
                                        <?php if ($isDone): ?>
                                            <div class="bg-green-600 rounded-full w-[20px] h-[20px] flex items-center justify-center">
                                                <i class="fa-solid fa-check text-[10px] text-white"></i>
                                            </div>
                                        <?php elseif ($isCurrent): ?>
                                            <div class="bg-blue-600 rounded-full w-[20px] h-[20px] flex items-center justify-center animate-pulse">
                                                <i class="fa-solid fa-spinner fa-spin text-[10px] text-white"></i>
                                            </div>
                                        <?php else: ?>
                                            <div class="bg-custom-neutral-200 rounded-full w-[20px] h-[20px] flex items-center justify-center text-custom-neutral-400">
                                                <i class="fa-solid fa-lock text-[10px]"></i>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <span class="text-label-medium <?= ($isDone || $isCurrent) ? 'text-custom-neutral-900 font-medium' : 'text-custom-neutral-400 font-regular' ?>">
                                            <?= $stageTitle ?>
                                        </span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    
                        <p class="text-body-medium text-custom-neutral-700 leading-relaxed">
                            Selesaikan setiap tahapan di atas untuk mendaftarkan siswa baru di SD Suka Mulya.
                        </p>
                    </div>
                </div>

                <div class="p-[24px] border-2 border-custom-neutral-100 rounded-[12px] bg-white shadow-sm">
                    <div class="flex flex-col gap-[32px]">
                        <div class="flex flex-col gap-[16px]">
                            <h3 class="font-semibold text-custom-neutral-700 text-h3-large">
                                Butuh Bantuan?
                            </h3>
                        </div>

                        <p class="text-body-medium text-custom-neutral-700 leading-relaxed">
                            Senin - Jumat (08.00 - 14.00 WIB).
                        </p>
                    </div>
                </div>

            </div>

        </div>

    </div>
</div>

<?php require VIEW_PATH . 'footer.php'; ?>