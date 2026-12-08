<?php
// Menyiapkan teks pesan kosong sebagai nilai awal
$pesan = "";
// Menyiapkan jenis pesan kosong sebagai nilai awal
$jenis_pesan = "";
// Jika ada pesan tersimpan di session
if (isset($_SESSION["pesan"])) {
    // Mengambil isi pesan
    $pesan = $_SESSION["pesan"];
    // Mengambil jenis pesan
    $jenis_pesan = $_SESSION["jenis_pesan"];
    // Menghapus pesan dari session agar tidak muncul lagi saat halaman dimuat ulang
    unset($_SESSION["pesan"], $_SESSION["jenis_pesan"]);
}
?>
<!DOCTYPE html>
<!-- Menandakan ini dokumen HTML5 -->
<html lang="id">
<head>
    <!-- Mengatur jenis huruf agar karakter Indonesia tampil benar -->
    <meta charset="UTF-8">
    <!-- Agar tampilan menyesuaikan ukuran layar HP dan tablet -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Judul tab browser -->
    <title><?= amankan($judul_halaman) ?> - Sistem Pengelolaan Nilai Siswa</title>
    <!-- Memanggil font Poppins dari Google Fonts (jika offline, otomatis pakai font cadangan) -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <!-- Memanggil file CSS desain -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Header biru di bagian paling atas -->
    <header class="header">
        <!-- Pembungkus agar isi header rata dengan isi halaman -->
        <div class="isi-halaman">
            <!-- Judul website -->
            <h1>Sistem Pengelolaan Nilai Siswa</h1>
            <!-- Deskripsi singkat halaman -->
            <p><?= amankan($deskripsi_halaman) ?></p>
        </div>
    </header>
    <!-- Awal isi utama halaman -->
    <main class="isi-halaman">
        <!-- Jika ada pesan, tampilkan kotak pesan -->
        <?php if ($pesan != "") { ?>
            <!-- Kotak pesan: hijau jika berhasil, merah jika gagal -->
            <div id="kotak-pesan" class="pesan pesan-<?= amankan($jenis_pesan) ?>"><?= amankan($pesan) ?></div>
        <?php } ?>