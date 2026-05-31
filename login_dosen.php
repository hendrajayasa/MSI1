<?php

session_start();

include "config/koneksi.php";

$error = "";

if(isset($_POST['login'])){

    $username = mysqli_real_escape_string(
        $conn,
        $_POST['username']
    );

    $password = mysqli_real_escape_string(
        $conn,
        $_POST['password']
    );

    $query = mysqli_query(
    $conn,
    "SELECT * FROM dosen
    WHERE username='$username'"
    );

if(mysqli_num_rows($query) > 0){

    $data =
    mysqli_fetch_assoc($query);

    if(
    password_verify(
    $password,
    $data['password']
    )
    ){

        $_SESSION['login'] = true;
        $_SESSION['id_dosen'] = $data['id'];
        $_SESSION['nama'] = $data['nama_dosen'];

        header(
        "Location: dosen/dashboard_user.php"
        );
        exit;

    }else{

        $error =
        "Password salah";

    }

}else{

    $error =
    "Username tidak ditemukan";

}

}

?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login Dosen</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background: radial-gradient(circle at top left, #0f172a, #1e3a8a);
}

/* WRAPPER */
.wrapper{
    width:900px;
    height:520px;
    display:flex;
    border-radius:25px;
    overflow:hidden;
    box-shadow:0 30px 80px rgba(0,0,0,0.5);
}

/* KIRI */
.left{
    flex:1;
    background:linear-gradient(135deg,#22c55e,#2563eb);
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    color:white;
    text-align:center;
    padding:40px;
    position:relative;
}

.left::before{
    content:'';
    position:absolute;
    width:300px;
    height:300px;
    background:rgba(255,255,255,0.1);
    border-radius:50%;
    top:-60px;
    left:-60px;
}

.logo{
    width:110px;
    height:110px;
    background:white;
    border-radius:20px;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:10px;
    box-shadow:0 10px 30px rgba(0,0,0,0.3);
}

.logo img{
    width:85px;
}

.left h1{
    margin-top:20px;
    font-size:24px;
}

.left p{
    margin-top:8px;
    font-size:13px;
    opacity:0.9;
}

/* KANAN */
.right{
    flex:1;
    background:#0b1220;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:40px;
}

.login-box{
    width:100%;
    max-width:320px;
}

.login-box h2{
    color:white;
    margin-bottom:20px;
    font-size:22px;
}

.input-box{
    margin-bottom:15px;
}

.input-box label{
    display:block;
    font-size:13px;
    color:#cbd5e1;
    margin-bottom:6px;
}

.input-box input{
    width:100%;
    padding:12px;
    border-radius:10px;
    border:1px solid rgba(255,255,255,0.1);
    background:rgba(255,255,255,0.05);
    color:white;
    outline:none;
    transition:0.3s;
}

.input-box input:focus{
    border-color:#22c55e;
    background:rgba(255,255,255,0.08);
}

.btn{
    width:100%;
    padding:12px;
    border:none;
    border-radius:10px;
    background:linear-gradient(90deg,#22c55e,#2563eb);
    color:white;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}

.btn:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 20px rgba(0,0,0,0.4);
}

.error{
    background:rgba(239,68,68,0.15);
    border:1px solid rgba(239,68,68,0.4);
    color:#fecaca;
    padding:10px;
    border-radius:10px;
    margin-bottom:15px;
    font-size:13px;
}

@media(max-width:900px){
    .wrapper{
        flex-direction:column;
        width:90%;
        height:auto;
    }
}

</style>

</head>

<body>

<div class="wrapper">

    <!-- KIRI -->
    <div class="left">

        <div class="logo">
            <img src="assets/logo.png" alt="Logo">
        </div>

        <h1>Login Dosen</h1>
        <p>Sistem Absensi Prodi • Dashboard Dosen</p>

    </div>

    <!-- KANAN -->
    <div class="right">

        <div class="login-box">

            <h2>Masuk Akun Dosen</h2>

            <?php if($error!=""){ ?>
                <div class="error">
                    <?php echo $error; ?>
                </div>
            <?php } ?>

            <form method="POST">

                <div class="input-box">
                    <label>Username</label>
                    <input type="text" name="username"  placeholder="Masukkan username" required>
                </div>

                <div class="input-box">
                    <label>Password</label>
                    <input type="password" name="password"  placeholder="Masukkan Password" required>
                </div>

                <button type="submit" name="login" class="btn">
                    Login Dosen
                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>