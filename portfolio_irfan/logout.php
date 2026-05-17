<?php
session_start();
session_destroy(); // Menghapus semua data login

// GANTI baris di bawah ini:
// Dari header("location:login.php");
// MENJADI:
header("location:index.php"); 

exit();
?>
