<?php
// Pastikan file koneksi sudah disertakan
include 'koneksi.php'; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $idlevel     = $_POST['idlevel'];
    $sekolah     = $_POST['sekolah'];
    $tahun_lulus = $_POST['tahun_lulus'];
    $keterangan  = $_POST['keterangan'];

    // --- Logika Upload Foto ---
    $nama_foto = $_FILES['foto']['name'];
    $tmp_name  = $_FILES['foto']['tmp_name'];
    
    // Beri nama unik pada foto agar tidak bentrok
    $foto_baru = date('dmYHis') . $nama_foto;
    $path      = "img/" . $foto_baru; // Pastikan folder 'img' sudah ada

    if (move_uploaded_file($tmp_name, $path)) {
        // Jika upload berhasil, simpan ke database menggunakan PDO
        $sql = "INSERT INTO produk (idlevel, sekolah, tahun_lulus, foto, keterangan) 
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        
        if ($stmt->execute([$idlevel, $sekolah, $tahun_lulus, $foto_baru, $keterangan])) {
            echo "<script>alert('Data Berhasil Disimpan!'); window.location='index.php?page=produk';</script>";
        } else {
            echo "Gagal menyimpan ke database.";
        }
    } else {
        echo "Gagal mengunggah gambar.";
    }
}
?>
