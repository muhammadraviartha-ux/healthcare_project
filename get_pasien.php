<?php
// ===============================
// VALIDASI API KEY (WAJIB)
// ===============================
include "cek_api_key.php"; // HARUS PALING ATAS
include "koneksi.php";

// ===============================
// VALIDASI ROLE (HANYA ADMIN)
// ===============================
if ($role !== 'admin') {
    echo json_encode([
        "status" => false,
        "message" => "Akses ditolak"
    ]);
    exit;
}

// ===============================
// QUERY DATA PASIEN
// ===============================
$query = mysqli_query($conn, "
    SELECT username 
    FROM users 
    WHERE role = 'pasien'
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
