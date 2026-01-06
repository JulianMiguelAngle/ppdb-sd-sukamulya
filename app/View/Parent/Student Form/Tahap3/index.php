<?php 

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

            <p>
                <?= $error ?? "" ?>
            </p>
        </div>

        <div class="flex flex-col gap-[36px] py-[48px] px-[36px] bg-custom-neutral-base shadow-sm rounded-[16px] border border-custom-neutral-100 max-w-[500px]">
       
            <div class="flex gap-[12px]">
                <div class="flex-1 h-[10px] rounded-full bg-primary-500"></div>
                <div class="flex-1 h-[10px] rounded-full bg-primary-500"></div>
                <div class="flex-1 h-[10px] rounded-full bg-primary-500"></div>
                <div class="flex-1 h-[10px] rounded-full bg-custom-neutral-100"></div>
            </div>

            <div class="flex flex-col gap-[16px]">
                <h2 class="text-label-large font-semibold text-custom-neutral-800">
                    Tahap 3: Data Orang Tua atau Wali
                </h2>
                <p class="text-body-medium text-custom-neutral-600">
                    Masukkan informasi kontak ayah, ibu, atau wali yang dapat kami hubungi sewaktu-waktu.
                </p>
            </div>

            <form action="/data-calon-siswa/tahap-3" method="POST" class="flex flex-col gap-[24px]">
                <div class="flex flex-col gap-[24px]">
                    <div class="flex justify-between items-center border-b-2 border-custom-neutral-50 pb-[12px]">
                        <span class="text-label-medium font-bold text-custom-neutral-800 uppercase tracking-wide">Data Ibu:</span>
                        <i class="fa-solid fa-minus text-custom-neutral-400"></i>
                    </div>

                    <?php 
                        Input::render(label: "Nama Lengkap Ibu", name: "nama_ibu", placeholder: "Contoh: Munarmin", value: $formStage3->nama_ibu);
                        
                        DateTime::render(label: "Tanggal Lahir Ibu", name: "tanggal_lahir_ibu", value: $formStage3->tanggal_lahir_ibu);

                        RadioButton::render(
                            label: "Pendidikan Terakhir Ibu", 
                            name: "pendidikan_ibu", 
                            options: ['SD' => 'SD', 'SMP' => 'SMP', 'SMA' => 'SMA', 'D3' => 'D3', 'S1' => 'S1', 'S2' => 'S2', 'S3' => 'S3', 'Tidak Sekolah' => 'Tidak Sekolah'],
                            selectedValue: $formStage3->pendidikan_ibu
                        );

                        RadioButton::render(
                            label: "Pekerjaan Utama Ibu", 
                            name: "pekerjaan_ibu", 
                            options: ['PNS' => 'PNS', 'TNI/Polri' => 'TNI/Polri', 'Karyawan Swasta' => 'Karyawan Swasta', 'Wiraswasta' => 'Wiraswasta', 'Buruh' => 'Buruh', 'Tidak Bekerja' => 'Tidak Bekerja'],
                            selectedValue: $formStage3->pekerjaan_ibu
                        );

                        RadioButton::render(
                            label: "Penghasilan Bulanan Ibu", 
                            name: "penghasilan_ibu", 
                            options: ['< 1 Juta' => '< 1 Juta', '1-3 Juta' => '1-3 Juta', '3-5 Juta' => '3-5 Juta', '> 5 Juta' => '> 5 Juta', 'Tidak Bekerja' => 'Tidak Bekerja'],
                            selectedValue: $formStage3->penghasilan_ibu
                        );
                    ?>
                </div>

                <div class="flex flex-col gap-[24px]">
                    <div class="flex justify-between items-center border-b-2 border-custom-neutral-50 pb-[12px]">
                        <span class="text-label-medium font-bold text-custom-neutral-800 uppercase tracking-wide">Data Bapak:</span>
                        <i class="fa-solid fa-minus text-custom-neutral-400"></i>
                    </div>

                    <?php 
                        Input::render(label: "Nama Lengkap Bapak", name: "nama_bapak", placeholder: "Contoh: Munarmin", value: $formStage3->nama_bapak);
                        
                        DateTime::render(label: "Tanggal Lahir Bapak", name: "tanggal_lahir_bapak", value: $formStage3->tanggal_lahir_bapak);

                        RadioButton::render(
                            label: "Pendidikan Terakhir Bapak", 
                            name: "pendidikan_bapak", 
                            options: ['SD' => 'SD', 'SMP' => 'SMP', 'SMA' => 'SMA', 'D3' => 'D3', 'S1' => 'S1', 'S2' => 'S2', 'S3' => 'S3', 'Tidak Sekolah' => 'Tidak Sekolah'],
                            selectedValue: $formStage3->pendidikan_bapak
                        );

                        RadioButton::render(
                            label: "Pekerjaan Utama Bapak", 
                            name: "pekerjaan_bapak", 
                            options: ['PNS' => 'PNS', 'TNI/Polri' => 'TNI/Polri', 'Karyawan Swasta' => 'Karyawan Swasta', 'Wiraswasta' => 'Wiraswasta', 'Buruh' => 'Buruh', 'Tidak Bekerja' => 'Tidak Bekerja'],
                            selectedValue: $formStage3->pekerjaan_bapak
                        );

                        RadioButton::render(
                            label: "Penghasilan Bulanan Bapak", 
                            name: "penghasilan_bapak", 
                            options: ['< 1 Juta' => '< 1 Juta', '1-3 Juta' => '1-3 Juta', '3-5 Juta' => '3-5 Juta', '> 5 Juta' => '> 5 Juta', 'Tidak Bekerja' => 'Tidak Bekerja'],
                            selectedValue: $formStage3->penghasilan_bapak
                        );
                    ?>
                </div>

                <div class="flex flex-col gap-[24px]">
                    <div class="flex justify-between items-center border-b-2 border-custom-neutral-50 pb-[12px]">
                        <span class="text-label-medium font-bold text-custom-neutral-800 uppercase tracking-wide">Data Wali:</span>
                        <i class="fa-solid fa-minus text-custom-neutral-400"></i>
                    </div>

                    <?php 
                        Input::render(label: "Nama Lengkap Wali", name: "nama_wali", placeholder: "Contoh: Munarmin", value: $formStage3->nama_wali);
                        
                        DateTime::render(label: "Tanggal Lahir Wali", name: "tanggal_lahir_wali", value: $formStage3->tanggal_lahir_wali);

                        RadioButton::render(
                            label: "Pendidikan Terakhir Wali", 
                            name: "pendidikan_wali", 
                            options: ['SD' => 'SD', 'SMP' => 'SMP', 'SMA' => 'SMA', 'D3' => 'D3', 'S1' => 'S1', 'S2' => 'S2', 'S3' => 'S3', 'Tidak Sekolah' => 'Tidak Sekolah'],
                            selectedValue: $formStage3->pendidikan_wali
                        );

                        RadioButton::render(
                            label: "Pekerjaan Utama Wali", 
                            name: "pekerjaan_wali", 
                            options: ['PNS' => 'PNS', 'TNI/Polri' => 'TNI/Polri', 'Karyawan Swasta' => 'Karyawan Swasta', 'Wiraswasta' => 'Wiraswasta', 'Buruh' => 'Buruh', 'Tidak Bekerja' => 'Tidak Bekerja'],
                            selectedValue: $formStage3->pekerjaan_wali
                        );

                        RadioButton::render(
                            label: "Penghasilan Bulanan Wali", 
                            name: "penghasilan_wali", 
                            options: ['< 1 Juta' => '< 1 Juta', '1-3 Juta' => '1-3 Juta', '3-5 Juta' => '3-5 Juta', '> 5 Juta' => '> 5 Juta', 'Tidak Bekerja' => 'Tidak Bekerja'],
                            selectedValue: $formStage3->penghasilan_wali
                        );

                        RadioButton::render(
                            label: "Hubungan dengan Siswa/i.", 
                            name: "hubungan_wali", 
                            options: ['Kakek' => 'Kakek', 'Nenek' => 'Nenek', 'Paman' => 'Paman', 'Bibi' => 'Bibi'],
                            selectedValue: $formStage3->hubungan_wali
                        );
                    ?>
                </div>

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
                            type: "submit",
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