<?php

session_start();

if(!isset($_SESSION['admin_login'])){
    exit;
}

include "../config/koneksi.php";

require('../fpdf/fpdf.php');

$pdf = new FPDF();

$pdf->AddPage();

$pdf->SetFont(
    'Arial',
    'B',
    16
);

$pdf->Cell(
    190,
    10,
    'Laporan Absensi Dosen',
    0,
    1,
    'C'
);

$pdf->Ln(5);

$pdf->SetFont(
    'Arial',
    'B',
    10
);

$pdf->Cell(10,10,'No',1);
$pdf->Cell(50,10,'Nama Dosen',1);
$pdf->Cell(25,10,'Tanggal',1);
$pdf->Cell(25,10,'Masuk',1);
$pdf->Cell(25,10,'Pulang',1);
$pdf->Cell(25,10,'Status',1);
$pdf->Cell(30,10,'Terlambat',1);

$pdf->Ln();

$data = mysqli_query($conn,"
SELECT *
FROM absensi
ORDER BY tanggal DESC
");

$no = 1;

$pdf->SetFont(
    'Arial',
    '',
    10
);

while($row =
mysqli_fetch_assoc($data)){

    $pdf->Cell(
        10,
        10,
        $no++,
        1
    );

    $pdf->Cell(
        50,
        10,
        $row['nama_dosen'],
        1
    );

    $pdf->Cell(
        25,
        10,
        $row['tanggal'],
        1
    );

    $pdf->Cell(
        25,
        10,
        $row['jam_masuk'],
        1
    );

    $pdf->Cell(
        25,
        10,
        $row['jam_pulang'],
        1
    );

    $pdf->Cell(
        25,
        10,
        $row['status'],
        1
    );

    $pdf->Cell(
        30,
        10,
        $row['keterlambatan'].' Menit',
        1
    );

    $pdf->Ln();
}

$pdf->Output();