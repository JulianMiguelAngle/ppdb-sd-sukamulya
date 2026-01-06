<?php

namespace App\View\Components;

class Button {
    public static function render(
        string $text,
        string $variant = 'primary',
        string $size = 'small',
        string $type = 'button',
        bool $fillContainer = false,
        bool $disabled = false,
        ?string $action = null,
        ?string $name = null,
        ?string $value = null
    ): void {
        $base = "py-2 cursor-pointer transition-all duration-200 rounded-lg border-2 border-solid flex items-center justify-center text-center disabled:cursor-not-allowed ";

        $typography = "font-bold font-plus-jakarta-sans text-label-small sm:text-label-medium ";


        $colorClasses = "";
        switch ($variant) {
            case 'primary':
                $colorClasses = "bg-primary-400 border-primary-300 text-custom-neutral-base hover:enabled:bg-primary-500 active:enabled:bg-primary-400 ";
                break;
            case 'secondary':
                $colorClasses = "bg-transparent border-primary-400 text-primary-400 hover:enabled:border-primary-500 hover:enabled:text-primary-500 active:enabled:border-primary-400 active:enabled:text-primary-400 ";
                break;
            case 'tertiary':
                $colorClasses = "bg-transparent border-transparent text-primary-400 hover:enabled:text-primary-500 active:enabled:text-primary-400 ";
                break;
            case 'destructive':
                $colorClasses = "bg-red-600 border-red-400 text-custom-neutral-base hover:enabled:bg-red-500 hover:enabled:border-red-300 active:enabled:bg-red-600 active:enabled:border-red-400 ";
                break;
        }

        // 4. Compound Variants (Handling Disabled State)
        if ($disabled) {
            // Default disabled text color
            $colorClasses = "text-custom-neutral-400 "; 
            
            if ($variant === 'primary' || $variant === 'destructive') {
                $colorClasses .= "bg-custom-neutral-50 border-custom-neutral-100 ";
            } elseif ($variant === 'secondary') {
                $colorClasses .= "border-custom-neutral-100 bg-transparent ";
            } elseif ($variant === 'tertiary') {
                $colorClasses .= "bg-transparent border-transparent ";
            }
        }

        // 5. Size Management (Mapping: px-4.5 = 18px, h-12.5 = 50px)
        $sizeClasses = "";
        switch ($size) {
            case 'small':  $sizeClasses = "px-[18px] h-11 "; break;
            case 'medium': $sizeClasses = "px-5 h-12 "; break;
            case 'large':  $sizeClasses = "px-6 h-[50px] "; break;
        }

        // 6. Layout Behavior
        $widthClass = $fillContainer ? "w-full " : "w-fit ";
        $onclickAttr = $action ? "onclick=\"{$action}\"" : "";
        $disabledAttr = $disabled ? "disabled" : "";

        $nameAttr = $name ? "name='{$name}'" : "";
        $valueAttr = $value ? "value='{$value}'" : "";
        
        // Render Output (Wrapper div di dalam untuk meniru <Slot /> di QwikJS)
        echo "<button type='{$type}' {$onclickAttr} {$nameAttr} {$valueAttr} $disabledAttr class='{$base} {$colorClasses} {$sizeClasses} {$widthClass}'>";
        echo "  <div class='{$typography}'>{$text}</div>";
        echo "</button>";
    }
}