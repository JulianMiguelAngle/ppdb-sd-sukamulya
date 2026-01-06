<?php

namespace App\View\Components;

class Dropdown {
    public static function render(
        string $trigger, // Elemen yang diklik (misal: Foto Profil/Nama)
        string $content, // Konten di dalam dropdown (bisa banyak komponen)
        string $position = 'right-0', // Arah munculnya dropdown
        string $width = 'w-[200px]'   // Lebar dropdown
    ): void {
        ?>
        <div x-data="{ open: false }" @click.away="open = false" class="relative inline-block text-left">
            
            <div @click="open = !open" class="cursor-pointer">
                <?= $trigger ?>
            </div>

            <div x-show="open" 
                 x-transition:enter="transition ease-out duration-100"
                 x-transition:enter-start="transform opacity-0 scale-95"
                 x-transition:enter-end="transform opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-75"
                 x-transition:leave-start="transform opacity-100 scale-100"
                 x-transition:leave-end="transform opacity-0 scale-95"
                 class="absolute <?= $position ?> mt-[12px] <?= $width ?> origin-top-right bg-white border-2 border-custom-neutral-100 rounded-[12px] shadow-lg z-50 overflow-hidden"
                 style="display: none;">
                
                <div class="flex flex-col">
                    <?= $content ?>
                </div>
            </div>
        </div>
        <?php
    }
}