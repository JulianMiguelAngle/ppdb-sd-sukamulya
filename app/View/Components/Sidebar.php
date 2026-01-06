<?php

namespace App\View\Components;

class Sidebar {
    public static function render(string $role = 'staff', string $activePage = 'dashboard'): void {
        $logoutUrl = ($role === 'staff') ? '/staff/logout' : '/logout';

        // Wrapper Utama dengan ID 'main-sidebar'
        // Default state kita buat 'opened' (360px) di awal
        echo "<aside id='main-sidebar' class='w-[360px] min-h-screen bg-white border-r-2 border-t-2 border-b-2 rounded-tr-2xl rounded-br-2xl border-custom-neutral-100 p-[24px] flex flex-col gap-[36px] transition-all duration-300 font-plus-jakarta-sans overflow-hidden'>";

        // --- HEADER ---
        echo "  <div class='pt-[24px] pb-[20px] flex items-center justify-between gap-x-[24px] border-b-2 border-custom-neutral-100'>";
        echo "    <div class='sidebar-content flex flex-col overflow-hidden'>";
        echo "      <h1 class='font-bold text-h3-large text-custom-neutral-900 whitespace-nowrap'>SDN Suka Mulya</h1>";
        if ($role === 'staff') {
            echo "      <span class='font-medium text-label-medium text-custom-neutral-500'>Staff Sekolah</span>";
        }
        echo "    </div>";
        // Tombol Toggle dengan ID 'sidebar-toggle'
        echo "    <button id='sidebar-toggle' class='text-custom-neutral-900 cursor-pointer p-2 hover:bg-gray-100 rounded-lg transition-colors'>
                    <i class='fas fa-columns text-xl'></i>
                  </button>";
        echo "  </div>";

        // --- MENU (Gunakan class 'sidebar-content' untuk elemen yang akan disembunyikan) ---
        $menuItems = self::getMenuItems($role);
        echo "  <div class='flex-1 flex flex-col gap-4'>";
        echo "    <p class='sidebar-content font-semibold text-custom-neutral-800 uppercase tracking-wider text-xs'>MENU</p>";
        
        foreach ($menuItems as $id => $item) {
            $isActive = ($activePage === $id);
            $bgClass = $isActive ? "bg-primary-base" : "bg-transparent";
            $textClass = $isActive ? "text-primary-400" : "text-custom-neutral-500";

            echo "    <a href='/{$id}' class='flex items-center gap-[12px] py-[8px] pl-[16px] pr-[8px] rounded-[6px] transition-colors {$bgClass} {$textClass}'>";
            echo "      <i class='{$item['icon']} text-lg w-[24px] text-center'></i>";
            echo "      <span class='sidebar-content font-semibold text-label-small md:text-label-medium whitespace-nowrap'>{$item['label']}</span>";
            echo "    </a>";
        }
        echo "  </div>";

        // --- UTILITAS ---
        echo "  <div class='pt-[24px] pb-[20px] flex items-center gap-x-[16px] border-t-2 border-custom-neutral-100'>";
        echo "    <a href='{$logoutUrl}' class='flex items-center gap-[16px] text-red-500 hover:opacity-80 transition-opacity'>";
        echo "      <i class='fas fa-sign-out-alt text-xl'></i>";
        echo "      <span class='sidebar-content font-semibold text-label-small md:text-label-medium'>Keluar Akun</span>";
        echo "    </a>";
        echo "  </div>";

        echo "</aside>";
    }

    private static function getMenuItems(string $role): array {
        // (Data menu tetap sama seperti sebelumnya)
        if ($role === 'staff') {
            return [
                'staff/dashboard' => ['label' => 'Dashboard', 'icon' => 'fa-solid fa-house-chimney-window'],
                'staff/manajemen-pendaftar' => ['label' => 'Manajemen Pendaftar', 'icon' => 'fa-solid fa-user-group'],
                // 'staff/laporan'   => ['label' => 'Laporan', 'icon' => 'fa-solid fa-file-invoice']
            ];
        }

        // Menu untuk Orang Tua (Lengkap 4 Item sesuai Desain)
        return [
            'beranda'    => ['label' => 'Beranda', 'icon' => 'fa-solid fa-house'],
            'data-calon-siswa/tahap-1' => ['label' => 'Data Calon Siswa', 'icon' => 'fa-solid fa-circle-user'],
            'unggah-dokumen'    => ['label' => 'Unggah Dokumen', 'icon' => 'fa-solid fa-file-arrow-up'],
            'bukti-pendaftaran'      => ['label' => 'Bukti Pendaftaran', 'icon' => 'fa-solid fa-file-circle-check']
        ];
    }
}