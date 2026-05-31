<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Sistem Absensi Dosen</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

/* RESET */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background: linear-gradient(135deg,#0f172a,#1e3a8a,#2563eb);
    color:white;
    min-height:100vh;
}

/* CONTAINER */
.container{
    max-width:1100px;
    margin:auto;
    padding:40px 20px;
}

/* HERO */
.hero{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:40px;
    flex-wrap:wrap;
}

/* LEFT */
.hero-left{
    flex:1;
}

.hero-left h1{
    font-size:42px;
    margin-bottom:15px;
}

.hero-left p{
    color:#cbd5e1;
    margin-bottom:25px;
    line-height:1.6;
}

/* BUTTON */
.btn-group{
    display:flex;
    gap:15px;
    flex-wrap:wrap;
}

.btn{
    padding:14px 22px;
    border-radius:12px;
    text-decoration:none;
    font-weight:600;
    transition:0.3s;
}

.admin{
    background:#ef4444;
    color:white;
}

.admin:hover{
    transform:scale(1.05);
    background:#dc2626;
}

.dosen{
    background:#22c55e;
    color:white;
}

.dosen:hover{
    transform:scale(1.05);
    background:#16a34a;
}

/* RIGHT IMAGE */
.hero-right{
    flex:1;
    text-align:center;
}

.hero-right img{
    width:100%;
    max-width:420px;
    border-radius:20px;
    box-shadow:0 20px 50px rgba(0,0,0,0.4);
}

/* FEATURES */
.features{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:20px;
    margin-top:60px;
}

.feature{
    background:rgba(255,255,255,0.08);
    padding:25px;
    border-radius:20px;
    backdrop-filter:blur(10px);
    transition:0.3s;
}

.feature:hover{
    transform:translateY(-5px);
    background:rgba(255,255,255,0.12);
}

.feature h3{
    margin-bottom:10px;
}

.feature p{
    color:#cbd5e1;
    font-size:14px;
}

/* HEADER LOGO */
.header{
    display:flex;
    align-items:center;
    gap:15px;
    margin-bottom:40px;
}

.header img{
    width:50px;
    height:50px;
    border-radius:10px;
}

/* FOOTER */
.footer{
    text-align:center;
    margin-top:60px;
    color:#94a3b8;
    font-size:13px;
}

</style>

</head>

<body>

<div class="container">

    <!-- HEADER -->
    <div class="header">
        <img src="logo.png" alt="logo">
        <h3>Sistem Absensi Dosen</h3>
    </div>

    <!-- HERO -->
    <div class="hero">

        <div class="hero-left">

            <h1>Absensi Dosen Modern</h1>

            <p>
                Sistem absensi berbasis web dengan teknologi GPS, selfie kamera, dan validasi lokasi kampus secara real-time.
                Dibuat untuk mempermudah monitoring kehadiran dosen secara akurat dan cepat.
            </p>

            <div class="btn-group">

                <a href="login_admin.php" class="btn admin">
                    Login Admin
                </a>

                <a href="login_dosen.php" class="btn dosen">
                    Login Dosen
                </a>

            </div>

        </div>

        <div class="hero-right">

            <img src="asset/banner.png" alt="banner">

        </div>

    </div>

    <!-- FEATURES -->
    <div class="features">

        <div class="feature">
            <h3>📍 GPS Tracking</h3>
            <p>Absensi hanya bisa dilakukan di area kampus.</p>
        </div>

        <div class="feature">
            <h3>📸 Selfie Verification</h3>
            <p>Wajib foto saat absen untuk validasi identitas.</p>
        </div>

        <div class="feature">
            <h3>⚡ Real Time</h3>
            <p>Data langsung masuk ke database tanpa delay.</p>
        </div>

    </div>

    <!-- FOOTER -->
    <div class="footer">
        © <?= date('Y'); ?> Sistem Absensi Dosen • All Rights Reserved
    </div>

</div>

</body>
</html>