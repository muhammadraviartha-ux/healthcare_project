<?php
session_start();
include "../config/koneksi.php";

/* Proteksi login dokter */
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'dokter') {
    header("Location: ../login.php");
    exit;
}

$dokter = $_SESSION['username'];

/* Proses tanggapan dokter */
if (isset($_POST['tanggapi'])) {
    $id = $_POST['id'];
    $tanggapan = mysqli_real_escape_string($conn, $_POST['tanggapan']);

    mysqli_query($conn, "
        UPDATE keluhan 
        SET tanggapan='$tanggapan', status='ditanggapi'
        WHERE id='$id'
    ");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dokter | Healthcare</title>
    <style>
        body{
            font-family: Arial;
            background:#f4f6f9;
        }
        .container{
            width:90%;
            margin:40px auto;
            background:white;
            padding:25px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.1);
        }
        h2{
            color:#28a745;
        }
        table{
            width:100%;
            border-collapse:collapse;
            margin-top:20px;
        }
        th, td{
            border:1px solid #ddd;
            padding:10px;
            vertical-align:top;
        }
        th{
            background:#28a745;
            color:white;
        }
        textarea{
            width:100%;
            height:80px;
        }
        button{
            padding:8px 14px;
            border:none;
            border-radius:6px;
            cursor:pointer;
        }
        .btn-tanggapi{
            background:#007bff;
            color:white;
            margin-top:5px;
        }
        .btn-logout{
            background:#dc3545;
            color:white;
            float:right;
        }
        .status-menunggu{
            color:orange;
            font-weight:bold;
        }
        .status-ditanggapi{
            color:green;
            font-weight:bold;
        }
    </style>
</head>
<body>

<div class="container">
    <form action="../logout.php" method="post">
        <button class="btn-logout">Logout</button>
    </form>

    <h2>Dashboard Dokter</h2>
    <p>Selamat datang, <b><?= $dokter ?></b></p>

    <table>
        <tr>
            <th>No</th>
            <th>Pasien</th>
            <th>Keluhan</th>
            <th>Tanggapan Dokter</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        $data = mysqli_query($conn,"
            SELECT * FROM keluhan
            ORDER BY created_at DESC
        ");
        while($k = mysqli_fetch_assoc($data)):
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $k['pasien_username'] ?></td>
            <td><?= $k['keluhan'] ?></td>
            <td>
                <?php if ($k['status'] == 'menunggu'): ?>
                    <form method="post">
                        <input type="hidden" name="id" value="<?= $k['id'] ?>">
                        <textarea name="tanggapan" required></textarea>
                        <button name="tanggapi" class="btn-tanggapi">Kirim</button>
                    </form>
                <?php else: ?>
                    <?= $k['tanggapan'] ?>
                <?php endif; ?>
            </td>
            <td>
                <span class="<?= $k['status']=='menunggu' ? 'status-menunggu' : 'status-ditanggapi' ?>">
                    <?= $k['status'] ?>
                </span>
            </td>
            <td>
                <?= $k['status']=='menunggu' ? '-' : 'Selesai' ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>
