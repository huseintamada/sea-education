<?php
session_start();
require '../db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'siswa'){
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil quiz dari room yang siswa ikuti
$stmt = $conn->prepare("
    SELECT q.id, q.judul, q.room_id
    FROM quizzes q
    JOIN room_members rm ON q.room_id = rm.room_id
    WHERE rm.user_id = :user_id
    ORDER BY q.created_at DESC
");
$stmt->execute(['user_id'=>$user_id]);
$quizzes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daily - Sea Education</title>
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <h3>Daily Quiz</h3>
    <?php if(count($quizzes)==0): ?>
        <div class="alert alert-warning">Belum ada quiz harian untukmu.</div>
    <?php else: ?>
        <ul class="list-group">
            <?php foreach($quizzes as $q): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <?= $q['judul'] ?>
                    <a href="kerjakan_quiz.php?quiz_id=<?= $q['id'] ?>" class="btn btn-sm btn-primary">Kerjakan</a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>
</body>
</html>
