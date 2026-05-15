<?php 
use App\View\Components\Sidebar;
use App\View\Components\Search;

// 1. Ambil status dan search dari URL agar state terjaga
$currentFilter = $_GET['status'] ?? 'all';
$currentSearch = $_GET['search'] ?? '';

// 2. Mapping Label ke Key yang dipahami Service
$filters = [
    ['label' => 'Semua Pendaftar', 'key' => 'all'],
    ['label' => 'Menunggu Verifikasi', 'key' => 'pending'],
    ['label' => 'Dokumen Belum Lengkap', 'key' => 'incomplete'],
    ['label' => 'Terverifikasi & Diterima', 'key' => 'verified'],
    ['label' => 'Ditolak', 'key' => 'rejected']
];

require VIEW_PATH . 'header.php';
?>

<div class="bg-primary-50 min-h-screen p-[24px] flex gap-[24px] font-plus-jakarta-sans">
    <?php Sidebar::render('staff', 'manajemen-pendaftar'); ?>

    <div class="flex-1 p-[32px] bg-custom-neutral-base border-2 border-custom-neutral-100 rounded-[16px] flex flex-col gap-[36px] overflow-y-auto h-full">
        
        <div class="pb-[24px] flex flex-col gap-[24px] border-b-2 border-b-custom-neutral-100">
            <h1 class="text-h2-large font-semibold text-custom-neutral-950 leading-tight">
                Manajemen Data Pendaftar PPDB
            </h1>
            <p class="text-body-medium text-custom-neutral-800">
                Kelola, verifikasi, dan tentukan status kelulusan calon siswa SDN Suka Mulya secara efisien melalui tabel manajemen di bawah ini.
            </p>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-[24px]">
            <div class="w-full flex gap-[12px] justify-end overflow-x-auto pb-2">
                <?php foreach ($filters as $filter): 
                    $isActive = ($currentFilter === $filter['key']);
                    
                    // Membuat URL yang mempertahankan parameter pencarian saat ganti filter
                    $queryUrl = "/staff/manajemen-pendaftar?status=" . $filter['key'];
                    if (!empty($currentSearch)) $queryUrl .= "&search=" . urlencode($currentSearch);
                ?>
                    <a href="<?= $queryUrl ?>" 
                       class="py-[6px] px-[16px] rounded-[4px] text-label-medium transition-all duration-200 whitespace-nowrap border-2
                        <?= $isActive 
                            ? 'bg-blue-50 text-blue-600 border-blue-100 font-semibold shadow-sm' 
                            : 'bg-neutral-50 text-custom-neutral-500 border-transparent hover:bg-neutral-100' ?>">
                        <?= $filter['label'] ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="flex flex-col rounded-[16px] bg-custom-neutral-base border-2 border-custom-neutral-50 shadow-md overflow-hidden">
            
            <div class="flex py-[12px] px-[16px] bg-neutral-50 text-custom-neutral-500 font-semibold text-label-medium border-b border-custom-neutral-100">
                <div class="w-[100px]">No</div>
                <div class="w-[250px]">Nama Lengkap & NIK</div>
                <div class="w-[150px]">Jalur</div>
                <div class="w-[200px]">Status Berkas</div>
                <div class="w-[200px]">Aksi Verifikasi</div>
                <!-- <div class="w-[120px] text-center">Detail</div> -->
            </div>

            <div class="flex flex-col">
                <?php 
                // Mockup data pendaftar (biasanya dari Controller)
                

                foreach ($registrants as $row): 
                ?>
                <div class="flex items-center py-[16px] px-[16px] border-b border-custom-neutral-100 text-label-medium text-custom-neutral-800 hover:bg-neutral-50/50 transition-colors">
                    <div class="w-[100px]"><?= $row['id'] ?></div>
                    
                    <div class="w-[250px] flex flex-col">
                        <span class="font-semibold"><?= $row['nama'] ?></span>
                        <span class="text-custom-neutral-500 text-label-small"><?= $row['nik'] ?></span>
                    </div>

                    <div class="w-[150px]"><?= $row['jalur'] ?></div>

                    <div class="w-[200px] font-semibold <?= $row['berkas'] === 'Sudah Lengkap' ? 'text-green-500' : 'text-yellow-500' ?>">
                        <?= $row['berkas'] ?>
                    </div>

                    <div class="w-[200px] flex gap-[8px]">
                        <form action="/staff/verify" method="POST">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <input type="hidden" name="status" value="Verified">
                            <button type="submit" class="px-[12px] py-[6px] rounded-[8px] transition-all font-medium text-label-small
                                <?= $row['verifikasi'] === 'Verified' 
                                    ? 'bg-green-500 text-green-50 shadow-sm' 
                                    : 'bg-neutral-50 text-custom-neutral-500 hover:bg-neutral-100 hover:text-green-600' ?>">
                                Terima
                            </button>
                        </form>

                        <form action="/staff/verify" method="POST">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <input type="hidden" name="status" value="Rejected">
                            <button type="submit" class="px-[12px] py-[6px] rounded-[8px] transition-all font-medium text-label-small
                                <?= $row['verifikasi'] === 'Rejected' 
                                    ? 'bg-red-500 text-red-50 shadow-sm' 
                                    : 'bg-neutral-50 text-custom-neutral-500 hover:bg-neutral-100 hover:text-red-600' ?>">
                                Tolak
                            </button>
                        </form>
                    </div>

                    <!-- <div class="w-[120px] flex items-center justify-center gap-[8px] text-custom-neutral-600 hover:text-primary-500 cursor-pointer">
                        <span>Detail</span>
                        <i class="fa-solid fa-eye text-[14px]"></i>
                    </div> -->
                </div>
                <?php endforeach; ?>
            </div>

        </div>
    </div>
</div>

<?php require VIEW_PATH . 'footer.php'; ?>