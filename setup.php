<?php
/**
 * SGM Construction - One-Time Setup Script
 * ==========================================
 * Run this ONCE after importing database.sql to create the admin account.
 * URL: http://localhost/sgm_construction/setup.php
 *
 * DELETE or RENAME this file after running it for security!
 */

require_once 'includes/db.php';

$message = '';
$success = false;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? 'admin');
    $password = $_POST['password'] ?? 'admin123';
    $confirm  = $_POST['confirm'] ?? '';

    if (empty($username) || empty($password)) {
        $message = 'Username and password are required.';
    } elseif ($password !== $confirm) {
        $message = 'Passwords do not match.';
    } elseif (strlen($password) < 6) {
        $message = 'Password must be at least 6 characters.';
    } else {
        // Generate proper bcrypt hash
        $hashed = password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);

        // Delete any existing admin with same username
        $del = mysqli_prepare($conn, "DELETE FROM admins WHERE username = ?");
        mysqli_stmt_bind_param($del, 's', $username);
        mysqli_stmt_execute($del);

        // Insert new admin with correct hash
        $stmt = mysqli_prepare($conn, "INSERT INTO admins (username, password) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, 'ss', $username, $hashed);

        if (mysqli_stmt_execute($stmt)) {
            $success = true;
            $message = "Admin account created successfully! Username: <strong>{$username}</strong>";
        } else {
            $message = 'Database error: ' . mysqli_error($conn);
        }
    }
}

