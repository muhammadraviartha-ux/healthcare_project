<?php
include "config/koneksi.php";
include "partials/header.php";
include "partials/sidebar.php";

$page = $_GET['page'] ?? 'dashboard';
?>

<div style="margin-left:260px;padding:20px;">
<?php
switch ($page) {
  case 'dashboard':
    include "pages/dashboard.php";
    break;

  case 'pasien':
    include "pages/pasien.php";
    break;

  case 'dokter':
    include "pages/dokter.php";
    break;

  case 'users':
    include "pages/users.php";
    break;

  default:
    echo "Halaman tidak ditemukan";
}
?>
</div>

<?php include "partials/footer.php"; ?>
