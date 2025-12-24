<?php
require 'db.php';
$msg = '';

if(isset($_POST['submit'])){
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    // Cek email sudah ada atau belum
    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->execute([$email]);
    if($stmt->rowCount() > 0){
        $msg = "Email sudah terdaftar!";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (nama,email,password,role) VALUES (?,?,?,?)");
        $stmt->execute([$nama,$email,$password,$role]);
        $msg = "Register berhasil! Silakan <a href='index.php'>login</a>.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sea Education - Register</title>
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-primary bg-gradient">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-body">
                    <h3 class="card-title mb-3 text-center">Register Sea Education</h3>

                    <?php if($msg): ?>
                        <div class="alert alert-info"><?= $msg ?></div>
                    <?php endif; ?>

                    <form method="post">
                        <div class="mb-3">
                            <input type="text" name="nama" class="form-control" placeholder="Nama Lengkap" required>
                        </div>
                        <div class="mb-3">
                            <input type="email" name="email" class="form-control" placeholder="Email" required>
                        </div>
                        <div class="mb-3">
                            <input type="password" name="password" class="form-control" placeholder="Password" required>
                        </div>
                        <div class="mb-3">
                            <select name="role" class="form-control" required>
                                <option value="">-- Pilih Role --</option>
                                <option value="siswa">Siswa</option>
                                <option value="guru">Guru</option>
                            </select>
                        </div>
                        <button type="submit" name="submit" class="btn btn-success w-100 bg-primary">Register</button>
                    </form>
                    <p class="mt-3 text-center">Sudah punya akun? <a href="index.php">Login</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
