<!-- Form data siswa, dikirim dengan metode POST ke alamat yang ditentukan halaman -->
<form method="post" action="<?= amankan($alamat_form) ?>" class="form-siswa">
    <!-- Kolom nama siswa (lebar penuh) -->
    <div class="kolom-form kolom-nama">
        <!-- Label nama -->
        <label for="nama">Nama Siswa</label>
        <!-- Isian nama: wajib diisi, maksimal 100 huruf -->
        <input type="text" id="nama" name="nama" maxlength="100" placeholder="Contoh: Andi Pratama" value="<?= amankan($isi_nama) ?>" required>
    </div>
    <!-- Kolom nilai Matematika -->
    <div class="kolom-form">
        <!-- Label Matematika -->
        <label for="matematika">Nilai Matematika</label>
        <!-- Isian angka 0 sampai 100, wajib diisi -->
        <input type="number" id="matematika" name="matematika" min="0" max="100" placeholder="0 - 100" value="<?= amankan($isi_matematika) ?>" required>
    </div>
    <!-- Kolom nilai Bahasa Indonesia -->
    <div class="kolom-form">
        <!-- Label Bahasa Indonesia -->
        <label for="bahasa_indonesia">Nilai Bahasa Indonesia</label>
        <!-- Isian angka 0 sampai 100, wajib diisi -->
        <input type="number" id="bahasa_indonesia" name="bahasa_indonesia" min="0" max="100" placeholder="0 - 100" value="<?= amankan($isi_bahasa_indonesia) ?>" required>
    </div>
    <!-- Kolom nilai IPA -->
    <div class="kolom-form">
        <!-- Label IPA -->
        <label for="ipa">Nilai IPA</label>
        <!-- Isian angka 0 sampai 100, wajib diisi -->
        <input type="number" id="ipa" name="ipa" min="0" max="100" placeholder="0 - 100" value="<?= amankan($isi_ipa) ?>" required>
    </div>
    <!-- Baris tombol -->
    <div class="baris-tombol">
        <!-- Tombol kirim form, tulisannya ditentukan halaman (Tambah Data / Simpan Perubahan) -->
        <button type="submit" class="tombol tombol-biru"><?= amankan($teks_tombol) ?></button>
        <!-- Jika halaman meminta tombol Batal -->
        <?php if ($tampilkan_batal) { ?>
            <!-- Tombol Batal kembali ke dashboard -->
            <a href="index.php" class="tombol tombol-abu">Batal</a>
        <?php } ?>
    </div>
</form>