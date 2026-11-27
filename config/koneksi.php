<?php  
$host = "localhost";
$user = "root";
$pass = "";
$db = "kelulusan";

// Aktifkan mode error dan exception handling
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $koneksi = new mysqli($host, $user, $pass, $db);
    $koneksi->set_charset("utf8mb4"); // Atur charset agar lebih aman
} catch (Exception $e) {
    error_log($e->getMessage()); // Simpan error ke log, jangan ditampilkan langsung
    die("Terjadi kesalahan pada koneksi database. Silakan coba lagi nanti.");
}
?>
