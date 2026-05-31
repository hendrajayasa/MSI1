<?php

session_start();

if(!isset($_SESSION['login'])){
    header("Location: ../login_dosen.php");
    exit;
}

include "../config/koneksi.php";

$pesan = "";
$error = "";

/*
====================================
KOORDINAT KAMPUS
====================================
*/

$kampus_lat = -3.316694;
$kampus_lng = 114.590111;

$radius_meter = 200;

/*
====================================
FUNGSI HITUNG JARAK
====================================
*/

function hitungJarak($lat1,$lon1,$lat2,$lon2){

    $earth = 6371000;

    $dLat = deg2rad($lat2 - $lat1);
    $dLon = deg2rad($lon2 - $lon1);

    $a =
    sin($dLat/2) * sin($dLat/2) +
    cos(deg2rad($lat1)) *
    cos(deg2rad($lat2)) *
    sin($dLon/2) *
    sin($dLon/2);

    $c = 2 * atan2(
        sqrt($a),
        sqrt(1-$a)
    );

    return $earth * $c;
}

/*
====================================
PROSES ABSENSI
====================================
*/

if(isset($_POST['absen'])){

    $nama_dosen = $_SESSION['nama'];

    $tanggal = date("Y-m-d");

    $cek = mysqli_query($conn,"
    SELECT *
    FROM absensi
    WHERE nama_dosen='$nama_dosen'
    AND tanggal='$tanggal'
    ");

    if(mysqli_num_rows($cek) > 0){

        $error = "Anda sudah absen hari ini";

    }else{

        $latitude  = $_POST['latitude'];
        $longitude = $_POST['longitude'];
        $alamat    = $_POST['alamat'];
        $foto      = $_POST['foto'];

        if($foto==""){

            $error = "Selfie wajib diambil";

        }else{

            $jarak = hitungJarak(
                $kampus_lat,
                $kampus_lng,
                $latitude,
                $longitude
            );

            if($jarak > $radius_meter){

                $error =
                "Anda berada di luar area kampus";

            }else{

                $jam_masuk = date("H:i:s");

                $jam_batas = "08:00:00";

                $terlambat = 0;

                if(
                strtotime($jam_masuk)
                >
                strtotime($jam_batas)
                ){

                    $selisih =
                    strtotime($jam_masuk)
                    -
                    strtotime($jam_batas);

                    $terlambat =
                    floor($selisih/60);
                }

                $folder =
                "../upload/masuk/";

                if(!file_exists($folder)){

                    mkdir(
                        $folder,
                        0777,
                        true
                    );
                }

                $image_parts =
                explode(
                ";base64,",
                $foto
                );

                $image_base64 =
                base64_decode(
                $image_parts[1]
                );

                $nama_file =
                "masuk_".
                time().
                ".png";

                file_put_contents(
                    $folder.$nama_file,
                    $image_base64
                );

                mysqli_query($conn,"
                INSERT INTO absensi
                (
                    nama_dosen,
                    tanggal,
                    jam_masuk,
                    foto_masuk,
                    latitude_masuk,
                    longitude_masuk,
                    alamat_masuk,
                    keterlambatan,
                    status
                )

                VALUES
                (
                    '$nama_dosen',
                    '$tanggal',
                    '$jam_masuk',
                    '$nama_file',
                    '$latitude',
                    '$longitude',
                    '$alamat',
                    '$terlambat',
                    'Hadir'
                )
                ");

                header(
                "Location: dashboard_user.php"
                );
                exit;
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Absen Masuk</title>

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
background:#2563eb;
color:white;
border-radius:10px;
cursor:pointer;
margin-top:10px;
}

#map{
height:350px;
border-radius:15px;
}

video,
img{
width:100%;
border-radius:15px;
}

.alert{
background:#dcfce7;
color:#166534;
padding:12px;
border-radius:10px;
margin-bottom:15px;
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

<h2>Absen Masuk Dosen</h2>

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
<label>Jam Saat Ini</label>
<input
type="text"
id="jam"
readonly>
</div>

<div class="input-box">

<label>Kamera Selfie</label>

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

<label>Lokasi Maps</label>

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

Simpan Absensi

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

let cameraStream;

navigator.mediaDevices.getUserMedia({
video:true
})
.then(function(stream){

cameraStream = stream;

video.srcObject = stream;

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

alert("Foto berhasil diambil");

}

function updateJam(){

let now =
new Date();

document.getElementById(
'jam'
).value =
now.toLocaleTimeString();

}

setInterval(
updateJam,
1000
);

updateJam();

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