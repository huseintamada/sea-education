<?php
session_start();
require '../db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'siswa'){
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Siswa - Sea Education</title>
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <h3>Dashboard Siswa</h3>
    <a href="class.php" class="btn btn-info mb-2">Lihat Materi Kelas</a>
    <a href="daily.php" class="btn btn-success mb-2">Daily</a>
    <a href="duel.php" class="btn btn-warning mb-2">Duel</a>
    <a href="../logout.php" class="btn btn-danger mb-2">Logout</a>
</div>
</body>
</html>
