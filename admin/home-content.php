<?php
session_start();
require_once '../includes/db.php';
if (!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit(); }

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hero_title = trim($_POST['hero_title'] ?? '');
    $hero_subtitle = trim($_POST['hero_subtitle'] ?? '');
    $about_text = trim($_POST['about_text'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if (empty($hero_title) || empty($hero_subtitle)) {
        $error = 'Hero title and subtitle are required.';
    } else {
        // Check if record exists
        $check = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id FROM home_content LIMIT 1"));
        if ($check) {
            $stmt = mysqli_prepare($conn, "UPDATE home_content SET hero_title=?, hero_subtitle=?, about_text=?, phone=?, email=?, address=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, 'ssssssi', $hero_title, $hero_subtitle, $about_text, $phone, $email, $address, $check['id']);
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO home_content (hero_title, hero_subtitle, about_text, phone, email, address) VALUES (?, ?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, 'ssssss', $hero_title, $hero_subtitle, $about_text, $phone, $email, $address);
        }
        if (mysqli_stmt_execute($stmt)) {
            $success = 'Home content updated successfully!';
        } else {
            $error = 'Failed to update home content.';
        }
    }
}

$home = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM home_content LIMIT 1"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Home Content - SGM Admin</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="admin-layout">
    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-brand">
                <div class="sidebar-logo"><img src="../assets/images/sgm-logo.png" alt="SGM Logo"></div>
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
            <a href="home-content.php" class="active"><span class="nav-icon">🏠</span> Home Content</a>
            <div class="nav-section-label">Account</div>
            <a href="profile.php"><span class="nav-icon">⚙️</span> Account Settings</a>
            <div class="nav-section-label">Site</div>
            <a href="../index.php" target="_blank"><span class="nav-icon">🌐</span> View Website</a>
        </nav>
        <div class="sidebar-footer">
            <a href="logout.php"><span>🚪</span> Logout</a>
        </div>
    </aside>

    <div class="main-content">
        <div class="topbar">
            <div class="topbar-title">
                <h1>🏠 Edit Home Content</h1>
                <p>Update the main website homepage content</p>
            </div>
            <div class="topbar-right">
                <a href="../index.php" target="_blank" class="btn btn-secondary btn-sm">🌐 Preview Site</a>
            </div>
        </div>

        <div class="page-body">
            <?php if ($success): ?><div class="alert alert-success">✅ <?php echo htmlspecialchars($success); ?></div><?php endif; ?>
            <?php if ($error): ?><div class="alert alert-danger">⚠️ <?php echo htmlspecialchars($error); ?></div><?php endif; ?>

            <form method="POST" action="home-content.php">
                <!-- HERO SECTION -->
                <div class="form-panel" style="margin-bottom:24px;">
                    <div class="form-panel-header">
                        <h2>🦸 Hero Section</h2>
                    </div>
                    <div class="form-panel-body">
                        <div class="form-group">
                            <label>Hero Headline Title *</label>
                            <input type="text" name="hero_title" class="form-control" required
                                value="<?php echo htmlspecialchars($home['hero_title'] ?? 'Building Your Dreams Into Reality'); ?>"
                                placeholder="Main headline on the homepage hero section">
                        </div>
                        <div class="form-group">
                            <label>Hero Subtitle / Tagline *</label>
                            <textarea name="hero_subtitle" class="form-control" rows="3" required
                                placeholder="Short description under the main headline..."><?php echo htmlspecialchars($home['hero_subtitle'] ?? ''); ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- ABOUT SECTION -->
                <div class="form-panel" style="margin-bottom:24px;">
                    <div class="form-panel-header">
                        <h2>ℹ️ About Section</h2>
                    </div>
                    <div class="form-panel-body">
                        <div class="form-group">
                            <label>About Us Text</label>
                            <textarea name="about_text" class="form-control" rows="6"
                                placeholder="Describe SGM Construction — history, mission, expertise..."><?php echo htmlspecialchars($home['about_text'] ?? ''); ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- CONTACT INFO -->
                <div class="form-panel" style="margin-bottom:24px;">
                    <div class="form-panel-header">
                        <h2>📞 Contact Information</h2>
                    </div>
                    <div class="form-panel-body">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Phone Number</label>
                                <input type="text" name="phone" class="form-control"
                                    value="<?php echo htmlspecialchars($home['phone'] ?? ''); ?>"
                                    placeholder="+63 912 345 6789">
                            </div>
                            <div class="form-group">
                                <label>Email Address</label>
                                <input type="email" name="email" class="form-control"
                                    value="<?php echo htmlspecialchars($home['email'] ?? ''); ?>"
                                    placeholder="info@sgmconstruction.ph">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Office Address</label>
                            <input type="text" name="address" class="form-control"
                                value="<?php echo htmlspecialchars($home['address'] ?? ''); ?>"
                                placeholder="Brgy III, Tangub City, Misamis Occidental, Philippines">
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">💾 Save Changes</button>
                    <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="../assets/js/main.js"></script>
</body>
</html>
