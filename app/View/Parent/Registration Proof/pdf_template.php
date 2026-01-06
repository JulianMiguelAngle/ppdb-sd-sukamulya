<?php
// Mengambil path logo secara absolut
$logoPath = __DIR__ . '/Logo.png'; 
$logoData = base64_encode(file_get_contents($logoPath));
$logoSrc = 'data:image/png;base64,' . $logoData;
?>

<!DOCTYPE html>
<html>
<head>
    <style>
        @page { size: A4; margin: 2cm; }
        body { font-family: 'Arial', sans-serif; color: #333; line-height: 1.5; }
        .header { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 20px; }
        .logo { width: 80px; height: auto; }
        .title { font-size: 18px; font-weight: bold; margin: 10px 0; text-transform: uppercase; }
        .reg-id { font-size: 24px; font-weight: bold; color: #2563eb; margin: 20px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table td { padding: 8px; vertical-align: top; border-bottom: 1px solid #eee; }
        .label { font-weight: bold; width: 30%; }
        .footer { margin-top: 50px; text-align: right; font-size: 12px; }
        .stamp { margin-top: 20px; font-style: italic; color: #999; }
    </style>
</head>
<body>
    <div class="header">
        <img src="<?= $logoSrc ?>" class="logo">
        <div class="title">Panitia Penerimaan Peserta Didik Baru (PPDB)<br>SDN Suka Mulya - Tahun Ajaran 2026/2027</div>
    </div>

    <center>
        <div style="font-size: 14px;">Tanda Bukti Pendaftaran Online</div>
        <div class="reg-id"><?= $summary->registration_id ?></div>
    </center>

    <table>
        <tr>
            <td class="label">Nama Lengkap</td>
            <td>: <?= $user->nama_siswa ?></td>
        </tr>
        <tr>
            <td class="label">NISN / NIK</td>
            <td>: <?= $user->nik_siswa ?></td>
        </tr>
        <tr>
            <td class="label">Tempat, Tgl Lahir</td>
            <td>: <?= $user->tempat_lahir_siswa ?>, <?= $user->tanggal_lahir_siswa ?></td>
        </tr>
        <tr>
            <td class="label">Jalur Pendaftaran</td>
            <td>: <?= $user->jalur_pendaftaran ?></td>
        </tr>
        <tr>
            <td class="label">Sekolah Asal</td>
            <td>: <?= $user->sekolah_asal ?></td>
        </tr>
        <tr>
            <td class="label">Nama Orang Tua/Wali</td>
            <td>: <?= $user->nama_bapak ?: $user->nama_ibu ?></td>
        </tr>
    </table>

    <div class="footer">
        <p>Tangerang, <?= date('d F 2026') ?></p>
        <br><br><br>
        <p><strong>Panitia PPDB SDN Suka Mulya</strong></p>
    </div>

    <div class="stamp">
        * Dokumen ini dicetak secara otomatis melalui sistem PPDB SDN Suka Mulya pada <?= date('d/m/Y H:i') ?> WIB.
    </div>
</body>
</html>