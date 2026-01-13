<?php
session_start();

// Proses logout
if (isset($_SESSION['user_id'])) {
    // Catat log logout
    $user_id = $_SESSION['user_id'];
    $username = $_SESSION['username'];
    
    // Siapkan koneksi untuk log
    require_once "koneksi.php";
    
    // Catat aktivitas logout ke database (jika ada tabel logs)
    if (isset($koneksi)) {
        $activity = "Logout dari sistem";
        $ip_address = $_SERVER['REMOTE_ADDR'];
        $user_agent = $_SERVER['HTTP_USER_AGENT'];
        
        $log_sql = "INSERT INTO activity_logs (user_id, activity, ip_address, user_agent) 
                   VALUES (?, ?, ?, ?)";
        $log_stmt = mysqli_prepare($koneksi, $log_sql);
        if ($log_stmt) {
            mysqli_stmt_bind_param($log_stmt, "isss", $user_id, $activity, $ip_address, $user_agent);
            mysqli_stmt_execute($log_stmt);
            mysqli_stmt_close($log_stmt);
        }
    }
}

// Hapus semua data session
$_SESSION = array();

// Hapus cookie session
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Hapus cookie remember me
if (isset($_COOKIE['remember_me'])) {
    setcookie('remember_me', '', time() - 3600, '/');
}

// Hancurkan session
session_destroy();

// Tampilkan halaman logout
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout - Coffee Shop Management</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Reset dan base styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f0f9f7;
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
            background: linear-gradient(135deg, #00bfa5 0%, #009688 100%);
        }
        
        /* Logout Container */
        .logout-container {
            background: white;
            padding: 50px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            text-align: center;
            max-width: 500px;
            width: 100%;
            animation: fadeIn 0.5s ease-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Icon Animation */
        .logout-icon {
            font-size: 80px;
            color: #00bfa5;
            margin-bottom: 30px;
            animation: bounce 1s ease infinite alternate;
        }
        
        @keyframes bounce {
            from { transform: translateY(0); }
            to { transform: translateY(-10px); }
        }
        
        /* Text Styles */
        h1 {
            color: #00796b;
            margin-bottom: 20px;
            font-size: 32px;
        }
        
        p {
            color: #666;
            font-size: 18px;
            margin-bottom: 30px;
            line-height: 1.6;
        }
        
        /* Progress Bar */
        .progress-container {
            width: 100%;
            height: 8px;
            background: #e0f2f1;
            border-radius: 4px;
            margin-bottom: 40px;
            overflow: hidden;
        }
        
        .progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #00bfa5, #4db6ac);
            width: 0%;
            animation: progress 5s linear forwards;
            border-radius: 4px;
        }
        
        @keyframes progress {
            from { width: 0%; }
            to { width: 100%; }
        }
        
        /* Button Styles */
        .btn {
            display: inline-block;
            padding: 14px 28px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 16px;
            margin: 10px;
            min-width: 150px;
        }
        
        .btn-primary {
            background-color: #00bfa5;
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #009688;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 191, 165, 0.3);
        }
        
        .btn-secondary {
            background-color: #e0f2f1;
            color: #00796b;
        }
        
        .btn-secondary:hover {
            background-color: #b2dfdb;
            transform: translateY(-2px);
        }
        
        /* Countdown */
        .countdown {
            font-size: 14px;
            color: #999;
            margin-top: 20px;
            font-style: italic;
        }
        
        /* Dark Mode Support */
        body.dark-mode {
            background: linear-gradient(135deg, #1a3c34 0%, #0d2b26 100%);
        }
        
        body.dark-mode .logout-container {
            background: #2d2d2d;
            color: #e0e0e0;
        }
        
        body.dark-mode h1 {
            color: #4db6ac;
        }
        
        body.dark-mode p {
            color: #aaa;
        }
        
        body.dark-mode .progress-container {
            background: #3d3d3d;
        }
        
        body.dark-mode .btn-secondary {
            background: #3d3d3d;
            color: #4db6ac;
        }
        
        /* Responsive */
        @media (max-width: 600px) {
            .logout-container {
                padding: 30px 20px;
            }
            
            .logout-icon {
                font-size: 60px;
            }
            
            h1 {
                font-size: 24px;
            }
            
            p {
                font-size: 16px;
            }
            
            .btn {
                padding: 12px 20px;
                min-width: 120px;
                font-size: 14px;
            }
        }
        
        /* Success Animation */
        .success-animation {
            display: inline-block;
            position: relative;
            margin-bottom: 20px;
        }
        
        .success-animation:before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 100px;
            height: 100px;
            margin: -50px 0 0 -50px;
            border: 5px solid rgba(0, 191, 165, 0.2);
            border-radius: 50%;
            animation: pulse 2s ease-out infinite;
        }
        
        @keyframes pulse {
            0% { transform: scale(0.8); opacity: 1; }
            100% { transform: scale(1.5); opacity: 0; }
        }
    </style>
