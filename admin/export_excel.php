<?php

session_start();

if(!isset($_SESSION['admin_login'])){
    exit;
}

include "../config/koneksi.php";

header(
"Content-Type: application/vnd.ms-excel"
);

header(
"Content-Disposition: attachment; filename=laporan_absensi.xls"
);

if(isset($_GET['tanggal'])
&& $_GET['tanggal']!=""){

    $tanggal =
    $_GET['tanggal'];

    $sql =
    "SELECT *
    FROM absensi
    WHERE tanggal='$tanggal'
    ORDER BY tanggal DESC";

}else{

    $sql =
    "SELECT *
    FROM absensi
    ORDER BY tanggal DESC";

}

$data =
mysqli_query(
$conn,
$sql
);

?>

<table border="1">

<tr>

<th>No</th>
<th>Nama Dosen</th>
<th>Tanggal</th>
<th>Jam Masuk</th>
<th>Jam Pulang</th>
<th>Status</th>
<th>Terlambat</th>

</tr>

<?php

$no = 1;

while($row =
mysqli_fetch_assoc($data)){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $row['nama_dosen']; ?></td>

<td><?= $row['tanggal']; ?></td>

<td><?= $row['jam_masuk']; ?></td>

<td><?= $row['jam_pulang']; ?></td>

<td><?= $row['status']; ?></td>

<td><?= $row['keterlambatan']; ?></td>

</tr>

<?php } ?>

</table>