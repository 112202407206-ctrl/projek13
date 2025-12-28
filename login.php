<?php
session_start();
require "koneksi.php";

if (isset($_SESSION['username'])) {
    header("location:tampilDataMhs.php");
    exit;
}

$error = '';

if (isset($_POST['login'])) {
    $nim = mysqli_real_escape_string($koneksi, $_POST['nim']);
    $password = $_POST['passw'];
    
    $sql = "SELECT * FROM mhs WHERE nim='$nim'";
    $result = mysqli_query($koneksi, $sql);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['pass'])) {
            $_SESSION['username'] = $row['nim'];
            $_SESSION['nama'] = $row['nama'];
            header("location:tampilDataMhs.php");
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "NIM tidak ditemukan!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Informasi Akademik</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        .icon-input {
            position: relative;
        }
        .icon-input input {
            padding-left: 45px;
        }
        .icon-input i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #667eea;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="login-container">
            <div class="login-left">
                <div class="logo">REERUI</div>
                
                <h1>Login</h1>
                <p>Welcome to log in to your background management system.</p>
                
                <?php if ($error): ?>
                    <div style="background: #fed7d7; color: #c53030; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
                        <?= $error ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="form-group icon-input">
                        <label for="nim">NIM</label>
                        <i data-lucide="mail"></i>
                        <input type="text" id="nim" name="nim" placeholder="Nomor Induk Mahasiswa " required>
                    </div>
                    
                    <div class="form-group icon-input">
                        <label for="passw">Password</label>
                        <i data-lucide="lock"></i>
                        <input type="password" id="passw" name="passw" placeholder="Please enter your password" required>
                    </div>
                    
                    <button type="submit" name="login" class="btn-login">Login</button>
                </form>
            </div>
            
            <div class="login-right">
                <svg class="illustration" viewBox="0 0 500 400" xmlns="http://www.w3.org/2000/svg">
                    <!-- Background circles -->
                    <circle cx="400" cy="100" r="80" fill="#e6efff" opacity="0.5"/>
                    <circle cx="100" cy="300" r="60" fill="#dce7ff" opacity="0.5"/>
                    
                    <!-- Dashboard illustration -->
                    <rect x="150" y="120" width="280" height="200" rx="15" fill="#fff" stroke="#5b7cef" stroke-width="3"/>
                    <rect x="165" y="140" width="100" height="80" rx="8" fill="#e6efff"/>
                    <rect x="275" y="140" width="140" height="50" rx="8" fill="#f0f4ff"/>
                    <rect x="275" y="200" width="140" height="20" rx="4" fill="#dce7ff"/>
                    <rect x="165" y="230" width="250" height="15" rx="4" fill="#e6efff"/>
                    <rect x="165" y="255" width="250" height="15" rx="4" fill="#f0f4ff"/>
                    <rect x="165" y="280" width="250" height="15" rx="4" fill="#dce7ff"/>
                    
                    <!-- Chart bars in dashboard -->
                    <rect x="175" y="190" width="15" height="20" rx="2" fill="#667eea"/>
                    <rect x="195" y="180" width="15" height="30" rx="2" fill="#764ba2"/>
                    <rect x="215" y="170" width="15" height="40" rx="2" fill="#667eea"/>
                    <rect x="235" y="185" width="15" height="25" rx="2" fill="#5b7cef"/>
                    
                    <!-- Person 1 (left) -->
                    <circle cx="110" cy="220" r="20" fill="#5b7cef"/>
                    <path d="M110 240 Q105 245 105 255 L105 310 Q105 315 110 315 L115 315 Q120 315 120 310 L120 255 Q120 245 115 240 Z" fill="#667eea"/>
                    <rect x="95" y="255" width="30" height="50" rx="5" fill="#764ba2"/>
                    <rect x="90" y="295" width="15" height="30" rx="4" fill="#5b7cef"/>
                    <rect x="115" y="295" width="15" height="30" rx="4" fill="#5b7cef"/>
                    
                    <!-- Person 2 (right) -->
                    <circle cx="450" cy="240" r="20" fill="#764ba2"/>
                    <path d="M450 260 Q445 265 445 275 L445 330 Q445 335 450 335 L455 335 Q460 335 460 330 L460 275 Q460 265 455 260 Z" fill="#667eea"/>
                    <rect x="435" y="275" width="30" height="50" rx="5" fill="#5b7cef"/>
                    <rect x="430" y="315" width="15" height="30" rx="4" fill="#667eea"/>
                    <rect x="455" y="315" width="15" height="30" rx="4" fill="#667eea"/>
                    
                    <!-- Small chart in hand -->
                    <rect x="420" y="200" width="60" height="50" rx="5" fill="#fff" stroke="#667eea" stroke-width="2"/>
                    <rect x="425" y="225" width="8" height="20" rx="2" fill="#667eea"/>
                    <rect x="437" y="220" width="8" height="25" rx="2" fill="#764ba2"/>
                    <rect x="449" y="215" width="8" height="30" rx="2" fill="#5b7cef"/>
                    <rect x="461" y="218" width="8" height="27" rx="2" fill="#667eea"/>
                    
                    <!-- Decorative elements -->
                    <circle cx="80" cy="150" r="8" fill="#dce7ff" opacity="0.7"/>
                    <circle cx="480" cy="350" r="10" fill="#e6efff" opacity="0.7"/>
                    <rect x="50" y="80" width="15" height="15" rx="3" fill="#f0f4ff" opacity="0.7"/>
                </svg>
            </div>
        </div>
    </div>
</body>
</html>