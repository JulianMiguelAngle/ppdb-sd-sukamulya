<?php 
use App\View\Components\Input;
use App\View\Components\Button;

require VIEW_PATH . 'header.php';
?>

<div class="bg-primary-50 min-h-screen p-6 flex gap-[24px] font-plus-jakarta-sans">

    <div class="hidden lg:block flex-1 relative overflow-hidden rounded-[24px] bg-white shadow-sm">
        <img src="/assets/images/branding/background-masuk-staff.png" 
             alt="Visual Administrasi Staff" 
             class="w-full h-full object-cover">
    </div>

    <div class="w-full lg:max-w-[480px] p-[32px] bg-custom-neutral-base border-2 border-custom-neutral-100 rounded-[16px] flex flex-col gap-[36px] justify-center shadow-sm self-center lg:self-auto mx-auto lg:mx-0">
        
        <div class="flex justify-center lg:justify-start">
            <img src="/assets/images/logo/Logo.png" 
                 alt="Logo SDN Suka Mulya" 
                 class="h-[150px] w-[150px] object-contain">
        </div>

        <div class="flex flex-col gap-[16px]">
            <h1 class="text-h2-large font-bold text-custom-neutral-950 leading-tight">
                Panel Administrasi PPDB
            </h1>
            <p class="text-body-medium text-custom-neutral-800">
                Selamat datang kembali. Silakan masuk untuk mengelola validasi data pendaftar dan memantau progres kuota siswa.
            </p>
        </div>

        <form action="/staff/masuk" method="POST" class="flex flex-col gap-[24px]">
            <?php
                Input::render(
                    "Username", 
                    "username", 
                    "text", 
                    "Masukkan Username Staff Anda"
                ); 

                Input::render(
                    "Kata Sandi", 
                    "password", 
                    "password", 
                    "Masukkan Kata Sandi Anda"
                ); 
            ?>

            <div class="flex flex-col gap-[24px] mt-[12px]">
                <?php 
                    Button::render(
                        "Masuk ke Dashboard Staff", 
                        "primary", 
                        "large", 
                        "submit",
                        true
                    ); 
                ?>

                <div class="flex items-center gap-[16px]">
                    <div class="h-[24px] w-[24px] flex-shrink-0 text-custom-neutral-600">
                        <i class="fa-solid fa-triangle-exclamation text-[20px]"></i>
                    </div>
                    <p class="text-label-medium font-regular text-custom-neutral-600 leading-relaxed">
                        Akses Terbatas Halaman ini hanya diperuntukkan bagi staff resmi SDN Suka Mulya. Setiap aktivitas masuk terpantau oleh log sistem.
                    </p>
                </div>
            </div>
        </form>

    </div>
</div>

<?php require VIEW_PATH . 'footer.php'; ?>