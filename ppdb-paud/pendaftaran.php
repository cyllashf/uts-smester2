<?php
session_start();
include 'config/database.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPBD PAUD Cempaka Putih - Form Pendaftaran</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        /* Tambahan untuk form pendaftaran */
        .form-card {
            background: linear-gradient(135deg, #F8F6FF 0%, #F0ECFF 100%);
            padding: 30px;
            border-radius: 24px;
            border: 1px solid rgba(106, 90, 205, 0.1);
            box-shadow: 0 8px 20px rgba(106, 90, 205, 0.08);
        }

        .form-card h2 {
            color: #4A3B8C;
            font-size: 24px;
            font-weight: 600;
            text-align: center;
            margin-bottom: 25px;
        }

        .form-card h2 i {
            margin-right: 10px;
            color: #7C6BDF;
        }

        .form-group label {
            color: #4A3B8C;
            font-weight: 500;
            margin-bottom: 8px;
            display: block;
        }

        .form-group label i {
            margin-right: 8px;
            color: #7C6BDF;
            width: 20px;
        }

        input, textarea, select {
            width: 100%;
            padding: 12px 15px;
            border: 1.5px solid #E2E8F0;
            border-radius: 12px;
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
            transition: all 0.2s ease;
            background: white;
        }

        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #9F8BFF;
            box-shadow: 0 0 0 3px rgba(106, 90, 205, 0.1);
        }

        button {
            background: linear-gradient(135deg, #7C6BDF 0%, #6A5ACD 100%);
            color: white;
            padding: 14px 28px;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            width: 100%;
            transition: all 0.2s ease;
            margin-top: 10px;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(106, 90, 205, 0.3);
            background: linear-gradient(135deg, #6A5ACD 0%, #5A4ABD 100%);
        }

        button i {
            margin-right: 8px;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .success {
            background: #D1FAE5;
            color: #065F46;
            border-left: 4px solid #10B981;
        }

        .success i {
            font-size: 18px;
        }

        header {
            text-align: center;
            margin-bottom: 30px;
        }

        header h1 {
            color: #4A3B8C;
            font-size: 28px;
            font-weight: 600;
        }

        header h1 i {
            margin-right: 10px;
            color: #7C6BDF;
        }

        header p {
            color: #7E8AA2;
            font-size: 15px;
        }

        header p i {
            margin-right: 5px;
        }

        .file-info {
            font-size: 12px;
            color: #7E8AA2;
            margin-top: 5px;
        }

        .file-info i {
            margin-right: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1><i class="fas fa-graduation-cap"></i> PPBD PAUD Cempaka Putih</h1>
            <p><i class="fas fa-calendar-alt"></i> Penerimaan Peserta Didik Baru Tahun Ajaran 2024/2025</p>
        </header>

        <!-- Tampilkan pesan sukses/error -->
        <?php if(isset($_GET['pesan'])): ?>
            <div class="alert success">
                <i class="fas fa-check-circle"></i>
                <?= htmlspecialchars($_GET['pesan']) ?>
            </div>
        <?php endif; ?>

        <!-- Form Pendaftaran -->
        <div class="form-card">
            <h2><i class="fas fa-edit"></i> Formulir Pendaftaran</h2>
            <form action="proses.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label><i class="fas fa-child"></i> Nama Lengkap Anak</label>
                    <input type="text" name="nama_lengkap" required>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-user-friends"></i> Nama Orang Tua/Wali</label>
                    <input type="text" name="nama_orangtua" required>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-map-marker-alt"></i> Alamat Lengkap</label>
                    <textarea name="alamat" rows="3" required></textarea>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-phone-alt"></i> No. HP Aktif</label>
                    <input type="tel" name="no_hp" required>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-cloud-upload-alt"></i> Upload Bukti Pendaftaran</label>
                    <input type="file" name="bukti" accept=".jpg,.jpeg,.png,.pdf" required>
                    <div class="file-info">
                        <i class="fas fa-info-circle"></i> Format: JPG, PNG, PDF (Max 2MB)
                    </div>
                </div>

                <button type="submit" name="daftar">
                    <i class="fas fa-paper-plane"></i> Kirim Pendaftaran
                </button>
            </form>
        </div>

        <!-- Link kembali ke landing page -->
        <div style="text-align: center; margin-top: 20px;">
            <a href="index.php" style="color: #7C6BDF; text-decoration: none; font-size: 14px;">
                <i class="fas fa-arrow-left"></i> Kembali ke Beranda
            </a>
        </div>
    </div>
</body>
</html>