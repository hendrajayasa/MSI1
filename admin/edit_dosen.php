<?php

session_start();

if(!isset($_SESSION['admin_login'])){
    header("Location: ../login_admin.php");
    exit;
}

include "../config/koneksi.php";

$id = $_GET['id'];

$query = mysqli_query(
$conn,
"SELECT * FROM dosen
WHERE id='$id'"
);

$data =
mysqli_fetch_assoc($query);

if(isset($_POST['update'])){

    $nidn =
    $_POST['nidn'];

    $nama_dosen =
    $_POST['nama_dosen'];

    $username =
    $_POST['username'];

    $no_hp =
    $_POST['no_hp'];

    $email =
    $_POST['email'];

    $status =
    $_POST['status'];

    mysqli_query($conn,"
    UPDATE dosen SET

    nidn='$nidn',

    nama_dosen='$nama_dosen',

    username='$username',

    no_hp='$no_hp',

    email='$email',

    status='$status'

    WHERE id='$id'
    ");

    header(
    "Location: data_dosen.php"
    );
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Dosen</title>
</head>
<body>

<h2>Edit Dosen</h2>

<form method="POST">

<input
type="text"
name="nidn"
value="<?= $data['nidn']; ?>">

<br><br>

<input
type="text"
name="nama_dosen"
value="<?= $data['nama_dosen']; ?>">

<br><br>

<input
type="text"
name="username"
value="<?= $data['username']; ?>">

<br><br>

<input
type="text"
name="no_hp"
value="<?= $data['no_hp']; ?>">

<br><br>

<input
type="email"
name="email"
value="<?= $data['email']; ?>">

<br><br>

<select name="status">

<option value="Aktif">
Aktif
</option>

<option value="Nonaktif">
Nonaktif
</option>

</select>

<br><br>

<button
type="submit"
name="update">

Update

</button>

</form>

</body>
</html>