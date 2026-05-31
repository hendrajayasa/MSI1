
<?php

session_start();

if(!isset($_SESSION['admin_login'])){
    header("Location: ../login_admin.php");
    exit;
}

include "../config/koneksi.php";

/*
=====================================
STATISTIK DASHBOARD
=====================================
*/

$dosen = mysqli_num_rows(
mysqli_query(
$conn,
"SELECT * FROM dosen"
)
);

$hadir = mysqli_num_rows(
mysqli_query(
$conn,
"SELECT * FROM absensi"
)
);

$hari_ini = mysqli_num_rows(
mysqli_query(
$conn,
"SELECT *
FROM absensi
WHERE tanggal = CURDATE()"
)
);

$absensi_bulan = mysqli_num_rows(
mysqli_query(
$conn,
"SELECT *
FROM absensi
WHERE MONTH(tanggal)=MONTH(CURDATE())
AND YEAR(tanggal)=YEAR(CURDATE())"
)
);

$total_terlambat = mysqli_num_rows(
mysqli_query(
$conn,
"SELECT *
FROM absensi
WHERE keterlambatan > 0"
)
);

?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Dashboard Admin</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

    #grafik{
    height:350px !important;
}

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

.header h2{
    margin-bottom:5px;
}

.container{
    width:90%;
    margin:30px auto;
}

.card-box{
    display:grid;
    grid-template-columns:
    repeat(auto-fit,minmax(250px,1fr));
    gap:20px;
}

.card{
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,.1);
}

.card h3{
    color:#64748b;
    margin-bottom:10px;
}

.card h1{
    color:#2563eb;
}

.menu{
    margin-top:30px;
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
    transition:.3s;
}

.menu a:hover{
    background:#2563eb;
    color:white;
}

.chart-card{
    margin-top:25px;
}

canvas{
    width:100% !important;
    max-height:400px;
}

</style>

</head>
<body>

<div class="header">

    <h2>Dashboard Admin</h2>

    <p>
        Selamat Datang,
        <?= $_SESSION['admin_nama']; ?>
    </p>

</div>

<div class="container">

    <div class="card-box">

        <div class="card">
            <h3>Total Dosen</h3>
            <h1><?= $dosen; ?></h1>
        </div>

        <div class="card">
            <h3>Absensi Hari Ini</h3>
            <h1><?= $hari_ini; ?></h1>
        </div>

        <div class="card">
            <h3>Total Absensi</h3>
            <h1><?= $hadir; ?></h1>
        </div>

        <div class="card">
            <h3>Total Terlambat</h3>
            <h1><?= $total_terlambat; ?></h1>
        </div>

        <div class="card">
            <h3>Absensi Bulan Ini</h3>
            <h1><?= $absensi_bulan; ?></h1>
        </div>
    </div>

    <div class="card chart-card">

        <h3>Grafik Statistik Absensi</h3>

        <br>

        <canvas id="grafik"></canvas>

    </div>

    <div class="menu">

        <a href="data_dosen.php">
            Data Dosen
        </a>

        <a href="laporan.php">
            Laporan Absensi
        </a>

        <a href="export_excel.php">
            Export Excel
        </a>

        <a href="cetak_pdf.php">
            Cetak PDF
        </a>

        <a href="../logout.php">
            Logout
        </a>

    </div>

</div>

<script>

const ctx =
document.getElementById('grafik');

new Chart(ctx, {

    type:'bar',

    data:{

        labels:[
            'Total Dosen',
            'Absensi',
            'Hari Ini',
            'Terlambat'
        ],

        datasets:[{

            label:'Data Statistik',

            data:[
                <?= $dosen ?>,
                <?= $hadir ?>,
                <?= $hari_ini ?>,
                <?= $total_terlambat ?>
            ]

        }]

    },

    options:{
        responsive:true,
        maintainAspectRatio:false
    }

});

</script>

</body>
</html>

