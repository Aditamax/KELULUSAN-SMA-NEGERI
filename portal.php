<?php
session_start();
ob_start();

// Koneksi ke database
include "config/koneksi.php";

// Cek sesi login
if (empty($_SESSION['nis'])) {
    header('location:index.php');
    exit();
}

// Ambil data profil sekolah
$query = mysqli_query($koneksi, "SELECT * FROM profil_sekolah");
$profil = mysqli_fetch_assoc($query) ?? ['gambar' => 'default.png', 'judul_web' => 'Sekolah'];

// Ambil data siswa berdasarkan NIS dari sesi
$nis = $_SESSION['nis'];
$siswa_query = mysqli_query($koneksi, "SELECT * FROM siswa WHERE nis='$nis'");
$siswa = mysqli_fetch_assoc($siswa_query);

// Jika data siswa tidak ditemukan, redirect ke halaman login
if (!$siswa) {
    session_destroy();
    header('location:index.php?error=invalid_session');
    exit();
}

// Ambil data pengumuman
$pengumuman_query = mysqli_query($koneksi, "SELECT * FROM pengumuman");
$pengumuman = mysqli_fetch_assoc($pengumuman_query) ?? ['judul' => '', 'isi' => ''];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="assets/img/<?= htmlspecialchars($profil['gambar']) ?>" type="image/x-icon">
    <title>Home | <?= htmlspecialchars($profil['judul_web']) ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://kit.fontawesome.com/3ba93a3de6.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
     <!-- Modal BUAT PENGUMUMAN -->
     <div class="modal fade" id="pengumuman" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Pengumuman</h5>
                </div>
                <div class="modal-body">
                    <?php
                    $query = mysqli_query($koneksi, "SELECT * FROM pengumuman");
                    $data = mysqli_fetch_array($query);
                    ?>
                    <center>
                        <h3><?= $data['judul'] ?></h3>
                    </center>

                    <center>
                    <p style="word-spacing:5px; line-height:1cm">
                        <?= $data['isi'] ?>
                    </p>
                    </center>
                </div>

                <div class="modal-footer">
                    <button type="button" style="color:white;" class="btn bg-success" data-bs-dismiss="modal">Oke</button>
                </div>
            </div>
        </div>
    </div>
    <!-- TUTUP MODAL PENGUMUMAN -->

    <div class="bg2">
        <!-- NAVBAR -->
        <div class="header d-flex">
            <div class="logo">
                <img src="assets/img/<?= htmlspecialchars($profil['gambar']) ?>" alt="">
            </div>
            <a href="logout.php" class="btn btn-danger">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>

        <!-- Konten Utama -->
        <div class="container-sm mt-4">
            <div class="card text-center shadow-sm">
                <div class="card-header fw-bold">
                    <h2>Selamat Datang, <?= htmlspecialchars($siswa['nama_siswa']) ?></h2>
                </div>
                <div class="card-body py-4">
                    <p class="card-text">Silahkan lihat pengumuman kelulusan kamu</p>
                    <a href="final.php?nis=<?= urlencode($_SESSION['nis']) ?>" class="btn btn-primary mt-2">
                        <i class="fas fa-graduation-cap"></i> Pengumuman Lulus
                    </a>
                    <?php if (!empty($pengumuman['judul'])) : ?>
                        <button type="button" class="btn btn-danger fw-bold mt-2" data-bs-toggle="modal" data-bs-target="#pengumuman">
                            <i class="fas fa-info-circle"></i> Info
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>