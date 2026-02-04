<?php
// AMAN dari error session already active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Proteksi login
if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit;
}

$current = basename($_SERVER['PHP_SELF']);
$role = $_SESSION['role'];
?>

<style>
.sidebar{
    width:250px;
    position:fixed;
    height:100%;
    background:#2c3e50;
    color:white;
    padding-top:20px;
    font-family:Arial, sans-serif;
}
.sidebar h2{
    text-align:center;
    margin-bottom:30px;
    color:#ecf0f1;
}
.sidebar ul{list-style:none;padding:0;}
.sidebar ul li a{
    display:block;
    color:white;
    text-decoration:none;
    padding:12px 20px;
    margin:5px 10px;
    border-radius:6px;
    transition:0.3s;
}
.sidebar ul li a:hover,
.sidebar ul li a.active{
    background:#16a085;
}
.sidebar ul li a.logout{
    background:#c0392b;
    text-align:center;
    margin-top:30px;
}
</style>

<div class="sidebar">
<h2>Dashboard RS</h2>

<ul>
    <li>
        <a href="dashboard.php" class="<?= $current=='dashboard.php'?'active':'' ?>">
            Dashboard
        </a>
    </li>

    <li>
        <a href="pasien.php" class="<?= $current=='pasien.php'?'active':'' ?>">
            Pasien
        </a>
    </li>

    <li>
        <a href="dokter.php" class="<?= $current=='dokter.php'?'active':'' ?>">
            Dokter
        </a>
    </li>

    <?php if ($role == 'admin'): ?>
    <li>
        <a href="users.php" class="<?= $current=='users.php'?'active':'' ?>">
            Admin
        </a>
    </li>

        <li>
    <a href="api_keys.php" class="<?= $current=='api_keys.php'?'active':'' ?>">
        API Key
    </a>
    </li>

    <?php endif; ?>

    <li>
        <a href="../logout.php" class="logout">
            Logout
        </a>
    </li>
</ul>
</div>
