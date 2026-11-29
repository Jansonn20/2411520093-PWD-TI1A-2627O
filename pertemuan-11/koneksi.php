<?php
// Konfigurasi koneksi ke basis data MySQL.
$host = "localhost";
$user = "root";
$password = "";
$database = "db_pwd_2411520093";

// Membuat koneksi PHP dengan MySQL menggunakan MySQLi.
mysqli_report(MYSQLI_REPORT_OFF);

// Memeriksa keberhasilan koneksi.
if (!$koneksi) {
    die("Koneksi ke basis data gagal.");
}