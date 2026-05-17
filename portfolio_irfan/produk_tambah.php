<?php
session_start();
if($_SESSION['role'] != 'admin'){
    echo "<script>alert('Anda tidak punya akses untuk mengubah data!'); window.location='index.php?page=produk';</script>";
    exit();
}
?>

<div class="card border-0 shadow-lg rounded-4 p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold m-0">Tambah Riwayat Studi</h3>
        <a href="index.php?page=produk" class="btn btn-secondary btn-sm">Kembali</a>
    </div>

    <form action="produk_simpan.php" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label fw-bold">Jenjang Pendidikan</label>
            <select name="idlevel" class="form-select" required>
                <option value="">-- Pilih Jenjang --</option>
                <?php 
                // $conn sudah ada dari index.php
                $jenis = $conn->query("SELECT * FROM jenis");
                while($row = $jenis->fetch()){
                    echo "<option value='$row[id]'>$row[nama_level]</option>";
                }
                ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Nama Sekolah/Instansi</label>
            <input type="text" name="sekolah" class="form-control" placeholder="Contoh: Universitas Indonesia" required>
        </div>

        <div class="mb-3">
    <label class="form-label fw-bold">Tahun Lulus</label>
    <div class="input-group">
        <span class="input-group-text"><i class="fa fa-calendar-alt"></i></span>
        <select name="tahun_lulus" class="form-select form-control" required>
            <option value="" disabled selected>-- Pilih Tahun --</option>
            <?php
            // Mengambil tahun sekarang secara otomatis
            $tahun_sekarang = date('Y');
            
            // Membuat pilihan tahun dari tahun ini mundur ke 1990
            for ($i = $tahun_sekarang; $i >= 1990; $i--) {
                // Tambahkan pengecekan jika sedang mode EDIT (agar tahun lama terpilih otomatis)
                // Contoh: $selected = ($i == $data_edit['tahun']) ? 'selected' : '';
                echo "<option value='$i'>$i</option>";
            }
            ?>
        </select>
    </div>
</div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Foto/Sertifikat</label>
                <input type="file" name="foto" class="form-control">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Keterangan Singkat</label>
            <textarea name="keterangan" class="form-control" rows="3" placeholder="Ceritakan singkat tentang studi ini..."></textarea>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Simpan Data Studi</button>
    </form>
</div>
