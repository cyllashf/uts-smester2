<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PAUD Cempaka Putih - Penerimaan Peserta Didik Baru</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome 6 (Icon aesthetic) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        /* Tambahan khusus landing page */
        .hero-section {
            text-align: center;
            margin-bottom: 30px;
        }

        .hero-image {
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #7C6BDF 0%, #9F8BFF 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 50px;
            box-shadow: 0 10px 25px rgba(106, 90, 205, 0.2);
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .info-card {
            background: linear-gradient(135deg, #F3F0FF 0%, #E9E4FF 100%);
            padding: 25px 20px;
            border-radius: 20px;
            text-align: center;
            border: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(106, 90, 205, 0.08);
        }

        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 24px rgba(106, 90, 205, 0.15);
        }

        .info-card .icon {
            font-size: 45px;
            margin-bottom: 15px;
            color: #7C6BDF;
        }

        .info-card h3 {
            color: #4A3B8C;
            margin-bottom: 10px;
            font-size: 18px;
            font-weight: 600;
        }

        .info-card p {
            color: #6B6B8A;
            font-size: 14px;
            line-height: 1.6;
        }

        .visi-misi {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-bottom: 35px;
        }

        .visi-box, .misi-box {
            background: linear-gradient(135deg, #F8F6FF 0%, #F0ECFF 100%);
            padding: 25px;
            border-radius: 20px;
            border: 1px solid rgba(106, 90, 205, 0.1);
            transition: transform 0.2s ease;
        }

        .visi-box:hover, .misi-box:hover {
            transform: translateY(-3px);
        }

        .visi-box h3, .misi-box h3 {
            color: #4A3B8C;
            margin-bottom: 15px;
            font-size: 20px;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .visi-box p {
            color: #5A5A7A;
            line-height: 1.7;
            text-align: center;
            font-style: italic;
            font-size: 15px;
        }

        .misi-box ul {
            padding-left: 20px;
            color: #5A5A7A;
            line-height: 1.9;
        }

        .misi-box ul li {
            margin-bottom: 8px;
        }

        .alur-pendaftaran {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 30px;
        }

        .step {
            flex: 1;
            min-width: 150px;
            text-align: center;
            padding: 20px 15px;
            background: linear-gradient(135deg, #F8F6FF 0%, #F0ECFF 100%);
            border-radius: 16px;
            transition: all 0.2s ease;
        }

        .step:hover {
            transform: translateY(-3px);
            background: linear-gradient(135deg, #F0ECFF 0%, #E8E2FF 100%);
        }

        .step .step-number {
            width: 40px;
            height: 40px;
            background: #7C6BDF;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
            font-weight: bold;
            font-size: 18px;
            box-shadow: 0 4px 8px rgba(106, 90, 205, 0.2);
        }

        .step p {
            font-size: 13px;
            color: #5A5A7A;
            font-weight: 500;
        }

        .btn-daftar {
            display: block;
            width: 100%;
            max-width: 300px;
            margin: 0 auto 20px;
            text-align: center;
            background: linear-gradient(135deg, #7C6BDF 0%, #6A5ACD 100%);
            color: white;
            padding: 14px 28px;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.2s ease;
            box-shadow: 0 4px 12px rgba(106, 90, 205, 0.3);
        }

        .btn-daftar:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(106, 90, 205, 0.4);
            background: linear-gradient(135deg, #6A5ACD 0%, #5A4ABD 100%);
        }

        .btn-cek-status {
            display: inline-block;
            background: transparent;
            color: #7C6BDF;
            padding: 12px 28px;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            border: 2px solid #7C6BDF;
            transition: all 0.2s ease;
        }

        .btn-cek-status:hover {
            background: #7C6BDF;
            color: white;
            transform: translateY(-2px);
        }

        .footer-links {
            text-align: center;
            margin-top: 25px;
            padding-top: 25px;
            border-top: 1px solid rgba(106, 90, 205, 0.15);
        }

        .contact-card {
            text-align: center;
            margin-top: 25px;
            background: linear-gradient(135deg, #F8F6FF 0%, #F0ECFF 100%);
            padding: 25px;
            border-radius: 20px;
        }

        .contact-card h3 {
            color: #4A3B8C;
            margin-bottom: 15px;
            font-size: 18px;
        }

        .contact-card p {
            color: #5A5A7A;
            margin-bottom: 8px;
        }

        .contact-card i {
            color: #7C6BDF;
            margin-right: 8px;
            width: 25px;
        }

        @media (max-width: 768px) {
            .visi-misi {
                grid-template-columns: 1fr;
            }
            .alur-pendaftaran {
                flex-direction: column;
            }
            .info-card {
                padding: 20px 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div class="hero-section">
                <div class="hero-image">
                    <i class="fas fa-school"></i>
                </div>
                <h1><i class="fas fa-graduation-cap" style="margin-right: 10px;"></i> PAUD Cempaka Putih</h1>
                <p><i class="fas fa-calendar-alt"></i> Penerimaan Peserta Didik Baru Tahun Ajaran 2024/2025</p>
            </div>
        </header>

        <!-- Info Singkat (Card Ungu Soft) -->
        <div class="info-grid">
            <div class="info-card">
                <div class="icon">
                    <i class="fas fa-trophy"></i>
                </div>
                <h3>Terakreditasi A</h3>
                <p>Lembaga PAUD berkualitas dengan akreditasi Unggul</p>
            </div>
            <div class="info-card">
                <div class="icon">
                    <i class="fas fa-chalkboard-user"></i>
                </div>
                <h3>Guru Profesional</h3>
                <p>Tenaga pendidik berpengalaman dan bersertifikasi</p>
            </div>
            <div class="info-card">
                <div class="icon">
                    <i class="fas fa-palette"></i>
                </div>
                <h3>Kurikulum Merdeka</h3>
                <p>Pembelajaran aktif, kreatif, dan menyenangkan</p>
            </div>
            <div class="info-card">
                <div class="icon">
                    <i class="fas fa-tree"></i>
                </div>
                <h3>Lingkungan Nyaman</h3>
                <p>Area bermain aman dan ruang belajar representatif</p>
            </div>
        </div>

        <!-- Visi & Misi -->
        <div class="visi-misi">
            <div class="visi-box">
                <h3><i class="fas fa-eye"></i> Visi</h3>
                <p>"Terwujudnya generasi cerdas, berakhlak mulia, dan berkarakter Pancasila"</p>
            </div>
            <div class="misi-box">
                <h3><i class="fas fa-bullseye"></i> Misi</h3>
                <ul>
                    <li><i class="fas fa-check-circle" style="color:#7C6BDF; margin-right:8px;"></i> Menyelenggarakan pembelajaran yang inovatif dan menyenangkan</li>
                    <li><i class="fas fa-check-circle" style="color:#7C6BDF; margin-right:8px;"></i> Mengembangkan potensi anak secara optimal</li>
                    <li><i class="fas fa-check-circle" style="color:#7C6BDF; margin-right:8px;"></i> Menanamkan nilai-nilai agama dan moral sejak dini</li>
                    <li><i class="fas fa-check-circle" style="color:#7C6BDF; margin-right:8px;"></i> Bekerjasama dengan orang tua dalam mendidik anak</li>
                </ul>
            </div>
        </div>

        <!-- Alur Pendaftaran -->
        <div class="form-card">
            <h2 style="text-align: center;"><i class="fas fa-list-ol"></i> Alur Pendaftaran</h2>
            <div class="alur-pendaftaran">
                <div class="step">
                    <div class="step-number">1</div>
                    <p><i class="fas fa-edit"></i> Isi Formulir Pendaftaran</p>
                </div>
                <div class="step">
                    <div class="step-number">2</div>
                    <p><i class="fas fa-upload"></i> Upload Bukti Pendaftaran</p>
                </div>
                <div class="step">
                    <div class="step-number">3</div>
                    <p><i class="fas fa-clock"></i> Tunggu Verifikasi Admin</p>
                </div>
                <div class="step">
                    <div class="step-number">4</div>
                    <p><i class="fas fa-search"></i> Cek Status Pendaftaran</p>
                </div>
            </div>
        </div>

        <!-- Tombol Aksi -->
        <a href="pendaftaran.php" class="btn-daftar">
            <i class="fas fa-pen-alt"></i> Daftar Sekarang
        </a>
        
        <div class="status-card">
    <h3><i class="fas fa-search"></i> Cek Status Pendaftaran</h3>
    <form action="user/status.php" method="GET">
        <div class="form-group">
            <label><i class="fas fa-phone-alt"></i> No. HP</label>
            <input type="tel" name="no_hp" placeholder="Masukkan No. HP" required>
        </div>
        <button type="submit">
            <i class="fas fa-search"></i> Cek Status
        </button>
    </form>
</div>

        <!-- Kontak -->
        <div class="contact-card">
            <h3><i class="fas fa-headset"></i> Hubungi Kami</h3>
            <p><i class="fas fa-map-marker-alt"></i> Jl. Cempaka Putih Raya No. 123, Jakarta Pusat</p>
            <p><i class="fab fa-whatsapp"></i> WhatsApp: 0812-3456-7890</p>
            <p><i class="fas fa-envelope"></i> paud.cempakaputih@gmail.com</p>
            <p style="margin-top: 15px; font-size: 12px; color: #999;">
                <i class="far fa-copyright"></i> 2024 PAUD Cempaka Putih - All Rights Reserved
            </p>
        </div>
    </div>
</body>
</html>