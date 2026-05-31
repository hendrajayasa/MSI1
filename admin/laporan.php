<?php

session_start();

if(!isset($_SESSION['admin_login'])){
    header("Location: ../login_admin.php");
    exit;
}

include "../config/koneksi.php";

/*
=================================
FILTER TANGGAL
=================================
*/

$tanggal = "";

if(isset($_GET['tanggal'])){

    $tanggal = $_GET['tanggal'];

    $sql = "
    SELECT *
    FROM absensi
    WHERE tanggal='$tanggal'
    ORDER BY tanggal DESC
    ";

}else{

    $sql = "
    SELECT *
    FROM absensi
    ORDER BY tanggal DESC
    ";

}

$data = mysqli_query($conn,$sql);

?>
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Laporan Absensi</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Poppins,sans-serif;
}

body{
background:#f1f5f9;
padding:20px;
}

.card{
background:white;
padding:20px;
border-radius:15px;
box-shadow:0 5px 15px rgba(0,0,0,.1);
}

table{
width:100%;
border-collapse:collapse;
}

table th,
table td{
border:1px solid #ddd;
padding:10px;
text-align:center;
}

table th{
background:#2563eb;
color:white;
}

img{
width:70px;
height:70px;
object-fit:cover;
border-radius:10px;
}

.btn{
display:inline-block;
padding:10px 15px;
background:#16a34a;
color:white;
text-decoration:none;
border-radius:10px;
margin-bottom:15px;
}

.btn{
display:inline-block;
padding:10px 15px;
background:#16a34a;
color:white;
text-decoration:none;
border-radius:10px;
margin-right:10px;
}



</style>

</head>
<body>

<div class="card">

<a
href="dashboard_admin.php"
class="btn">

Kembali Dashboard

</a>

<br><br>

<form method="GET">

    <input
    type="date"
    name="tanggal"
    value="<?= $tanggal; ?>">

    <button type="submit">
        Filter
    </button>

    <a href="laporan.php">
        Reset
    </a>

</form>

<br>

<h2>Laporan Absensi Dosen</h2>
<br>

<a
href="export_excel.php"
class="btn">

Export Excel

</a>

<a
href="cetak_pdf.php"
class="btn">

Cetak PDF

</a>

<br><br>

<br>

<table>

<tr>

<th>No</th>
<th>Nama Dosen</th>
<th>Tanggal</th>
<th>Masuk</th>
<th>Pulang</th>
<th>Status</th>
<th>Terlambat</th>
<th>Foto Masuk</th>
<th>Foto Pulang</th>

</tr>

<?php

$no = 1;

while($row =
mysqli_fetch_assoc($data)){

?>

<tr>

<td>
<?= $no++; ?>
</td>

<td>
<?= $row['nama_dosen']; ?>
</td>

<td>
<?= $row['tanggal']; ?>
</td>

<td>
<?= $row['jam_masuk']; ?>
</td>

<td>
<?= $row['jam_pulang']; ?>
</td>

<td>
<?= $row['status']; ?>
</td>

<td>
<?= $row['keterlambatan']; ?>
Menit
</td>

<td>

<?php
if($row['foto_masuk']){
?>

<img
src="../upload/masuk/<?= $row['foto_masuk']; ?>">

<?php } ?>

</td>

<td>

<?php
if($row['foto_pulang']){
?>

<img
src="../upload/pulang/<?= $row['foto_pulang']; ?>">

<?php } ?>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>