<?php
session_start();
require '../db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'siswa'){
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil room yang diikuti siswa
$stmt = $conn->prepare("
    SELECT r.id as room_id, r.nama_room, r.kode_room 
    FROM room_members rm 
    JOIN rooms r ON rm.room_id = r.id 
    WHERE rm.user_id = :user_id
");
$stmt->execute(['user_id'=>$user_id]);
$rooms = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Materi Siswa - Sea Education</title>
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <h3>Materi Kelas</h3>
    <?php if(count($rooms) == 0): ?>
        <div class="alert alert-warning">Kamu belum join room apapun.</div>
    <?php else: ?>
        <?php foreach($rooms as $room): ?>
            <div class="card mb-3 shadow">
                <div class="card-header bg-info text-white">
                    <?= $room['nama_room'] ?> (Kode: <?= $room['kode_room'] ?>)
                </div>
                <div class="card-body">
                    <?php
                    $stmt2 = $conn->prepare("SELECT * FROM materi WHERE room_id=:room_id ORDER BY created_at DESC");
                    $stmt2->execute(['room_id'=>$room['room_id']]);
                    $materis = $stmt2->fetchAll(PDO::FETCH_ASSOC);
                    ?>
                    <?php if(count($materis) == 0): ?>
                        <p class="text-muted">Belum ada materi di room ini.</p>
                    <?php else: ?>
                        <ul class="list-group">
                            <?php foreach($materis as $materi): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <?= $materi['judul'] ?>
                                    <a href="../uploads/<?= $materi['file_pdf'] ?>" class="btn btn-sm btn-primary" target="_blank">Download PDF</a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
</body>
</html>
