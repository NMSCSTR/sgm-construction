<?php
require_once 'includes/db.php';
$promotions = mysqli_query($conn, "SELECT * FROM promotions ORDER BY valid_until ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Promotions - SGM Construction</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav class="navbar">
    <div class="navbar-brand">
        <div class="navbar-logo-icon"><img src="assets/images/sgm-logo.png" alt="SGM Logo"></div>
        <div><div class="navbar-brand-name"><span>SGM</span> Construction</div></div>
    </div>
    <ul class="navbar-menu" id="navMenu">
        <li><a href="index.php"><span class="nav-ico">🏠</span> Home</a></li>
        <li><a href="announcements.php" ><span class="nav-ico">📢</span> Announcements</a></li>
        <li><a href="promotions.php" class="active"><span class="nav-ico">🏷️</span> Promotions</a></li>
        <li><a href="index.php#about"><span class="nav-ico">🏗️</span> About</a></li>
        <li><a href="index.php#contact"><span class="nav-ico">📞</span> Contact</a></li>
    </ul>
    <button class="hamburger" id="hamburger" aria-label="Menu"><span></span><span></span><span></span></button>
</nav>

<div class="page-header" style="--header-bg-pos:center 38%;">
    <h1>🏷️ Promotions</h1>
    <p>Take advantage of our special offers and discounted construction service packages.</p>
</div>

<div class="page-content">
    <?php if (mysqli_num_rows($promotions) > 0): ?>
    <div class="cards-grid">
        <?php while ($promo = mysqli_fetch_assoc($promotions)):
            $today = date('Y-m-d');
            $isExpired = $promo['valid_until'] < $today;
        ?>
        <div class="card" style="<?php echo $isExpired ? 'opacity:0.6;' : ''; ?>">
            <?php if (!empty($promo['image']) && file_exists($promo['image'])): ?>
            <div class="card-img-wrap" style="overflow:hidden;">
                <img src="<?php echo htmlspecialchars($promo['image']); ?>"
                     alt="Promo"
                     style="width:100%;height:260px;object-fit:cover;object-position:center 20%;display:block;transition:transform 0.4s;">
            </div>
            <?php endif; ?>
            <div class="card-header">
                <div class="card-header-icon">🏷️</div>
                <span class="card-badge"><?php echo $isExpired ? '⚠️ EXPIRED' : '✅ ACTIVE'; ?></span>
            </div>
            <div class="card-body">
                <h3><?php echo htmlspecialchars($promo['promo_title']); ?></h3>
                <p><?php echo nl2br(htmlspecialchars($promo['description'])); ?></p>
                <div class="promo-price">
                    <div class="price-tag <?php echo ($promo['price'] == 0) ? 'price-free' : ''; ?>">
                        <?php if ($promo['price'] == 0): ?>
                            FREE
                        <?php else: ?>
                            ₱<?php echo number_format($promo['price'], 2); ?>
                        <?php endif; ?>
                    </div>
                    <div class="valid-until">
                        Valid until: <strong><?php echo date('F d, Y', strtotime($promo['valid_until'])); ?></strong>
                    </div>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    <?php else: ?>
    <div class="empty-state">
        <div class="icon">🏷️</div>
        <h3>No Promotions Available</h3>
        <p>Check back later for special offers and promotions.</p>
    </div>
    <?php endif; ?>

    <div style="margin-top:60px;background:var(--light-gray);padding:40px;text-align:center;">
        <h3 style="font-size:28px;color:var(--secondary);margin-bottom:8px;">Want a Custom Quote?</h3>
        <p style="color:var(--text-light);margin-bottom:24px;">Contact us for a FREE site inspection and project estimate.</p>
        <a href="index.php#contact" class="btn btn-primary">📞 Contact Us Now</a>
    </div>
</div>

<footer class="footer">
    <div class="footer-brand"><span>SGM</span> Construction</div>
    <div class="footer-copy">© <?php echo date('Y'); ?> SGM Construction. All rights reserved.</div>
    <a href="admin/login.php" style="font-size:13px;color:rgba(255,255,255,0.3);">Admin Login</a>
</footer>

<script src="assets/js/main.js"></script>
</body>
</html>
