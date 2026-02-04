<?php
session_start();
include "config/koneksi.php";

if (!isset($_POST['username'], $_POST['password'], $_POST['role'])) {
    header("Location: login.php");
    exit;
}

$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = mysqli_real_escape_string($conn, $_POST['password']);
$role     = $_POST['role'];

/* Tentukan tabel dan redirect */
if ($role == 'admin') {
    $table = "users";
    $redirect = "pages/dashboard.php";
} elseif ($role == 'dokter') {
    $table = "dokter";
    $redirect = "pages/dokter_home.php";
} elseif ($role == 'pasien') {
    $table = "pasien";
    $redirect = "pages/pasien_home.php";
} else {
    header("Location: login.php?error=Role tidak valid");
    exit;
}

/* Cek login */
$query = mysqli_query(
    $conn,
    "SELECT * FROM $table WHERE username='$username' AND password='$password'"
);

if (mysqli_num_rows($query) == 0) {
    header("Location: login.php?error=Username atau password salah");
    exit;
}

/* Set session */
$_SESSION['username'] = $username;
$_SESSION['role']     = $role;

/* ============================
   BUAT API KEY OTOMATIS (DOKTER & PASIEN SAJA)
   FORMAT: username1, username2, dst
============================ */
if ($role == 'dokter' || $role == 'pasien') {

    // hitung jumlah api key user ini
    $cek = mysqli_fetch_assoc(mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total FROM api_keys WHERE username='$username'"
    ));

    $nomor = $cek['total'] + 1;
    $api_key = strtolower($username) . $nomor;

    // simpan api key
    mysqli_query($conn, "
        INSERT INTO api_keys (username, role, api_key, status, created_at)
        VALUES ('$username', '$role', '$api_key', 'aktif', NOW())
    ");
}

/* Redirect */
header("Location: $redirect");
exit;
