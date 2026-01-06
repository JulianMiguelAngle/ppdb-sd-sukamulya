<?php

namespace App\View\Components;

class Search {
    /**
     * Render Komponen Search berdasarkan spesifikasi v4
     */
    public static function render(
        string $name,
        string $placeholder = 'Cari...',
        string $value = '',
        bool $disabled = false
    ): void {
        
        // 1. Color State Management
        $borderColor = "border-custom-neutral-200";
        $backgroundColor = "bg-custom-neutral-base";
        
        // Menentukan warna text dan icon berdasarkan state (Filled/Selected vs Active)
        if ($disabled) {
            $textColor = "text-custom-neutral-400";
            $iconColor = "text-custom-neutral-400";
            $cursorClass = "cursor-not-allowed bg-custom-neutral-50";
        } else {
            // State Selected (Filled) vs Active (Empty)
            $textColor = !empty($value) ? "text-custom-neutral-600" : "text-custom-neutral-900";
            $iconColor = !empty($value) ? "text-custom-neutral-500" : "text-custom-neutral-400";
            $cursorClass = "focus:border-primary-400 focus:ring-2 focus:ring-primary-100";
        }

        // 2. Typography Styling
        // Responsive Font Size: text-label-small (Mobile) & text-label-medium (Tablet-Desktop)
        $typography = "font-plus-jakarta-sans font-regular text-label-small md:text-label-medium";
        $placeholderStyle = "placeholder:font-regular placeholder:text-custom-neutral-400";

        // 3. Layout Styles (Radius 10px, Height 48px, Border Width 2px)
        $baseStyle = "w-full h-[48px] border-2 rounded-[10px] py-[12px] pl-[52px] pr-[20px] md:pr-[16px] outline-none transition-all duration-200";

        // Wrapper utama
        echo "<div class='relative w-full text-left font-plus-jakarta-sans'>";
        
        // Search Icon (Sesuai image_75222f.png diletakkan di sisi kiri)
        echo "  <div class='absolute left-5 top-1/2 -translate-y-1/2 pointer-events-none {$iconColor} transition-colors duration-200'>
                    <i class='fas fa-search text-lg'></i>
                  </div>";
        
        // Input Field
        echo "  <input type='text' name='{$name}' value='{$value}' placeholder='{$placeholder}' " . ($disabled ? 'disabled' : '') . " 
                    class='{$baseStyle} {$typography} {$textColor} {$borderColor} {$backgroundColor} {$placeholderStyle} {$cursorClass}'>";
        
        echo "</div>";
    }
}