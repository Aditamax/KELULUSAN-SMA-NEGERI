<?php
require('fpdf/fpdf.php');
require 'config/koneksi.php'; // Pastikan koneksi dimuat

if (isset($_GET['nis'])) {
    $nis = mysqli_real_escape_string($koneksi, $_GET['nis']); // Hindari SQL Injection

    $query = mysqli_query($koneksi, "SELECT * FROM siswa WHERE nis = '$nis'");
    $siswa = mysqli_fetch_assoc($query);
    
    if (!$siswa) {
        die("Data tidak ditemukan.");
    }
} else {
    die("NIS tidak diberikan.");
}


class PDF extends FPDF {
    function Header() {
        // Logo
        $this->Image('assets/img/tutwuri.png', 10, 10, 25); // Sesuaikan path logo
        
        // Font untuk kop surat
        $this->Cell(10);
        $this->SetFont('Times', 'B', 14);
        $this->Cell(190, 7, 'PEMERINTAH PROVINSI JAWA TENGAH', 0, 1, 'C');
        $this->Cell(10);
        $this->Cell(190, 7, 'DINAS PENDIDIKAN DAN KEBUDAYAAN', 0, 1, 'C');
        $this->Cell(10);
        $this->SetFont('Times', 'B', 16);
        $this->Cell(190, 7, 'SEKOLAH MENENGAH ATAS NEGERI 1 AMBARAWA', 0, 1, 'C');
        
        // Font untuk alamat
        $this->Cell(10);
        $this->SetFont('Times', '', 12);
        $this->Cell(190, 7, 'Jl. Yos Sudarso No.46 Kupang Ambarawa (0298)591462 POS 50612', 0, 1, 'C');
        
        // Link website
        $this->Cell(10);
        $this->SetTextColor(0, 0, 255);
        $this->SetFont('Times', 'I', 12);
        $this->Cell(190, 7, 'http://www.sman1ambarawa.sch.id', 0, 1, 'C', false, 'http://www.sman1ambarawa.sch.id');
        
        // Garis bawah ganda
        $this->SetDrawColor(0, 0, 0);
        $this->SetLineWidth(1);
        $this->Line(10, 45, 200, 45);
        $this->SetLineWidth(0.5);
        $this->Line(10, 47, 200, 47);
        
        $this->Ln(10); // Spasi setelah kop surat
    }
}

$pdf = new PDF();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 12);

$pdf->Cell(190, 7, 'SURAT KELULUSAN', 0, 1, 'C');
$pdf->Ln(10);

$pdf->Cell(50, 7, 'NIS', 0, 0);
$pdf->Cell(140, 7, ': ' . $siswa['nis'], 0, 1);

$pdf->Cell(50, 7, 'Nama', 0, 0);
$pdf->Cell(140, 7, ': ' . $siswa['nama_siswa'], 0, 1);

$pdf->Cell(50, 7, 'Kelas', 0, 0);
$pdf->Cell(140, 7, ': ' . $siswa['kelas'], 0, 1);

$keterangan = ($siswa['keterangan'] == 1) ? 'LULUS' : 'TIDAK LULUS';

$pdf->Cell(50, 7, 'Keterangan', 0, 0);
$pdf->Cell(140, 7, ': ' . $keterangan, 0, 1);

$pdf->Ln(10);
$pdf->MultiCell(0, 7, "Surat ini merupakan bukti sementara kelulusan siswa. Mohon untuk membawa surat ini saat pengambilan surat kelulusan asli di sekolah.");

$pdf->Ln(20);
$pdf->Cell(190, 7, 'Kepala Sekolah', 0, 1, 'R');
$pdf->Ln(15);
$pdf->Cell(190, 7, '(Supriyanto, S. Pd.)', 0, 1, 'R');
$pdf->Cell(190, 7, '(NIP 19681024 199412 1 001)', 0, 1, 'R');

$pdf->Output('I', 'Surat_Kelulusan_' . $siswa['nis'] . '.pdf');
?>
