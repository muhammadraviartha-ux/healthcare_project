<?php
session_start();
if(!isset($_SESSION['username']) || $_SESSION['role']!='admin'){
    header("Location: ../login.php");
    exit;
}
include "../config/koneksi.php";
include "../partials/sidebar.php";
?>

<style>
.main{
    margin-left:250px;
    padding:20px;
}
h1{color:#2c3e50;}
.table-container{
    margin-top:20px;
    overflow-x:auto;
}
table{
    width:100%;
    border-collapse: collapse;
    background:white;
    box-shadow:0 4px 15px rgba(0,0,0,0.1);
    border-radius:10px;
    overflow:hidden;
}
thead{
    background:#16a085;
    color:white;
}
thead th{
    padding:12px 15px;
    text-align:left;
}
tbody td{
    padding:12px 15px;
    border-bottom:1px solid #ddd;
}
tbody tr:hover{
    background:#f2f2f2;
    cursor:pointer;
}
</style>

<div class="main">
<h1>Data Dokter</h1>
<div class="table-container">
<table>
<thead>
<tr>
    <th>No</th>
    <th>Username</th>
    <th>Password</th>
</tr>
</thead>
<tbody>
<?php
$no = 1;
$data = mysqli_query($conn,"SELECT * FROM dokter");
while($row = mysqli_fetch_assoc($data)){
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $row['username'] ?></td>
    <td><?= $row['password'] ?></td>
</tr>
<?php } ?>
</tbody>
</table>
</div>
</div>