</head>
<body>
    <div class="logout-container">
        <div class="success-animation">
            <div class="logout-icon">
                <i class="fas fa-check-circle"></i>
            </div>
        </div>
        
        <h1>Logout Berhasil</h1>
        
        <p>Anda telah berhasil logout dari sistem Coffee Shop Management.<br>
           Sesi Anda telah aman diakhiri.</p>
        
        <div class="progress-container">
            <div class="progress-bar"></div>
        </div>
        
        <div class="countdown" id="countdown">
            Mengarahkan ke halaman login dalam <span id="timer">5</span> detik...
        </div>
        
        <div>
            <a href="login.php" class="btn btn-primary">
                <i class="fas fa-sign-in-alt"></i> Login Kembali
            </a>
            <a href="index.php" class="btn btn-secondary">
                <i class="fas fa-home"></i> Kembali ke Home
            </a>
        </div>
    </div>

    <script>
        // Auto redirect after 5 seconds
        let countdown = 5;
        const timerElement = document.getElementById('timer');
        const countdownElement = document.getElementById('countdown');
        
        const countdownInterval = setInterval(function() {
            countdown--;
            timerElement.textContent = countdown;
            
            if (countdown <= 0) {
                clearInterval(countdownInterval);
                window.location.href = 'login.php?logout=success';
            }
        }, 1000);
        
        // Pause countdown on hover
        countdownElement.addEventListener('mouseenter', function() {
            clearInterval(countdownInterval);
            timerElement.textContent = countdown;
            countdownElement.innerHTML = 'Redirect dihentikan. Klik link di bawah untuk melanjutkan.';
        });
        
        // Prevent back button after logout
        history.pushState(null, null, location.href);
        window.onpopstate = function () {
            history.go(1);
        };
        
        // Dark mode detection
        document.addEventListener('DOMContentLoaded', function() {
            const darkMode = localStorage.getItem('darkMode');
            if (darkMode === 'true') {
                document.body.classList.add('dark-mode');
            }
        });
        
        // Clear any remaining localStorage if needed
        localStorage.removeItem('loginAttempts');
        
        // Prevent form resubmission
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }
        
        // Disable right click (optional)
        document.addEventListener('contextmenu', function(e) {
            e.preventDefault();
            return false;
        }, { capture: true });
        
        // Prevent keyboard shortcuts for back/refresh
        document.addEventListener('keydown', function(e) {
            // Disable F5 refresh
            if (e.key === 'F5' || e.keyCode === 116) {
                e.preventDefault();
                return false;
            }
            
            // Disable Ctrl+R
            if (e.ctrlKey && e.key === 'r') {
                e.preventDefault();
                return false;
            }
            
            // Disable browser back button
            if (e.key === 'Backspace' && !['INPUT', 'TEXTAREA'].includes(e.target.tagName)) {
                e.preventDefault();
                return false;
            }
        });
    </script>
</body>
</html>