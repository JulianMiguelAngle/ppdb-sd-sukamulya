<?php

namespace App\View\Components;

class TextField {
    public static function render(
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

        // 2. Separate Typography Styling
        // Label: Medium weight
        $labelTypography = "font-medium text-label-small md:text-label-medium";
        
        // Input Area: Regular weight sesuai instruksi
        $inputTypography = "font-regular text-label-small md:text-label-medium";
        
        // Placeholder: Regular weight
        $placeholderStyle = "placeholder:font-regular placeholder:text-custom-neutral-400";

        // 3. Layout & Interaction Styles
        // Border Radius 10px, Min-Height 200px, Border Width 2px
        $baseStyle = "w-full bg-custom-neutral-base rounded-[10px] border-2 py-[12px] px-[20px] md:px-[16px] min-h-[200px] outline-none transition-all duration-200 resize-y";
        
        $disabledClasses = $disabled 
            ? "bg-custom-neutral-50 cursor-not-allowed text-custom-neutral-400" 
            : "focus:ring-2 focus:ring-primary-100 focus:border-primary-400";

        // Wrapper utama dengan font Plus Jakarta Sans untuk konsistensi visual
        echo "<div class='flex flex-col gap-2 w-full text-left min-w-[100px] font-plus-jakarta-sans'>";
        
        // Render Label
        echo "  <label class='{$labelTypography} {$labelColor}'>{$label}</label>";
        
        // Render Textarea
        echo "  <textarea name='{$name}' placeholder='{$placeholder}' " . ($disabled ? 'disabled' : '') . " 
                    class='{$baseStyle} {$inputTypography} {$textColor} {$borderColor} {$placeholderStyle} {$disabledClasses}'>{$value}</textarea>";
        
        echo "</div>";
    }
}