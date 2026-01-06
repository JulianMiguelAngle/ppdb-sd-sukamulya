<?php 

use App\View\Components\RadioButton;
use App\View\Components\Sidebar;
use App\View\Components\Button;
use App\View\Components\Input;
use App\View\Components\TextField;

require VIEW_PATH . 'header.php';

// $user = new UserParent();

// $regStatus = $user->getStatusPendaftaran();
// $currentStage = $user->getTahapPendaftaran();
?>

<div class="bg-primary-50 min-h-screen p-[24px] flex gap-[24px] font-plus-jakarta-sans">
    <?php Sidebar::render('parent', 'data-calon-siswa/tahap-1'); ?>

    <div class="flex-1 p-[32px] bg-custom-neutral-base border-2 border-custom-neutral-100 rounded-[16px] flex flex-col gap-[36px] overflow-y-auto h-full">
        
        <div class="pb-[24px] flex flex-col gap-[24px] border-b-2 border-b-custom-neutral-100">
            <h1 class="text-h2-large font-semibold text-custom-neutral-950 leading-tight">
                Lengkapi Data Calon Siswa
            </h1>
            <p class="text-body-medium text-custom-neutral-800">
                Mohon isi setiap kolom formulir di bawah ini dengan data yang benar sesuai dengan Akta Kelahiran dan Kartu Keluarga (KK).
            </p>

            <p>
                <?= $error ?? "" ?>
            </p>
        </div>

        <div class="flex flex-col gap-[36px] py-[48px] px-[36px] bg-custom-neutral-base shadow-sm rounded-[16px] border border-custom-neutral-100 max-w-[500px]">
       
            <div class="flex gap-[12px]">
                <div class="flex-1 h-[10px] rounded-full bg-primary-500"></div>
                <div class="flex-1 h-[10px] rounded-full bg-primary-500"></div>
                <div class="flex-1 h-[10px] rounded-full bg-primary-500"></div>
                <div class="flex-1 h-[10px] rounded-full bg-primary-500"></div>
            </div>

            <div class="flex flex-col gap-[16px]">
                <h2 class="text-label-large font-semibold text-custom-neutral-800">
                    Tahap 4: Riwayat Pendidikan Ananda
                </h2>
                <p class="text-body-medium text-custom-neutral-600">
                    Beri tahu kami asal sekolah (TK/PAUD) tempat Ananda belajar sebelumnya.
                </p>
            </div>

            <form action="/data-calon-siswa/tahap-4" method="POST" class="flex flex-col gap-[24px]">
                
                <?php Input::render(
                    label: "Nama Asal Sekolah (TK / PAUD)", 
                    name: "sekolah_asal", 
                    placeholder: "Contoh: Ceri Tika", 
                    value: $formStage4->sekolah_asal
                ); ?>

                <?php Input::render(
                    label: "Tahun Lulus", 
                    name: "tahun_lulus_asal", 
                    placeholder: "Contoh: 2025", 
                    value: $formStage4->tahun_lulus_asal
                ); ?>

                <?php TextField::render(
                    label: "Alamat Sekolah Asal", 
                    name: "alamat_sekolah_asal", 
                    placeholder: "Contoh: Jl. Mawar No. 15, RT 02 RW 04, Kel. Mekar Jaya, Kec. Sukadiri, Kab. Tangerang, Banten 15561", 
                    value: $formStage4->alamat_sekolah_asal
                ); ?>

                <?php RadioButton::render(
                    label: "Pilih Jalur Pendaftaran", 
                    name: "jalur_pendaftaran", 
                    options: [
                        'Zonasi' => 'Zonasi',
                        'Reguler' => 'Reguler',
                        'Afirmasi' => 'Afirmasi'
                    ],
                    selectedValue: $formStage4->jalur_pendaftaran
                ); ?>

                <div class="flex flex-wrap gap-[24px] pt-[24px] border-t-2 border-t-custom-neutral-50 items-center">
                    <?php 
                        // Simpan dan lanjut ke halaman unggah berkas
                        Button::render(
                            text: "Simpan & Lanjut ke Unggah Berkas", 
                            variant: "primary", 
                            size: "large", 
                            type: "submit",
                            name: "navigasi",
                            value: "next"
                        );

                        // Simpan dan kembali ke step 3
                        Button::render(
                            text: "Cek Tahap Sebelumnya", 
                            variant: "secondary", 
                            size: "large", 
                            type: "submit",
                            name: "navigasi",
                            value: "prev"
                        );

                        // Simpan dan kembali ke beranda
                        Button::render(
                            text: "Simpan & Lanjutkan Nanti", 
                            variant: "tertiary", 
                            size: "large", 
                            type: "submit",
                            name: "navigasi",
                            value: "home"
                        ); 
                    ?>
                </div>
            </form>
        </div>

    </div>
</div>

<?php require VIEW_PATH . 'footer.php'; ?>