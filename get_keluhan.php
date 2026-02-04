<?php
header('Content-Type: application/json');

/* ===============================
   VALIDASI API KEY (WAJIB)
   =============================== */
include "cek_api_key.php";
include "koneksi.php";

/* ===============================
   VALIDASI ROLE
   =============================== */
if ($role !== 'admin' && $role !== 'dokter') {
    echo json_encode([
        "status"  => false,
        "message" => "Akses ditolak"
    ]);
    exit;
}

/* ===============================
   QUERY DATA KELUHAN
   =============================== */
$query = mysqli_query($conn, "
    SELECT id, pasien_username, keluhan, tanggapan, status, created_at
    FROM keluhan
    ORDER BY created_at DESC
");

$data = [];
while ($row = mysqli_fetch_assoc($query)) {
    $data[] = $row;
}

/* ===============================
   RESPONSE
   =============================== */
echo json_encode([
    "status" => true,
    "data"   => $data
]);
