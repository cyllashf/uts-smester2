<?php
session_start();
include '../config/database.php';

// Kalo udah login, langsung ke dashboard
if(isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

$error = '';
if(isset($_POST['login'])) {
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = md5($_POST['password']);
    
    $result = mysqli_query($conn, "SELECT * FROM admin WHERE username='$user' AND password='$pass'");
    
    if(mysqli_num_rows($result) > 0) {
        $_SESSION['admin'] = $user;
        header("Location: index.php");
        exit();
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - PAUD Cempaka Putih</title>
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .login-container {
            max-width: 420px;
            width: 100%;
        }
        
        .login-card {
            background: white;
            padding: 45px 35px;
            border-radius: 30px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
            text-align: center;
        }
        
        .login-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #7C6BDF 0%, #9F8BFF 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }
        
        .login-icon i {
            font-size: 40px;
            color: white;
        }
        
        .login-card h2 {
            color: #4A3B8C;
            margin-bottom: 8px;
            font-size: 24px;
            font-weight: 600;
        }
        
        .login-card .subtitle {
            color: #7E8AA2;
            font-size: 14px;
            margin-bottom: 30px;
        }
        
        .input-group {
            margin-bottom: 20px;
            text-align: left;
        }
        
        .input-group label {
            display: block;
            font-size: 13px;
            color: #4A5568;
            margin-bottom: 8px;
            font-weight: 500;
        }
        
        .input-group label i {
            margin-right: 8px;
            color: #7C6BDF;
            width: 20px;
        }
        
        .input-group input {
            width: 100%;
            padding: 14px 16px;
            border: 1.5px solid #E2E8F0;
            border-radius: 14px;
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
            transition: all 0.2s ease;
        }
        
        .input-group input:focus {
            outline: none;
            border-color: #9F8BFF;
            box-shadow: 0 0 0 3px rgba(106, 90, 205, 0.1);
        }
        
        .btn-login {
            width: 100%;
            background: linear-gradient(135deg, #7C6BDF 0%, #6A5ACD 100%);
            color: white;
            padding: 14px;
            border: none;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-top: 10px;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(106, 90, 205, 0.3);
        }
        
        .btn-login i {
            margin-right: 8px;
        }
        
        .error {
            background: #FEE2E2;
            color: #DC2626;
            padding: 12px 16px;
            border-radius: 14px;
            margin-bottom: 20px;
            font-size: 13px;
            text-align: left;
        }
        
        .error i {
            margin-right: 8px;
        }
        
        .info-demo {
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #EDF2F7;
            font-size: 12px;
            color: #999;
        }
        
        .info-demo p {
            margin-bottom: 5px;
        }
        
        .info-demo i {
            margin-right: 6px;
            color: #7C6BDF;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-icon">
                <i class="fas fa-shield-alt"></i>
            </div>
            <h2>Selamat Datang</h2>
            <p class="subtitle">Silakan login untuk mengakses dashboard</p>
            
            <?php if($error): ?>
                <div class="error">
                    <i class="fas fa-exclamation-triangle"></i> <?= $error ?>
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="input-group">
                    <label><i class="fas fa-user"></i> Username</label>
                    <input type="text" name="username" placeholder="Masukkan username" required>
                </div>
                
                <div class="input-group">
                    <label><i class="fas fa-lock"></i> Password</label>
                    <input type="password" name="password" placeholder="Masukkan password" required>
                </div>
                
                <button type="submit" name="login" class="btn-login">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>
            </form>
            
            <div class="info-demo">
                <p><i class="fas fa-info-circle"></i> Demo Akses</p>
                <p>Username: <strong>admin</strong> | Password: <strong>admin123</strong></p>
            </div>
        </div>
    </div>
</body>
</html>