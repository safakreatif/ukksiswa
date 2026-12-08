<?php
// Memanggil file pengelola data
require "config/data.php";

// Mengambil id dari alamat dan mengubahnya menjadi angka (0 jika tidak ada)
$id = (int) ($_GET["id"] ?? 0);
// Mencari siswa berdasarkan id
$siswa = cariSiswaBerdasarkanId($id);

// Jika siswa tidak ditemukan
if ($siswa === null) {
    // Menyiapkan pesan gagal
    aturPesan("gagal", "Data siswa tidak ditemukan.");
    // Kembali ke dashboard
    pindahHalaman("index.php");
}

// Menghitung total nilai
$total = hitungTotal($siswa);
// Menghitung rata-rata
$rata_rata = hitungRataRata($siswa);
// Menentukan status kelulusan
$status = tentukanStatus($siswa);
// Memilih warna badge sesuai status
$warna_badge = ($status == "LULUS") ? "badge-hijau" : "badge-merah";

// Menyiapkan daftar nilai per mata pelajaran
$daftar_nilai = [
    // Nilai Matematika
    "Matematika" => $siswa["matematika"],
    // Nilai Bahasa Indonesia
    "Bahasa Indonesia" => $siswa["bahasa_indonesia"],
    // Nilai IPA
    "IPA" => $siswa["ipa"]
];
// Mencari nilai terbesar dari ketiga mata pelajaran
$nilai_tertinggi = max($daftar_nilai);
// Mencari nilai terkecil dari ketiga mata pelajaran
$nilai_terendah = min($daftar_nilai);
// Mencari nama mata pelajaran yang nilainya tertinggi
$mapel_tertinggi = array_search($nilai_tertinggi, $daftar_nilai);
// Mencari nama mata pelajaran yang nilainya terendah
$mapel_terendah = array_search($nilai_terendah, $daftar_nilai);

// Mengatur judul tab halaman
$judul_halaman = "Detail Siswa";
// Mengatur deskripsi singkat di header
$deskripsi_halaman = "Informasi lengkap nilai dan status kelulusan siswa.";

// Memanggil bagian atas halaman
require "layout/atas.php";
?>

<!-- Kartu detail siswa -->
<section class="kartu">
    <!-- Judul kartu -->
    <h2 class="judul-kartu">Detail Siswa</h2>
    <!-- Daftar informasi dalam bentuk kotak-kotak -->
    <div class="detail-daftar">
        <!-- Kotak nama siswa -->
        <div class="detail-item">
            <p class="detail-label">Nama Siswa</p>
            <p class="detail-nilai"><?= amankan($siswa["nama"]) ?></p>
        </div>
        <!-- Kotak status kelulusan -->
        <div class="detail-item">
            <p class="detail-label">Status Kelulusan</p>
            <p class="detail-nilai"><span class="badge <?= $warna_badge ?>"><?= $status ?></span></p>
        </div>
        <!-- Kotak nilai Matematika -->
        <div class="detail-item">
            <p class="detail-label">Nilai Matematika</p>
            <p class="detail-nilai"><?= $siswa["matematika"] ?></p>
        </div>
        <!-- Kotak nilai Bahasa Indonesia -->
        <div class="detail-item">
            <p class="detail-label">Nilai Bahasa Indonesia</p>
            <p class="detail-nilai"><?= $siswa["bahasa_indonesia"] ?></p>
        </div>
        <!-- Kotak nilai IPA -->
        <div class="detail-item">
            <p class="detail-label">Nilai IPA</p>
            <p class="detail-nilai"><?= $siswa["ipa"] ?></p>
        </div>
        <!-- Kotak total nilai -->
        <div class="detail-item">
            <p class="detail-label">Total Nilai</p>
            <p class="detail-nilai"><?= $total ?></p>
        </div>
        <!-- Kotak rata-rata -->
        <div class="detail-item">
            <p class="detail-label">Rata-rata</p>
            <p class="detail-nilai"><?= formatAngka($rata_rata) ?></p>
        </div>
        <!-- Kotak mata pelajaran tertinggi dan terendah -->
        <div class="detail-item">
            <p class="detail-label">Nilai Tertinggi / Terendah</p>
            <p class="detail-nilai"><?= $mapel_tertinggi ?> (<?= $nilai_tertinggi ?>) / <?= $mapel_terendah ?> (<?= $nilai_terendah ?>)</p>
        </div>
    </div>
    <!-- Baris tombol bawah -->
    <div class="baris-tombol">
        <!-- Tombol kembali ke dashboard -->
        <a href="index.php" class="tombol tombol-abu">Kembali</a>
        <!-- Tombol menuju halaman edit siswa ini -->
        <a href="edit.php?id=<?= $siswa["id"] ?>" class="tombol tombol-biru">Edit Data</a>
    </div>
</section>

<?php
// Memanggil bagian bawah halaman
require "layout/bawah.php";
?>