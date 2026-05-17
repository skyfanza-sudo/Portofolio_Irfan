<?php
session_start();
include 'koneksi.php';
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    echo "<script>alert('Anda tidak punya akses untuk mengubah data!'); window.location='index.php?page=produk';</script>";
    exit();
}

// 2. PROTEKSI: Cek apakah yang akses adalah ADMIN
// Jika bukan admin, tendang balik ke halaman produk
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "<script>
            alert('Akses Ditolak! Hanya Admin yang boleh menghapus data.');
            window.location='index.php?page=produk';
          </script>";
    exit();
}

// 3. PROSES HAPUS
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    // Ambil nama file foto dulu supaya bisa dihapus dari folder img (biar gak nyampah)
    $stmt = $conn->prepare('SELECT foto FROM produk WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $data_foto = $stmt->fetch();

    if ($data_foto && !empty($data_foto['foto'])) {
        $filePath = __DIR__ . '/img/' . $data_foto['foto'];
        if (file_exists($filePath)) {
            @unlink($filePath);
        }
    }

    // Eksekusi hapus data di database
    $del = $conn->prepare('DELETE FROM produk WHERE id = :id');
    $res = $del->execute([':id' => $id]);

    if ($res) {
        echo "<script>
                alert('Data berhasil dihapus!');
                window.location='index.php?page=produk';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menghapus data!');
                window.location='index.php?page=produk';
              </script>";
    }
} else {
    // Jika tidak ada ID, balikkan saja
    header("location:index.php?page=produk");
}
?>
