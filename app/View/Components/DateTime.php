<?php

namespace App\View\Components;

class DateTime {
    /**
     * Render Input Tanggal (Tanpa Waktu) berdasarkan spesifikasi v4
     */
    static public function render(
        string $label,
        string $name,
        string $placeholder = '',
        string $value = '',
        bool $disabled = false
    ): void {
        
        // 1. Color State Management
        $labelColor = $disabled ? "text-custom-neutral-400" : "text-custom-neutral-900";
        $borderColor = "border-custom-neutral-200";
        $textColor = !empty($value) ? "text-custom-neutral-600" : "text-custom-neutral-900";

        // 2. Separate Typography Styling (Berdasarkan evaluasi Julian)
        $labelTypography = "font-medium text-label-small md:text-label-medium";
        $inputTypography = "font-regular text-label-small md:text-label-medium";
        $placeholderStyle = "placeholder:font-regular placeholder:text-custom-neutral-400";

        // 3. Layout Styles (Radius 10px, Border 2px, Tanpa Icon Kustom)
        $baseStyle = "w-full bg-custom-neutral-base rounded-[10px] border-2 py-[12px] px-[20px] md:px-[16px] outline-none transition-all duration-200";
        
        $disabledClasses = $disabled 
            ? "bg-custom-neutral-50 cursor-not-allowed text-custom-neutral-400" 
            : "focus:ring-2 focus:ring-primary-100 focus:border-primary-400";

        // Wrapper utama dengan font Plus Jakarta Sans untuk mencegah anomali font
        echo "<div class='flex flex-col gap-2 w-full text-left min-w-[100px] font-plus-jakarta-sans'>";
        
        // Render Label
        echo "  <label class='{$labelTypography} {$labelColor}'>{$label}</label>";
        
        echo "  <div class='relative w-full'>";
        
        // Render Input Date (Hanya Tanggal, Bulan, Tahun)
        echo "    <input type='date' name='{$name}' value='{$value}' placeholder='{$placeholder}' " . ($disabled ? 'disabled' : '') . " 
                    class='{$baseStyle} {$inputTypography} {$textColor} {$borderColor} {$placeholderStyle} {$disabledClasses}'>";

        echo "  </div>";
        echo "</div>";
    }
}