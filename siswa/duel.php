<?php
session_start();
require '../db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'siswa'){
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil semua quiz dari room yang siswa ikuti
$stmt = $conn->prepare("
    SELECT q.id, q.judul
    FROM quizzes q
    JOIN room_members rm ON q.room_id = rm.room_id
    WHERE rm.user_id = :user_id
    ORDER BY q.created_at DESC
");
$stmt->execute(['user_id'=>$user_id]);
$quizzes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Ambil teman di room yang sama
$stmt = $conn->prepare("
    SELECT u.id, u.nama
    FROM users u
    JOIN room_members rm ON u.id = rm.user_id
    WHERE rm.room_id IN (SELECT room_id FROM room_members WHERE user_id=:user_id)
    AND u.id != :user_id
");
$stmt->execute(['user_id'=>$user_id]);
$friends = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Duel - Sea Education</title>
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <h3>Duel Quiz</h3>
    <?php if(count($quizzes)==0 || count($friends)==0): ?>
        <div class="alert alert-warning">Belum ada teman atau quiz untuk duel.</div>
    <?php else: ?>
        <form method="get" action="kerjakan_quiz.php">
            <div class="mb-3">
                <label>Pilih Quiz</label>
                <select name="quiz_id" class="form-control" required>
                    <?php foreach($quizzes as $q): ?>
                        <option value="<?= $q['id'] ?>"><?= $q['judul'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label>Pilih Teman</label>
                <select name="friend_id" class="form-control" required>
                    <?php foreach($friends as $f): ?>
                        <option value="<?= $f['id'] ?>"><?= $f['nama'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-warning">Mulai Duel</button>
        </form>
    <?php endif; ?>
</div>
</body>
</html>
