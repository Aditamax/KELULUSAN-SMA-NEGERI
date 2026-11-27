<?php
// Koneksi ke database
include "config/koneksi.php";

// Ambil data dari tabel profil_sekolah
$query = mysqli_query($koneksi, "SELECT * FROM profil_sekolah");
$data = mysqli_fetch_array($query);

session_start();

// Cek apakah ada password yang disimpan di sesi dari proses sebelumnya
$passwordPopup = "";
if (isset($_SESSION['password_terdaftar'])) {
    $passwordPopup = $_SESSION['password_terdaftar'];
    unset($_SESSION['password_terdaftar']); // Hapus dari sesi biar tidak tampil lagi saat refresh
}

$registerError = "";
if (isset($_SESSION['register_error'])) {
    $registerError = $_SESSION['register_error'];
    unset($_SESSION['register_error']);
}


// Handle Register
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['register'])) {
    $namaInput = strtoupper(trim($_POST['nama'])); // Nama yang diinput user (uppercase biar seragam)
    $nis = $_POST['nis'];

    // Cek apakah NIS ada di database siswa
    $check_query = mysqli_query($koneksi, "SELECT * FROM siswa WHERE nis = '$nis'");
    if (mysqli_num_rows($check_query) > 0) {
        $siswa = mysqli_fetch_assoc($check_query);
        $namaLengkap = strtoupper(trim($siswa['nama_siswa'])); // Nama lengkap dari database (uppercase biar seragam)

        // Validasi apakah namaInput ada di dalam salah satu kata namaLengkap
        $namaInputParts = explode(" ", $namaInput); // Pecah nama input jadi array kata

        $namaValid = false;
        foreach ($namaInputParts as $part) {
            if (str_contains($namaLengkap, $part)) {
                $namaValid = true;
                break;
            }
        }

        if ($namaValid) {
            // Buat password random
            $password = substr(str_shuffle("abc123"), 0, 6);

            // Simpan akun ke tabel akunsiswa
            $insert_query = mysqli_query($koneksi, "INSERT INTO akunsiswa (nama, nis, password) VALUES ('$namaInput', '$nis', '$password')");
            if ($insert_query) {
                $_SESSION['password_terdaftar'] = $password;
                header("Location: " . $_SERVER['PHP_SELF']);
                exit();
            } else {
                echo "<script>alert('Gagal menyimpan data');</script>";
            }
        } else {
            // Nama tidak cocok dengan data siswa di database
            $_SESSION['register_error'] = "Nama yang Anda masukkan tidak valid dengan NIS tersebut. Pastikan setidaknya mengandung salah satu kata dari nama lengkap yang terdaftar.";
            header("Location: " . $_SERVER['PHP_SELF']);
            exit();
        }
    } else {
        $_SESSION['register_error'] = "NIS tidak ditemukan di database.";
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    }
}



// Handle Login
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $nis = $_POST['nis'];
    $password = $_POST['password'];

    // Cek apakah NIS dan Password cocok di tabel akunsiswa
    $login_query = mysqli_query($koneksi, "SELECT * FROM akunsiswa WHERE nis = '$nis' AND password = '$password'");
    if (mysqli_num_rows($login_query) > 0) {
        // Simpan NIS ke dalam sesi
        session_start();
        $_SESSION['nis'] = $nis;

        // Redirect ke portal.php
        header("Location: portal.php");
        exit();
    } else {
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                const errorModal = new bootstrap.Modal(document.getElementById('errorModal'));
                document.getElementById('errorMessage').innerText = 'NIS atau Password salah.';
                errorModal.show();
            });
        </script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $data['judul_web']; ?></title>
    <link rel="icon" href="assets/img/<?=$data['gambar']?>" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://kit.fontawesome.com/3ba93a3de6.js" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-+0n0xVW2eSR5OomGNYDnhzAbDsOXxcvSN1TPprVMTNDbiYZCxYbOOl7+AMvyTG2x" crossorigin="anonymous">
