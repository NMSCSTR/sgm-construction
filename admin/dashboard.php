<?php
session_start();
require_once '../includes/db.php';
if (!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit(); }

$total_announcements = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) cnt FROM announcements"))['cnt'];
$total_promotions    = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) cnt FROM promotions"))['cnt'];
$active_promos       = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) cnt FROM promotions WHERE valid_until >= CURDATE()"))['cnt'];
$expired_promos      = $total_promotions - $active_promos;

$recent_ann  = mysqli_query($conn,"SELECT * FROM announcements ORDER BY date_posted DESC LIMIT 5");
$recent_promo= mysqli_query($conn,"SELECT * FROM promotions ORDER BY created_at DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Dashboard – SGM Admin</title>
<link rel="stylesheet" href="../assets/css/admin.css">
<style>
.dash-welcome {
    background: linear-gradient(135deg, var(--secondary) 0%, var(--mid) 100%);
    border-radius: 14px; padding: 28px 32px; margin-bottom: 24px;
    display: flex; align-items: center; justify-content: space-between;
    flex-wrap: wrap; gap: 20px; position: relative; overflow: hidden;
    border: 1px solid rgba(34,197,94,0.2);
}
.dash-welcome::before { content:''; position:absolute; top:-40px; right:-40px; width:200px; height:200px; background:var(--primary-glow); border-radius:50%; }
.dash-welcome-text { position:relative; z-index:1; }
.dash-welcome-text h2 { font-size:26px; color:#fff; font-family:'Barlow Condensed',sans-serif; font-weight:900; margin-bottom:4px; }
.dash-welcome-text p  { font-size:14px; color:rgba(255,255,255,0.5); }
.dash-welcome-date { position:relative; z-index:1; text-align:right; }
.dash-welcome-date .date-big { font-family:'Barlow Condensed',sans-serif; font-size:38px; font-weight:900; color:var(--primary); line-height:1; }
.dash-welcome-date .date-sub { font-size:13px; color:rgba(255,255,255,0.4); margin-top:2px; }

.stats-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:16px; margin-bottom:28px; }
.stat-box {
    background:#fff; border-radius:14px; padding:22px 20px;
    border:1px solid var(--border); box-shadow:var(--shadow);
    display:flex; flex-direction:column; gap:14px;
    position:relative; overflow:hidden; transition:all 0.2s;
}
.stat-box:hover { transform:translateY(-3px); box-shadow:var(--shadow-md); }
.stat-box::after { content:''; position:absolute; bottom:0; left:0; right:0; height:4px; }
.stat-box.green::after  { background:linear-gradient(90deg,var(--primary),var(--primary-light)); }
.stat-box.blue::after   { background:linear-gradient(90deg,#3b82f6,#93c5fd); }
.stat-box.amber::after  { background:linear-gradient(90deg,#f59e0b,#fcd34d); }
.stat-box.red::after    { background:linear-gradient(90deg,#ef4444,#fca5a5); }
.stat-box .sb-icon { width:52px; height:52px; border-radius:14px; display:flex; align-items:center; justify-content:center; font-size:26px; }
.stat-box.green .sb-icon  { background:rgba(34,197,94,0.12); }
.stat-box.blue .sb-icon   { background:rgba(59,130,246,0.12); }
.stat-box.amber .sb-icon  { background:rgba(245,158,11,0.12); }
.stat-box.red .sb-icon    { background:rgba(239,68,68,0.12); }
.sb-num   { font-family:'Barlow Condensed',sans-serif; font-size:40px; font-weight:900; color:var(--secondary); line-height:1; }
.sb-label { font-size:12px; text-transform:uppercase; letter-spacing:1px; color:var(--text-light); margin-top:2px; }
.sb-trend { font-size:12px; font-weight:600; display:flex; align-items:center; gap:4px; }

.quick-actions { display:flex; gap:12px; margin-bottom:28px; flex-wrap:wrap; }
.qa-btn {
    display:inline-flex; align-items:center; gap:10px;
    padding:13px 22px; border-radius:10px; font-family:'Barlow Condensed',sans-serif;
    font-weight:800; font-size:15px; letter-spacing:0.5px; border:none; cursor:pointer;
    transition:all 0.2s; text-decoration:none;
}
.qa-btn.primary { background:var(--primary); color:var(--dark); }
.qa-btn.primary:hover { background:var(--primary-dark); transform:translateY(-2px); box-shadow:0 6px 20px rgba(34,197,94,0.3); }
.qa-btn.outline { background:#fff; color:var(--secondary); border:1.5px solid var(--border); }
.qa-btn.outline:hover { border-color:var(--primary); color:var(--primary); background:rgba(34,197,94,0.04); }
.qa-icon { font-size:18px; }

.panel { background:#fff; border-radius:14px; box-shadow:var(--shadow); overflow:hidden; margin-bottom:24px; border:1px solid var(--border); }
.panel-head { padding:16px 22px; display:flex; align-items:center; justify-content:space-between; border-bottom:1px solid var(--border); }
.panel-head h3 { font-size:16px; font-family:'Barlow Condensed',sans-serif; font-weight:800; color:var(--secondary); display:flex; align-items:center; gap:8px; }
.panel-head .count-pill { background:var(--primary); color:#fff; font-size:11px; font-weight:700; padding:2px 9px; border-radius:20px; }
.panel-head a { font-size:12px; color:var(--primary); font-weight:600; text-decoration:none; display:flex; align-items:center; gap:4px; }
.panel-head a:hover { color:var(--primary-dark); }
.mini-table { width:100%; border-collapse:collapse; }
.mini-table th { padding:10px 16px; font-size:10px; font-weight:700; letter-spacing:1.5px; text-transform:uppercase; color:rgba(255,255,255,0.6); background:var(--secondary); text-align:left; }
.mini-table td { padding:12px 16px; font-size:13px; border-bottom:1px solid var(--border); vertical-align:middle; }
.mini-table tr:last-child td { border-bottom:none; }
.mini-table tr:hover td { background:rgba(34,197,94,0.03); }
.mt-title { font-weight:600; color:var(--secondary); font-size:13px; }
.mt-sub   { font-size:12px; color:var(--text-light); margin-top:2px; max-width:240px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
.mt-price { font-family:'Barlow Condensed',sans-serif; font-size:17px; font-weight:800; color:var(--primary); }
.panels-row { display:grid; grid-template-columns:1fr 1fr; gap:20px; }
@media(max-width:900px){ .panels-row{grid-template-columns:1fr;} }
.empty-row td { text-align:center; padding:30px; color:var(--text-light); font-size:13px; }
</style>
</head>
<body>
<div class="admin-layout">
<aside class="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-brand">
            <div class="sidebar-logo"><img src="../assets/images/sgm-logo.png" alt="SGM"></div>
            <div><div class="sidebar-title"><span>SGM</span> Admin</div><div class="sidebar-subtitle">Management Panel</div></div>
        </div>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-section-label">Overview</div>
        <a href="dashboard.php" class="active"><span class="nav-icon">📊</span> Dashboard</a>
        <div class="nav-section-label">Content Management</div>
        <a href="announcements.php"><span class="nav-icon">📢</span> Announcements</a>
        <a href="promotions.php"><span class="nav-icon">🏷️</span> Promotions</a>
        <a href="home-content.php"><span class="nav-icon">🏠</span> Home Content</a>
        <div class="nav-section-label">Settings</div>
        <a href="profile.php"><span class="nav-icon">⚙️</span> Account Settings</a>
        <div class="nav-section-label">Website</div>
        <a href="../index.php" target="_blank"><span class="nav-icon">🌐</span> View Website</a>
    </nav>
    <div class="sidebar-footer"><a href="logout.php">🚪 &nbsp;Logout (<?php echo htmlspecialchars($_SESSION['admin_username']); ?>)</a></div>
</aside>

<div class="main-content">
    <div class="topbar">
        <div class="topbar-title">
            <h1>📊 Dashboard</h1>
            <p>Welcome back, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>! Here's your overview.</p>
        </div>
        <div class="topbar-right">
            <div class="admin-badge">
                <div class="avatar"><?php echo strtoupper(substr($_SESSION['admin_username'],0,1)); ?></div>
                <?php echo htmlspecialchars($_SESSION['admin_username']); ?>
            </div>
        </div>
    </div>

    <div class="page-body">

        <!-- Welcome Banner -->
        <div class="dash-welcome">
            <div class="dash-welcome-text">
                <h2>👋 Hello, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!</h2>
                <p>Manage your SGM Construction website content from this panel.</p>
            </div>
            <div class="dash-welcome-date">
                <div class="date-big"><?php echo date('d'); ?></div>
                <div class="date-sub"><?php echo date('F Y'); ?></div>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-box green">
                <div class="sb-icon">📢</div>
                <div><div class="sb-num"><?php echo $total_announcements; ?></div><div class="sb-label">Announcements</div></div>
            </div>
            <div class="stat-box blue">
                <div class="sb-icon">🏷️</div>
                <div><div class="sb-num"><?php echo $total_promotions; ?></div><div class="sb-label">Total Promotions</div></div>
            </div>
            <div class="stat-box amber">
                <div class="sb-icon">✅</div>
                <div><div class="sb-num"><?php echo $active_promos; ?></div><div class="sb-label">Active Promos</div></div>
            </div>
            <div class="stat-box red">
                <div class="sb-icon">⏰</div>
                <div><div class="sb-num"><?php echo $expired_promos; ?></div><div class="sb-label">Expired Promos</div></div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions">
            <a href="announcements.php?action=add" class="qa-btn primary"><span class="qa-icon">➕</span> New Announcement</a>
            <a href="promotions.php?action=add" class="qa-btn outline"><span class="qa-icon">🏷️</span> New Promotion</a>
            <a href="home-content.php" class="qa-btn outline"><span class="qa-icon">✏️</span> Edit Home Content</a>
            <a href="profile.php" class="qa-btn outline"><span class="qa-icon">⚙️</span> Account Settings</a>
            <a href="../index.php" target="_blank" class="qa-btn outline"><span class="qa-icon">🌐</span> View Website</a>
        </div>

        <!-- Recent Data Panels -->
        <div class="panels-row">

            <!-- Recent Announcements -->
            <div class="panel">
                <div class="panel-head">
                    <h3>📢 Recent Announcements <span class="count-pill"><?php echo $total_announcements; ?></span></h3>
                    <a href="announcements.php">Manage all →</a>
                </div>
                <table class="mini-table">
                    <thead><tr><th>Title</th><th>Date</th></tr></thead>
                    <tbody>
                    <?php if(mysqli_num_rows($recent_ann)>0): while($a=mysqli_fetch_assoc($recent_ann)): ?>
                    <tr>
                        <td>
                            <div class="mt-title"><?php echo htmlspecialchars(mb_strimwidth($a['title'],0,40,'...')); ?></div>
                            <div class="mt-sub"><?php echo htmlspecialchars(mb_strimwidth($a['description'],0,60,'...')); ?></div>
                        </td>
                        <td style="white-space:nowrap;color:var(--text-light);font-size:12px;"><?php echo date('M d, Y',strtotime($a['date_posted'])); ?></td>
                    </tr>
                    <?php endwhile; else: ?>
                    <tr class="empty-row"><td colspan="2">📭 No announcements yet.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Recent Promotions -->
            <div class="panel">
                <div class="panel-head">
                    <h3>🏷️ Recent Promotions <span class="count-pill"><?php echo $total_promotions; ?></span></h3>
                    <a href="promotions.php">Manage all →</a>
                </div>
                <table class="mini-table">
                    <thead><tr><th>Title</th><th>Price</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php if(mysqli_num_rows($recent_promo)>0): while($p=mysqli_fetch_assoc($recent_promo)):
                        $exp=$p['valid_until']<date('Y-m-d');
                    ?>
                    <tr>
                        <td><div class="mt-title"><?php echo htmlspecialchars(mb_strimwidth($p['promo_title'],0,32,'...')); ?></div></td>
                        <td class="mt-price"><?php echo $p['price']==0?'FREE':'₱'.number_format($p['price'],0); ?></td>
                        <td><span class="badge <?php echo $exp?'badge-danger':'badge-success'; ?>"><?php echo $exp?'Expired':'Active'; ?></span></td>
                    </tr>
                    <?php endwhile; else: ?>
                    <tr class="empty-row"><td colspan="3">🏷️ No promotions yet.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
</div>
<script src="../assets/js/main.js"></script>
</body>
</html>
