<?php
// ===============================
// VALIDASI API KEY (WAJIB)
// ===============================
include "cek_api_key.php";
include "koneksi.php";

// ===============================
// VALIDASI ROLE (ADMIN SAJA)
// ===============================
if ($role !== 'admin') {
    echo json_encode([
        "status" => false,
        "message" => "Akses ditolak"
    ]);
    exit;
}

// ===============================
// QUERY DATA DOKTER
// ===============================
$query = mysqli_query($conn, "
    SELECT id, username, password 
    FROM dokter
");

$data = [];
while ($row = mysqli_fetch_assoc($query)) {
    $data[] = $row;
}

// ===============================
// RESPONSE JSON
// ===============================
header('Content-Type: application/json');
echo json_encode([
    "status" => true,
    "data"   => $data
]);
