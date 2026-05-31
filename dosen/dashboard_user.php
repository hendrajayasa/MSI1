<?php

session_start();

if(!isset($_SESSION['login'])){
    header("Location: ../login_dosen.php");
    exit;
}

include "../config/koneksi.php";

$nama_dosen = $_SESSION['nama'];

$tanggal = date('Y-m-d');

$cek = mysqli_query($conn,"
SELECT *
FROM absensi
WHERE nama_dosen='$nama_dosen'
AND tanggal='$tanggal'
");

$data_absen = mysqli_fetch_assoc($cek);

?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Dashboard Dosen</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Poppins,sans-serif;
}

body{
    background:#f1f5f9;
}

.header{
    background:#2563eb;
    color:white;
    padding:20px;
}

.container{
    width:90%;
    margin:30px auto;
}

.card{
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,.1);
    margin-bottom:20px;
}

.menu{
    display:grid;
    grid-template-columns:
    repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
}

.menu a{
    text-decoration:none;
    background:white;
    padding:20px;
    border-radius:15px;
    text-align:center;
    color:#1e293b;
    font-weight:600;
    box-shadow:0 5px 15px rgba(0,0,0,.1);
}

.menu a:hover{
    background:#2563eb;
    color:white;
}

</style>

</head>
<body>

<div class="header">

    <h2>
        Selamat Datang,
        <?php echo $_SESSION['nama']; ?>
    </h2>

</div>

<div class="container">

    <div class="card">

        <h3>Informasi Absensi Hari Ini</h3>

        <br>

        <?php if($data_absen){ ?>

            <p>
            Jam Masuk :
            <?php echo $data_absen['jam_masuk']; ?>
            </p>

            <p>
            Jam Pulang :
            <?php echo $data_absen['jam_pulang']; ?>
            </p>

            <p>
            Status :
            <?php echo $data_absen['status']; ?>
            </p>

        <?php }else{ ?>

            <p>
            Belum melakukan absensi hari ini.
            </p>

        <?php } ?>

    </div>

    <div class="menu">

        <a href="absen_masuk.php">
            Absen Masuk
        </a>

        <a href="absen_pulang.php">
            Absen Pulang
        </a>

        <a href="riwayat.php">
            Riwayat Absensi
        </a>

        <a href="ganti_password.php">
            Ganti Password
        </a>

        <a href="../logout.php">
            Logout
        </a>

    </div>

</div>

</body>
</html>