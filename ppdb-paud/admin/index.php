<?php
session_start();
include '../config/database.php';

// CEK LOGIN - WAJIB!
if(!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Proses verifikasi
if(isset($_GET['verif']) && isset($_GET['id']) && isset($_GET['status'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $status = mysqli_real_escape_string($conn, $_GET['status']);
    mysqli_query($conn, "UPDATE pendaftar SET status='$status' WHERE id='$id'");
    header("Location: index.php");
    exit();
}

$query = mysqli_query($conn, "SELECT * FROM pendaftar ORDER BY tanggal_daftar DESC");
$total = mysqli_num_rows($query);
$pending = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pendaftar WHERE status='pending'"));
$diterima = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pendaftar WHERE status='diterima'"));
$ditolak = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pendaftar WHERE status='ditolak'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - PAUD Cempaka Putih</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: #F5F3FF;
            padding: 30px;
        }
        
        .dashboard-container {
            max-width: 1400px;
            margin: 0 auto;
        }
        
        /* Header */
        .dashboard-header {
            background: white;
            border-radius: 24px;
            padding: 20px 30px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        
        .header-title h1 {
            font-size: 22px;
            color: #4A3B8C;
            margin-bottom: 5px;
        }
        
        .header-title h1 i {
            margin-right: 10px;
            color: #7C6BDF;
        }
        
        .header-title p {
            font-size: 13px;
            color: #7E8AA2;
        }
        
        .btn-logout {
            background: linear-gradient(135deg, #FF6B6B 0%, #EE5A5A 100%);
            color: white;
            padding: 10px 24px;
            border-radius: 40px;
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.2s;
        }
        
        .btn-logout:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 107, 107, 0.3);
        }
        
        .btn-logout i {
            margin-right: 8px;
        }
        
        /* Stat Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s;
        }
        
        .stat-card:hover {
            transform: translateY(-3px);
        }
        
        .stat-icon {
            width: 55px;
            height: 55px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }
        
        .stat-icon.total { background: linear-gradient(135deg, #7C6BDF 0%, #9F8BFF 100%); color: white; }
        .stat-icon.pending { background: #FEF3C7; color: #D97706; }
        .stat-icon.diterima { background: #D1FAE5; color: #059669; }
        .stat-icon.ditolak { background: #FEE2E2; color: #DC2626; }
        
        .stat-info h3 {
            font-size: 28px;
            font-weight: 700;
            color: #1F2937;
        }
        
        .stat-info p {
            font-size: 13px;
            color: #7E8AA2;
            font-weight: 500;
        }
        
        /* Table */
        .table-container {
            background: white;
            border-radius: 24px;
            padding: 20px;
            overflow-x: auto;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        
        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        
        .table-header h2 {
            font-size: 18px;
            color: #4A3B8C;
        }
        
        .table-header h2 i {
            margin-right: 8px;
            color: #7C6BDF;
        }
        
        .badge-count {
            background: #F3F0FF;
            padding: 6px 12px;
            border-radius: 40px;
            font-size: 12px;
            color: #7C6BDF;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th {
            text-align: left;
            padding: 12px 10px;
            background: #F8F6FF;
            color: #4A3B8C;
            font-size: 13px;
            font-weight: 600;
        }
        
        td {
            padding: 12px 10px;
            border-bottom: 1px solid #EDF2F7;
            color: #4A5568;
            font-size: 13px;
        }
        
        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 40px;
            font-size: 11px;
            font-weight: 600;
        }
        
        .status-pending { background: #FEF3C7; color: #D97706; }
        .status-diterima { background: #D1FAE5; color: #059669; }
        .status-ditolak { background: #FEE2E2; color: #DC2626; }
        
        .btn-accept {
            background: #10B981;
            color: white;
            padding: 6px 14px;
            border-radius: 40px;
            text-decoration: none;
            font-size: 11px;
            font-weight: 500;
            margin-right: 5px;
            display: inline-block;
        }
        
        .btn-reject {
            background: #EF4444;
            color: white;
            padding: 6px 14px;
            border-radius: 40px;
            text-decoration: none;
            font-size: 11px;
            font-weight: 500;
            display: inline-block;
        }
        
        .btn-view {
            background: #7C6BDF;
            color: white;
            padding: 6px 14px;
            border-radius: 40px;
            text-decoration: none;
            font-size: 11px;
            font-weight: 500;
            display: inline-block;
        }
        
        .btn-view i, .btn-accept i, .btn-reject i {
            margin-right: 4px;
        }
        
        .verified-text {
            font-size: 11px;
            color: #9CA3AF;
        }
        
        .empty-state {
            text-align: center;
            padding: 50px;
        }
        
        .empty-state i {
            font-size: 50px;
            color: #C4B5FD;
            margin-bottom: 15px;
        }
        
        .empty-state p {
            color: #7E8AA2;
        }
        
        @media (max-width: 768px) {
            body { padding: 15px; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .table-container { padding: 15px; }
            th, td { padding: 8px 5px; font-size: 11px; }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Header -->
        <div class="dashboard-header">
            <div class="header-title">
                <h1><i class="fas fa-school"></i> PAUD Cempaka Putih</h1>
                <p><i class="fas fa-tachometer-alt"></i> Dashboard Administrator PPDB</p>
            </div>
            <a href="logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
        
        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon total"><i class="fas fa-users"></i></div>
                <div class="stat-info">
                    <h3><?= $total ?></h3>
                    <p>Total Pendaftar</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon pending"><i class="fas fa-clock"></i></div>
                <div class="stat-info">
                    <h3><?= $pending ?></h3>
                    <p>Menunggu Verifikasi</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon diterima"><i class="fas fa-check-circle"></i></div>
                <div class="stat-info">
                    <h3><?= $diterima ?></h3>
                    <p>Diterima</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon ditolak"><i class="fas fa-times-circle"></i></div>
                <div class="stat-info">
                    <h3><?= $ditolak ?></h3>
                    <p>Ditolak</p>
                </div>
            </div>
        </div>
        
        <!-- Tabel Data -->
        <div class="table-container">
            <div class="table-header">
                <h2><i class="fas fa-list-ul"></i> Daftar Peserta Didik Baru</h2>
                <span class="badge-count"><i class="fas fa-database"></i> <?= $total ?> Data</span>
            </div>
            
            <?php if($total > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th><i class="fas fa-child"></i> Nama Anak</th>
                            <th><i class="fas fa-user-friends"></i> Orang Tua</th>
                            <th><i class="fas fa-phone"></i> No. HP</th>
                            <th><i class="fas fa-calendar"></i> Tgl Daftar</th>
                            <th><i class="fas fa-flag-checkered"></i> Status</th>
                            <th><i class="fas fa-file"></i> Bukti</th>
                            <th><i class="fas fa-cog"></i> Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while($row = mysqli_fetch_assoc($query)): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><strong><?= htmlspecialchars($row['nama_lengkap']) ?></strong></td>
                            <td><?= htmlspecialchars($row['nama_orangtua']) ?></td>
                            <td><?= htmlspecialchars($row['no_hp']) ?></td>
                            <td><?= date('d/m/Y', strtotime($row['tanggal_daftar'])) ?></td>
                            <td>
                                <span class="status-badge status-<?= $row['status'] ?>">
                                    <?php if($row['status'] == 'pending'): ?>
                                        <i class="fas fa-clock"></i> Menunggu
                                    <?php elseif($row['status'] == 'diterima'): ?>
                                        <i class="fas fa-check-circle"></i> Diterima
                                    <?php else: ?>
                                        <i class="fas fa-times-circle"></i> Ditolak
                                    <?php endif; ?>
                                </span>
                            </td>
                            <td>
                                <?php if($row['bukti_pembayaran']): ?>
                                    <a href="../assets/uploads/<?= $row['bukti_pembayaran'] ?>" target="_blank" class="btn-view">
                                        <i class="fas fa-eye"></i> Lihat
                                    </a>
                                <?php else: ?>
                                    <span style="color:#999;">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($row['status'] == 'pending'): ?>
                                    <a href="?verif=1&id=<?= $row['id'] ?>&status=diterima" class="btn-accept" onclick="return confirm('Terima pendaftaran ini?')">
                                        <i class="fas fa-check"></i> Terima
                                    </a>
                                    <a href="?verif=1&id=<?= $row['id'] ?>&status=ditolak" class="btn-reject" onclick="return confirm('Tolak pendaftaran ini?')">
                                        <i class="fas fa-times"></i> Tolak
                                    </a>
                                <?php else: ?>
                                    <span class="verified-text"><i class="fas fa-check-circle"></i> Terverifikasi</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <p>Belum ada pendaftar</p>
                    <p style="font-size: 12px; margin-top: 5px;">Silakan cek kembali nanti</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>