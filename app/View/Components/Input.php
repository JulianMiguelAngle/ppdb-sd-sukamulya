<?php

namespace App\View\Components;

class Input {
    /**
     * Render Input Text & Password dengan Tipografi Terpisah
     */
    public static function render(
        string $label,
        string $name,
        string $type = 'text',
        string $placeholder = '',
        string $value = '',
        bool $disabled = false
    ): void {
        // 1. Color State Management
        $labelColor = $disabled ? "text-custom-neutral-400" : "text-custom-neutral-900";
        $borderColor = "border-custom-neutral-200";
        $textColor = !empty($value) ? "text-custom-neutral-600" : "text-custom-neutral-900";

        // 2. Separate Typography Styling
        // Label: Medium weight
        $labelTypography = "font-medium text-label-small md:text-label-medium";
        
        // Input Text: Bold weight
        $inputTypography = "font-regular text-label-small md:text-label-medium";
        
        // Placeholder: Regular weight
        $placeholderStyle = "placeholder:font-regular placeholder:text-custom-neutral-400";

        // 3. Layout & Interaction Styles
        $baseInput = "w-full bg-custom-neutral-base rounded-[8px] border-2 py-[12px] px-[20px] md:px-[16px] outline-none transition-all duration-200";
        $disabledClasses = $disabled 
            ? "bg-custom-neutral-50 cursor-not-allowed text-custom-neutral-400" 
            : "focus:ring-2 focus:ring-primary-100 focus:border-primary-400";
        
        $inputId = "input_" . bin2hex(random_bytes(4));

        // Wrapper dengan font-family utama
        echo "<div class='flex flex-col gap-2 w-full text-left min-w-[100px] font-plus-jakarta-sans'>";
        
        // Render Label
        echo "  <label class='{$labelTypography} {$labelColor}'>{$label}</label>";
        
        echo "  <div class='relative w-full'>";
        
        // Render Input dengan tipografi tebal (bold)
        echo "    <input id='{$inputId}' type='{$type}' name='{$name}' value='{$value}' placeholder='{$placeholder}' " . ($disabled ? 'disabled' : '') . " 
                    class='{$baseInput} {$inputTypography} {$textColor} {$borderColor} {$placeholderStyle} {$disabledClasses}'>";

        // Password Toggle Logic
        if ($type === 'password') {
            $iconColor = $disabled ? "text-custom-neutral-400" : "text-custom-neutral-400";
            echo "    <button type='button' onclick='togglePassword(\"{$inputId}\", this)' " . ($disabled ? 'disabled' : '') . " 
                        class='absolute right-4 top-1/2 -translate-y-1/2 {$iconColor} focus:outline-none " . ($disabled ? '' : 'cursor-pointer') . "'>
                        <i class='fas fa-eye text-lg'></i>
                      </button>";
        }

        echo "  </div>";
        echo "</div>";

        // Inline JS Toggle Password
        static $jsRendered = false;
        if (!$jsRendered && $type === 'password') {
            echo "
            <script>
                function togglePassword(inputId, btn) {
                    const input = document.getElementById(inputId);
                    const icon = btn.querySelector('i');
                    if (input.type === 'password') {
                        input.type = 'text';
                        icon.classList.replace('fa-eye', 'fa-eye-slash');
                        icon.classList.add('text-custom-neutral-500');
                    } else {
                        input.type = 'password';
                        icon.classList.replace('fa-eye-slash', 'fa-eye');
                        icon.classList.remove('text-custom-neutral-500');
                    }
                }
            </script>";
            $jsRendered = true;
        }
    }
}