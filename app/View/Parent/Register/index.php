<?php 
use App\View\Components\Input;
use App\View\Components\Button;

require VIEW_PATH . 'header.php';
?>

<div class="bg-primary-50 min-h-screen p-[24px] flex gap-[24px] font-plus-jakarta-sans">

    <div class="hidden lg:block flex-1 relative overflow-hidden rounded-[24px]">
        <img src="/assets/images/branding/background-daftar.png" 
             alt="Visual SDN Suka Mulya" 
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
                Buat Akun Orang Tua
            </h1>
            <p class="text-body-medium text-custom-neutral-800">
                Daftarkan akun Anda untuk memulai proses PPDB Online putra/putri Anda.
            </p>
        </div>

        <form action="/register" method="POST" class="flex flex-col gap-[24px]">
            <?php
                Input::render(
                    "Nomor WhatsApp Aktif", 
                    "whatsapp", 
                    "text", 
                    "Contoh: 0812xxxxxxxx"
                ); 

                Input::render(
                    "Nama Lengkap Calon Siswa/i", 
                    "nama_lengkap", 
                    "text", 
                    "Masukkan nama lengkap anak sesuai Akte"
                ); 

                Input::render(
                    "Buat Kata Sandi", 
                    "password", 
                    "password", 
                    "Minimal 8 karakter"
                ); 
            ?>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="mb-4 flex items-center p-4 text-red-800 rounded-lg bg-red-50 border border-red-200" role="alert">
                    <svg class="flex-shrink-0 w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"/>
                    </svg>
                    <div class="ms-3 text-sm font-medium">
                        <?php 
                            echo $_SESSION['error']; 
                            unset($_SESSION['error']);
                        ?>
                    </div>
                </div>
            <?php endif; ?>

            <div class="flex flex-col gap-[24px] mt-[12px]">
                <?php
                    Button::render("Daftar Sekarang", "primary", "large", 'submit', true); 
                ?>

                <div class="flex items-center justify-center lg:justify-start gap-[8px]">
                    <span class="text-label-medium font-regular text-custom-neutral-800">
                        Sudah memiliki akun?
                    </span>
                    <a href="/masuk" class="text-label-medium font-medium text-primary-500 hover:underline transition-all">
                        Masuk di sini
                    </a>
                </div>
            </div>
        </form>

    </div>
</div>

<?php require VIEW_PATH . 'footer.php'; ?>