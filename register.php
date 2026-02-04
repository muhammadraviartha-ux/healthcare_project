<?php
session_start();
if(isset($_SESSION['username'])){
    // Jika sudah login, redirect sesuai role
    switch($_SESSION['role']){
        case 'admin': header("Location: pages/dashboard.php"); break;
        case 'dokter': header("Location: pages/dokter_home.php"); break;
        case 'pasien': header("Location: pages/pasien_home.php"); break;
    }
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Register Dashboard RS</title>
<style>
body{font-family:Arial;background:#ecf0f1;display:flex;justify-content:center;align-items:center;height:100vh;margin:0;}
.register-box{background:white;padding:30px 40px;border-radius:8px;box-shadow:0 5px 20px rgba(0,0,0,0.2);width:350px;}
.register-box h2{text-align:center;margin-bottom:25px;color:#34495e;}
.register-box input,.register-box select{width:100%;padding:12px;margin:10px 0;border-radius:4px;border:1px solid #ccc;box-sizing:border-box;}
.register-box button{width:100%;padding:12px;margin-top:10px;background:#16a085;color:white;border:none;border-radius:4px;cursor:pointer;font-size:16px;}
.register-box button:hover{background:#138f75;}
.error{color:red;text-align:center;margin-bottom:10px;}
.login-link{text-align:center;margin-top:15px;font-size:14px;}
.login-link a{color:#16a085;text-decoration:none;}
.login-link a:hover{text-decoration:underline;}
</style>
</head>
<body>

<div class="register-box">
<h2>Register Akun Baru</h2>

<?php if(isset($_GET['error'])) echo "<p class='error'>".$_GET['error']."</p>"; ?>
<?php if(isset($_GET['success'])) echo "<p style='color:green;text-align:center;'>".$_GET['success']."</p>"; ?>

<form action="proses_register.php" method="post">
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <select name="role" required>
        <option value="">Daftar sebagai...</option>
        <option value="dokter">Dokter</option>
        <option value="pasien">Pasien</option>
    </select>
    <button type="submit">Register</button>
</form>

<div class="login-link">
Sudah punya akun? <a href="login.php">Login di sini</a>
</div>
</div>

</body>
</html>
