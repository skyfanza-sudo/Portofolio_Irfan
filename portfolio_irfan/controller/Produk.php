<?php
/**
 * Secure Produk controller
 * - Prepared statements
 * - Safe file uploads
 * - Clear error output in development
 */
include __DIR__ . '/../koneksi.php';

// Development error reporting (disable in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

try {
    // Handle save (insert/update)
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan'])) {
        $id = !empty($_POST['id']) ? (int)$_POST['id'] : null;
        $nama = trim($_POST['nama'] ?? '');
        $idlevel = isset($_POST['idlevel']) ? (int)$_POST['idlevel'] : 0;
        $sekolah = trim($_POST['sekolah'] ?? '');
        $tahun = trim($_POST['tahun_lulus'] ?? null);
        $ket = trim($_POST['keterangan'] ?? '');

        // Upload handling
        $fotoName = null;
        if (!empty($_FILES['foto']['name']) && is_uploaded_file($_FILES['foto']['tmp_name'])) {
            $orig = basename($_FILES['foto']['name']);
            $ext = pathinfo($orig, PATHINFO_EXTENSION);
            $safeBase = preg_replace('/[^a-zA-Z0-9_-]/', '_', pathinfo($orig, PATHINFO_FILENAME));
            $fotoName = $safeBase . '_' . time() . ($ext ? '.' . $ext : '');
            $dest = __DIR__ . '/../img/' . $fotoName;
            if (!move_uploaded_file($_FILES['foto']['tmp_name'], $dest)) {
                throw new RuntimeException('Gagal memindahkan file upload. Periksa izin folder img/.');
            }
        }

        if ($id) {
            // Update
            if ($fotoName) {
                $sql = "UPDATE produk SET nama = :nama, idlevel = :idlevel, sekolah = :sekolah, tahun_lulus = :tahun, keterangan = :ket, foto = :foto WHERE id = :id";
                $stmt = $conn->prepare($sql);
                $stmt->execute([
                    ':nama' => $nama,
                    ':idlevel' => $idlevel,
                    ':sekolah' => $sekolah,
                    ':tahun' => $tahun,
                    ':ket' => $ket,
                    ':foto' => $fotoName,
                    ':id' => $id,
                ]);
            } else {
                $sql = "UPDATE produk SET nama = :nama, idlevel = :idlevel, sekolah = :sekolah, tahun_lulus = :tahun, keterangan = :ket WHERE id = :id";
                $stmt = $conn->prepare($sql);
                $stmt->execute([
                    ':nama' => $nama,
                    ':idlevel' => $idlevel,
                    ':sekolah' => $sekolah,
                    ':tahun' => $tahun,
                    ':ket' => $ket,
                    ':id' => $id,
                ]);
            }
        } else {
            // Insert
            $sql = "INSERT INTO produk (nama, idlevel, sekolah, tahun_lulus, keterangan, foto) VALUES (:nama, :idlevel, :sekolah, :tahun, :ket, :foto)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':nama' => $nama,
                ':idlevel' => $idlevel,
                ':sekolah' => $sekolah,
                ':tahun' => $tahun,
                ':ket' => $ket,
                ':foto' => $fotoName,
            ]);
        }

        header('Location: ../index.php?page=produk');
        exit;
    }

    // Handle delete via ?hapus=ID
    if (isset($_GET['hapus'])) {
        $id = (int)$_GET['hapus'];

        // remove file if exists
        $q = $conn->prepare('SELECT foto FROM produk WHERE id = :id');
        $q->execute([':id' => $id]);
        $row = $q->fetch();
        if ($row && !empty($row['foto'])) {
            $file = __DIR__ . '/../img/' . $row['foto'];
            if (file_exists($file)) @unlink($file);
        }

        $d = $conn->prepare('DELETE FROM produk WHERE id = :id');
        $d->execute([':id' => $id]);

        header('Location: ../index.php?page=produk');
        exit;
    }

} catch (Exception $e) {
    echo "<h3>Terjadi error:</h3>";
    echo "<pre>" . htmlspecialchars($e->getMessage()) . "</pre>";
    echo "<p><a href='../index.php?page=produk'>Kembali</a></p>";
    exit;
}

?>
                                throw new RuntimeException('Gagal memindahkan file upload. Periksa izin folder img/.');
                            }
                        }

                        if ($id) {
                            // UPDATE
                            if ($fotoName) {
                                $sql = "UPDATE produk SET nama = :nama, idlevel = :idlevel, sekolah = :sekolah, tahun_lulus = :tahun, keterangan = :ket, foto = :foto WHERE id = :id";
                                $stmt = $conn->prepare($sql);
                                $stmt->execute([
                                    ':nama' => $nama,
                                    ':idlevel' => $idlevel,
                                    ':sekolah' => $sekolah,
                                    ':tahun' => $tahun,
                                    ':ket' => $ket,
                                    ':foto' => $fotoName,
                                    ':id' => $id,
                                ]);
                            } else {
                                $sql = "UPDATE produk SET nama = :nama, idlevel = :idlevel, sekolah = :sekolah, tahun_lulus = :tahun, keterangan = :ket WHERE id = :id";
                                $stmt = $conn->prepare($sql);
                                $stmt->execute([
                                    ':nama' => $nama,
                                    ':idlevel' => $idlevel,
                                    ':sekolah' => $sekolah,
                                    ':tahun' => $tahun,
                                    ':ket' => $ket,
                                    ':id' => $id,
                                ]);
                            }
                        } else {
                            // INSERT
                            $sql = "INSERT INTO produk (nama, idlevel, sekolah, tahun_lulus, keterangan, foto) VALUES (:nama, :idlevel, :sekolah, :tahun, :ket, :foto)";
                            $stmt = $conn->prepare($sql);
                            $stmt->execute([
                                ':nama' => $nama,
                                ':idlevel' => $idlevel,
                                ':sekolah' => $sekolah,
                                ':tahun' => $tahun,
                                ':ket' => $ket,
                                ':foto' => $fotoName,
                            ]);
                        }

                        header('Location: ../index.php?page=produk');
                        exit;
                    }

                    // ===== DELETE via controller (optional) =====
                    if (isset($_GET['hapus'])) {
                        $id = (int)$_GET['hapus'];

                        // delete file if exists
                        $q = $conn->prepare('SELECT foto FROM produk WHERE id = :id');
                        $q->execute([':id' => $id]);
                        $row = $q->fetch();
                        if ($row && !empty($row['foto'])) {
                            $file = __DIR__ . '/../img/' . $row['foto'];
                            if (file_exists($file)) @unlink($file);
                        }

                        $d = $conn->prepare('DELETE FROM produk WHERE id = :id');
                        $d->execute([':id' => $id]);

                        header('Location: ../index.php?page=produk');
                        exit;
                    }

                } catch (Exception $e) {
                    // Show a helpful error during development
                    echo "<h3>Terjadi error:</h3>";
                    echo "<pre>" . htmlspecialchars($e->getMessage()) . "</pre>";
                    echo "<p><a href='../index.php?page=produk'>Kembali</a></p>";
                    exit;
                }
                ?>