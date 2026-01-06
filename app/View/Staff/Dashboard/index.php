<?php 
use App\View\Components\Sidebar;

require VIEW_PATH . 'header.php';
?>

<div class="bg-primary-50 min-h-screen p-[24px] flex gap-[24px] font-plus-jakarta-sans">
    <?php Sidebar::render('staff', 'staff/dashboard'); ?>

    <div class="flex-1 p-[32px] bg-custom-neutral-base border-2 border-custom-neutral-100 rounded-[16px] flex flex-col gap-[36px] overflow-y-auto h-full">
        
        <div class="pb-[24px] flex flex-col gap-[24px] border-b-2 border-b-custom-neutral-100">
            <h1 class="text-h2-large font-semibold text-custom-neutral-950 leading-tight">
                Dashboard Pemantauan PPDB
            </h1>
            <p class="text-body-medium text-custom-neutral-800">
                Selamat bekerja, <?= $username ?>. Pantau statistik pendaftaran dan kelola proses seleksi siswa baru secara real-time.
            </p>
        </div>

        <div class="flex flex-wrap gap-[36px]">
            
            <div class="flex flex-col gap-[36px] w-full lg:w-[450px]">
                
                <div class="p-[24px] flex flex-col gap-[32px] bg-custom-neutral-base rounded-[12px] shadow-md">
                    <div class="flex flex-col gap-[16px]">
                        <h3 class="font-semibold text-custom-neutral-700 text-h3-large">Total Pendaftar:</h3>
                        <div class="flex items-center gap-[16px]">
                            <div class="p-[12px] rounded-[4px] bg-orange-50 flex items-center">
                                <i class="fa-solid fa-users text-orange-500 text-[24px] w-[24px] h-[24px] flex items-center justify-center"></i>
                            </div>
                            <span class="text-h2-large font-semibold text-custom-neutral-500">
                                <?= $stats->total_pendaftar ?>
                            </span>
                        </div>
                    </div>
                    <p class="text-body-medium text-custom-neutral-700 font-regular">
                        Jumlah seluruh calon siswa yang telah terdaftar di dalam sistem.
                    </p>
                </div>

                <div class="p-[24px] flex flex-col gap-[32px] bg-custom-neutral-base rounded-[12px] shadow-md">
                    <div class="flex flex-col gap-[16px]">
                        <h3 class="font-semibold text-custom-neutral-700 text-h3-large">Total Terverifikasi:</h3>
                        <div class="flex items-center gap-[16px]">
                            <div class="p-[12px] rounded-[4px] bg-blue-50 flex items-center">
                                <i class="fa-solid fa-file-circle-check text-blue-500 text-[24px] w-[24px] h-[24px] flex items-center justify-center"></i>
                            </div>
                            <span class="text-h2-large font-semibold text-custom-neutral-500">
                                <?= $stats->total_terverifikasi ?>
                            </span>
                        </div>
                    </div>
                    <p class="text-body-medium text-custom-neutral-700 font-regular">
                        Berkas pendaftar yang sudah divalidasi dan dinyatakan benar.
                    </p>
                </div>

                <div class="p-[24px] flex flex-col gap-[32px] bg-custom-neutral-base rounded-[12px] shadow-md">
                    <div class="flex flex-col gap-[16px]">
                        <h3 class="font-semibold text-custom-neutral-700 text-h3-large">Berkas Belum Lengkap:</h3>
                        <div class="flex items-center gap-[16px]">
                            <div class="p-[12px] rounded-[4px] bg-yellow-50 flex items-center">
                                <i class="fa-solid fa-file-circle-exclamation text-yellow-500 text-[24px] w-[24px] h-[24px] flex items-center justify-center"></i>
                            </div>
                            <span class="text-h2-large font-semibold text-custom-neutral-500">
                                <?= $stats->berkas_belum_lengkap ?>
                            </span>
                        </div>
                    </div>
                    <p class="text-body-medium text-custom-neutral-700 font-regular">
                        Pendaftar yang masih perlu mengunggah ulang atau melengkapi dokumen.
                    </p>
                </div>
            </div>

            <div class="flex flex-col gap-[36px] w-full lg:w-[450px]">
                
                <div class="p-[24px] flex flex-col gap-[32px] bg-custom-neutral-base rounded-[12px] shadow-md">
                    <div class="flex flex-col gap-[16px]">
                        <h3 class="font-semibold text-custom-neutral-700 text-h3-large">Siswa Diterima:</h3>
                        <div class="flex items-center gap-[16px]">
                            <div class="p-[12px] rounded-[4px] bg-green-50 flex items-center">
                                <i class="fa-solid fa-user-check text-green-500 text-[24px] w-[24px] h-[24px] flex items-center justify-center"></i>
                            </div>
                            <span class="text-h2-large font-semibold text-custom-neutral-500">
                                <?= $stats->siswa_diterima ?>
                            </span>
                        </div>
                    </div>
                    <p class="text-body-medium text-custom-neutral-700 font-regular">
                        Calon siswa yang dinyatakan lolos seleksi tahap akhir.
                    </p>
                </div>

                <div class="p-[24px] flex flex-col gap-[32px] bg-custom-neutral rounded-[12px] shadow-md">
                    <div class="flex flex-col gap-[16px]">
                        <h3 class="font-semibold text-custom-neutral-700 text-h3-large">Pendaftaran Ditolak:</h3>
                        <div class="flex items-center gap-[16px]">
                            <div class="p-[12px] rounded-[4px] bg-red-50 flex items-center">
                                <i class="fa-solid fa-user-xmark text-red-500 text-[24px] w-[24px] h-[24px] flex items-center justify-center"></i>
                            </div>
                            <span class="text-h2-large font-semibold text-custom-neutral-500">
                                <?= $stats->pendaftaran_ditolak ?>
                            </span>
                        </div>
                    </div>
                    <p class="text-body-medium text-custom-neutral-700 font-regular">
                        Pendaftar yang tidak memenuhi kriteria atau kuota sekolah.
                    </p>
                </div>
            </div>

        </div>
    </div>
</div>

<?php require VIEW_PATH . 'footer.php'; ?>