// Quick test: check if admin already exists
$existing = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id, username FROM admins LIMIT 1"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SGM Construction - Setup</title>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700;800&family=Barlow:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family: 'Barlow', sans-serif;
            background: #071510;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .card {
            background: #0F2518;
            border: 1px solid rgba(46,139,58,0.3);
            max-width: 480px;
            width: 100%;
            box-shadow: 0 24px 64px rgba(0,0,0,0.5);
        }
        .card-header {
            background: #1A3D25;
            border-bottom: 3px solid #2E8B3A;
            padding: 28px 36px 24px;
            text-align: center;
        }
        .card-header img {
            width: 60px; height: 60px;
            object-fit: contain;
            filter: brightness(0) invert(1) sepia(1) saturate(3) hue-rotate(80deg);
            margin-bottom: 12px;
        }
        .card-header h1 {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 26px; font-weight: 800;
            color: #fff; letter-spacing: 1px;
        }
        .card-header h1 span { color: #2E8B3A; }
        .card-header p { font-size: 12px; color: rgba(255,255,255,0.4); letter-spacing: 2px; text-transform: uppercase; margin-top: 4px; }
        .card-body { padding: 32px 36px; }
        .info-box {
            background: rgba(46,139,58,0.08);
            border: 1px dashed rgba(46,139,58,0.3);
            padding: 14px 16px;
            margin-bottom: 24px;
            font-size: 13px;
            color: rgba(255,255,255,0.5);
            line-height: 1.7;
        }
        .info-box strong { color: rgba(46,139,58,0.9); }
        .existing-box {
            background: rgba(32,160,80,0.08);
            border-left: 3px solid #20A050;
            padding: 12px 16px;
            margin-bottom: 20px;
            font-size: 13px;
            color: rgba(255,255,255,0.6);
        }
        label {
            display: block;
            font-size: 11px; font-weight: 600;
            text-transform: uppercase; letter-spacing: 2px;
            color: rgba(255,255,255,0.4);
            margin-bottom: 8px;
        }
        .field { margin-bottom: 20px; }
        input[type=text], input[type=password] {
            width: 100%;
            padding: 12px 16px;
            background: rgba(255,255,255,0.04);
            border: 1.5px solid rgba(255,255,255,0.1);
            color: #fff;
            font-family: 'Barlow', sans-serif;
            font-size: 15px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        input:focus { border-color: #2E8B3A; box-shadow: 0 0 0 3px rgba(46,139,58,0.15); }
        input::placeholder { color: rgba(255,255,255,0.2); }
        .btn {
            width: 100%;
            padding: 14px;
            background: #2E8B3A;
            color: #071510;
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 800; font-size: 17px;
            letter-spacing: 2px; text-transform: uppercase;
            border: none; cursor: pointer;
            transition: background 0.2s, transform 0.15s;
            margin-top: 4px;
        }
        .btn:hover { background: #1E6B2A; transform: translateY(-1px); }
        .alert { padding: 12px 16px; margin-bottom: 20px; font-size: 14px; font-weight: 500; border-left: 3px solid; }
        .alert-danger { background: rgba(224,48,48,0.1); border-color: #E03030; color: #ff7070; }
        .alert-success { background: rgba(32,160,80,0.1); border-color: #20A050; color: #6de8a0; }
        .card-footer { padding: 18px 36px 24px; border-top: 1px solid rgba(255,255,255,0.06); text-align: center; }
        .card-footer a { font-size: 13px; color: rgba(255,255,255,0.3); text-decoration: none; }
        .card-footer a:hover { color: #2E8B3A; }
        .warning-box {
            background: rgba(232,128,32,0.1);
            border: 1px solid rgba(232,128,32,0.3);
            padding: 12px 16px;
            margin-top: 20px;
            font-size: 12px;
            color: rgba(255,200,100,0.7);
            text-align: center;
        }
    </style>
</head>
<body>
<div class="card">
    <div class="card-header">
        <img src="assets/images/sgm-logo.png" alt="SGM Logo">
        <h1><span>SGM</span> Construction</h1>
        <p>Admin Account Setup</p>
    </div>
    <div class="card-body">

        <div class="info-box">
            This setup page creates the <strong>admin account</strong> for the management panel. Fill in the credentials below and click <strong>Create Admin Account</strong>.
        </div>

        <?php if ($existing && !$success): ?>
        <div class="existing-box">
            ✅ Existing admin found: <strong style="color:#6de8a0"><?php echo htmlspecialchars($existing['username']); ?></strong> — submitting this form will replace it.
        </div>
        <?php endif; ?>

        <?php if ($message): ?>
        <div class="alert <?php echo $success ? 'alert-success' : 'alert-danger'; ?>">
            <?php echo $success ? '✅ ' : '⚠️ '; ?><?php echo $message; ?>
        </div>
        <?php endif; ?>

        <?php if (!$success): ?>
        <form method="POST" action="">
            <div class="field">
                <label for="username">Username</label>
                <input type="text" id="username" name="username"
                    value="<?php echo htmlspecialchars($_POST['username'] ?? 'admin'); ?>"
                    placeholder="admin" required autofocus>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                    placeholder="admin123" required>
            </div>
            <div class="field">
                <label for="confirm">Confirm Password</label>
                <input type="password" id="confirm" name="confirm"
                    placeholder="Repeat password" required>
            </div>
            <button type="submit" class="btn">⚙️ &nbsp;Create Admin Account</button>
        </form>
        <?php else: ?>
        <div style="text-align:center;padding:20px 0;">
            <div style="font-size:48px;margin-bottom:12px;">✅</div>
            <p style="color:rgba(255,255,255,0.6);font-size:15px;">Admin account is ready.<br>You can now log in to the dashboard.</p>
            <a href="admin/login.php" style="display:inline-block;margin-top:20px;padding:12px 32px;background:#2E8B3A;color:#071510;font-family:'Barlow Condensed',sans-serif;font-weight:800;font-size:16px;letter-spacing:1px;text-decoration:none;">Go to Login →</a>
        </div>
        <?php endif; ?>

        <div class="warning-box">
            ⚠️ <strong>Security:</strong> Delete or rename <code>setup.php</code> after use.
        </div>
    </div>
    <div class="card-footer">
        <a href="admin/login.php">← Go to Admin Login</a>
    </div>
</div>
</body>
</html>