</head>
<body>
    <div class="bg">
        <div class="header d-flex">
            <div class="logo">
                <img src="assets/img/<?=$data['gambar']?>" alt="">
            </div>
            <div class="sosmed">
                <h5>SMA NEGERI 1 AMBARAWA</h5>
            </div>
        </div>
        <?php if ($data['status'] == 0): ?>
            <div class="alert alert-danger container-sm d-flex align-items-center" role="alert">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-exclamation-triangle-fill flex-shrink-0 me-2" viewBox="0 0 16 16" role="img" aria-label="Warning:">
                    <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z" />
                </svg>
                <div>
                    Mohon Maaf Portal Pengumuman Belum Dibuka
                </div>
            </div>
        <?php endif; ?>
        <div class="main">
            <?php if ($data['status'] == 1): ?>
                <div id="login-card" class="form">
                    <h5>LOGIN</h5>
                    <h5 style="color: #fff;">_______________________________</h5>
                    <form action="" method="POST">
                        <p>NIS</p>
                        <input type="text" name="nis" placeholder="Nomor Induk Siswa Nasional" 
                        pattern="\d{1,10}" maxlength="10" required 
                        oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);" />
                        <p>Password</p>
                        <input type="password" name="password" placeholder="Password" required />
                        <input class="btn" type="submit" name="login" value="Login" />
                    </form>
                    <p style="margin-top: 20px; text-align: center;">
                        <a href="#" onclick="showRegisterCard(); return false;">Buat akun disini</a>
                    </p>
                </div>
                <div id="register-card" class="form reg" style="display: none;">
                    <h5>REGISTER</h5>
                    <h5 style="color: #fff;">_______________________________</h5>
                    <form action="" method="POST">
                        <p>Nama</p>
                        <input type="text" name="nama" placeholder="Nama Lengkap" required 
                        oninput="this.value = this.value.toUpperCase();" />
                        <p>NIS</p>
                        <input type="text" name="nis" placeholder="Nomor Induk Siswa Nasional" 
                        pattern="\d{1,10}" maxlength="10" required 
                        oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);" />
                        <input class="btn" type="submit" name="register" value="Register" />
                    </form>
                    <p style="margin-top: 20px; text-align: center;">
                        <a href="#" onclick="showLoginCard(); return false;">Kembali ke Login</a>
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <!-- Modal Popup -->
    <div class="modal fade" id="passwordModal" tabindex="-1" aria-labelledby="passwordModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="passwordModalLabel">Registrasi Berhasil</h5>
                <button type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Password Anda adalah: <strong id="passwordDisplay"></strong></p>
                <p><strong>Perhatian:</strong> Harap screenshot atau catat password ini karena tidak dapat dilihat kembali.</p>
                <p>Tombol tutup akan aktif dalam <span id="countdown">10</span> detik.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" id="closeButton" disabled data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
    <!-- Modal Error -->
    <div class="modal fade" id="errorModal" tabindex="-1" aria-labelledby="errorModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="errorModalLabel">Kesalahan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p id="errorMessage"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-gtEjrD/SeCtmISkJkNUaaKMoLD0//ElJ19smozuHV6z3Iehds+3Ulb9Bn9Plx0x4" crossorigin="anonymous"></script>
    <script>
        function showRegisterCard() {
            document.getElementById('login-card').style.display = 'none';
            document.getElementById('register-card').style.display = 'block';
        }
        function showLoginCard() {
            document.getElementById('login-card').style.display = 'block';
            document.getElementById('register-card').style.display = 'none';
        }
    
    </script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        <?php if (!empty($passwordPopup)): ?>
            const passwordModal = new bootstrap.Modal(document.getElementById('passwordModal'));
            document.getElementById('passwordDisplay').innerText = '<?= $passwordPopup ?>';
            passwordModal.show();

            let countdown = 10;
            const closeButton = document.getElementById('closeButton');
            const countdownDisplay = document.getElementById('countdown');

            const interval = setInterval(() => {
                countdown--;
                countdownDisplay.innerText = countdown;

                if (countdown === 0) {
                    clearInterval(interval);
                    closeButton.disabled = false;
                    countdownDisplay.style.display = 'none';
                }
            }, 1000);
        <?php endif; ?>

        <?php if (!empty($registerError)): ?>
            const errorModal = new bootstrap.Modal(document.getElementById('errorModal'));
            document.getElementById('errorMessage').innerText = '<?= $registerError ?>';
            errorModal.show();
        <?php endif; ?>
    });
    </script>
</body>
</html>