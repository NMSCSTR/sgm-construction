<?php
session_start();
require_once '../includes/db.php';
if (!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit(); }

$action = $_GET['action'] ?? 'list';
$id     = intval($_GET['id'] ?? 0);
$success = '';
$error   = '';

function handleImageUpload($field, $old_image = null) {
    if (!isset($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) return $old_image;
    $file = $_FILES[$field];
    if ($file['error'] !== UPLOAD_ERR_OK) throw new Exception('Upload error: ' . $file['error']);
    $allowed = ['image/jpeg','image/jpg','image/png','image/gif','image/webp'];
    $finfo   = finfo_open(FILEINFO_MIME_TYPE);
    $mime    = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    if (!in_array($mime, $allowed)) throw new Exception('Only JPG, PNG, GIF, WEBP images allowed.');
    if ($file['size'] > 5 * 1024 * 1024) throw new Exception('Image must be under 5MB.');
    $ext      = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = 'promo_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . strtolower($ext);
    $dest     = '../assets/uploads/' . $filename;
    if (!move_uploaded_file($file['tmp_name'], $dest)) throw new Exception('Failed to save file.');
    if ($old_image && file_exists('../' . $old_image)) @unlink('../' . $old_image);
    return 'assets/uploads/' . $filename;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $post_action  = $_POST['action'] ?? '';
    $promo_title  = trim($_POST['promo_title'] ?? '');
    $description  = trim($_POST['description'] ?? '');
    $price        = floatval(str_replace(',', '', $_POST['price'] ?? '0'));
    $valid_until  = $_POST['valid_until'] ?? date('Y-m-d');

    if (empty($promo_title) || empty($description)) {
        $error = 'Promo title and description are required.';
    } else {
        try {
            if ($post_action === 'create') {
                $image = handleImageUpload('image', null);
                $stmt  = mysqli_prepare($conn, "INSERT INTO promotions (promo_title, description, price, valid_until, image) VALUES (?, ?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt, 'ssdss', $promo_title, $description, $price, $valid_until, $image);
                if (mysqli_stmt_execute($stmt)) { $success = 'Promotion added!'; $action = 'list'; }
                else $error = 'Failed to save.';
            } elseif ($post_action === 'update') {
                $edit_id   = intval($_POST['id']);
                $old       = mysqli_fetch_assoc(mysqli_query($conn,"SELECT image FROM promotions WHERE id=$edit_id LIMIT 1"));
                $old_image = $old['image'] ?? null;
                if (!empty($_POST['remove_image'])) {
                    if ($old_image && file_exists('../' . $old_image)) @unlink('../' . $old_image);
                    $old_image = null;
                }
                $image = handleImageUpload('image', $old_image);
                $stmt  = mysqli_prepare($conn, "UPDATE promotions SET promo_title=?, description=?, price=?, valid_until=?, image=? WHERE id=?");
                mysqli_stmt_bind_param($stmt, 'ssdssi', $promo_title, $description, $price, $valid_until, $image, $edit_id);
                if (mysqli_stmt_execute($stmt)) { $success = 'Promotion updated!'; $action = 'list'; }
                else $error = 'Failed to update.';
            }
        } catch (Exception $e) { $error = $e->getMessage(); }
    }
}

if ($action === 'delete' && $id > 0) {
    $row = mysqli_fetch_assoc(mysqli_query($conn,"SELECT image FROM promotions WHERE id=$id LIMIT 1"));
    if ($row && $row['image'] && file_exists('../'.$row['image'])) @unlink('../'.$row['image']);
    $stmt = mysqli_prepare($conn, "DELETE FROM promotions WHERE id=?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt) ? $success='Promotion deleted.' : $error='Delete failed.';
    $action = 'list';
}

$edit_data = null;
if ($action === 'edit' && $id > 0) {
    $edit_data = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM promotions WHERE id=$id LIMIT 1"));
    if (!$edit_data) $action = 'list';
}

$all   = mysqli_query($conn, "SELECT * FROM promotions ORDER BY valid_until ASC");
$total = mysqli_num_rows($all);
$active = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM promotions WHERE valid_until >= CURDATE()"))['c'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Promotions – SGM Admin</title>
<link rel="stylesheet" href="../assets/css/admin.css">
<style>
.page-body { padding:28px 32px; background:#F0F4F1; min-height:calc(100vh - 65px); }
.topbar-actions { display:flex; gap:10px; align-items:center; }
.stats-strip { display:grid; grid-template-columns:repeat(auto-fit,minmax(160px,1fr)); gap:16px; margin-bottom:28px; }
.stat-pill { background:#fff; border-radius:10px; padding:18px 22px; display:flex; align-items:center; gap:14px; box-shadow:0 2px 8px rgba(0,0,0,0.06); border-left:4px solid var(--primary); }
.stat-pill .sp-icon { font-size:26px; }
.stat-pill .sp-num { font-family:'Barlow Condensed',sans-serif; font-size:30px; font-weight:800; color:var(--secondary); line-height:1; }
.stat-pill .sp-lbl { font-size:12px; color:var(--text-light); text-transform:uppercase; letter-spacing:1px; margin-top:2px; }
.form-card { background:#fff; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,0.08); overflow:hidden; margin-bottom:28px; animation:slideDown .3s ease both; }
@keyframes slideDown { from{opacity:0;transform:translateY(-12px)} to{opacity:1;transform:translateY(0)} }
.form-card-head { background:linear-gradient(135deg,var(--secondary) 0%,var(--mid) 100%); padding:20px 28px; display:flex; align-items:center; justify-content:space-between; }
.form-card-head h2 { font-size:20px; color:#fff; display:flex; align-items:center; gap:10px; }
.form-card-body { padding:28px; }
.form-grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:20px; }
@media(max-width:700px){ .form-grid-2{grid-template-columns:1fr;} }
.form-grid-3 { display:grid; grid-template-columns:1fr 1fr 1fr; gap:20px; }
@media(max-width:800px){ .form-grid-3{grid-template-columns:1fr 1fr;} }
@media(max-width:500px){ .form-grid-3{grid-template-columns:1fr;} }
.field-group { margin-bottom:20px; }
.field-group label { display:block; font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:1.5px; color:var(--text-light); margin-bottom:7px; }
.field-group label span { color:var(--danger); margin-left:2px; }
.input-styled { width:100%; padding:11px 14px; border:1.5px solid var(--border); border-radius:6px; font-family:'Barlow',sans-serif; font-size:15px; color:var(--text); background:#FAFAFA; outline:none; transition:border-color .2s,box-shadow .2s,background .2s; }
.input-styled:focus { border-color:var(--primary); background:#fff; box-shadow:0 0 0 3px rgba(46,139,58,0.12); }
textarea.input-styled { resize:vertical; min-height:110px; }
.price-input-wrap { position:relative; }
.price-input-wrap .peso-symbol { position:absolute; left:12px; top:50%; transform:translateY(-50%); font-size:15px; font-weight:700; color:var(--primary); pointer-events:none; }
.price-input-wrap .input-styled { padding-left:28px; }
.upload-zone { border:2px dashed var(--border); border-radius:8px; padding:28px 20px; text-align:center; cursor:pointer; transition:border-color .2s,background .2s; background:#FAFAFA; position:relative; }
.upload-zone:hover,.upload-zone.drag-over { border-color:var(--primary); background:rgba(46,139,58,0.04); }
.upload-zone input[type=file] { position:absolute; inset:0; opacity:0; cursor:pointer; width:100%; height:100%; }
.upload-zone .uz-icon { font-size:36px; margin-bottom:10px; opacity:.5; }
.upload-zone .uz-text { font-size:14px; color:var(--text-light); }
.upload-zone .uz-text strong { color:var(--primary); }
.upload-zone .uz-sub { font-size:12px; color:var(--text-light); margin-top:4px; opacity:.7; }
.img-preview-wrap { position:relative; display:inline-block; margin-top:12px; border-radius:8px; overflow:hidden; box-shadow:0 4px 16px rgba(0,0,0,0.15); }
.img-preview-wrap img { max-width:100%; max-height:200px; display:block; border-radius:8px; }
.img-remove-btn { position:absolute; top:6px; right:6px; background:rgba(224,48,48,0.9); color:#fff; border:none; border-radius:50%; width:28px; height:28px; display:flex; align-items:center; justify-content:center; cursor:pointer; font-size:14px; transition:background .2s; }
.img-remove-btn:hover { background:#E03030; }
.current-img-box { background:#F5F5F0; border:1px solid var(--border); border-radius:8px; padding:12px 14px; display:flex; align-items:center; gap:12px; margin-bottom:12px; }
.current-img-box img { width:60px; height:50px; object-fit:cover; border-radius:6px; }
.current-img-box .ci-label { font-size:13px; color:var(--text-light); }
.current-img-box .ci-name { font-size:13px; font-weight:600; color:var(--text); margin-top:2px; word-break:break-all; }
.remove-check-label { display:flex; align-items:center; gap:8px; font-size:13px; color:var(--danger); cursor:pointer; margin-top:8px; }
.form-actions-bar { display:flex; gap:12px; flex-wrap:wrap; padding-top:20px; border-top:1px solid var(--border); margin-top:8px; }
.table-card { background:#fff; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,0.08); overflow:hidden; }
.table-card-head { padding:18px 24px; display:flex; align-items:center; justify-content:space-between; border-bottom:1px solid var(--border); flex-wrap:wrap; gap:12px; }
.table-card-head h2 { font-size:18px; color:var(--secondary); display:flex; align-items:center; gap:8px; }
.table-card-head h2 .count-badge { background:var(--primary); color:#fff; font-size:12px; font-weight:700; padding:2px 10px; border-radius:20px; }
.records-table { width:100%; border-collapse:collapse; }
.records-table thead tr { background:var(--secondary); }
.records-table thead th { padding:12px 16px; text-align:left; font-size:11px; font-weight:700; letter-spacing:1.5px; text-transform:uppercase; color:rgba(255,255,255,0.65); }
.records-table tbody tr { border-bottom:1px solid var(--border); transition:background .15s; }
.records-table tbody tr:last-child { border-bottom:none; }
.records-table tbody tr:hover { background:rgba(46,139,58,0.03); }
.records-table td { padding:14px 16px; font-size:14px; vertical-align:middle; }
.rec-thumb { width:52px; height:44px; object-fit:cover; border-radius:6px; border:1px solid var(--border); }
.rec-thumb-placeholder { width:52px; height:44px; background:var(--light); border-radius:6px; display:flex; align-items:center; justify-content:center; font-size:20px; color:rgba(0,0,0,0.2); border:1px dashed var(--border); }
.rec-title { font-weight:600; color:var(--secondary); font-size:14px; }
.rec-desc { color:var(--text-light); font-size:13px; margin-top:3px; max-width:200px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
.price-display { font-family:'Barlow Condensed',sans-serif; font-size:20px; font-weight:800; color:var(--primary); }
.price-free { color:var(--success); }
.status-badge { display:inline-block; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:700; letter-spacing:1px; text-transform:uppercase; }
.badge-active  { background:rgba(32,160,80,0.1); color:var(--success); }
.badge-expired { background:rgba(224,48,48,0.1); color:var(--danger); }
.action-btns { display:flex; gap:8px; flex-wrap:wrap; }
.btn-icon { display:inline-flex; align-items:center; gap:6px; padding:7px 14px; font-family:'Barlow Condensed',sans-serif; font-weight:700; font-size:13px; letter-spacing:.5px; border:none; cursor:pointer; border-radius:6px; transition:all .2s; text-decoration:none; }
.btn-edit { background:rgba(46,139,58,0.1); color:var(--primary); }
.btn-edit:hover { background:var(--primary); color:#fff; }
.btn-delete { background:rgba(224,48,48,0.1); color:var(--danger); }
.btn-delete:hover { background:var(--danger); color:#fff; }
.btn-add { background:var(--primary); color:#fff; padding:10px 20px; font-family:'Barlow Condensed',sans-serif; font-weight:800; font-size:15px; letter-spacing:1px; border:none; cursor:pointer; border-radius:8px; transition:all .2s; text-decoration:none; display:inline-flex; align-items:center; gap:8px; }
.btn-add:hover { background:var(--primary-dark); transform:translateY(-1px); box-shadow:0 4px 16px rgba(46,139,58,0.3); }
.btn-cancel { background:var(--light); color:var(--text-light); padding:10px 20px; font-family:'Barlow Condensed',sans-serif; font-weight:700; font-size:15px; border:1px solid var(--border); cursor:pointer; border-radius:8px; transition:all .2s; text-decoration:none; display:inline-flex; align-items:center; gap:6px; }
.btn-cancel:hover { background:var(--border); color:var(--text); }
.btn-save { background:var(--primary); color:#fff; padding:10px 24px; font-family:'Barlow Condensed',sans-serif; font-weight:800; font-size:15px; letter-spacing:1px; border:none; cursor:pointer; border-radius:8px; transition:all .2s; display:inline-flex; align-items:center; gap:8px; }
.btn-save:hover { background:var(--primary-dark); transform:translateY(-1px); }
.flash-alert { padding:14px 18px; border-radius:8px; margin-bottom:22px; font-size:14px; font-weight:500; display:flex; align-items:center; gap:10px; animation:fadeIn .3s ease; }
@keyframes fadeIn { from{opacity:0;transform:translateY(-6px)} to{opacity:1;transform:translateY(0)} }
.flash-success { background:#EDFBF1; border:1px solid #A8E6BF; color:#166534; }
.flash-danger  { background:#FEF2F2; border:1px solid #FECACA; color:#991B1B; }
.empty-state-row td { padding:60px 20px; text-align:center; color:var(--text-light); }
.empty-state-row .es-icon { font-size:48px; margin-bottom:12px; opacity:.4; }
.empty-state-row .es-title { font-size:18px; font-weight:600; color:var(--text); margin-bottom:6px; }
.hint-text { font-size:11px; color:var(--text-light); margin-top:5px; }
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
        <div class="nav-section-label">Main</div>
        <a href="dashboard.php"><span class="nav-icon">📊</span> Dashboard</a>
        <div class="nav-section-label">Content</div>
        <a href="announcements.php"><span class="nav-icon">📢</span> Announcements</a>
        <a href="promotions.php" class="active"><span class="nav-icon">🏷️</span> Promotions</a>
        <a href="home-content.php"><span class="nav-icon">🏠</span> Home Content</a>
        <div class="nav-section-label">Account</div>
        <a href="profile.php"><span class="nav-icon">⚙️</span> Account Settings</a>
        <div class="nav-section-label">Site</div>
        <a href="../index.php" target="_blank"><span class="nav-icon">🌐</span> View Website</a>
    </nav>
    <div class="sidebar-footer"><a href="logout.php"><span>🚪</span> Logout (<?php echo htmlspecialchars($_SESSION['admin_username']); ?>)</a></div>
</aside>

<div class="main-content">
    <div class="topbar">
        <div class="topbar-title">
            <h1>🏷️ Promotions</h1>
            <p>Manage service promotions and special offers</p>
        </div>
        <div class="topbar-actions">
            <a href="promotions.php?action=add" class="btn-add">+ New Promotion</a>
        </div>
    </div>

    <div class="page-body">

        <?php if ($success): ?><div class="flash-alert flash-success">✅ <?php echo htmlspecialchars($success); ?></div><?php endif; ?>
        <?php if ($error):   ?><div class="flash-alert flash-danger">⚠️ <?php echo htmlspecialchars($error); ?></div><?php endif; ?>

        <div class="stats-strip">
            <div class="stat-pill"><div class="sp-icon">🏷️</div><div><div class="sp-num"><?php echo $total; ?></div><div class="sp-lbl">Total Promos</div></div></div>
            <div class="stat-pill" style="border-left-color:#20A050;"><div class="sp-icon">✅</div><div><div class="sp-num"><?php echo $active; ?></div><div class="sp-lbl">Active</div></div></div>
            <div class="stat-pill" style="border-left-color:#E03030;"><div class="sp-icon">⏰</div><div><div class="sp-num"><?php echo $total - $active; ?></div><div class="sp-lbl">Expired</div></div></div>
        </div>

        <?php if ($action === 'add' || $action === 'edit'): ?>
        <div class="form-card">
            <div class="form-card-head">
                <h2><?php echo $action==='edit' ? '✏️ Edit Promotion' : '➕ New Promotion'; ?></h2>
                <a href="promotions.php" class="btn-cancel" style="padding:7px 16px;font-size:13px;">✕ Cancel</a>
            </div>
            <div class="form-card-body">
                <form method="POST" action="promotions.php" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="<?php echo $action==='edit' ? 'update' : 'create'; ?>">
                    <?php if ($action==='edit'): ?><input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>"><?php endif; ?>

                    <div class="form-grid-3">
                        <div style="grid-column:span 2;">
                            <div class="field-group">
                                <label>Promotion Title <span>*</span></label>
                                <input type="text" name="promo_title" class="input-styled" required
                                    placeholder="e.g. House Design Package"
                                    value="<?php echo htmlspecialchars($edit_data['promo_title'] ?? ''); ?>">
                            </div>
                        </div>
                        <div>
                            <div class="field-group">
                                <label>Valid Until <span>*</span></label>
                                <input type="date" name="valid_until" class="input-styled" required
                                    value="<?php echo htmlspecialchars($edit_data['valid_until'] ?? ''); ?>">
                            </div>
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div>
                            <div class="field-group">
                                <label>Price in PHP Peso (₱) <span>*</span></label>
                                <div class="price-input-wrap">
                                    <span class="peso-symbol">₱</span>
                                    <input type="number" name="price" class="input-styled" step="0.01" min="0" required
                                        placeholder="0.00 for FREE"
                                        value="<?php echo htmlspecialchars($edit_data['price'] ?? '0'); ?>">
                                </div>
                                <div class="hint-text">Enter 0 to display as FREE on website</div>
                            </div>

                            <div class="field-group">
                                <label>Description <span>*</span></label>
                                <textarea name="description" class="input-styled" required
                                    placeholder="Describe what's included in this promotion..."><?php echo htmlspecialchars($edit_data['description'] ?? ''); ?></textarea>
                            </div>
                        </div>

                        <div>
                            <div class="field-group">
                                <label>Promo Image <span style="color:var(--text-light);font-weight:400;text-transform:none;letter-spacing:0;">(optional)</span></label>

                                <?php if ($action==='edit' && !empty($edit_data['image'])): ?>
                                <div class="current-img-box">
                                    <img src="../<?php echo htmlspecialchars($edit_data['image']); ?>" alt="Current">
                                    <div>
                                        <div class="ci-label">Current image:</div>
                                        <div class="ci-name"><?php echo htmlspecialchars(basename($edit_data['image'])); ?></div>
                                    </div>
                                </div>
                                <label class="remove-check-label">
                                    <input type="checkbox" name="remove_image" value="1"> 🗑️ Remove current image
                                </label>
                                <div style="margin-top:12px;font-size:13px;color:var(--text-light);margin-bottom:6px;">Upload new to replace:</div>
                                <?php endif; ?>

                                <div class="upload-zone" id="dropZone">
                                    <input type="file" name="image" accept="image/*" id="imgInput" onchange="previewImage(this)">
                                    <div class="uz-icon">🏷️</div>
                                    <div class="uz-text"><strong>Click to upload</strong> or drag & drop</div>
                                    <div class="uz-sub">JPG, PNG, GIF, WEBP — Max 5MB</div>
                                </div>
                                <div id="imgPreviewWrap" style="display:none;margin-top:12px;">
                                    <div class="img-preview-wrap">
                                        <img id="imgPreview" src="" alt="Preview">
                                        <button type="button" class="img-remove-btn" onclick="clearImage()">✕</button>
                                    </div>
                                    <div id="imgName" style="font-size:12px;color:var(--text-light);margin-top:6px;"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-actions-bar">
                        <button type="submit" class="btn-save">💾 <?php echo $action==='edit' ? 'Update Promotion' : 'Publish Promotion'; ?></button>
                        <a href="promotions.php" class="btn-cancel">✕ Cancel</a>
                    </div>
                </form>
            </div>
        </div>
        <?php endif; ?>

        <div class="table-card">
            <div class="table-card-head">
                <h2>All Promotions <span class="count-badge"><?php echo $total; ?></span></h2>
                <?php if ($action !== 'add' && $action !== 'edit'): ?>
                <a href="promotions.php?action=add" class="btn-add" style="padding:8px 18px;font-size:14px;">+ Add New</a>
                <?php endif; ?>
            </div>
            <div style="overflow-x:auto;">
            <table class="records-table">
                <thead>
                    <tr>
                        <th width="60">Photo</th>
                        <th>Title & Description</th>
                        <th>Price</th>
                        <th>Valid Until</th>
                        <th>Status</th>
                        <th width="160">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                mysqli_data_seek($all, 0);
                if ($total > 0):
                    while ($row = mysqli_fetch_assoc($all)):
                        $expired = $row['valid_until'] < date('Y-m-d');
                ?>
                <tr>
                    <td>
                        <?php if (!empty($row['image']) && file_exists('../'.$row['image'])): ?>
                        <img src="../<?php echo htmlspecialchars($row['image']); ?>" class="rec-thumb" alt="" style="object-position:center 20%;">
                        <?php else: ?>
                        <div class="rec-thumb-placeholder">🏷️</div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="rec-title"><?php echo htmlspecialchars($row['promo_title']); ?></div>
                        <div class="rec-desc"><?php echo htmlspecialchars($row['description']); ?></div>
                    </td>
                    <td>
                        <div class="price-display <?php echo $row['price']==0 ? 'price-free':'' ?>">
                            <?php echo $row['price']==0 ? 'FREE' : '₱'.number_format($row['price'],2); ?>
                        </div>
                    </td>
                    <td class="rec-date"><?php echo date('M d, Y', strtotime($row['valid_until'])); ?></td>
                    <td>
                        <span class="status-badge <?php echo $expired ? 'badge-expired':'badge-active'; ?>">
                            <?php echo $expired ? 'Expired':'Active'; ?>
                        </span>
                    </td>
                    <td>
                        <div class="action-btns">
                            <a href="promotions.php?action=edit&id=<?php echo $row['id']; ?>" class="btn-icon btn-edit">✏️ Edit</a>
                            <a href="promotions.php?action=delete&id=<?php echo $row['id']; ?>"
                               class="btn-icon btn-delete"
                               onclick="return confirm('Delete this promotion?')">🗑️ Delete</a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; else: ?>
                <tr class="empty-state-row">
                    <td colspan="6">
                        <div class="es-icon">🏷️</div>
                        <div class="es-title">No promotions yet</div>
                        <div class="es-sub"><a href="promotions.php?action=add" style="color:var(--primary);">Create your first promotion →</a></div>
                    </td>
                </tr>
                <?php endif; ?>
                </tbody>
            </table>
            </div>
        </div>
    </div>
</div>
</div>

<script src="../assets/js/main.js"></script>
<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const file = input.files[0];
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('imgPreview').src = e.target.result;
            document.getElementById('imgPreviewWrap').style.display = 'block';
            document.getElementById('imgName').textContent = file.name + ' (' + (file.size/1024).toFixed(1) + ' KB)';
            document.getElementById('dropZone').style.display = 'none';
        };
        reader.readAsDataURL(file);
    }
}
function clearImage() {
    document.getElementById('imgInput').value = '';
    document.getElementById('imgPreviewWrap').style.display = 'none';
    document.getElementById('dropZone').style.display = 'block';
}
const dz = document.getElementById('dropZone');
if (dz) {
    dz.addEventListener('dragover', e => { e.preventDefault(); dz.classList.add('drag-over'); });
    dz.addEventListener('dragleave', () => dz.classList.remove('drag-over'));
    dz.addEventListener('drop', e => {
        e.preventDefault(); dz.classList.remove('drag-over');
        const fi = document.getElementById('imgInput');
        fi.files = e.dataTransfer.files;
        previewImage(fi);
    });
}
</script>
</body>
</html>
