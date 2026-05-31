<?php

session_start();

if(!isset($_SESSION['login'])){
    header("Location: ../login_dosen.php");
    exit;
}

include "../config/koneksi.php";

$nama_dosen = $_SESSION['nama'];

$data = mysqli_query($conn,"
SELECT *
FROM absensi
WHERE nama_dosen='$nama_dosen'
ORDER BY tanggal DESC
");

?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Riwayat Absensi</title>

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

.container{
width:95%;
margin:auto;
}

.card{
background:white;
padding:20px;
border-radius:15px;
box-shadow:0 5px 15px rgba(0,0,0,.1);
}

h2{
margin-bottom:20px;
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
width:80px;
height:80px;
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

</style>

</head>
<body>

<div class="container">

<div class="card">

<a
href="dashboard_user.php"
class="btn">

Kembali Dashboard

</a>

<h2>Riwayat Absensi</h2>

<table>

<tr>

<th>No</th>

<th>Tanggal</th>

<th>Jam Masuk</th>

<th>Jam Pulang</th>

<th>Status</th>

<th>Terlambat (Menit)</th>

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
</td>

<td>

<?php

if(
$row['foto_masuk']!=""

&&

$row['foto_masuk']!=NULL
){

?>

<img
src="../upload/masuk/<?= $row['foto_masuk']; ?>">

<?php } ?>

</td>

<td>

<?php

if(
$row['foto_pulang']!=""

&&

$row['foto_pulang']!=NULL
){

?>

<img
src="../upload/pulang/<?= $row['foto_pulang']; ?>">

<?php } ?>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>