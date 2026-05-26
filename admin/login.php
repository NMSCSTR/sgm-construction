<?php
session_start();
require_once '../includes/db.php';

if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password.';
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id, username, password FROM admins WHERE username = ? LIMIT 1");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 's', $username);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $admin  = mysqli_fetch_assoc($result);
            mysqli_stmt_close($stmt);

            if ($admin && password_verify($password, $admin['password'])) {
                session_regenerate_id(true);
                $_SESSION['admin_id']       = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];
                $_SESSION['login_time']     = time();
                header("Location: dashboard.php");
                exit();
            } else {
                $error = 'Invalid username or password. Please try again.';
            }
        } else {
            $error = 'Database error. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - SGM Construction</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;700;800&family=Barlow:wght@300;400;500;600&display=swap');

        * { margin:0; padding:0; box-sizing:border-box; }

        body {
            font-family: 'Barlow', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #071510;
            position: relative;
            overflow: hidden;
        }

        .bg-photo {
            position: fixed;
            inset: 0;
            background: url('../assets/images/team-photo.jpg') center center / cover no-repeat;
            opacity: 0.2;
            filter: grayscale(30%);
        }

        .bg-overlay {
            position: fixed;
            inset: 0;
            background: linear-gradient(135deg, rgba(7,21,16,0.96) 0%, rgba(10,35,18,0.88) 50%, rgba(7,21,16,0.96) 100%);
        }

        .bg-grid {
            position: fixed;
            inset: 0;
            background: repeating-linear-gradient(
                45deg, transparent, transparent 40px,
                rgba(46,139,58,0.035) 40px, rgba(46,139,58,0.035) 42px
            );
        }

        .login-card {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 430px;
            margin: 20px;
            background: rgba(12,30,18,0.88);
            border: 1px solid rgba(46,139,58,0.3);
            box-shadow: 0 32px 80px rgba(0,0,0,0.7), 0 0 0 1px rgba(46,139,58,0.08);
        }

        /* ---- TOP BANNER ---- */
        .login-banner {
            background: linear-gradient(160deg, #0F2518 0%, #1C3D26 100%);
            border-bottom: 3px solid #2E8B3A;
            padding: 36px 40px 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .login-banner::before {
            content: '';
            position: absolute;
            inset: 0;
            background: url('../assets/images/team-photo.jpg') center 25% / cover no-repeat;
            opacity: 0.07;
        }

        .banner-content {
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .logo-box {
            width: 88px;
            height: 88px;
            background: rgba(46,139,58,0.12);
            border: 2px solid rgba(46,139,58,0.45);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 18px;
            animation: logoBounce 1s cubic-bezier(0.34,1.56,0.64,1) both 0.15s;
        }

        .logo-box img {
            width: 64px;
            height: 64px;
            object-fit: contain;
            filter: brightness(0) invert(1) sepia(1) saturate(3) hue-rotate(80deg) brightness(0.9);
        }

        @keyframes logoBounce {
            0%   { opacity:0; transform: scale(0.4) translateY(-20px) rotate(-12deg); }
            65%  { transform: scale(1.08) translateY(4px) rotate(2deg); }
            100% { opacity:1; transform: scale(1) translateY(0) rotate(0); }
        }

        .banner-title {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 30px;
            font-weight: 800;
            color: #fff;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }

        .banner-title span { color: #2E8B3A; }

        .banner-sub {
            font-size: 11px;
            color: rgba(255,255,255,0.38);
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        /* ---- FORM BODY ---- */
        .login-body {
            padding: 32px 40px 8px;
        }

        .field-label {
            display: block;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.38);
            margin-bottom: 8px;
        }

        .field-wrap {
            position: relative;
            margin-bottom: 22px;
        }

        .field-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 15px;
            opacity: 0.4;
            pointer-events: none;
        }

        .field-input {
            width: 100%;
            padding: 13px 16px 13px 44px;
            background: rgba(255,255,255,0.04);
            border: 1.5px solid rgba(255,255,255,0.1);
            color: #fff;
            font-family: 'Barlow', sans-serif;
            font-size: 15px;
            outline: none;
            transition: border-color 0.2s, background 0.2s, box-shadow 0.2s;
        }

        .field-input::placeholder { color: rgba(255,255,255,0.2); }

        .field-input:focus {
            border-color: #2E8B3A;
            background: rgba(46,139,58,0.07);
            box-shadow: 0 0 0 3px rgba(46,139,58,0.14);
        }

        .btn-signin {
            width: 100%;
            padding: 15px;
            background: #2E8B3A;
            color: #071510;
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 800;
            font-size: 17px;
            letter-spacing: 2px;
            text-transform: uppercase;
            border: none;
            cursor: pointer;
            transition: background 0.2s, transform 0.15s, box-shadow 0.2s;
            margin-top: 4px;
        }

        .btn-signin:hover {
            background: #1E6B2A;
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(46,139,58,0.4);
        }

        .btn-signin:active { transform: translateY(0); }

        /* ---- ALERT ---- */
        .err-alert {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 16px;
            background: rgba(224,48,48,0.1);
            border-left: 3px solid #E03030;
            color: #ff7070;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 22px;
        }

        /* ---- HINT + FOOTER ---- */
        .login-hint {
            margin: 24px 40px 0;
            padding: 10px 14px;
            background: rgba(46,139,58,0.07);
            border: 1px dashed rgba(46,139,58,0.22);
            font-size: 12px;
            color: rgba(255,255,255,0.3);
            text-align: center;
        }

        .login-hint strong { color: rgba(46,139,58,0.75); }

        .login-footer {
            padding: 20px 40px 28px;
            text-align: center;
            margin-top: 8px;
            border-top: 1px solid rgba(255,255,255,0.05);
        }

        .login-footer a {
            font-size: 13px;
            color: rgba(255,255,255,0.28);
            text-decoration: none;
            transition: color 0.2s;
        }

        .login-footer a:hover { color: #2E8B3A; }

        @media (max-width: 480px) {
            .login-banner { padding: 28px 24px 22px; }
            .login-body    { padding: 24px 24px 8px; }
            .login-hint, .login-footer { margin-left: 24px; margin-right: 24px; }
        }
    </style>
</head>
<body>

<!-- Background layers -->
<div class="bg-photo"></div>
<div class="bg-overlay"></div>
<div class="bg-grid"></div>

<!-- Login Card -->
<div class="login-card">

    <!-- TOP: Logo + Name -->
    <div class="login-banner">
        <div class="banner-content">
            <div class="logo-box">
                <img src="../assets/images/sgm-logo.png" alt="SGM Construction Logo">
            </div>
            <div class="banner-title"><span>SGM</span> Construction</div>
            <div class="banner-sub">Admin Management Panel</div>
        </div>
    </div>

    <!-- FORM -->
    <div class="login-body">

        <?php if ($error): ?>
        <div class="err-alert">⚠️ <?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" action="" autocomplete="on">

            <label class="field-label" for="username">Username</label>
            <div class="field-wrap">
                <span class="field-icon">👤</span>
                <input
                    type="text"
                    id="username"
                    name="username"
                    class="field-input"
                    placeholder="Enter your username"
                    value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>"
                    autocomplete="username"
                    required
                    autofocus>
            </div>

            <label class="field-label" for="password">Password</label>
            <div class="field-wrap">
                <span class="field-icon">🔒</span>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="field-input"
                    placeholder="Enter your password"
                    autocomplete="current-password"
                    required>
            </div>

            <button type="submit" class="btn-signin">🔐 &nbsp;Login to Dashboard</button>

        </form>
    </div>

    <!-- DEFAULT CREDENTIALS HINT -->
    <div class="login-hint">
        Default login — <strong>admin</strong> / <strong>admin123</strong>
    </div>

    <!-- BACK LINK -->
    <div class="login-footer">
        <a href="../index.php">← Back to SGM Construction Website</a>
    </div>

</div>

</body>
</html>
