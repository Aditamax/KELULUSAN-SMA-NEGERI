<?php
include "../../../config/koneksi.php";
include "../../../config/excel_reader2.php";

// Upload file xls
$target = basename($_FILES['file']['name']);
move_uploaded_file($_FILES['file']['tmp_name'], $target);

// Beri izin agar file bisa dibaca
chmod($_FILES['file']['name'], 0644);

// Membaca file xls
$data = new Spreadsheet_Excel_Reader($_FILES['file']['name'], false);
$jumlah_baris = $data->rowcount($sheet_index = 0);

$berhasil = 0;
for ($i = 2; $i <= $jumlah_baris; $i++) {
    // Menangkap data sesuai kolom di file Excel
    $nis        = $data->val($i, 1);
    $nama_siswa  = $data->val($i, 2);
    $kelas       = $data->val($i, 3);
    $keterangan  = $data->val($i, 4);
    $status      = $data->val($i, 5); // Pastikan di file Excel ada kolom untuk status

    // Validasi agar data tidak kosong sebelum dimasukkan ke database
    if (!empty($nis) && !empty($nama_siswa) && !empty($kelas) && !empty($keterangan) && $status !== "") {
        $stmt = mysqli_prepare($koneksi, "INSERT INTO siswa (nis, nama_siswa, kelas, keterangan, status) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssssi", $nis, $nama_siswa, $kelas, $keterangan, $status);
        mysqli_stmt_execute($stmt);
        $berhasil++;
    }
}

// Hapus file setelah diproses
unlink($_FILES['file']['name']);

// Redirect ke halaman dashboard
header('location:../../dashboard.php?hal=siswa');
?>
