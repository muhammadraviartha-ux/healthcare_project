<?php
/* ===============================
   VALIDASI API KEY (GLOBAL)
   =============================== */

include "koneksi.php";

/* Ambil header */
$headers = getallheaders();

/* Cek keberadaan API Key */
if (!isset($headers['X-API-KEY'])) {
    echo json_encode([
        "status"  => false,
        "message" => "API Key tidak ditemukan"
    ]);
    exit;
}

$apiKey = $headers['X-API-KEY'];

/* Cek API key di database */
$query = mysqli_query($conn, "
    SELECT api_keys.api_key, api_keys.status,
           api_keys.username, api_keys.role
    FROM api_keys
    WHERE api_key = '$apiKey'
      AND status  = 'aktif'
");

/* Jika tidak valid */
if (mysqli_num_rows($query) === 0) {
    echo json_encode([
        "status"  => false,
        "message" => "API Key tidak valid atau tidak aktif"
    ]);
    exit;
}

/* Ambil data pemilik API key */
$apiUser  = mysqli_fetch_assoc($query);

/* Variabel GLOBAL (dipakai API lain) */
$username = $apiUser['username'];
$role     = $apiUser['role'];
