<?php
session_start();
require '../db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'siswa'){
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$quiz_id = $_GET['quiz_id'] ?? 0;

// Ambil soal
$stmt = $conn->prepare("SELECT * FROM questions WHERE quiz_id=?");
$stmt->execute([$quiz_id]);
$questions = $stmt->fetchAll(PDO::FETCH_ASSOC);

if(isset($_POST['submit'])){
    $score = 0;
    foreach($questions as $q){
        $answer = $_POST['q_'.$q['id']] ?? '';
        if($answer == $q['jawaban']) $score += 20; // misal 5 soal = 100
    }
    $stmt = $conn->prepare("INSERT INTO quiz_results (quiz_id, user_id, score) VALUES (?, ?, ?)");
    $stmt->execute([$quiz_id, $user_id, $score]);
    $msg = "Quiz selesai! Skor: $score";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Kerjakan Quiz - Sea Education</title>
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <h3>Kerjakan Quiz</h3>
    <?php if(isset($msg)) echo '<div class="alert alert-success">'.$msg.'</div>'; ?>
    <form method="post">
        <?php foreach($questions as $q): ?>
            <div class="mb-3">
                <strong><?= $q['pertanyaan'] ?></strong><br>
                <input type="radio" name="q_<?= $q['id'] ?>" value="A"> <?= $q['opsi_a'] ?><br>
                <input type="radio" name="q_<?= $q['id'] ?>" value="B"> <?= $q['opsi_b'] ?><br>
                <input type="radio" name="q_<?= $q['id'] ?>" value="C"> <?= $q['opsi_c'] ?><br>
                <input type="radio" name="q_<?= $q['id'] ?>" value="D"> <?= $q['opsi_d'] ?><br>
            </div>
        <?php endforeach; ?>
        <button type="submit" name="submit" class="btn btn-primary">Submit</button>
    </form>
</div>
</body>
</html>
