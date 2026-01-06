<?php 
// Mengasumsikan data $user dikirim dari Controller melalui payload JWT
use App\Model\UserParent;
use App\View\Components\RadioButton;
use App\View\Components\Sidebar;
use App\View\Components\Button;
use App\View\Components\UploadFile;
use App\View\Components\DateTime;

require VIEW_PATH . 'header.php';

// $user = new UserParent();

// $regStatus = $user->getStatusPendaftaran();
// $currentStage = $user->getTahapPendaftaran();
?>

<div class="bg-primary-50 min-h-screen p-[24px] flex gap-[24px] font-plus-jakarta-sans">
    <?php Sidebar::render('parent', 'unggah-dokumen'); ?>

    <div class="flex-1 p-[32px] bg-custom-neutral-base border-2 border-custom-neutral-100 rounded-[16px] flex flex-col gap-[36px] overflow-y-auto h-full">
        
        <div class="pb-[24px] flex flex-col gap-[24px] border-b-2 border-b-custom-neutral-100">
            <h1 class="text-h2-large font-semibold text-custom-neutral-950 leading-tight">
                Lengkapi Data Calon Siswa
            </h1>
            <p class="text-body-medium text-custom-neutral-800">
                Mohon isi setiap kolom formulir di bawah ini dengan data yang benar sesuai dengan Akta Kelahiran dan Kartu Keluarga (KK).
            </p>
        </div>

        <div class="flex flex-col gap-[36px] py-[48px] px-[36px] bg-custom-neutral-base shadow-sm rounded-[16px] border border-custom-neutral-100">

            <form action="/unggah-dokumen" method="POST" enctype="multipart/form-data" class="flex flex-col gap-[36px]">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-[24px]">
                    <?php 
                        UploadFile::render(
                            label: "Akte Kelahiran Calon Siswa", 
                            name: "file_akte_kelahiran",
                            state: $documents->file_akte_kelahiran ? 'filled' : 'active',
                            placeholder: $documents->file_akte_kelahiran ?: "JPG, .PNG, atau .PDF (Maksimal 2MB per file).",
                            required: true
                        );

                        UploadFile::render(
                            label: "Kartu Keluarga / KK", 
                            name: "file_kk",
                            state: $documents->file_kk ? 'filled' : 'active',
                            placeholder: $documents->file_kk ?: "JPG, .PNG, atau .PDF (Maksimal 2MB per file).",
                            required: true
                        );

                        UploadFile::render(
                            label: "Pas Foto Calon Siswa", 
                            name: "file_pas_foto",
                            state: $documents->file_pas_foto ? 'filled' : 'active',
                            placeholder: $documents->file_pas_foto ?: "JPG, .PNG, atau .PDF (Maksimal 2MB per file).",
                            note: "Foto terbaru dengan latar belakang merah atau biru (Rasio 3x4).",
                            required: true
                        );

                        UploadFile::render(
                            label: "KTP Orang Tua / Wali", 
                            name: "file_ktp_orang_tua",
                            state: $documents->file_ktp_orang_tua ? 'filled' : 'active',
                            placeholder: $documents->file_ktp_orang_tua ?: "JPG, .PNG, atau .PDF (Maksimal 2MB per file).",
                            note: "Foto KTP asli dari Ayah, Ibu, atau Wali pendaftar.",
                            required: false
                        );
                    ?>
                </div>

                <div class="flex gap-[24px] pt-[24px] border-t-2 border-t-custom-neutral-50 items-center">
                    <?php 
                        Button::render(text: "Lanjutkan ke Konfirmasi", variant: "primary", size: "large", type: "submit", name: "navigasi", value: "bukti-pendaftaran");
                        Button::render(text: "Simpan & Lanjutkan Nanti", variant: "secondary", size: "large", type: "submit", name: "navigasi", value: "home");
                    ?>
                </div>
            </form>
        </div>

    </div>
</div>

<?php require VIEW_PATH . 'footer.php'; ?>