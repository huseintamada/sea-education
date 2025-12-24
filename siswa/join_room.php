<?php
session_start();
require '../db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'siswa'){
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if(isset($_POST['join'])){
    $kode_room = $_POST['kode_room'];

    // Cek kode room
    $stmt = $conn->prepare("SELECT * FROM rooms WHERE kode_room=:kode_room");
    $stmt->execute(['kode_room'=>$kode_room]);
    $room = $stmt->fetch(PDO::FETCH_ASSOC);

    if($room){
        // Cek apakah sudah join
        $stmt2 = $conn->prepare("SELECT * FROM room_members WHERE room_id=:room_id AND user_id=:user_id");
        $stmt2->execute(['room_id'=>$room['id'], 'user_id'=>$user_id]);
        if($stmt2->rowCount() == 0){
            $stmt3 = $conn->prepare("INSERT INTO room_members (room_id, user_id) VALUES (:room_id, :user_id)");
            $stmt3->execute(['room_id'=>$room['id'], 'user_id'=>$user_id]);
            $success = "Berhasil join room: ".$room['nama_room'];
        } else {
            $error = "Kamu sudah join room ini!";
        }
    } else {
        $error = "Kode room tidak valid!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Join Room - Sea Education</title>
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">Join Room</div>
        <div class="card-body">
            <?php 
            if(isset($success)) echo "<div class='alert alert-success'>$success</div>";
            if(isset($error)) echo "<div class='alert alert-danger'>$error</div>";
            ?>
            <form method="POST">
                <div class="mb-3">
                    <label>Kode Room</label>
                    <input type="text" name="kode_room" class="form-control" required>
                </div>
                <button type="submit" name="join" class="btn btn-primary">Join Room</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
