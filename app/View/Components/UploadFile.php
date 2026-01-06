<?php

namespace App\View\Components;

class UploadFile {
    public static function render(
        string $label,
        string $name,
        string $placeholder = "JPG, .PNG, atau .PDF (Maksimal 2MB per file).",
        string $note = "Pastikan nama dan tanggal lahir terlihat jelas.",
        string $state = 'active', // active, filled, disabled
        bool $required = false
    ): void {
        // 1. Konfigurasi State & Warna
        $isDisabled = $state === 'disabled';
        
        $borderClass = "border-custom-neutral-200";
        $labelClass = "text-custom-neutral-900";
        $placeholderClass = "text-custom-neutral-400";
        $iconClass = "text-custom-neutral-600";
        $bgClass = "bg-custom-neutral-base";
        $cursorClass = "cursor-pointer";

        if ($state === 'filled') {
            $placeholderClass = "text-custom-neutral-600";
        } elseif ($state === 'disabled') {
            $labelClass = "text-custom-neutral-400";
            $placeholderClass = "text-custom-neutral-400";
            $iconClass = "text-custom-neutral-400";
            $cursorClass = "cursor-not-allowed";
        }

        // 2. Tipografi & Ukuran Kontainer
        // Mobile: 14px (text-sm), Tablet+: 16px (text-base)
        $textSizeClass = "text-[14px] sm:text-[16px]";
        $fontFamily = "font-plus-jakarta-sans";

        ?>
        <div class="flex flex-col gap-[8px] w-full min-w-[100px]">
            <label class="font-medium <?= $textSizeClass ?> <?= $labelClass ?> <?= $fontFamily ?>">
                <?= $label ?> <?= $required ? '(Wajib)' : '' ?>
            </label>

            <div 
                id="container-<?= $name ?>"
                onclick="<?= !$isDisabled ? "document.getElementById('file-{$name}').click()" : "" ?>"
                class="relative border-2 border-dashed rounded-[8px] px-[16px] sm:px-[20px] py-[12px] flex flex-col items-center justify-center gap-[12px] transition-all <?= $bgClass ?> <?= $borderClass ?> <?= $cursorClass ?>"
            >
                <input 
                    type="file" 
                    id="file-<?= $name ?>" 
                    name="<?= $name ?>" 
                    class="hidden" 
                    <?= $isDisabled ? 'disabled' : '' ?>
                    onchange="handleFileChange(this, 'placeholder-<?= $name ?>')"
                >

                <i class="fa-solid fa-cloud-arrow-up text-[32px] <?= $iconClass ?>"></i>

                <span id="placeholder-<?= $name ?>" class="font-bold <?= $textSizeClass ?> <?= $placeholderClass ?> <?= $fontFamily ?> text-center">
                    <?= $placeholder ?>
                </span>
            </div>

            <div class="flex items-start gap-[8px]">
                <i class="fa-solid fa-circle-info mt-[3px] text-[14px] text-custom-neutral-400"></i>
                <p class="<?= $fontFamily ?> text-[12px] sm:text-[14px] text-custom-neutral-500 font-regular">
                    <?= $note ?>
                </p>
            </div>
        </div>

        <script>
            function handleFileChange(input, placeholderId) {
                const placeholder = document.getElementById(placeholderId);
                if (input.files && input.files[0]) {
                    // Update teks placeholder ke nama file
                    placeholder.innerText = input.files[0].name;
                    // Ubah warna teks ke filled (neutral-600)
                    placeholder.classList.remove('text-custom-neutral-400');
                    placeholder.classList.add('text-custom-neutral-600');
                }
            }
        </script>
        <?php
    }
}