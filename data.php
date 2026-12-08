<?php

// Memulai session (dipakai untuk menyimpan pesan berhasil/gagal antar halaman)
if (session_status() === PHP_SESSION_NONE) {
    // Menjalankan session jika belum berjalan
    session_start();
}

$lokasi_file_data = __DIR__ . "/../data/siswa.json";

function ambilSemuaSiswa()
{
    // Mengambil variabel lokasi file dari luar fungsi
    global $lokasi_file_data;
    // Jika file belum ada
    if (!file_exists($lokasi_file_data)) {
        // Kembalikan array kosong
        return [];
    }
    // Membaca isi file sebagai teks
    $isi_file = file_get_contents($lokasi_file_data);
    // Mengubah teks JSON menjadi array PHP
    $daftar_siswa = json_decode($isi_file, true);
    // Jika hasilnya bukan array (file kosong atau rusak)
    if (!is_array($daftar_siswa)) {
        // Kembalikan array kosong
        return [];
    }
    // Mengembalikan daftar siswa
    return $daftar_siswa;
}

// Fungsi untuk menyimpan array daftar siswa ke file
function simpanSemuaSiswa($daftar_siswa)
{
    // Mengambil variabel lokasi file dari luar fungsi
    global $lokasi_file_data;
    // Mengubah array menjadi teks JSON yang rapi
    $teks_json = json_encode(array_values($daftar_siswa), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    // Menulis teks JSON ke file
    file_put_contents($lokasi_file_data, $teks_json, LOCK_EX);
}

// Fungsi untuk mencari satu siswa berdasarkan id
function cariSiswaBerdasarkanId($id)
{
    // Mengambil semua siswa
    $daftar_siswa = ambilSemuaSiswa();
    // Memeriksa siswa satu per satu
    foreach ($daftar_siswa as $siswa) {
        // Jika id siswa sama dengan id yang dicari
        if ($siswa["id"] == $id) {
            // Kembalikan data siswa tersebut
            return $siswa;
        }
    }
    // Jika tidak ketemu, kembalikan null (kosong)
    return null;
}

// Fungsi untuk membuat id baru (id terbesar + 1)
function buatIdBaru()
{
    // Mengambil semua siswa
    $daftar_siswa = ambilSemuaSiswa();
    // Id terbesar awalnya 0
    $id_terbesar = 0;
    // Memeriksa siswa satu per satu
    foreach ($daftar_siswa as $siswa) {
        // Jika id siswa ini lebih besar dari id terbesar
        if ($siswa["id"] > $id_terbesar) {
            // Simpan sebagai id terbesar yang baru
            $id_terbesar = $siswa["id"];
        }
    }
    // Mengembalikan id terbesar ditambah 1
    return $id_terbesar + 1;
}

// Fungsi untuk menghitung total nilai: Matematika + Bahasa Indonesia + IPA
function hitungTotal($siswa)
{
    // Menjumlahkan ketiga nilai
    return $siswa["matematika"] + $siswa["bahasa_indonesia"] + $siswa["ipa"];
}

// Fungsi untuk menghitung rata-rata: total dibagi 3
function hitungRataRata($siswa)
{
    // Total nilai dibagi 3 mata pelajaran
    return hitungTotal($siswa) / 3;
}

// Fungsi untuk menentukan status kelulusan
function tentukanStatus($siswa)
{
    // Jika rata-rata minimal 70
    if (hitungRataRata($siswa) >= 70) {
        // Status LULUS
        return "LULUS";
    }
    // Jika tidak, status TIDAK LULUS
    return "TIDAK LULUS";
}

// Fungsi untuk menghitung statistik dashboard dari semua siswa
function hitungStatistik($daftar_siswa)
{
    // Menghitung jumlah siswa
    $jumlah_siswa = count($daftar_siswa);
    // Jika belum ada siswa
    if ($jumlah_siswa == 0) {
        // Kembalikan semua statistik bernilai nol
        return ["jumlah" => 0, "tertinggi" => 0, "terendah" => 0, "rata_rata" => 0, "nama_tertinggi" => "-", "nama_terendah" => "-"];
    }
    // Rata-rata siswa pertama dijadikan nilai awal pembanding
    $rata_tertinggi = hitungRataRata($daftar_siswa[0]);
    // Nilai terendah awalnya sama dengan nilai tertinggi
    $rata_terendah = $rata_tertinggi;
    // Nama pemilik nilai tertinggi awalnya siswa pertama
    $nama_tertinggi = $daftar_siswa[0]["nama"];
    // Nama pemilik nilai terendah awalnya siswa pertama
    $nama_terendah = $daftar_siswa[0]["nama"];
    // Penampung jumlah seluruh rata-rata
    $jumlah_semua_rata = 0;
    // Memeriksa siswa satu per satu
    foreach ($daftar_siswa as $siswa) {
        // Menghitung rata-rata siswa ini
        $rata = hitungRataRata($siswa);
        // Menambahkan ke jumlah seluruh rata-rata
        $jumlah_semua_rata += $rata;
        // Jika lebih besar dari nilai tertinggi saat ini
        if ($rata > $rata_tertinggi) {
            // Simpan sebagai nilai tertinggi baru
            $rata_tertinggi = $rata;
            // Simpan nama pemiliknya
            $nama_tertinggi = $siswa["nama"];
        }
        // Jika lebih kecil dari nilai terendah saat ini
        if ($rata < $rata_terendah) {
            // Simpan sebagai nilai terendah baru
            $rata_terendah = $rata;
            // Simpan nama pemiliknya
            $nama_terendah = $siswa["nama"];
        }
    }
    // Mengembalikan semua hasil perhitungan
    return [
        // Jumlah siswa
        "jumlah" => $jumlah_siswa,
        // Rata-rata tertinggi
        "tertinggi" => $rata_tertinggi,
        // Rata-rata terendah
        "terendah" => $rata_terendah,
        // Rata-rata seluruh siswa
        "rata_rata" => $jumlah_semua_rata / $jumlah_siswa,
        // Nama pemilik nilai tertinggi
        "nama_tertinggi" => $nama_tertinggi,
        // Nama pemilik nilai terendah
        "nama_terendah" => $nama_terendah
    ];
}

// Fungsi untuk memeriksa apakah nilai berupa angka bulat 0 sampai 100
function nilaiValid($nilai)
{
    // Memeriksa nilai: harus bilangan bulat dengan batas 0 sampai 100
    $hasil = filter_var($nilai, FILTER_VALIDATE_INT, ["options" => ["min_range" => 0, "max_range" => 100]]);
    // Jika hasilnya bukan false berarti nilai valid
    return $hasil !== false;
}

// Fungsi untuk memeriksa seluruh isi form, mengembalikan pesan error (kosong jika aman)
function periksaInput($nama, $matematika, $bahasa_indonesia, $ipa)
{
    // Jika nama kosong
    if (trim($nama) === "") {
        // Kembalikan pesan error nama
        return "Nama siswa tidak boleh kosong.";
    }
    // Jika salah satu nilai tidak valid
    if (!nilaiValid($matematika) || !nilaiValid($bahasa_indonesia) || !nilaiValid($ipa)) {
        // Kembalikan pesan error nilai
        return "Nilai harus berupa angka bulat 0 sampai 100.";
    }
    // Jika semua aman, kembalikan teks kosong
    return "";
}

// Fungsi untuk mengamankan teks sebelum ditampilkan di HTML (mencegah kode berbahaya)
function amankan($teks)
{
    // Mengubah karakter khusus menjadi aman
    return htmlspecialchars((string) $teks, ENT_QUOTES, "UTF-8");
}

// Fungsi untuk menampilkan angka desimal dengan 2 angka di belakang koma
function formatAngka($angka)
{
    // Contoh hasil: 85,50
    return number_format($angka, 2, ",", ".");
}

// Fungsi untuk menyimpan pesan berhasil/gagal ke session
function aturPesan($jenis, $teks)
{
    // Menyimpan jenis pesan (berhasil atau gagal)
    $_SESSION["jenis_pesan"] = $jenis;
    // Menyimpan isi pesan
    $_SESSION["pesan"] = $teks;
}

// Fungsi untuk pindah ke halaman lain
function pindahHalaman($alamat)
{
    // Mengirim perintah pindah halaman ke browser
    header("Location: " . $alamat);
    // Menghentikan program agar kode di bawahnya tidak dijalankan
    exit;
}