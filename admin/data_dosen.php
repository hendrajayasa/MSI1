<?php

session_start();

if(!isset($_SESSION['admin_login'])){
    header("Location: ../login_admin.php");
    exit;
}

include "../config/koneksi.php";

/*
=================================
TAMBAH DOSEN
=================================
*/

if(isset($_POST['simpan'])){

    $nidn       = $_POST['nidn'];
    $nama_dosen = $_POST['nama_dosen'];
    $username   = $_POST['username'];
    $password = password_hash(
        $_POST['password'],
        PASSWORD_DEFAULT
    );
    $no_hp      = $_POST['no_hp'];
    $email      = $_POST['email'];

    mysqli_query($conn,"
    INSERT INTO dosen
    (
        nidn,
        nama_dosen,
        username,
        password,
        no_hp,
        email,
        status
    )

    VALUES
    (
        '$nidn',
        '$nama_dosen',
        '$username',
        '$password',
        '$no_hp',
        '$email',
        'Aktif'
    )
    ");

    header("Location: data_dosen.php");
    exit;
}

/*
=================================
HAPUS DOSEN
=================================
*/

if(isset($_GET['hapus'])){

    $id = $_GET['hapus'];

    mysqli_query($conn,"
    DELETE FROM dosen
    WHERE id='$id'
    ");

    header("Location: data_dosen.php");
    exit;
}

$dosen = mysqli_query($conn,"
SELECT *
FROM dosen
ORDER BY id DESC
");

?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Data Dosen</title>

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

.container{
    width:95%;
    margin:30px auto;
}

.card{
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,.1);
    margin-bottom:25px;
}

h2{
    margin-bottom:20px;
}

.input-box{
    margin-bottom:15px;
}

.input-box label{
    display:block;
    margin-bottom:5px;
}

.input-box input{
    width:100%;
    padding:12px;
    border:1px solid #ccc;
    border-radius:10px;
}

.btn{
    background:#2563eb;
    color:white;
    border:none;
    padding:12px 20px;
    border-radius:10px;
    cursor:pointer;
}

.btn:hover{
    background:#1d4ed8;
}

table{
    width:100%;
    border-collapse:collapse;
}

table th,
table td{
    border:1px solid #ddd;
    padding:10px;
    text-align:left;
}

table th{
    background:#2563eb;
    color:white;
}

.hapus{
    background:#dc2626;
    color:white;
    padding:8px 12px;
    text-decoration:none;
    border-radius:6px;
}

.kembali{
    text-decoration:none;
    background:#16a34a;
    color:white;
    padding:10px 15px;
    border-radius:8px;
}

</style>

</head>
<body>

<div class="container">

    <a href="dashboard_admin.php"
    class="kembali">

        Kembali Dashboard

    </a>

    <br><br>

    <div class="card">

        <h2>Tambah Dosen</h2>

        <form method="POST">

            <div class="input-box">
                <label>NIDN</label>
                <input
                type="text"
                name="nidn"
                required>
            </div>

            <div class="input-box">
                <label>Nama Dosen</label>
                <input
                type="text"
                name="nama_dosen"
                required>
            </div>

            <div class="input-box">
                <label>Username</label>
                <input
                type="text"
                name="username"
                required>
            </div>

            <div class="input-box">
                <label>Password</label>
                <input
                type="text"
                name="password"
                required>
            </div>

            <div class="input-box">
                <label>No HP</label>
                <input
                type="text"
                name="no_hp">
            </div>

            <div class="input-box">
                <label>Email</label>
                <input
                type="email"
                name="email">
            </div>

            <button
            type="submit"
            name="simpan"
            class="btn">

                Simpan Dosen

            </button>

        </form>

    </div>

    <div class="card">

        <h2>Data Dosen</h2>

        <table>

            <tr>
                <th>No</th>
                <th>NIDN</th>
                <th>Nama Dosen</th>
                <th>Username</th>
                <th>No HP</th>
                <th>Email</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>

            <?php

            $no = 1;

            while($row =
            mysqli_fetch_assoc($dosen)){

            ?>

            <tr>

                <td><?= $no++; ?></td>

                <td><?= $row['nidn']; ?></td>

                <td><?= $row['nama_dosen']; ?></td>

                <td><?= $row['username']; ?></td>

                <td><?= $row['no_hp']; ?></td>

                <td><?= $row['email']; ?></td>

                <td><?= $row['status']; ?></td>

                <td>

                <a
                href="edit_dosen.php?id=<?= $row['id']; ?>">

                Edit

                </a>

                |

                <a
                href="?hapus=<?= $row['id']; ?>"
                onclick="return confirm('Hapus data?')">

                Hapus

                </a>

                </td>

            </tr>

            <?php } ?>

        </table>

    </div>

</div>

</body>
</html>