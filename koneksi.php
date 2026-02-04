<?php
$host = "localhost";       // biasanya tetap "localhost"
$user = "root";            // default XAMPP adalah "root"
$pass = "";                // default XAMPP password kosong ""
$db   = "dashboard_rs";    // ganti sesuai nama database yang kamu buat

$conn = mysqli_connect($host,$user,$pass,$db);
if(!$conn){
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
