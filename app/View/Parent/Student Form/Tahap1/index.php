<?php 
// Mengasumsikan data $user dikirim dari Controller melalui payload JWT
use App\Model\UserParent;
use App\View\Components\RadioButton;
use App\View\Components\Sidebar;
use App\View\Components\Button;
use App\View\Components\Input;
use App\View\Components\DateTime;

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
                <div class="flex-1 h-[10px] rounded-full bg-primary-500"></div> <div class="flex-1 h-[10px] rounded-full bg-custom-neutral-100"></div>
                <div class="flex-1 h-[10px] rounded-full bg-custom-neutral-100"></div>
                <div class="flex-1 h-[10px] rounded-full bg-custom-neutral-100"></div>
            </div>

            <div class="flex flex-col gap-[16px]">
                <h2 class="text-label-large font-semibold text-custom-neutral-800">
                    Tahap 1: Data Calon Siswa
                </h2>
                <p class="text-body-medium text-custom-neutral-600">
                    Lengkapi informasi identitas ananda sesuai dengan akta kelahiran dan kartu keluarga yang sah.
                </p>
            </div>

            <form action="/data-calon-siswa/tahap-1" method="POST" class="flex flex-col gap-[24px]">
            
                <?php 
                    Input::render(
                        label: "Nama Lengkap Siswa", 
                        name: "nama_siswa", 
                        placeholder: "Contoh: Aulia Azahra", 
                        value: $formStage1->nama_siswa
                    ); 

                    Input::render(
                        label: "NIK Siswa", 
                        name: "nik_siswa", 
                        placeholder: "16 Digit Nomor Induk Kependudukan", 
                        value: $formStage1->nik_siswa
                    );
                ?>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-[24px]">
                    <?php 
                        Input::render(
                            label: "Tempat Lahir", 
                            name: "tempat_lahir_siswa", 
                            placeholder: "Contoh: Jakarta", 
                            value: $formStage1->tempat_lahir_siswa
                        ); 

                        // Menggunakan komponen khusus Tanggal Lahir
                        DateTime::render(
                            label: "Tanggal Lahir", 
                            name: "tanggal_lahir_siswa", 
                            value: $formStage1->tanggal_lahir_siswa
                        );
                    ?>
                </div>

                <?php 
                    // Menggunakan komponen Radio untuk Jenis Kelamin
                    RadioButton::render(
                        label: "Jenis Kelamin", 
                        name: "jenis_kelamin", 
                        options: [
                            'Laki-laki' => 'Laki-laki',
                            'Perempuan' => 'Perempuan'
                        ],
                        selectedValue: $formStage1->jenis_kelamin
                    );

                    RadioButton::render(
                        label: "Agama", 
                        name: "agama_siswa", 
                        options: [
                            'Islam' => 'Islam',
                            'Kristen' => 'Kristen',
                            'Katolik' => 'Katolik',
                            'Hindu' => 'Hindu',
                            'Buddha' => 'Buddha'
                        ],
                        selectedValue: $formStage1->agama_siswa
                    );
                ?>

                <div class="flex gap-[24px] pt-[24px] border-t-2 border-t-custom-neutral-50 items-center">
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
                            text: "Simpan & Lanjutkan Nanti",
                            variant: "secondary",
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