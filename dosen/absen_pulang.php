<?php

session_start();

if(!isset($_SESSION['login'])){
    header("Location: ../login_dosen.php");
    exit;
}

include "../config/koneksi.php";

$error = "";

$nama_dosen = $_SESSION['nama'];
$tanggal    = date("Y-m-d");

/*
==================================
CEK ABSEN MASUK HARI INI
==================================
*/

$cek = mysqli_query($conn,"
SELECT *
FROM absensi
WHERE nama_dosen='$nama_dosen'
AND tanggal='$tanggal'
");

$data = mysqli_fetch_assoc($cek);

if(!$data){

    die("
    <h2 style='text-align:center'>
    Anda belum melakukan absen masuk hari ini
    </h2>
    ");

}

/*
==================================
SUDAH ABSEN PULANG?
==================================
*/

if($data['jam_pulang'] != NULL){

    die("
    <h2 style='text-align:center'>
    Anda sudah melakukan absen pulang hari ini
    </h2>
    ");

}

/*
==================================
PROSES ABSEN PULANG
==================================
*/

if(isset($_POST['absen'])){

    $latitude  = $_POST['latitude'];
    $longitude = $_POST['longitude'];
    $alamat    = $_POST['alamat'];
    $foto      = $_POST['foto'];

    if($foto==""){

        $error = "Selfie wajib diambil";

    }else{

        $jam_pulang = date("H:i:s");

        $folder = "../upload/pulang/";

        if(!file_exists($folder)){

            mkdir(
                $folder,
                0777,
                true
            );

        }

        $image_parts =
        explode(";base64,",$foto);

        $image_base64 =
        base64_decode(
        $image_parts[1]
        );

        $nama_file =
        "pulang_".
        time().
        ".png";

        file_put_contents(
            $folder.$nama_file,
            $image_base64
        );

        mysqli_query($conn,"
        UPDATE absensi
        SET

        jam_pulang='$jam_pulang',

        foto_pulang='$nama_file',

        latitude_pulang='$latitude',

        longitude_pulang='$longitude',

        alamat_pulang='$alamat'

        WHERE

        nama_dosen='$nama_dosen'

        AND tanggal='$tanggal'
        ");

        header(
        "Location: dashboard_user.php"
        );
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Absen Pulang</title>

<link
rel="stylesheet"
href="https://unpkg.com/leaflet/dist/leaflet.css"
/>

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
max-width:900px;
margin:auto;
background:white;
padding:25px;
border-radius:20px;
box-shadow:0 5px 15px rgba(0,0,0,.1);
}

h2{
text-align:center;
margin-bottom:20px;
}

.input-box{
margin-bottom:15px;
}

.input-box label{
display:block;
margin-bottom:5px;
font-weight:600;
}

.input-box input{
width:100%;
padding:12px;
border:1px solid #ccc;
border-radius:10px;
}

.btn{
width:100%;
padding:14px;
border:none;
background:#16a34a;
color:white;
border-radius:10px;
cursor:pointer;
}

video,
img{
width:100%;
border-radius:15px;
}

#map{
height:350px;
border-radius:15px;
}

.error{
background:#fee2e2;
color:#dc2626;
padding:12px;
border-radius:10px;
margin-bottom:15px;
}

</style>

</head>
<body>

<div class="container">

<h2>Absen Pulang Dosen</h2>

<?php if($error!=""){ ?>

<div class="error">
<?= $error ?>
</div>

<?php } ?>

<form method="POST">

<div class="input-box">
<label>Nama Dosen</label>
<input
type="text"
value="<?= $_SESSION['nama']; ?>"
readonly>
</div>

<div class="input-box">
<label>Tanggal</label>
<input
type="text"
value="<?= date('d-m-Y'); ?>"
readonly>
</div>

<div class="input-box">

<label>Selfie Pulang</label>

<video
id="video"
autoplay
playsinline>
</video>

<img
id="hasilFoto"
style="display:none;">

<canvas
id="canvas"
style="display:none;">
</canvas>

<button
type="button"
class="btn"
onclick="ambilFoto()">

Ambil Selfie

</button>

</div>

<div class="input-box">

<label>Alamat</label>

<input
type="text"
id="alamatText"
readonly>

</div>

<div class="input-box">

<label>Maps</label>

<div id="map"></div>

</div>

<input
type="hidden"
name="foto"
id="foto">

<input
type="hidden"
name="latitude"
id="latitude">

<input
type="hidden"
name="longitude"
id="longitude">

<input
type="hidden"
name="alamat"
id="alamat">

<button
type="submit"
name="absen"
class="btn">

Simpan Absen Pulang

</button>

</form>

</div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>

const video =
document.getElementById('video');

const canvas =
document.getElementById('canvas');

const foto =
document.getElementById('foto');

const hasilFoto =
document.getElementById('hasilFoto');

navigator.mediaDevices.getUserMedia({
video:true
})
.then(function(stream){

video.srcObject =
stream;

});

function ambilFoto(){

canvas.width =
video.videoWidth;

canvas.height =
video.videoHeight;

const context =
canvas.getContext('2d');

context.drawImage(
video,
0,
0
);

let imageData =
canvas.toDataURL('image/png');

foto.value =
imageData;

hasilFoto.src =
imageData;

hasilFoto.style.display =
'block';

alert(
'Foto berhasil diambil'
);

}

let map =
L.map('map').setView(
[-3.316694,114.590111],
17
);

L.tileLayer(
'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png'
).addTo(map);

let marker;

navigator.geolocation.watchPosition(

async function(position){

let latitude =
position.coords.latitude;

let longitude =
position.coords.longitude;

document.getElementById(
'latitude'
).value =
latitude;

document.getElementById(
'longitude'
).value =
longitude;

map.setView(
[latitude,longitude],
18
);

if(marker){

marker.setLatLng(
[latitude,longitude]
);

}else{

marker =
L.marker(
[latitude,longitude]
).addTo(map);

}

let response =
await fetch(
'https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat='
+
latitude
+
'&lon='
+
longitude
);

let data =
await response.json();

document.getElementById(
'alamatText'
).value =
data.display_name;

document.getElementById(
'alamat'
).value =
data.display_name;

}

);

</script>

</body>
</html>