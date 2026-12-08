<?php
// Memanggil file pengelola data
require "config/data.php";

// Menyiapkan isian form kosong (dipakai juga untuk mengisi ulang form jika input salah)
$isi_nama = "";
// Isian awal Matematika kosong
$isi_matematika = "";
// Isian awal Bahasa Indonesia kosong
$isi_bahasa_indonesia = "";
// Isian awal IPA kosong
$isi_ipa = "";

// Jika form tambah data dikirim (metode POST)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Mengambil nama dari form (tanda ?? "" artinya: jika tidak ada, pakai teks kosong)
    $isi_nama = trim($_POST["nama"] ?? "");
    // Mengambil nilai Matematika dari form
    $isi_matematika = $_POST["matematika"] ?? "";
    // Mengambil nilai Bahasa Indonesia dari form
    $isi_bahasa_indonesia = $_POST["bahasa_indonesia"] ?? "";
    // Mengambil nilai IPA dari form
    $isi_ipa = $_POST["ipa"] ?? "";

    // Memeriksa isian form, hasilnya pesan error (kosong jika aman)
    $pesan_error = periksaInput($isi_nama, $isi_matematika, $isi_bahasa_indonesia, $isi_ipa);

    // Jika tidak ada error
    if ($pesan_error == "") {
        // Mengambil semua data siswa yang sudah ada
        $daftar_siswa = ambilSemuaSiswa();
        // Menambahkan siswa baru di akhir daftar
        $daftar_siswa[] = [
            // Id baru otomatis
            "id" => buatIdBaru(),
            // Nama siswa
            "nama" => $isi_nama,
            // Nilai Matematika diubah ke angka bulat
            "matematika" => (int) $isi_matematika,
            // Nilai Bahasa Indonesia diubah ke angka bulat
            "bahasa_indonesia" => (int) $isi_bahasa_indonesia,
            // Nilai IPA diubah ke angka bulat
            "ipa" => (int) $isi_ipa
        ];
        // Menyimpan daftar siswa ke file
        simpanSemuaSiswa($daftar_siswa);
        // Menyiapkan pesan berhasil
        aturPesan("berhasil", "Data siswa berhasil ditambahkan.");
        // Memuat ulang halaman agar form kosong lagi dan data tidak terkirim dua kali
        pindahHalaman("index.php");
    }

    // Jika sampai sini, berarti ada error: siapkan pesan gagal
    aturPesan("gagal", $pesan_error);
}

// Mengambil semua data siswa untuk dihitung statistiknya
$semua_siswa = ambilSemuaSiswa();
// Menghitung statistik (jumlah, tertinggi, terendah, rata-rata)
$statistik = hitungStatistik($semua_siswa);

// Mengambil kata pencarian dari alamat (jika ada)
$kata_cari = trim($_GET["cari"] ?? "");
// Menyiapkan daftar siswa yang akan ditampilkan di tabel
$siswa_tampil = [];
// Memeriksa siswa satu per satu
foreach ($semua_siswa as $siswa) {
    // Jika tidak sedang mencari, atau nama siswa mengandung kata pencarian
    if ($kata_cari == "" || stripos($siswa["nama"], $kata_cari) !== false) {
        // Masukkan siswa ini ke daftar tampil
        $siswa_tampil[] = $siswa;
    }
}

// Menyiapkan data empat kartu statistik agar bisa ditampilkan dengan satu perulangan
$kartu_statistik = [
    // Kartu 1: jumlah siswa
    ["judul" => "Jumlah Siswa", "angka" => $statistik["jumlah"], "keterangan" => "Siswa terdaftar"],
    // Kartu 2: nilai tertinggi
    ["judul" => "Nilai Tertinggi", "angka" => formatAngka($statistik["tertinggi"]), "keterangan" => "Rata-rata tertinggi: " . $statistik["nama_tertinggi"]],
    // Kartu 3: nilai terendah
    ["judul" => "Nilai Terendah", "angka" => formatAngka($statistik["terendah"]), "keterangan" => "Rata-rata terendah: " . $statistik["nama_terendah"]],
    // Kartu 4: rata-rata seluruh siswa
    ["judul" => "Rata-rata Seluruh Siswa", "angka" => formatAngka($statistik["rata_rata"]), "keterangan" => "Rata-rata semua siswa"]
];

// Mengatur judul tab halaman
$judul_halaman = "Dashboard";
// Mengatur deskripsi singkat di header
$deskripsi_halaman = "Kelola data nilai siswa, hitung total dan rata-rata, serta tentukan status kelulusan dengan mudah.";
// Mengatur alamat tujuan form (form tambah dikirim ke halaman ini sendiri)
$alamat_form = "index.php";
// Mengatur tulisan tombol form
$teks_tombol = "Tambah Data";
// Tombol Batal tidak ditampilkan di form tambah
$tampilkan_batal = false;

// Memanggil bagian atas halaman
require "layout/atas.php";
?>

<!-- Bagian empat kartu statistik -->
<section class="kartu-statistik">
    <!-- Mengulang untuk setiap kartu statistik -->
    <?php foreach ($kartu_statistik as $kartu) { ?>
        <!-- Satu kartu statistik -->
        <div class="kartu">
            <!-- Judul kartu -->
            <p class="label-statistik"><?= amankan($kartu["judul"]) ?></p>
            <!-- Angka besar pada kartu -->
            <p class="angka-statistik"><?= amankan($kartu["angka"]) ?></p>
            <!-- Keterangan kecil di bawah angka -->
            <p class="keterangan-statistik"><?= amankan($kartu["keterangan"]) ?></p>
        </div>
    <?php } ?>
