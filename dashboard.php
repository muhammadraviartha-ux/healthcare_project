<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

include "../config/koneksi.php";
include "../partials/sidebar.php";

// Hitung data
$jumlah_pasien = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pasien"));
$jumlah_dokter = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM dokter"));
$jumlah_admin  = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users"));
$jumlah_api    = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM api_keys"));
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
body{
    margin:0;
    font-family:Arial, sans-serif;
    background:#ecf0f1;
}
.main{
    margin-left:250px;
    padding:20px;
}
h1{
    color:#2c3e50;
}
.card-container{
    display:flex;
    flex-wrap:wrap;
    gap:20px;
    margin-top:20px;
}
.card{
    flex:1 1 250px;
    padding:30px;
    border-radius:12px;
    cursor:pointer;
    box-shadow:0 4px 15px rgba(0,0,0,0.15);
    transition:0.3s;
    text-align:center;
    color:white;
}
.card:hover{
    transform:translateY(-5px);
    box-shadow:0 8px 25px rgba(0,0,0,0.25);
}
.card i{
    font-size:40px;
    margin-bottom:10px;
}
.card h2{
    margin:0;
    font-size:22px;
}
.card p{
    margin-top:10px;
    font-size:16px;
}

/* Warna */
.card-pasien{background:#3498db;}
.card-dokter{background:#e67e22;}
.card-admin{background:#2ecc71;}
.card-api{background:#9b59b6;}
</style>

<div class="main">
<h1>Dashboard Admin</h1>

<div class="card-container">

<!-- PASIEN -->
<div class="card card-pasien" onclick="window.location.href='pasien.php'">
    <i class="fa fa-users"></i>
    <h2>Pasien</h2>
    <p><?= $jumlah_pasien ?> Data</p>
</div>

<!-- DOKTER -->
<div class="card card-dokter" onclick="window.location.href='dokter.php'">
    <i class="fa fa-user-md"></i>
    <h2>Dokter</h2>
    <p><?= $jumlah_dokter ?> Data</p>
</div>

<!-- ADMIN -->
<div class="card card-admin" onclick="window.location.href='users.php'">
    <i class="fa fa-user-shield"></i>
    <h2>Admin</h2>
    <p><?= $jumlah_admin ?> Data</p>
</div>

<!-- API KEY (INI YANG DIPERBAIKI) -->
<div class="card card-api" onclick="window.location.href='api_keys.php'">
    <i class="fa fa-key"></i>
    <h2>API Key</h2>
    <p><?= $jumlah_api ?> Aktif</p>
</div>

</div>
</div>
