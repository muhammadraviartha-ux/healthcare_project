<?php
session_start();
include "config/koneksi.php";

if(isset($_POST['username'], $_POST['password'], $_POST['role'])){
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $role     = $_POST['role'];

    if($role == 'admin'){
        header("Location: register.php?error=Tidak boleh mendaftar sebagai admin");
        exit;
    }

    // Cek username sudah ada di tabel sesuai role
    if($role=='dokter'){
        $cek = mysqli_query($conn, "SELECT * FROM dokter WHERE username='$username'");
    } else {
        $cek = mysqli_query($conn, "SELECT * FROM pasien WHERE username='$username'");
    }

    if(mysqli_num_rows($cek) > 0){
        header("Location: register.php?error=Username sudah digunakan");
        exit;
    }

    // Insert user baru
    if($role=='dokter'){
        $sql = "INSERT INTO dokter (username,password) VALUES ('$username','$password')";
    } else {
        $sql = "INSERT INTO pasien (username,password) VALUES ('$username','$password')";
    }

    if(mysqli_query($conn,$sql)){
        header("Location: register.php?success=Registrasi berhasil. Silakan login");
        exit;
    } else {
        header("Location: register.php?error=Terjadi kesalahan, coba lagi");
        exit;
    }

} else{
    header("Location: register.php");
    exit;
}
