<?php
session_start();
require '../db.php';
require '../vendor/pdfparser/autoload.php';

use Smalot\PdfParser\Parser;

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'guru'){
    header("Location: ../index.php");
    exit;
}

if(isset($_POST['submit'])){
    $materi_id = $_POST['materi_id'];
    $room_id = $_POST['room_id'];

    // Ambil file PDF
    $stmt = $conn->prepare("SELECT file_pdf, judul FROM materi WHERE id=?");
    $stmt->execute([$materi_id]);
    $materi = $stmt->fetch(PDO::FETCH_ASSOC);

    $parser = new Parser();
    $pdf = $parser->parseFile('../uploads/'.$materi['file_pdf']);
    $text = $pdf->getText();

    // Simple rule-based question generator
    $sentences = explode('.', $text);
    $questions = [];
    foreach($sentences as $s){
        if(strlen($s)>80){
            $words = explode(' ', trim($s));
            $answer = $words[3] ?? 'Benar';
            $questions[] = [
                'question' => "Apa yang dimaksud: ".trim($s)."?",
                'a'=>$answer,
                'b'=>'Salah',
                'c'=>'Tidak berkaitan',
                'd'=>'Bukan jawaban',
                'correct'=>'A'
            ];
        }
        if(count($questions)>=5) break;
    }

    // Masukkan quiz
    $stmt = $conn->prepare("INSERT INTO quizzes (room_id, materi_id, judul) VALUES (?, ?, ?)");
    $stmt->execute([$room_id, $materi_id, "Quiz Otomatis: ".$materi['judul']]);
    $quiz_id = $conn->lastInsertId();

    // Masukkan question
    foreach($questions as $q){
        $stmt = $conn->prepare("INSERT INTO questions (quiz_id, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, jawaban) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$quiz_id, $q['question'], $q['a'],$q['b'],$q['c'],$q['d'],$q['correct']]);
    }

    $msg = "Quiz berhasil dibuat!";
}

// Ambil room & materi
$stmt = $conn->prepare("SELECT * FROM rooms WHERE guru_id=:guru_id");
$stmt->execute(['guru_id'=>$_SESSION['user_id']]);
$rooms = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $conn->prepare("SELECT * FROM materi WHERE room_id IN (SELECT id FROM rooms WHERE guru_id=:guru_id)");
$stmt->execute(['guru_id'=>$_SESSION['user_id']]);
$materis = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Buat Quiz - Sea Education</title>
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <h3>Buat Quiz Otomatis</h3>
    <?php if(isset($msg)) echo '<div class="alert alert-success">'.$msg.'</div>'; ?>
    <form method="post">
        <div class="mb-3">
            <label>Pilih Room</label>
            <select name="room_id" class="form-control" required>
                <?php foreach($rooms as $r): ?>
                    <option value="<?= $r['id'] ?>"><?= $r['nama_room'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Pilih Materi</label>
            <select name="materi_id" class="form-control" required>
                <?php foreach($materis as $m): ?>
                    <option value="<?= $m['id'] ?>"><?= $m['judul'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" name="submit" class="btn btn-primary">Generate Quiz</button>
    </form>
</div>
</body>
</html>
