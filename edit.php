<?php
// Memanggil file pengelola data
require "config/data.php";

// Mengambil id dari alamat dan mengubahnya menjadi angka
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

// Mengisi form dengan nama siswa saat ini
$isi_nama = $siswa["nama"];
// Mengisi form dengan nilai Matematika saat ini
$isi_matematika = $siswa["matematika"];
// Mengisi form dengan nilai Bahasa Indonesia saat ini
$isi_bahasa_indonesia = $siswa["bahasa_indonesia"];
// Mengisi form dengan nilai IPA saat ini
$isi_ipa = $siswa["ipa"];

// Jika form edit dikirim (metode POST)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Mengambil nama baru dari form
    $isi_nama = trim($_POST["nama"] ?? "");
    // Mengambil nilai Matematika baru
    $isi_matematika = $_POST["matematika"] ?? "";
    // Mengambil nilai Bahasa Indonesia baru
    $isi_bahasa_indonesia = $_POST["bahasa_indonesia"] ?? "";
    // Mengambil nilai IPA baru
    $isi_ipa = $_POST["ipa"] ?? "";

    // Memeriksa isian form
    $pesan_error = periksaInput($isi_nama, $isi_matematika, $isi_bahasa_indonesia, $isi_ipa);

    // Jika tidak ada error
    if ($pesan_error == "") {
        // Mengambil semua data siswa
        $daftar_siswa = ambilSemuaSiswa();
        // Memeriksa siswa satu per satu (nomor = posisi dalam daftar)
        foreach ($daftar_siswa as $nomor => $data_siswa) {
            // Jika id sama dengan siswa yang sedang diedit
            if ($data_siswa["id"] == $id) {
                // Mengganti nama dengan yang baru
                $daftar_siswa[$nomor]["nama"] = $isi_nama;
                // Mengganti nilai Matematika
                $daftar_siswa[$nomor]["matematika"] = (int) $isi_matematika;
                // Mengganti nilai Bahasa Indonesia
                $daftar_siswa[$nomor]["bahasa_indonesia"] = (int) $isi_bahasa_indonesia;
                // Mengganti nilai IPA
                $daftar_siswa[$nomor]["ipa"] = (int) $isi_ipa;
            }
        }
        // Menyimpan perubahan ke file
        simpanSemuaSiswa($daftar_siswa);
        // Menyiapkan pesan berhasil
        aturPesan("berhasil", "Data siswa berhasil diperbarui.");
        // Kembali ke dashboard
        pindahHalaman("index.php");
    }

    // Jika ada error, siapkan pesan gagal
    aturPesan("gagal", $pesan_error);
}

// Mengatur judul tab halaman
$judul_halaman = "Edit Siswa";
// Mengatur deskripsi singkat di header
$deskripsi_halaman = "Ubah data nama dan nilai siswa.";
// Mengatur alamat tujuan form (halaman edit ini sendiri, membawa id)
$alamat_form = "edit.php?id=" . $id;
// Mengatur tulisan tombol form
$teks_tombol = "Simpan Perubahan";
// Menampilkan tombol Batal di form edit
$tampilkan_batal = true;

// Memanggil bagian atas halaman
require "layout/atas.php";
?>

<!-- Kartu form edit siswa -->
<section class="kartu">
    <!-- Judul kartu -->
    <h2 class="judul-kartu">Edit Data Siswa</h2>
    <!-- Memanggil form siswa yang dipakai bersama -->
    <?php require "layout/form_siswa.php"; ?>
</section>

<?php
// Memanggil bagian bawah halaman
require "layout/bawah.php";
?>