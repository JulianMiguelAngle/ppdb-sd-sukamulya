<?php 
use App\View\Components\Input;
use App\View\Components\Button;

require VIEW_PATH . 'header.php';
?>

<div class="bg-primary-50 h-fit p-6 flex gap-[24px] font-plus-jakarta-sans">

    <div class="hidden lg:block flex-1 relative overflow-hidden rounded-[24px]">
        <img src="/assets/images/branding/background-masuk.png" 
             alt="Visual SDN Suka Mulya" 
             class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-black/5"></div>
    </div>

    <div class="w-full lg:max-w-[480px] p-[32px] bg-custom-neutral-base border-2 border-custom-neutral-100 rounded-[16px] flex flex-col gap-[36px] justify-center shadow-sm self-center lg:self-auto mx-auto lg:mx-0">
        
        <div class="flex justify-center lg:justify-start">
            <img src="/assets/images/logo/Logo.png" 
                 alt="Logo SDN Suka Mulya" 
                 class="h-[150px] w-[150px] object-contain">
        </div>

        <div class="flex flex-col gap-[16px]">
            <h1 class="text-h2-large font-bold text-custom-neutral-950 leading-tight">
                Masuk Ke Akun
            </h1>
            <p class="text-body-medium text-custom-neutral-800">
                Silakan masuk untuk melanjutkan proses PPDB Online putra/putri Anda.
            </p>
        </div>

        <form action="/login" method="POST" class="flex flex-col gap-[24px]">
            <?php
                Input::render(
                    "Nomor WhatsApp Aktif", 
                    "whatsapp", 
                    "text", 
                    "Contoh: 0812xxxxxxxx"
                ); 

                Input::render(
                    "Kata Sandi", 
                    "password", 
                    "password", 
                    "Masukkan kata sandi Anda"
                ); 
            ?>

            <div class="flex flex-col gap-[24px] mt-[12px]">
                <?php
                    Button::render("Masuk Sekarang", "primary", "large", "submit", true); 
                ?>

                <div class="flex items-center justify-center gap-[8px]">
                    <span class="text-label-medium font-regular text-custom-neutral-800">
                        Belum memiliki akun?
                    </span>
                    <a href="/daftar" class="text-label-medium font-medium text-primary-500 hover:underline">
                        Daftar di sini
                    </a>
                </div>
            </div>
        </form>

    </div>
</div>

<?php require VIEW_PATH . 'footer.php'; ?>