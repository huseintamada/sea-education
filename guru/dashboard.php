<?php
session_start();
require '../db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'guru'){
    header("Location: ../index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Guru - Sea Education</title>
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Sea Education</a>
        <div class="d-flex">
            <span class="navbar-text me-3"><?= ucfirst($_SESSION['role']) ?></span>
            <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h3>Dashboard Guru</h3>
    <a href="upload_materi.php" class="btn btn-success mb-2">Upload Materi PDF</a>
    <a href="buat_quiz.php" class="btn btn-info mb-2">Buat Quiz Otomatis</a>
    <a href="lihat_hasil.php" class="btn btn-warning mb-2">Lihat Hasil Siswa</a>
</div>
</body>
</html>
