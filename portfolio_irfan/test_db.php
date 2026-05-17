<?php
include 'koneksi.php';
try {
    $tables = ['produk', 'jenis', 'admin', 'users'];
    foreach ($tables as $t) {
        $q = $conn->query("SELECT COUNT(*) AS c FROM $t");
        $r = $q->fetch();
        echo "Table $t: " . ($r['c'] ?? '0') . "<br>";
    }
} catch (Exception $e) {
    echo "Error: " . htmlspecialchars($e->getMessage());
}

echo "<p>Jika Anda melihat hasil counts, koneksi dan schema dasar sudah OK.</p>";
?>