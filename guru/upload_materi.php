<?php
session_start();
require '../db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'guru'){
    header("Location: ../index.php");
    exit;
}

if(isset($_POST['submit'])){
    $judul = $_POST['judul'];
    $room_id = $_POST['room_id'];
    $file = $_FILES['file_pdf'];

    $filename = time().'_'.$file['name'];
    move_uploaded_file($file['tmp_name'], '../uploads/'.$filename);

    $stmt = $conn->prepare("INSERT INTO materi (room_id, judul, file_pdf) VALUES (?, ?, ?)");
    $stmt->execute([$room_id, $judul, $filename]);
    $msg = "Materi berhasil diupload!";
}

// Ambil room yang dimiliki guru
$stmt = $conn->prepare("SELECT * FROM rooms WHERE guru_id=:guru_id");
$stmt->execute(['guru_id'=>$_SESSION['user_id']]);
$rooms = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Upload Materi - Sea Education</title>
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <h3>Upload Materi PDF</h3>
    <?php if(isset($msg)) echo '<div class="alert alert-success">'.$msg.'</div>'; ?>
    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Judul Materi</label>
            <input type="text" name="judul" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Pilih Room</label>
            <select name="room_id" class="form-control" required>
                <?php foreach($rooms as $r): ?>
                    <option value="<?= $r['id'] ?>"><?= $r['nama_room'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Upload PDF</label>
            <input type="file" name="file_pdf" class="form-control" required>
        </div>
        <button type="submit" name="submit" class="btn btn-primary">Upload</button>
    </form>
</div>
</body>
</html>
