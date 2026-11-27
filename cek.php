<?php 
include "config/koneksi.php";
session_start();

// NGAMBIL DARI FORM LOGIN
$nis = $_POST['nis'];

// CEK DATA DI DATABASE
$cek = mysqli_query($koneksi,"SELECT * FROM siswa WHERE nis='$nis'");
$result = mysqli_num_rows($cek);

// HASIL PENGECEKAN KALAU TRUE
if ($result == true) {
    $_SESSION['nis'] = $nis;
    define('Home',TRUE);
    header('location:portal.php');
    
} else {
    header ('location:index.php');
}
?>