</section>

<!-- Kartu form tambah data siswa -->
<section class="kartu">
    <!-- Judul kartu form -->
    <h2 class="judul-kartu">Tambah Data Siswa</h2>
    <!-- Memanggil form siswa yang dipakai bersama -->
    <?php require "layout/form_siswa.php"; ?>
</section>

<!-- Kartu tabel daftar nilai siswa -->
<section class="kartu">
    <!-- Bagian kepala kartu: judul dan kolom pencarian -->
    <div class="kartu-kepala">
        <!-- Judul tabel -->
        <h2 class="judul-kartu">Daftar Nilai Siswa</h2>
        <!-- Form pencarian (metode GET agar kata cari muncul di alamat) -->
        <form method="get" action="index.php" class="form-cari">
            <!-- Isian kata pencarian -->
            <input type="text" name="cari" placeholder="Cari nama siswa..." value="<?= amankan($kata_cari) ?>">
            <!-- Tombol cari -->
            <button type="submit" class="tombol tombol-biru">Cari</button>
            <!-- Jika sedang mencari, tampilkan tombol Reset -->
            <?php if ($kata_cari != "") { ?>
                <!-- Tombol reset menampilkan semua data lagi -->
                <a href="index.php" class="tombol tombol-abu">Reset</a>
            <?php } ?>
        </form>
    </div>

    <!-- Pembungkus tabel agar bisa digeser ke samping di layar kecil -->
    <div class="tabel-bungkus">
        <!-- Tabel daftar nilai -->
        <table>
            <!-- Kepala tabel -->
            <thead>
                <tr>
                    <!-- Judul-judul kolom -->
                    <th>No</th>
                    <th>Nama Siswa</th>
                    <th>Matematika</th>
                    <th>Bahasa Indonesia</th>
                    <th>IPA</th>
                    <th>Total Nilai</th>
                    <th>Rata-rata</th>
                    <th>Keterangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <!-- Isi tabel -->
            <tbody>
                <!-- Jika tidak ada data yang ditampilkan -->
                <?php if (count($siswa_tampil) == 0) { ?>
                    <tr>
                        <!-- Satu sel selebar 9 kolom berisi pesan data kosong -->
                        <td colspan="9" class="data-kosong">Data siswa tidak ditemukan.</td>
                    </tr>
                <?php } ?>

                <!-- Nomor urut awal -->
                <?php $nomor = 1; ?>
                <!-- Mengulang untuk setiap siswa yang ditampilkan -->
                <?php foreach ($siswa_tampil as $siswa) { ?>
                    <?php
                    // Menghitung total nilai siswa
                    $total = hitungTotal($siswa);
                    // Menghitung rata-rata siswa
                    $rata_rata = hitungRataRata($siswa);
                    // Menentukan status LULUS atau TIDAK LULUS
                    $status = tentukanStatus($siswa);
                    // Memilih warna badge: hijau untuk LULUS, merah untuk TIDAK LULUS
                    $warna_badge = ($status == "LULUS") ? "badge-hijau" : "badge-merah";
                    ?>
                    <tr>
                        <!-- Nomor urut -->
                        <td><?= $nomor ?></td>
                        <!-- Nama siswa -->
                        <td><?= amankan($siswa["nama"]) ?></td>
                        <!-- Nilai Matematika -->
                        <td><?= $siswa["matematika"] ?></td>
                        <!-- Nilai Bahasa Indonesia -->
                        <td><?= $siswa["bahasa_indonesia"] ?></td>
                        <!-- Nilai IPA -->
                        <td><?= $siswa["ipa"] ?></td>
                        <!-- Total nilai -->
                        <td><?= $total ?></td>
                        <!-- Rata-rata nilai -->
                        <td><?= formatAngka($rata_rata) ?></td>
                        <!-- Status kelulusan dalam bentuk badge berwarna -->
                        <td><span class="badge <?= $warna_badge ?>"><?= $status ?></span></td>
                        <!-- Kolom tombol aksi -->
                        <td>
                            <!-- Pembungkus tombol agar sejajar -->
                            <div class="aksi">
                                <!-- Tombol Detail menuju halaman detail membawa id siswa -->
                                <a href="detail.php?id=<?= $siswa["id"] ?>" class="tombol tombol-biru tombol-kecil">Detail</a>
                                <!-- Tombol Edit menuju halaman edit membawa id siswa -->
                                <a href="edit.php?id=<?= $siswa["id"] ?>" class="tombol tombol-abu tombol-kecil">Edit</a>
                                <!-- Form hapus: menampilkan konfirmasi dulu sebelum dikirim -->
                                <form method="post" action="hapus.php" data-nama="<?= amankan($siswa["nama"]) ?>" onsubmit="return konfirmasiHapus(this)">
                                    <!-- Menyimpan id siswa yang akan dihapus (tidak terlihat) -->
                                    <input type="hidden" name="id" value="<?= $siswa["id"] ?>">
                                    <!-- Tombol Hapus -->
                                    <button type="submit" class="tombol tombol-merah tombol-kecil">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <!-- Menambah nomor urut untuk baris berikutnya -->
                    <?php $nomor++; ?>
                <?php } ?>
            </tbody>
        </table>
    </div>
</section>

<?php
// Memanggil bagian bawah halaman
require "layout/bawah.php";
?>