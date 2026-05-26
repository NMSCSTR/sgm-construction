<?php
require_once 'includes/db.php';
$announcements = mysqli_query($conn, "SELECT * FROM announcements ORDER BY date_posted DESC");

function isHiringAnn($title) {
    return stripos($title, 'hiring') !== false || stripos($title, 'vacancy') !== false || stripos($title, 'job') !== false;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Announcements - SGM Construction</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* Full-poster display for hiring images */
        .hiring-poster-wrap {
            width: 100%;
            background: #f0faf3;
            overflow: hidden;
            border-bottom: 3px solid var(--primary);
        }
        .hiring-poster-wrap img {
            width: 100%;
            max-height: 420px;
            object-fit: contain;
            object-position: center center;
            display: block;
            transition: transform 0.4s ease;
        }
        .card:hover .hiring-poster-wrap img { transform: scale(1.02); }

        /* Regular photo cards */
        .photo-wrap {
            width: 100%;
            overflow: hidden;
        }
        .photo-wrap img {
            width: 100%;
            height: 240px;
            object-fit: cover;
            object-position: center 25%;
            display: block;
            transition: transform 0.4s ease;
        }
        .card:hover .photo-wrap img { transform: scale(1.05); }

        /* Card date strip */
        .card-date-strip {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 24px 0;
            flex-wrap: wrap;
            gap: 8px;
        }
        .hiring-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--primary);
            color: var(--dark);
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 800;
            font-size: 12px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            padding: 5px 14px;
            border-radius: 20px;
        }
        .post-date {
            font-size: 12px;
            color: var(--text-light);
            font-weight: 500;
        }
        /* Cards grid improvement for posters */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
            gap: 28px;
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="navbar-brand">
        <div class="navbar-logo-icon"><img src="assets/images/sgm-logo.png" alt="SGM Logo"></div>
        <div><div class="navbar-brand-name"><span>SGM</span> Construction</div></div>
    </div>
    <ul class="navbar-menu" id="navMenu">
        <li><a href="index.php"><span class="nav-ico">🏠</span> Home</a></li>
        <li><a href="announcements.php" class="active"><span class="nav-ico">📢</span> Announcements</a></li>
        <li><a href="promotions.php"><span class="nav-ico">🏷️</span> Promotions</a></li>
        <li><a href="index.php#about"><span class="nav-ico">🏗️</span> About</a></li>
        <li><a href="index.php#contact"><span class="nav-ico">📞</span> Contact</a></li>
    </ul>
    <button class="hamburger" id="hamburger" aria-label="Menu"><span></span><span></span><span></span></button>
</nav>

<div class="page-header" style="--header-bg-pos:center 38%;">
    <h1>📢 Announcements</h1>
    <p>Stay updated with the latest news and announcements from SGM Construction.</p>
</div>

