<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "project_absensi"
);

if(!$conn){
    die("Koneksi database gagal");
}