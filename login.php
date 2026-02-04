<?php
header("Content-Type: application/json");
include "koneksi.php";

$input = json_decode(file_get_contents("php://input"), true);

$username = strtolower(trim($input['username'] ?? ''));
$password = $input['password'] ?? '';
$role     = $input['role'] ?? '';

if ($username == '' || $password == '' || $role == '') {
    echo json_encode([
        "status" => false,
        "message" => "Data tidak lengkap"
    ]);
    exit;
}

// validasi login
if ($role == 'dokter') {
    $cek = mysqli_query($conn,
        "SELECT * FROM dokter 
         WHERE username='$username' AND password='$password'"
    );
} elseif ($role == 'pasien') {
    $cek = mysqli_query($conn,
        "SELECT * FROM pasien 
         WHERE username='$username' AND password='$password'"
    );
} else {
    echo json_encode([
        "status" => false,
        "message" => "Role tidak valid"
    ]);
    exit;
}

if (mysqli_num_rows($cek) == 0) {
    echo json_encode([
        "status" => false,
        "message" => "Login gagal"
    ]);
    exit;
}

/*
|--------------------------------------------------------------------------
| API KEY = username + urutan
|--------------------------------------------------------------------------
*/

$q = mysqli_query($conn,
    "SELECT COUNT(*) AS total 
     FROM api_keys 
     WHERE username='$username'"
);
$d = mysqli_fetch_assoc($q);

$api_key = $username . ($d['total'] + 1);

// simpan api key
mysqli_query($conn,
    "INSERT INTO api_keys (username, role, api_key, status)
     VALUES ('$username','$role','$api_key','aktif')"
);

echo json_encode([
    "status" => true,
    "message" => "Login berhasil",
    "username" => $username,
    "role" => $role,
    "api_key" => $api_key
]);
