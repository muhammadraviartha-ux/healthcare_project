<?php
header("Content-Type: application/json");

/* ===============================
   VALIDASI API KEY (WAJIB)
   =============================== */
include "cek_api_key.php";
include "koneksi.php";

/* ===============================
   VALIDASI ROLE
   =============================== */
if ($role !== 'pasien') {
    echo json_encode([
        "status"  => false,
        "message" => "Akses ditolak"
    ]);
    exit;
}

/* ===============================
   AMBIL INPUT JSON
   =============================== */
$input = json_decode(file_get_contents("php://input"), true);

$keluhan = $input['keluhan'] ?? '';

if ($keluhan == '') {
    echo json_encode([
        "status"  => false,
        "message" => "Keluhan tidak boleh kosong"
    ]);
    exit;
}

/* ===============================
   INSERT KELUHAN
   =============================== */
$query = mysqli_query($conn, "
    INSERT INTO keluhan (pasien_username, keluhan, status)
    VALUES ('$username', '$keluhan', 'menunggu')
");

/* ===============================
   RESPONSE
   =============================== */
if ($query) {
    echo json_encode([
        "status"  => true,
        "message" => "Keluhan berhasil dikirim"
    ]);
} else {
    echo json_encode([
        "status"  => false,
        "message" => "Gagal menyimpan keluhan"
    ]);
}
