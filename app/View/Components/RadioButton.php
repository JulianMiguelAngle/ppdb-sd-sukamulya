<?php

namespace App\View\Components;

class RadioButton {
    /**
     * Render Radio Button Group dengan perbaikan logic titik tengah (Selected State)
     */
    public static function render(
        string $label,
        string $name,
        array $options, 
        string $selectedValue = '',
        bool $disabled = false
    ): void {
        
        // 1. Color & State Management
        $groupLabelColor = $disabled ? "text-custom-neutral-400" : "text-custom-neutral-900";
        // Border ring luar: Berubah ke primary-400 saat terpilih
        $borderColor = $disabled ? "border-custom-neutral-200" : "border-custom-neutral-200 group-has-[:checked]:border-primary-400";
        $innerDotColor = $disabled ? "bg-custom-neutral-400" : "bg-primary-400";

        // 2. Typography Styling
        $groupLabelTypography = "font-medium text-label-small md:text-label-medium";
        
        // Logic: Font regular saat active, medium saat selected
        $optionTypography = $disabled 
            ? "text-label-small md:text-label-medium text-custom-neutral-400 font-regular" 
            : "text-label-small md:text-label-medium text-custom-neutral-500 font-regular group-has-[:checked]:font-medium";

        // Wrapper utama menggunakan Plus Jakarta Sans
        echo "<div class='flex flex-col gap-3 w-full text-left font-plus-jakarta-sans'>";
        
        // Group Label
        echo "  <label class='{$groupLabelTypography} {$groupLabelColor}'>{$label}</label>";
        
        echo "  <div class='flex flex-wrap gap-x-6 gap-y-3'>";

        foreach ($options as $value => $text) {
            $isChecked = ($value === $selectedValue) ? 'checked' : '';
            $inputId = "radio_" . bin2hex(random_bytes(3));
            $disabledAttr = $disabled ? 'disabled' : '';

            // Menggunakan 'group' pada label untuk mendeteksi status input di dalamnya
            echo "    <label for='{$inputId}' class='flex items-center gap-2 group " . ($disabled ? 'cursor-not-allowed' : 'cursor-pointer') . "'>";
            
            // Hidden Native Radio
            echo "      <input type='radio' id='{$inputId}' name='{$name}' value='{$value}' {$isChecked} {$disabledAttr} 
                          class='hidden'>";

            // Custom Circle (Ring Luar)
            echo "      <div class='w-5 h-5 rounded-full border-2 {$borderColor} flex items-center justify-center transition-all duration-200 bg-custom-neutral-base'>
                          <div class='w-2.5 h-2.5 rounded-full {$innerDotColor} scale-0 group-has-[:checked]:scale-100 transition-transform duration-200 ease-out'></div>
                        </div>";

            // Option Text
            echo "      <span class='{$optionTypography}'>{$text}</span>";
            
            echo "    </label>";
        }

        echo "  </div>";
        echo "</div>";
    }
}