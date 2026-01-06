<?php 
use App\View\Components\Sidebar;
use App\View\Components\Button;

require VIEW_PATH . 'header.php';
?>

<div class="bg-primary-50 min-h-screen p-[24px] flex gap-[24px] font-plus-jakarta-sans">
    <?php Sidebar::render('parent', 'bukti-pendaftaran'); ?>

    <div class="flex-1 p-[32px] bg-custom-neutral-base border-2 border-custom-neutral-100 rounded-[16px] flex flex-col gap-[36px] overflow-y-auto h-full">
        
        <div class="pb-[24px] flex flex-col gap-[24px] border-b-2 border-b-custom-neutral-100">
            <h1 class="text-h2-large font-semibold text-custom-neutral-950 leading-tight">
                <?php if ($regStatus->view === 'incomplete'): ?>
                    Pendaftaran Belum Dapat Dicetak
                <?php elseif ($regStatus->view === 'pending'): ?>
                    Pendaftaran Berhasil Terkirim!
                <?php else: ?>
                    Pengumuman Hasil Seleksi PPDB
                <?php endif; ?>
            </h1>
            <p class="text-body-medium text-custom-neutral-800">
                <?php if ($regStatus->view === 'incomplete'): ?>
                    Ayah/Bunda, masih ada data atau dokumen yang perlu dilengkapi sebelum bukti pendaftaran dapat diterbitkan.
                <?php elseif ($regStatus->view === 'pending'): ?>
                    Terima kasih Ayah/Bunda, seluruh data dan dokumen telah kami terima. Saat ini berkas Ananda sedang dalam proses verifikasi.
                <?php elseif ($regStatus->view === 'accepted'): ?>
                    Selamat! Data Ananda telah terverifikasi. Silakan unduh atau cetak bukti ini untuk dibawa saat proses daftar ulang.
                <?php else: ?>
                    Mohon maaf, berdasarkan hasil verifikasi kriteria dan kuota yang tersedia, Ananda <?= $studentSummary->nama_lengkap ?> belum dapat kami terima tahun ini.
                <?php endif; ?>
            </p>
        </div>

        <div class="flex flex-wrap gap-[36px]">
            <div class="flex flex-col gap-[36px] w-full lg:w-[550px]">
                <div class="p-[24px] flex flex-col gap-[32px] bg-custom-neutral-base border-2 border-custom-neutral-100 rounded-[12px] shadow-sm">
                    
                    <?php if ($regStatus->view !== 'incomplete'): ?>
                    <div class="flex flex-col gap-[16px]">
                        <span class="text-label-medium text-custom-neutral-500 font-medium uppercase tracking-wider">
                            Nomor Registrasi: <?= $studentSummary->registration_id ?>
                        </span>
                        
                        <div class="flex gap-[24px] items-start">
                            <div class="w-[120px] aspect-[3/4] overflow-hidden rounded-[8px] border-2 border-custom-neutral-100 shadow-inner">
                                <img src="/uploads/<?= $studentSummary->foto ?>" alt="Foto Siswa" class="w-full h-full object-cover">
                            </div>

                            <div class="flex-1 flex flex-col gap-[12px]">
                                <?php
                                $details = [
                                    ['L' => 'Nama Lengkap', 'V' => $studentSummary->nama_lengkap],
                                    ['L' => 'NISN', 'V' => $studentSummary->nisn],
                                    ['L' => 'Jenis Kelamin', 'V' => $studentSummary->jenis_kelamin],
                                    ['L' => 'Sekolah Asal', 'V' => $studentSummary->sekolah_asal],
                                    ['L' => 'Jalur Pendaftaran', 'V' => $studentSummary->jalur],
                                ];
                                foreach ($details as $d): ?>
                                <div class="grid grid-cols-[140px_10px_1fr] gap-[8px] text-label-medium text-custom-neutral-700 font-medium">
                                    <span><?= $d['L'] ?></span>
                                    <span>:</span>
                                    <span class="text-custom-neutral-900"><?= $d['V'] ?></span>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    <?php else: ?>
                        <div class="flex flex-col items-center py-[40px] text-center gap-[16px]">
                            <div class="w-[80px] h-[80px] bg-custom-neutral-50 rounded-full flex items-center justify-center">
                                <i class="fa-solid fa-file-circle-exclamation text-[32px] text-custom-neutral-300"></i>
                            </div>
                            <p class="text-body-medium text-custom-neutral-500">Selesaikan pengisian formulir dan unggah berkas untuk melihat bukti pendaftaran.</p>
                        </div>
                    <?php endif; ?>

                    <div class="flex gap-[16px] pt-[24px] border-t border-custom-neutral-100">
                        <?php if ($regStatus->view === 'accepted'): ?>
                            <?php Button::render("Cetak Bukti Pendaftaran", "primary", "medium", action: "window.open('/download-bukti', '_blank')"); ?>
                            <?php Button::render("Kembali ke Beranda", "secondary", "medium", action: "window.location.href='/beranda'"); ?>
                        
                        <?php elseif ($regStatus->view === 'rejected'): ?>
                            <?php Button::render("Kembali ke Beranda", "primary", "medium", action: "window.location.href='/beranda'"); ?>
                            <?php Button::render("Hubungi Bantuan / Panitia", "secondary", "medium", action: "window.location.href='https://wa.me/yournumber'"); ?>
                        
                        <?php elseif ($regStatus->view === 'pending'): ?>
                            <?php Button::render("Kembali ke Beranda", "secondary", "medium", action: "window.location.href='/beranda'"); ?>
                        
                        <?php else: ?>
                            <?php Button::render("Lengkapi Data Sekarang", "primary", "medium", action: "window.location.href='/data-calon-siswa/tahap-1'"); ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="flex flex-col gap-[36px] w-full lg:w-[400px]">
                <div class="p-[24px] border-2 border-custom-neutral-100 rounded-[12px] bg-white shadow-sm flex flex-col gap-[16px]">
                    <h3 class="font-semibold text-custom-neutral-700 text-label-large">Informasi Daftar Ulang</h3>
                    <p class="text-body-small text-custom-neutral-600 leading-relaxed">
                        Jika Ananda dinyatakan **Diterima**, Ayah/Bunda wajib membawa cetakan bukti pendaftaran ini beserta dokumen asli ke gedung SD Suka Mulya pada jadwal yang ditentukan.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require VIEW_PATH . 'footer.php'; ?>