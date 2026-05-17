<?php 
include 'koneksi.php';
$edit = false;
$data = null;

if(isset($_GET['id'])){
    $edit = true;
    $id = $_GET['id'];
    $q = $conn->query("SELECT * FROM produk WHERE id='$id'");
    $data = $q->fetch();
}
// Ambil data jenjang dari database (Urut berdasarkan ID yang sudah kamu set lewat SQL)
$jenis = $conn->query("SELECT * FROM jenis ORDER BY id ASC");
?>

<style>
    /* Card Form Premium Dark */
    .form-card-modern {
        background: #1e293b;
        border-radius: 30px;
        padding: 45px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        box-shadow: 0 25px 50px rgba(0,0,0,0.5);
        color: white;
    }

    .form-label {
        color: #60a5fa !important;
        font-weight: 800;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 1.5px;
        margin-bottom: 12px;
        display: block;
    }

    /* FIX: Teks Pemberitahuan (Placeholder) agar Terang */
    .form-control::placeholder {
        color: rgba(255, 255, 255, 0.4) !important;
        font-style: italic;
    }

    /* FIX: Input & Select agar Teks Putih & Jelas */
    .form-control, .form-select {
        background-color: #0f172a !important;
        color: #ffffff !important; 
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        border-radius: 15px !important;
        padding: 14px 20px !important;
    }

    /* Warna Teks saat daftar pilihan dropdown terbuka */
    .form-select option {
        background-color: #1e293b !important;
        color: #ffffff !important;
    }

    .form-control:focus, .form-select:focus {
        border-color: #3b82f6 !important;
        box-shadow: 0 0 20px rgba(59, 130, 246, 0.3) !important;
        background-color: #0f172a !important;
    }

    .btn-save-premium {
        background: linear-gradient(135deg, #3b82f6, #6366f1);
        border: none; border-radius: 50px; padding: 16px;
        font-weight: 800; color: white; width: 100%;
        margin-top: 25px; transition: 0.4s;
        text-transform: uppercase; letter-spacing: 1px;
    }

    .btn-save-premium:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 30px rgba(59, 130, 246, 0.5);
    }
</style>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="form-card-modern">
                <div class="text-center mb-5">
                    <h2 class="fw-bold mb-1 text-white"><?= $edit ? 'Edit Study Journey' : 'Add New Study' ?></h2>
                    <p class="text-secondary small">Pastikan semua data terisi dengan benar</p>
                </div>

                <form action="controller/Produk.php" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?= $data['id'] ?? '' ?>">

                    <!-- NAMA STUDI -->
                    <div class="mb-4">
                        <label class="form-label">Nama Studi / Bidang</label>
                        <input type="text" name="nama" class="form-control" value="<?= $data['nama'] ?? '' ?>" placeholder="Misal: Teknik Informatika" required>
                    </div>

                    <!-- JENJANG PENDIDIKAN (Ambil dari DB agar SMK di bawah SMA) -->
                    <div class="mb-4">
                        <label class="form-label">Jenjang Pendidikan</label>
                        <select name="idlevel" class="form-select" required>
                            <option value="" disabled <?= !$edit ? 'selected' : '' ?>>-- Pilih Jenjang --</option>
                            <?php while($j = $jenis->fetch()){ ?>
                                <option value="<?= $j['id'] ?>" <?= ($data && $data['idlevel'] == $j['id']) ? 'selected' : '' ?>>
                                    <?= $j['nama_level'] ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <!-- INSTANSI -->
                    <div class="mb-4">
                        <label class="form-label">Instansi / Universitas</label>
                        <input type="text" name="sekolah" class="form-control" value="<?= $data['sekolah'] ?? '' ?>" placeholder="Misal: STT Terpadu Nurul Fikri">
                    </div>

                    <!-- TAHUN LULUS (Model Pilihan Dropdown) -->
                    <div class="mb-4">
                        <label class="form-label">Tahun Lulus</label>
                        <select name="tahun_lulus" class="form-select" required>
                            <option value="" disabled <?= !$edit ? 'selected' : '' ?>>-- Pilih Tahun --</option>
                            <?php
                            $tahun_sekarang = date('Y');
                            for ($i = $tahun_sekarang; $i >= 1990; $i--) {
                                $selected = ($data && $data['tahun_lulus'] == $i) ? 'selected' : '';
                                echo "<option value='$i' $selected>$i</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <!-- DESKRIPSI -->
                    <div class="mb-4">
                        <label class="form-label">Deskripsi Pengalaman</label>
                        <textarea name="keterangan" class="form-control" rows="4" placeholder="Tuliskan pengalaman atau pencapaian kamu..."><?= $data['keterangan'] ?? '' ?></textarea>
                    </div>

                    <!-- FOTO -->
                    <div class="mb-4">
                        <label class="form-label">Update Foto / Logo</label>
                        <input type="file" name="foto" class="form-control">
                    </div>

                    <button name="simpan" type="submit" class="btn btn-save-premium">
                        <i class="fa fa-save me-2"></i> <?= $edit ? 'Simpan Perubahan' : 'Tambah Data Baru' ?>
                    </button>
                    
                    <div class="text-center mt-4">
                        <a href="index.php?page=produk" class="text-secondary text-decoration-none small">
                            <i class="fa fa-arrow-left me-1"></i> Batal dan Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
