<?php
session_start();
include "../config/koneksi.php";

/* Proteksi login */
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'pasien') {
    header("Location: ../login.php");
    exit;
}

$username = $_SESSION['username'];

/* Proses kirim keluhan */
if (isset($_POST['kirim'])) {
    $keluhan = mysqli_real_escape_string($conn, $_POST['keluhan']);

    $query = mysqli_query($conn, "
        INSERT INTO keluhan (pasien_username, keluhan, tanggapan, status)
        VALUES ('$username','$keluhan','', 'menunggu')
    ");

    if ($query) {
        $pesan = "Keluhan berhasil dikirim";
    } else {
        $pesan = "Gagal mengirim keluhan";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pasien | Healthcare</title>
    <style>
        body{
            font-family: Arial;
            background:#f4f6f9;
        }
        .container{
            width:60%;
            margin:40px auto;
            background:white;
            padding:25px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.1);
        }
        h2{
            color:#007bff;
        }
        textarea{
            width:100%;
            height:120px;
            padding:10px;
            margin-top:10px;
        }
        button{
            margin-top:10px;
            padding:10px 18px;
            border:none;
            border-radius:6px;
            cursor:pointer;
        }
        .btn-kirim{
            background:#28a745;
            color:white;
        }
        .btn-logout{
            background:#dc3545;
            color:white;
            float:right;
        }
        .alert{
            background:#d4edda;
            padding:10px;
            margin-bottom:10px;
            border-radius:6px;
            color:#155724;
        }
        table{
            width:100%;
            margin-top:20px;
            border-collapse:collapse;
        }
        table th, table td{
            border:1px solid #ddd;
            padding:8px;
        }
        table th{
            background:#007bff;
            color:white;
        }
    </style>
</head>
<body>

<div class="container">
    <form action="../logout.php" method="post">
        <button class="btn-logout">Logout</button>
    </form>

    <h2>Selamat Datang di Healthcare</h2>
    <p>Halo, <b><?= $username ?></b></p>

    <?php if(isset($pesan)): ?>
        <div class="alert"><?= $pesan ?></div>
    <?php endif; ?>

    <h3>Form Keluhan Pasien</h3>
    <form method="post">
        <textarea name="keluhan" placeholder="Tuliskan keluhan Anda..." required></textarea>
        <br>
        <button type="submit" name="kirim" class="btn-kirim">Kirim Keluhan</button>
    </form>

    <h3>Riwayat Keluhan</h3>
    <table>
        <tr>
            <th>No</th>
            <th>Keluhan</th>
            <th>Tanggapan Dokter</th>
            <th>Status</th>
        </tr>

        <?php
        $no = 1;
        $data = mysqli_query($conn,"
            SELECT * FROM keluhan 
            WHERE pasien_username='$username'
            ORDER BY created_at DESC
        ");
        while($d = mysqli_fetch_assoc($data)):
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $d['keluhan'] ?></td>
            <td><?= $d['tanggapan'] ?: '<i>Belum ditanggapi</i>' ?></td>
            <td><?= $d['status'] ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>
