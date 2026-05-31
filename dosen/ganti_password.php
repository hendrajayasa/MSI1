<?php

session_start();

if(!isset($_SESSION['login'])){
    header("Location: ../login_dosen.php");
    exit;
}

include "../config/koneksi.php";

$pesan = "";
$error = "";

$id_dosen = $_SESSION['id_dosen'];

if(isset($_POST['simpan'])){

    $password_lama = $_POST['password_lama'];
    $password_baru = $_POST['password_baru'];
    $konfirmasi    = $_POST['konfirmasi'];

    $query = mysqli_query($conn,"
    SELECT *
    FROM dosen
    WHERE id='$id_dosen'
    ");

    $data = mysqli_fetch_assoc($query);

    if(!password_verify(
        $password_lama,
        $data['password']
    )){

        $error =
        "Password lama salah";

    }elseif($password_baru != $konfirmasi){

        $error =
        "Konfirmasi password tidak cocok";

    }else{

        $hash =
        password_hash(
        $password_baru,
        PASSWORD_DEFAULT
        );

        mysqli_query($conn,"
        UPDATE dosen
        SET password='$hash'
        WHERE id='$id_dosen'
        ");

        $pesan =
        "Password berhasil diubah";

    }

}

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Ganti Password</title>

<style>

body{
font-family:Poppins,sans-serif;
background:#f1f5f9;
padding:20px;
}

.card{
max-width:500px;
margin:auto;
background:white;
padding:25px;
border-radius:15px;
box-shadow:0 5px 15px rgba(0,0,0,.1);
}

input{
width:100%;
padding:12px;
margin-bottom:15px;
border:1px solid #ccc;
border-radius:10px;
}

button{
width:100%;
padding:12px;
background:#2563eb;
border:none;
color:white;
border-radius:10px;
cursor:pointer;
}

.success{
background:#dcfce7;
padding:10px;
border-radius:10px;
margin-bottom:15px;
}

.error{
background:#fee2e2;
padding:10px;
border-radius:10px;
margin-bottom:15px;
}

</style>

</head>
<body>

<div class="card">

<a
href="dashboard_user.php">

Kembali Dashboard

</a>

<br><br>

<h2>Ganti Password</h2>

<br>

<?php if($pesan!=""){ ?>

<div class="success">
<?= $pesan ?>
</div>

<?php } ?>

<?php if($error!=""){ ?>

<div class="error">
<?= $error ?>
</div>

<?php } ?>

<form method="POST">

<input
type="password"
name="password_lama"
placeholder="Password Lama"
required>

<input
type="password"
name="password_baru"
placeholder="Password Baru"
required>

<input
type="password"
name="konfirmasi"
placeholder="Konfirmasi Password"
required>

<button
type="submit"
name="simpan">

Simpan

</button>

</form>

</div>

</body>
</html>