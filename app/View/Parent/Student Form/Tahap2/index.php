<?php 
// Mengasumsikan data $user dikirim dari Controller melalui payload JWT
use App\Model\UserParent;
use App\View\Components\RadioButton;
use App\View\Components\Sidebar;
use App\View\Components\Button;
use App\View\Components\Input;
use App\View\Components\DateTime;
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
        </div>

        <div class="flex flex-col gap-[36px] py-[48px] px-[36px] bg-custom-neutral-base shadow-sm rounded-[16px] border border-custom-neutral-100 max-w-[500px]">
       
            <div class="flex gap-[12px]">
                <div class="flex-1 h-[10px] rounded-full bg-primary-500"></div>
                <div class="flex-1 h-[10px] rounded-full bg-primary-500"></div>
                <div class="flex-1 h-[10px] rounded-full bg-custom-neutral-100"></div>
                <div class="flex-1 h-[10px] rounded-full bg-custom-neutral-100"></div>
            </div>

            <div class="flex flex-col gap-[16px]">
                <h2 class="text-label-large font-semibold text-custom-neutral-800">
                    Tahap 2: Informasi Tempat Tinggal
                </h2>
                <p class="text-body-medium text-custom-neutral-600">
                    Pastikan alamat yang diisi benar untuk membantu kami menentukan jarak zonasi sekolah.
                </p>
            </div>

            <form action="/data-calon-siswa/tahap-2" method="POST" class="flex flex-col gap-[24px]">
            
                <?php TextField::render(
                    label: "Alamat Lengkap Rumah", 
                    name: "alamat_lengkap", 
                    placeholder: "Contoh: Jl. Mawar No. 10, RT 05 RW 02, Kelurahan Mekar Jaya, Kecamatan Sukajadi, Kota Bandung, Jawa Barat, 40152.", 
                    value: $formStage2->alamat_lengkap
                ); ?>

                <div class="grid grid-cols-2 gap-[24px]">
                    <?php 
                        // Mapping: $rt
                        Input::render(
                            label: "RT", 
                            name: "rt", 
                            placeholder: "Contoh: 001", 
                            value: $formStage2->rt
                        ); 
                        
                        // Mapping: $rw
                        Input::render(
                            label: "RW", 
                            name: "rw", 
                            placeholder: "Contoh: 018", 
                            value: $formStage2->rw
                        );
                    ?>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-[24px]">
                    <?php 
                        // Mapping: $kecamatan
                        Input::render(
                            label: "Kelurahan & Kecamatan", 
                            name: "kecamatan", 
                            placeholder: "Contoh: Kec. Sukajadi", 
                            value: $formStage2->kecamatan
                        );
                        
                        // Mapping: $kode_pos
                        Input::render(
                            label: "Kode Pos", 
                            name: "kode_pos", 
                            placeholder: "Contoh: 40152", 
                            value: $formStage2->kode_pos
                        );
                    ?>
                </div>

                <?php RadioButton::render(
                    label: "Tinggal bersama", 
                    name: "tinggal_bersama", 
                    options: [
                        'Orang Tua' => 'Orang Tua',
                        'Wali' => 'Wali',
                        'Asrama' => 'Asrama'
                    ],
                    selectedValue: $formStage2->tinggal_bersama
                ); ?>

                <div class="flex flex-wrap gap-[24px] pt-[24px] border-t-2 border-t-custom-neutral-50 items-center">
                    <?php 
                        Button::render(
                            text: "Lanjutkan", 
                            variant: "primary", 
                            size: "large", 
                            type: "submit",
                            name: "navigasi",
                            value: "next"
                        );

                        Button::render(
                            text: "Cek Tahap Sebelumnya", 
                            variant: "secondary", 
                            size: "large", 
                            name: "navigasi",
                            value: "prev"
                        );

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