<div class="page-content">
    <?php if (mysqli_num_rows($announcements) > 0): ?>
    <div class="cards-grid">

        <?php while ($ann = mysqli_fetch_assoc($announcements)):
            $isHiring  = isHiringAnn($ann['title']);
            $imgPath   = !empty($ann['image']) ? $ann['image'] : null;
            $hasImage  = $imgPath && file_exists($imgPath);
            $desc      = $ann['description'];
        ?>

        <div class="card">

            <?php if ($hasImage && $isHiring): ?>
            <!-- HIRING POSTER — full contain -->
            <div class="hiring-poster-wrap">
                <img src="<?php echo htmlspecialchars($imgPath); ?>"
                     alt="<?php echo htmlspecialchars($ann['title']); ?>">
            </div>

            <?php elseif ($hasImage && !$isHiring): ?>
            <!-- REGULAR PHOTO — face-aligned cover -->
            <div class="photo-wrap">
                <img src="<?php echo htmlspecialchars($imgPath); ?>"
                     alt="<?php echo htmlspecialchars($ann['title']); ?>">
            </div>

            <?php else: ?>
            <!-- NO IMAGE — icon header -->
            <div class="card-header">
                <div class="card-header-icon"><?php echo $isHiring ? '💼' : '📢'; ?></div>
                <span class="card-date"><?php echo date('M d, Y', strtotime($ann['date_posted'])); ?></span>
            </div>
            <?php endif; ?>

            <!-- DATE + BADGE STRIP (only when image present) -->
            <?php if ($hasImage): ?>
            <div class="card-date-strip">
                <?php if ($isHiring): ?>
                <span class="hiring-badge">💼 Now Hiring</span>
                <?php else: ?>
                <span class="hiring-badge" style="background:var(--secondary);color:#fff;">📢 Announcement</span>
                <?php endif; ?>
                <span class="post-date"><?php echo date('M d, Y', strtotime($ann['date_posted'])); ?></span>
            </div>
            <?php endif; ?>

            <div class="card-body">
                <h3><?php echo htmlspecialchars($ann['title']); ?></h3>

                <?php
                // Parse hiring posts into structured sections
                if ($isHiring && strpos($desc, 'QUALIFICATIONS') !== false):
                    $parts     = preg_split('/QUALIFICATIONS:\s*/', $desc, 2);
                    $intro     = trim($parts[0]);
                    $rest      = isset($parts[1]) ? trim($parts[1]) : '';
                    $qual_parts= preg_split('/Submit Your CV:\s*/', $rest, 2);
                    $qual_text = trim($qual_parts[0]);
                    $submit    = isset($qual_parts[1]) ? trim($qual_parts[1]) : '';
                    $qual_lines= array_filter(array_map('trim', explode('.', $qual_text)));
                    $sub_lines = array_filter(array_map('trim', explode('|', $submit)));
                ?>
                <?php if ($intro): ?><p style="margin-bottom:12px;font-size:15px;"><?php echo nl2br(htmlspecialchars($intro)); ?></p><?php endif; ?>

                <div class="ann-qualifications">
                    <h4>✅ Qualifications</h4>
                    <ul>
                        <?php foreach ($qual_lines as $line):
                            $line = ltrim($line, '•- ');
                            if ($line): ?>
                        <li><?php echo htmlspecialchars($line); ?></li>
                        <?php endif; endforeach; ?>
                    </ul>
                </div>

                <?php if ($submit): ?>
                <div class="ann-submit">
                    <div class="submit-title">📋 Submit Your CV</div>
                    <?php foreach ($sub_lines as $line):
                        $line = trim($line);
                        if ($line): ?>
                    <div class="submit-item">
                        <?php if (strpos($line, 'Brgy') !== false || strpos($line, 'City') !== false || strpos($line, 'SGM Office') !== false): ?>
                            <span>📍</span><span><?php echo htmlspecialchars($line); ?></span>
                        <?php elseif (strpos($line, 'Tel') !== false || strpos($line, '+63') !== false): ?>
                            <span>📞</span><span><?php echo htmlspecialchars(ltrim($line,'Tel: ')); ?></span>
                        <?php elseif (strpos($line, 'Facebook') !== false): ?>
                            <span>💬</span><span><?php echo htmlspecialchars($line); ?></span>
                        <?php else: ?>
                            <span><?php echo htmlspecialchars($line); ?></span>
                        <?php endif; ?>
                    </div>
                    <?php endif; endforeach; ?>
                </div>
                <?php endif; ?>

                <?php else: ?>
                <!-- Regular announcement body -->
                <p><?php echo nl2br(htmlspecialchars($desc)); ?></p>
                <?php endif; ?>

            </div><!-- end card-body -->
        </div><!-- end card -->

        <?php endwhile; ?>
    </div><!-- end cards-grid -->

    <?php else: ?>
    <div class="empty-state">
        <div class="icon">📢</div>
        <h3>No Announcements Yet</h3>
        <p>Check back later for company news and updates.</p>
    </div>
    <?php endif; ?>
</div>

<footer class="footer">
    <div class="footer-brand">
        <img src="assets/images/sgm-logo.png" alt="SGM Logo" class="footer-logo-img">
        <span>SGM</span> Construction
    </div>
    <div class="footer-copy">© <?php echo date('Y'); ?> SGM Construction. All rights reserved. | Tangub City, Philippines</div>
    <a href="admin/login.php" style="font-size:13px;color:rgba(255,255,255,0.3);">Admin</a>
</footer>

<script src="assets/js/main.js"></script>
</body>
</html>
