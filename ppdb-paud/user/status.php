<?php
session_start();
include '../config/database.php';

// Ambil data dari GET
$no_hp = isset($_GET['no_hp']) ? trim($_GET['no_hp']) : '';

// Jika tidak ada no_hp, redirect ke index
if (empty($no_hp)) {
    header('Location: ../index.php?pesan=Masukkan No. HP terlebih dahulu');
    exit;
}

// Cari data berdasarkan nomor HP
$stmt = mysqli_prepare($conn, "SELECT * FROM pendaftar WHERE no_hp = ?");
mysqli_stmt_bind_param($stmt, "s", $no_hp);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Status - PAUD Cempaka Putih</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .status-container {
            max-width: 600px;
            margin: 0 auto;
        }
        .status-card-custom {
            background: linear-gradient(135deg, #F8F6FF 0%, #F0ECFF 100%);
            padding: 30px;
            border-radius: 24px;
            margin-bottom: 20px;
        }
        .info-row {
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(106, 90, 205, 0.1);
        }
        .info-label {
            font-size: 13px;
            color: #7E8AA2;
            display: block;
            margin-bottom: 5px;
        }
        .info-label i {
            margin-right: 5px;
            color: #7C6BDF;
        }
        .info-value {
            font-size: 16px;
            font-weight: 500;
            color: #4A3B8C;
        }
        .status-badge-custom {
            text-align: center;
            padding: 25px;
            border-radius: 16px;
            margin: 15px 0;
        }
        .status-badge-custom i {
            font-size: 48px;
            margin-bottom: 10px;
        }
        .btn-back {
            display: inline-block;
            background: linear-gradient(135deg, #7C6BDF 0%, #6A5ACD 100%);
            color: white;
            padding: 12px 28px;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        .btn-back:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(106, 90, 205, 0.3);
        }
        .not-found {
            text-align: center;
            padding: 40px 20px;
        }
        .not-found i {
            font-size: 64px;
            color: #C4B5FD;
            margin-bottom: 20px;
        }
        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container status-container">
        <header style="text-align: center; margin-bottom: 30px;">
            <h1><i class="fas fa-clipboard-list"></i> Status Pendaftaran</h1>
            <p>Hasil pendaftaran Anda di PAUD Cempaka Putih</p>
        </header>

        <?php if ($data): ?>
            <!-- Data Ditemukan -->
            <div class="status-card-custom">
                <div class="info-row">
                    <span class="info-label"><i class="fas fa-child"></i> Nama Lengkap Anak</span>
                    <div class="info-value"><?= htmlspecialchars($data['nama_lengkap']) ?></div>
                </div>

                <div class="info-row">
                    <span class="info-label"><i class="fas fa-user-friends"></i> Nama Orang Tua/Wali</span>
                    <div class="info-value"><?= htmlspecialchars($data['nama_orangtua']) ?></div>
                </div>

                <div class="info-row">
                    <span class="info-label"><i class="fas fa-map-marker-alt"></i> Alamat</span>
                    <div class="info-value"><?= htmlspecialchars($data['alamat']) ?></div>
                </div>

                <div class="info-row">
                    <span class="info-label"><i class="fas fa-phone-alt"></i> Nomor HP</span>
                    <div class="info-value"><?= htmlspecialchars($data['no_hp']) ?></div>
                </div>

                <!-- Status dengan tampilan bagus -->
                <div class="status-badge-custom" style="background: 
                    <?= $data['status'] == 'diterima' ? '#D1FAE5' : ($data['status'] == 'ditolak' ? '#FEE2E2' : '#FEF3C7') ?>;">
                    
                    <?php if($data['status'] == 'pending'): ?>
                        <i class="fas fa-clock" style="color: #D97706;"></i>
                        <h3 style="color: #D97706; margin-bottom: 5px;">⏳ Menunggu Verifikasi</h3>
                        <p style="color: #92400E;">Pendaftaran Anda sedang diproses oleh admin</p>
                    <?php elseif($data['status'] == 'diterima'): ?>
                        <i class="fas fa-check-circle" style="color: #059669;"></i>
                        <h3 style="color: #059669; margin-bottom: 5px;">✅ DITERIMA!</h3>
                        <p style="color: #064E3B;">Selamat! Pendaftaran Anda diterima di PAUD Cempaka Putih</p>
                    <?php else: ?>
                        <i class="fas fa-times-circle" style="color: #DC2626;"></i>
                        <h3 style="color: #DC2626; margin-bottom: 5px;">❌ Ditolak</h3>
                        <p style="color: #991B1B;">Mohon maaf, pendaftaran Anda belum diterima</p>
                    <?php endif; ?>
                </div>

                <?php if(!empty($data['catatan_admin'])): ?>
                    <div class="info-row">
                        <span class="info-label"><i class="fas fa-sticky-note"></i> Catatan Admin</span>
                        <div class="info-value" style="background: white; padding: 12px; border-radius: 12px;">
                            <?= nl2br(htmlspecialchars($data['catatan_admin'])) ?>
                        </div>
                    </div>
                <?php endif; ?>
                
                <?php if($data['bukti_pembayaran']): ?>
                    <div class="info-row">
                        <span class="info-label"><i class="fas fa-file-upload"></i> Bukti Pendaftaran</span>
                        <div class="info-value">
                            <a href="../assets/uploads/<?= $data['bukti_pembayaran'] ?>" target="_blank" style="color: #7C6BDF;">
                                <i class="fas fa-eye"></i> Lihat Bukti
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

        <?php else: ?>
            <!-- Data Tidak Ditemukan -->
            <div class="status-card-custom not-found">
                <i class="fas fa-search"></i>
                <h3 style="color: #4A3B8C; margin-bottom: 10px;">Data Tidak Ditemukan</h3>
                <p style="color: #7E8AA2; margin-bottom: 20px;">
                    Nomor HP <strong><?= htmlspecialchars($no_hp) ?></strong> tidak terdaftar.
                </p>
                <p style="color: #7E8AA2; margin-bottom: 30px;">
                    Pastikan nomor HP yang Anda masukkan sudah benar atau lakukan pendaftaran terlebih dahulu.
                </p>
            </div>
        <?php endif; ?>

        <div class="text-center">
            <a href="../index.php" class="btn-back">
                <i class="fas fa-arrow-left"></i> Kembali ke Form Pendaftaran
            </a>
            <br><br>
            <a href="../landing.php" style="color: #7C6BDF; text-decoration: none;">
                <i class="fas fa-home"></i> Kembali ke Beranda
            </a>
        </div>
    </div>
</body>
</html>