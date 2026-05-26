<?php
session_start();
require_once '../includes/db.php';
if (!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit(); }

$success = '';
$error   = '';
$admin_id = $_SESSION['admin_id'];

// Fetch current admin info
$admin = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM admins WHERE id = $admin_id LIMIT 1"));

// ---- HANDLE CHANGE USERNAME ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {

    if ($_POST['action'] === 'change_username') {
        $new_username    = trim($_POST['new_username'] ?? '');
        $current_password = $_POST['current_password_u'] ?? '';

        if (empty($new_username) || empty($current_password)) {
            $error = 'All fields are required.';
        } elseif (strlen($new_username) < 4) {
            $error = 'Username must be at least 4 characters.';
        } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $new_username)) {
            $error = 'Username may only contain letters, numbers, and underscores.';
        } elseif (!password_verify($current_password, $admin['password'])) {
            $error = 'Current password is incorrect.';
        } else {
            // Check if username already taken
            $check = mysqli_prepare($conn, "SELECT id FROM admins WHERE username = ? AND id != ?");
            mysqli_stmt_bind_param($check, 'si', $new_username, $admin_id);
            mysqli_stmt_execute($check);
            mysqli_stmt_store_result($check);

            if (mysqli_stmt_num_rows($check) > 0) {
                $error = 'That username is already taken. Please choose another.';
            } else {
                $stmt = mysqli_prepare($conn, "UPDATE admins SET username = ? WHERE id = ?");
                mysqli_stmt_bind_param($stmt, 'si', $new_username, $admin_id);
                if (mysqli_stmt_execute($stmt)) {
                    $_SESSION['admin_username'] = $new_username;
                    $admin['username'] = $new_username;
                    $success = 'Username updated successfully to <strong>' . htmlspecialchars($new_username) . '</strong>!';
                } else {
                    $error = 'Failed to update username. Please try again.';
                }
            }
        }
    }

    elseif ($_POST['action'] === 'change_password') {
        $current_password = $_POST['current_password_p'] ?? '';
        $new_password     = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
            $error = 'All fields are required.';
        } elseif (!password_verify($current_password, $admin['password'])) {
            $error = 'Current password is incorrect.';
        } elseif (strlen($new_password) < 6) {
            $error = 'New password must be at least 6 characters.';
        } elseif ($new_password !== $confirm_password) {
            $error = 'New passwords do not match.';
        } elseif ($current_password === $new_password) {
            $error = 'New password must be different from the current password.';
        } else {
            $new_hash = password_hash($new_password, PASSWORD_BCRYPT, ['cost' => 10]);
            $stmt = mysqli_prepare($conn, "UPDATE admins SET password = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, 'si', $new_hash, $admin_id);
            if (mysqli_stmt_execute($stmt)) {
                $admin['password'] = $new_hash;
                $success = 'Password changed successfully! Please remember your new password.';
            } else {
                $error = 'Failed to update password. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Settings - SGM Admin</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <style>
        .settings-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
            margin-bottom: 32px;
        }
        @media (max-width: 768px) { .settings-grid { grid-template-columns: 1fr; } }

        .settings-card {
            background: var(--white);
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .settings-card-header {
            padding: 16px 24px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid var(--border);
        }

        .settings-card-header .header-icon {
            width: 40px; height: 40px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .settings-card-header h2 {
            font-size: 18px;
            color: var(--secondary);
        }

        .settings-card-header p {
            font-size: 12px;
            color: var(--text-light);
            margin-top: 2px;
        }

        .settings-card-body { padding: 24px; }

        .profile-banner {
            background: linear-gradient(135deg, var(--secondary), var(--mid));
            padding: 28px 32px;
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 28px;
        }

        .profile-avatar {
            width: 70px; height: 70px;
            background: var(--primary);
            display: flex; align-items: center; justify-content: center;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 32px; font-weight: 800;
            color: var(--dark);
            flex-shrink: 0;
        }

        .profile-info h2 {
            font-size: 24px;
            color: var(--white);
        }

        .profile-info p {
            font-size: 13px;
            color: rgba(255,255,255,0.5);
            margin-top: 4px;
        }

        .profile-info .profile-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(46,139,58,0.2);
            border: 1px solid rgba(46,139,58,0.4);
            color: var(--primary);
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            padding: 4px 12px;
            margin-top: 8px;
        }

        .password-strength {
            margin-top: 6px;
            height: 4px;
            background: var(--border);
            border-radius: 2px;
            overflow: hidden;
        }

        .password-strength-bar {
            height: 100%;
            width: 0;
            transition: width 0.3s, background 0.3s;
        }

        .strength-label {
            font-size: 11px;
            margin-top: 4px;
            color: var(--text-light);
        }

        .toggle-password {
            position: absolute;
            right: 12px; top: 50%;
            transform: translateY(-50%);
            background: none; border: none;
            cursor: pointer; font-size: 16px;
            color: var(--text-light);
            padding: 4px;
        }

        .field-with-toggle {
            position: relative;
        }

        .field-with-toggle .form-control {
            padding-right: 42px;
        }

        .hint-text {
            font-size: 11px;
            color: var(--text-light);
            margin-top: 5px;
        }
    </style>
</head>
<body>
<div class="admin-layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-brand">
                <div class="sidebar-logo">
                    <img src="../assets/images/sgm-logo.png" alt="SGM Logo">
                </div>
                <div>
                    <div class="sidebar-title"><span>SGM</span> Admin</div>
                    <div class="sidebar-subtitle">Management Panel</div>
                </div>
            </div>
        </div>
        <nav class="sidebar-nav">
            <div class="nav-section-label">Main</div>
            <a href="dashboard.php"><span class="nav-icon">📊</span> Dashboard</a>
            <div class="nav-section-label">Content</div>
            <a href="announcements.php"><span class="nav-icon">📢</span> Announcements</a>
            <a href="promotions.php"><span class="nav-icon">🏷️</span> Promotions</a>
            <a href="home-content.php"><span class="nav-icon">🏠</span> Home Content</a>
            <div class="nav-section-label">Account</div>
            <a href="profile.php" class="active"><span class="nav-icon">⚙️</span> Account Settings</a>
            <div class="nav-section-label">Site</div>
            <a href="../index.php" target="_blank"><span class="nav-icon">🌐</span> View Website</a>
        </nav>
        <div class="sidebar-footer">
            <a href="logout.php"><span>🚪</span> Logout (<?php echo htmlspecialchars($_SESSION['admin_username']); ?>)</a>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <div class="topbar">
            <div class="topbar-title">
                <h1>⚙️ Account Settings</h1>
                <p>Change your admin username and password</p>
            </div>
            <div class="topbar-right">
                <div class="admin-badge">
                    <div class="avatar"><?php echo strtoupper(substr($_SESSION['admin_username'], 0, 1)); ?></div>
                    <?php echo htmlspecialchars($_SESSION['admin_username']); ?>
                </div>
            </div>
        </div>

        <div class="page-body">

            <!-- PROFILE BANNER -->
            <div class="profile-banner">
                <div class="profile-avatar"><?php echo strtoupper(substr($admin['username'], 0, 1)); ?></div>
                <div class="profile-info">
                    <h2><?php echo htmlspecialchars($admin['username']); ?></h2>
                    <p>Administrator Account</p>
                    <div class="profile-badge">✅ Active Admin</div>
                </div>
            </div>

            <!-- ALERTS -->
            <?php if ($success): ?>
            <div class="alert alert-success" style="margin-bottom:24px;">✅ <?php echo $success; ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
            <div class="alert alert-danger" style="margin-bottom:24px;">⚠️ <?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <div class="settings-grid">

                <!-- CHANGE USERNAME -->
                <div class="settings-card">
                    <div class="settings-card-header">
                        <div class="header-icon" style="background:rgba(46,139,58,0.1);">👤</div>
                        <div>
                            <h2>Change Username</h2>
                            <p>Update your admin login username</p>
                        </div>
                    </div>
                    <div class="settings-card-body">
                        <form method="POST" action="profile.php">
                            <input type="hidden" name="action" value="change_username">

                            <div class="form-group">
                                <label>Current Username</label>
                                <input type="text" class="form-control"
                                    value="<?php echo htmlspecialchars($admin['username']); ?>"
                                    disabled style="background:var(--light);color:var(--text-light);">
                            </div>

                            <div class="form-group">
                                <label>New Username *</label>
                                <input type="text" name="new_username" class="form-control"
                                    placeholder="Enter new username"
                                    value="<?php echo htmlspecialchars($_POST['new_username'] ?? ''); ?>"
                                    autocomplete="off" required>
                                <div class="hint-text">Letters, numbers and underscores only. Min 4 characters.</div>
                            </div>

                            <div class="form-group">
                                <label>Current Password (to confirm) *</label>
                                <div class="field-with-toggle">
                                    <input type="password" name="current_password_u" class="form-control"
                                        placeholder="Enter current password to confirm"
                                        id="cur_pass_u" required>
                                    <button type="button" class="toggle-password" onclick="togglePass('cur_pass_u', this)">👁️</button>
                                </div>
                            </div>

                            <div style="display:flex;gap:10px;margin-top:8px;">
                                <button type="submit" class="btn btn-primary">💾 Update Username</button>
                                <button type="reset" class="btn btn-secondary">✕ Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- CHANGE PASSWORD -->
                <div class="settings-card">
                    <div class="settings-card-header">
                        <div class="header-icon" style="background:rgba(46,139,58,0.1);">🔒</div>
                        <div>
                            <h2>Change Password</h2>
                            <p>Update your admin login password</p>
                        </div>
                    </div>
                    <div class="settings-card-body">
                        <form method="POST" action="profile.php">
                            <input type="hidden" name="action" value="change_password">

                            <div class="form-group">
                                <label>Current Password *</label>
                                <div class="field-with-toggle">
                                    <input type="password" name="current_password_p" class="form-control"
                                        placeholder="Enter your current password"
                                        id="cur_pass_p" required>
                                    <button type="button" class="toggle-password" onclick="togglePass('cur_pass_p', this)">👁️</button>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>New Password *</label>
                                <div class="field-with-toggle">
                                    <input type="password" name="new_password" class="form-control"
                                        placeholder="Enter new password (min 6 characters)"
                                        id="new_pass" required oninput="checkStrength(this.value)">
                                    <button type="button" class="toggle-password" onclick="togglePass('new_pass', this)">👁️</button>
                                </div>
                                <div class="password-strength"><div class="password-strength-bar" id="strength-bar"></div></div>
                                <div class="strength-label" id="strength-label">Enter a password</div>
                            </div>

                            <div class="form-group">
                                <label>Confirm New Password *</label>
                                <div class="field-with-toggle">
                                    <input type="password" name="confirm_password" class="form-control"
                                        placeholder="Re-enter new password"
                                        id="conf_pass" required oninput="checkMatch()">
                                    <button type="button" class="toggle-password" onclick="togglePass('conf_pass', this)">👁️</button>
                                </div>
                                <div class="hint-text" id="match-label"></div>
                            </div>

                            <div style="display:flex;gap:10px;margin-top:8px;">
                                <button type="submit" class="btn btn-primary">🔐 Change Password</button>
                                <button type="reset" class="btn btn-secondary" onclick="resetStrength()">✕ Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>

            <!-- SECURITY TIPS BOX -->
            <div style="background:var(--white);box-shadow:var(--shadow);padding:24px 28px;">
                <h3 style="font-size:18px;color:var(--secondary);margin-bottom:16px;">🛡️ Security Tips</h3>
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;">
                    <div style="display:flex;gap:12px;align-items:flex-start;">
                        <span style="font-size:22px;flex-shrink:0;">🔑</span>
                        <div>
                            <div style="font-weight:600;font-size:14px;color:var(--secondary);margin-bottom:3px;">Strong Password</div>
                            <div style="font-size:13px;color:var(--text-light);">Use at least 8 characters with numbers and symbols.</div>
                        </div>
                    </div>
                    <div style="display:flex;gap:12px;align-items:flex-start;">
                        <span style="font-size:22px;flex-shrink:0;">🚫</span>
                        <div>
                            <div style="font-weight:600;font-size:14px;color:var(--secondary);margin-bottom:3px;">Don't Reuse Passwords</div>
                            <div style="font-size:13px;color:var(--text-light);">Never use the same password across different systems.</div>
                        </div>
                    </div>
                    <div style="display:flex;gap:12px;align-items:flex-start;">
                        <span style="font-size:22px;flex-shrink:0;">🔒</span>
                        <div>
                            <div style="font-weight:600;font-size:14px;color:var(--secondary);margin-bottom:3px;">Log Out When Done</div>
                            <div style="font-size:13px;color:var(--text-light);">Always log out after using the admin panel.</div>
                        </div>
                    </div>
                    <div style="display:flex;gap:12px;align-items:flex-start;">
                        <span style="font-size:22px;flex-shrink:0;">📅</span>
                        <div>
                            <div style="font-weight:600;font-size:14px;color:var(--secondary);margin-bottom:3px;">Change Regularly</div>
                            <div style="font-size:13px;color:var(--text-light);">Update your password every few months.</div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="../assets/js/main.js"></script>
<script>
function togglePass(id, btn) {
    const input = document.getElementById(id);
    if (input.type === 'password') {
        input.type = 'text';
        btn.textContent = '🙈';
    } else {
        input.type = 'password';
        btn.textContent = '👁️';
    }
}

function checkStrength(val) {
    const bar   = document.getElementById('strength-bar');
    const label = document.getElementById('strength-label');
    let score = 0;
    if (val.length >= 6)  score++;
    if (val.length >= 10) score++;
    if (/[A-Z]/.test(val)) score++;
    if (/[0-9]/.test(val)) score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;

    const levels = [
        { w: '0%',   bg: 'transparent', txt: 'Enter a password' },
        { w: '25%',  bg: '#E03030',      txt: '⚠️ Too weak' },
        { w: '50%',  bg: '#E88020',      txt: '🟡 Fair' },
        { w: '75%',  bg: '#E8C020',      txt: '🟢 Good' },
        { w: '90%',  bg: '#20A050',      txt: '✅ Strong' },
        { w: '100%', bg: '#20A050',      txt: '✅ Very strong' },
    ];

    const lvl = levels[Math.min(score, 5)];
    bar.style.width      = val.length ? lvl.w : '0%';
    bar.style.background = lvl.bg;
    label.textContent    = val.length ? lvl.txt : 'Enter a password';
}

function checkMatch() {
    const np  = document.getElementById('new_pass').value;
    const cp  = document.getElementById('conf_pass').value;
    const lbl = document.getElementById('match-label');
    if (!cp) { lbl.textContent = ''; return; }
    if (np === cp) {
        lbl.style.color = '#20A050';
        lbl.textContent = '✅ Passwords match';
    } else {
        lbl.style.color = '#E03030';
        lbl.textContent = '❌ Passwords do not match';
    }
}

function resetStrength() {
    document.getElementById('strength-bar').style.width = '0%';
    document.getElementById('strength-label').textContent = 'Enter a password';
    document.getElementById('match-label').textContent = '';
}
</script>
</body>
</html>
