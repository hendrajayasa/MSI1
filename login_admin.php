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
        "SELECT * FROM admin
        WHERE username='$username'
        AND password='$password'"
    );

    if(mysqli_num_rows($query) > 0){

        $data = mysqli_fetch_assoc($query);

        $_SESSION['admin_login'] = true;
        $_SESSION['admin_id']    = $data['id'];
        $_SESSION['admin_nama']  = $data['nama_admin'];

        header("Location: admin/dashboard_admin.php");
        exit;

    }else{

        $error = "Username atau Password Salah!";

    }

}

?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Login</title>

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
    background: radial-gradient(circle at top left, #1e3a8a, #0f172a);
}

/* container utama */
.wrapper{
    width:900px;
    height:520px;
    display:flex;
    border-radius:25px;
    overflow:hidden;
    box-shadow:0 30px 80px rgba(0,0,0,0.5);
}

/* kiri branding */
.left{
    flex:1;
    background:linear-gradient(135deg,#2563eb,#22c55e);
    color:white;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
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
    top:-50px;
    left:-50px;
}

.left h1{
    font-size:28px;
    margin-top:20px;
}

.left p{
    font-size:14px;
    opacity:0.9;
    margin-top:10px;
}

/* logo */
.logo{
    width:110px;
    height:110px;
    background:white;
    border-radius:20px;
    padding:10px;
    display:flex;
    justify-content:center;
    align-items:center;
    box-shadow:0 10px 30px rgba(0,0,0,0.3);
}

.logo img{
    width:90px;
}

/* kanan login */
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
    border-color:#3b82f6;
    background:rgba(255,255,255,0.08);
}

.btn{
    width:100%;
    padding:12px;
    border:none;
    border-radius:10px;
    background:linear-gradient(90deg,#3b82f6,#22c55e);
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

    .left{
        padding:30px;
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

        <h1>Sistem Absensi Dosen</h1>
        <p>Login Admin Panel • Prodi Management System</p>

    </div>

    <!-- KANAN -->
    <div class="right">

        <div class="login-box">

            <h2>Login Admin</h2>

            <?php if($error!=""){ ?>
                <div class="error"><?php echo $error; ?></div>
            <?php } ?>

            <form method="POST">

                <div class="input-box">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="Masukkan username" required>
                </div>

                <div class="input-box">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Masukkan password" required>
                </div>

                <button type="submit" name="login" class="btn">
                    Masuk Dashboard
                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>