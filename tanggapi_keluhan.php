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
if ($role !== 'dokter') {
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

$id        = $input['id'] ?? '';
$tanggapan = $input['tanggapan'] ?? '';

if ($id == '' || $tanggapan == '') {
    echo json_encode([
        "status"  => false,
        "message" => "Data tidak lengkap"
    ]);
    exit;
}

/* ===============================
   UPDATE KELUHAN
   =============================== */
$query = mysqli_query($conn, "
    UPDATE keluhan
    SET tanggapan = '$tanggapan',
        status    = 'ditanggapi'
    WHERE id = '$id'
");

/* ===============================
   RESPONSE
   =============================== */
if ($query) {
    echo json_encode([
        "status"  => true,
        "message" => "Keluhan berhasil ditanggapi"
    ]);
} else {
    echo json_encode([
        "status"  => false,
        "message" => "Gagal menanggapi keluhan"
    ]);
}
