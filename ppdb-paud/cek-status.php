<?php
session_start();
include '../config/database.php';

// Ambil data dari GET (sesuai form)
$no_hp = $_GET['no_hp'] ?? '';

// Validasi input
if (!$no_hp) {
    echo "No HP wajib diisi!";
    exit;
}

// Query ke database
$query = mysqli_query($conn, "SELECT * FROM pendaftaran WHERE no_hp = '$no_hp'");
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Status Pendaftaran</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f3ff;
            padding: 20px;
        }
        .card {
            max-width: 500px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #6b21a8;
        }
        p {
            font-size: 16px;
        }
        .notfound {
            text-align: center;
            color: red;
        }
        a {
            display: block;
            text-align: center;
            margin-top: 20px;
            text-decoration: none;
            color: #6b21a8;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Status Pendaftaran</h2>

    <?php if ($data): ?>
        <p><strong>Nama Anak:</strong> <?= htmlspecialchars($data['Nama Anak']) ?></p>
        <p><strong>Nama Orang Tua:</strong> <?= htmlspecialchars($data['Nama Orang Tua']) ?></p>
        <p><strong>No HP:</strong> <?= htmlspecialchars($data['no_hp']) ?></p>
        <p><strong>Status:</strong> <?= htmlspecialchars($data['status']) ?></p>
    <?php else: ?>
        <p class="notfound">Data tidak ditemukan!</p>
    <?php endif; ?>

    <a href="../index.php">⬅ Kembali</a>
</div>

</body>
</html>