<?php

namespace App\View\Components;

class UI {
    // Komponen Input Field
    public static function renderInput($label, $name, $type = "text", $placeholder = "", $required = true) {
        $reqAttr = $required ? "required" : "";
        echo "
        <div class='mb-4 text-left'>
            <label class='block text-sm font-semibold text-gray-700 mb-1'>$label</label>
            <input type='$type' name='$name' placeholder='$placeholder' $reqAttr
                class='w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary outline-none transition'>
        </div>";
    }

    // Komponen Button (Primary & Outline)
    public static function renderButton($text, $variant = "primary", $type = "submit", $extraClass = "") {
        $baseClass = "px-6 py-2.5 font-bold rounded-lg transition duration-200 text-sm ";
        $variantClass = ($variant === "primary") 
            ? "bg-primary text-white hover:bg-orange-600 shadow-md" 
            : "border-2 border-primary text-primary hover:bg-orange-50";

        echo "<button type='$type' class='$baseClass $variantClass $extraClass'>$text</button>";
    }
}