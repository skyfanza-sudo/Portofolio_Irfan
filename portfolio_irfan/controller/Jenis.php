<?php
include '../koneksi.php';
if(isset($_POST['simpan'])){
$nama=$_POST['nama_level'];
$conn->query("INSERT INTO jenis(nama_level) VALUES('$nama')");
header('location:../index.php?page=jenis');
}
if(isset($_GET['hapus'])){
$id=$_GET['hapus'];
$conn->query("DELETE FROM jenis WHERE id='$id'");
header('location:../index.php?page=jenis');
}
?>