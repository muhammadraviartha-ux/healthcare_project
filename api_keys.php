<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

include "../config/koneksi.php";
include "../partials/sidebar.php";

// ✅ QUERY YANG BENAR (TANPA JOIN)
$data = mysqli_query($conn, "
    SELECT username, role, api_key, status, created_at
    FROM api_keys
    ORDER BY created_at DESC
");
?>

<style>
.main{
    margin-left:250px;
    padding:20px;
    font-family:Arial, sans-serif;
}
table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
    background:white;
}
th, td{
    border:1px solid #ddd;
    padding:10px;
}
th{
    background:#16a085;
    color:white;
}
.status-aktif{color:green;font-weight:bold;}
.status-nonaktif{color:red;font-weight:bold;}
</style>

<div class="main">
<h2>Data API Key</h2>

<table>
<tr>
    <th>No</th>
    <th>Username</th>
    <th>Role</th>
    <th>API Key</th>
    <th>Status</th>
    <th>Dibuat</th>
</tr>

<?php
$no = 1;
while($row = mysqli_fetch_assoc($data)):
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $row['username'] ?></td>
    <td><?= $row['role'] ?></td>
    <td><?= $row['api_key'] ?></td>
    <td class="<?= $row['status']=='aktif'?'status-aktif':'status-nonaktif' ?>">
        <?= $row['status'] ?>
    </td>
    <td><?= $row['created_at'] ?></td>
</tr>
<?php endwhile; ?>
</table>
</div>
