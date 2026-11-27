<?php
include "../../../config/koneksi.php";

// Hapus semua data siswa
$query = "DELETE FROM siswa";
mysqli_query($koneksi, $query);

// Redirect kembali ke halaman utama dengan notifikasi
header("Location: ../../dashboard.php?hal=siswa&pesan=sukses_hapus");
exit();
?>
