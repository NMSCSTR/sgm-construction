<?php
require_once 'includes/db.php';

// Fetch home content
$home = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM home_content LIMIT 1"));

// Fetch latest 3 announcements
$announcements = mysqli_query($conn, "SELECT * FROM announcements ORDER BY date_posted DESC LIMIT 3");

// Fetch latest 3 promotions
$promotions = mysqli_query($conn, "SELECT * FROM promotions ORDER BY valid_until ASC LIMIT 3");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SGM Construction - Building Your Dreams Into Reality</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="navbar-brand">
        <div class="navbar-logo-icon"><img src="assets/images/sgm-logo.png" alt="SGM Logo"></div>
        <div>
            <div class="navbar-brand-name"><span>SGM</span> Construction</div>
        </div>
    </div>
    <ul class="navbar-menu" id="navMenu">
        <li><a href="index.php" class="active"><span class="nav-ico">🏠</span> Home</a></li>
        <li><a href="announcements.php"><span class="nav-ico">📢</span> Announcements</a></li>
        <li><a href="promotions.php"><span class="nav-ico">🏷️</span> Promotions</a></li>
        <li><a href="#about"><span class="nav-ico">🏗️</span> About</a></li>
        <li><a href="#contact"><span class="nav-ico">📞</span> Contact</a></li>
    </ul>
    <button class="hamburger" id="hamburger" aria-label="Menu">
        <span></span><span></span><span></span>
    </button>
</nav>

<!-- HERO SECTION -->
<section class="hero">
    <div class="hero-bg"></div>
    <!-- Team photo background with transparent overlay -->
    <div class="hero-team-photo"></div>
    <div class="hero-overlay"></div>
    <div class="hero-accent"></div>
    <div class="hero-logo-wrap">
        <img src="assets/images/sgm-logo.png" alt="SGM Logo" class="hero-logo-img">
    </div>
    <div class="hero-content">
        <div class="hero-tag">Licensed & Trusted Construction</div>
        <h1><?php echo htmlspecialchars($home['hero_title'] ?? 'Building Your Dreams Into Reality'); ?></h1>
        <p><?php echo htmlspecialchars($home['hero_subtitle'] ?? 'Quality construction services across Northern Mindanao.'); ?></p>
        <div class="hero-buttons">
            <a href="#contact" class="btn btn-primary">📞 Get a Free Quote</a>
            <a href="promotions.php" class="btn btn-outline">🏷️ View Promotions</a>
        </div>
        <div class="hero-stats">
            <div class="stat-item"><div class="num">10+</div><div class="label">Years Experience</div></div>
            <div class="stat-item"><div class="num">150+</div><div class="label">Projects Done</div></div>
            <div class="stat-item"><div class="num">100%</div><div class="label">Client Satisfaction</div></div>
            <div class="stat-item"><div class="num">50+</div><div class="label">Skilled Workers</div></div>
        </div>
    </div>
</section>

<!-- SERVICES SECTION -->
<div class="services-bg">
    <div class="section">
        <span class="section-tag">What We Do</span>
        <h2 class="section-title">Our Construction Services</h2>
        <p class="section-subtitle">From foundation to finish, SGM Construction delivers exceptional quality across all types of construction projects.</p>
        <div class="services-grid">
            <div class="service-card">
                <div class="service-icon">🏠</div>
                <h3>Residential Construction</h3>
                <p>We build quality houses — from bungalows to multi-storey homes — tailored to your family's needs and lifestyle.</p>
            </div>
            <div class="service-card">
                <div class="service-icon">🏢</div>
                <h3>Commercial Buildings</h3>
                <p>Office buildings, warehouses, commercial centers, and more. We deliver commercial projects on time and within budget.</p>
            </div>
            <div class="service-card">
                <div class="service-icon">🔧</div>
                <h3>Renovation & Remodeling</h3>
                <p>Transform your existing space with our expert renovation services — kitchens, bathrooms, extensions, and full house remodels.</p>
            </div>
            <div class="service-card">
                <div class="service-icon">📐</div>
                <h3>Architectural Design</h3>
                <p>Our licensed architects create functional and beautiful designs that reflect your vision while meeting all local building codes.</p>
            </div>
            <div class="service-card">
                <div class="service-icon">⚙️</div>
                <h3>Structural Engineering</h3>
                <p>Safe and durable structural plans from our licensed engineers, ensuring your building stands strong for generations.</p>
            </div>
            <div class="service-card">
                <div class="service-icon">🏛️</div>
                <h3>Government Projects</h3>
                <p>We have completed barangay halls, school buildings, and public infrastructure projects across Misamis Occidental.</p>
            </div>
        </div>
    </div>
</div>

<!-- ABOUT SECTION -->
<section id="about" class="about-section-wrap">
    <!-- About Top: Text + Main Photo -->
    <div class="section" style="padding-bottom:40px;">
        <div class="about-grid">
            <div class="about-visual">
                <div class="about-main-box">
                    <div style="font-size:11px;text-transform:uppercase;letter-spacing:3px;color:rgba(255,255,255,0.35);margin-bottom:14px;">About SGM Construction</div>
                    <h2 style="font-size:30px;color:#fff;margin-bottom:14px;font-family:'Barlow Condensed',sans-serif;font-weight:900;">Trusted Builder in<br>Northern Mindanao</h2>
                    <p style="color:rgba(255,255,255,0.6);line-height:1.8;font-size:15px;">Over a decade of delivering high-quality structures with integrity, craftsmanship, and commitment to every client.</p>
                    <div class="about-badge">
                        <span class="years">10+</span>
                        <span class="text">Years of<br>Excellence</span>
                    </div>
                </div>
            </div>
            <div class="about-text">
                <span class="section-tag">Our Story</span>
                <h2 class="section-title">Why Choose SGM?</h2>
                <p style="font-size:16px;color:var(--text-light);line-height:1.85;margin-bottom:20px;"><?php echo htmlspecialchars($home['about_text'] ?? 'SGM Construction is a trusted construction company based in Tangub City, Misamis Occidental. With years of experience in the industry, we specialize in residential homes, commercial buildings, renovations, and structural engineering.'); ?></p>
                <ul class="about-features">
                    <li><span class="feat-icon">✓</span> Licensed engineers and architects on every project</li>
                    <li><span class="feat-icon">✓</span> Transparent pricing with detailed quotations</li>
                    <li><span class="feat-icon">✓</span> Quality materials from trusted local suppliers</li>
                    <li><span class="feat-icon">✓</span> On-time project delivery guaranteed</li>
                    <li><span class="feat-icon">✓</span> After-project support and warranty</li>
                    <li><span class="feat-icon">✓</span> Compliance with Philippine building codes</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- About Gallery: 3 Training Photos with captions -->
    <div style="background:var(--light-gray);padding:0 0 80px;">
        <div style="max-width:1200px;margin:0 auto;padding:0 48px;">

            <!-- Gallery Header -->
            <div style="text-align:center;padding:60px 0 40px;">
                <span class="section-tag" style="display:inline-flex;">Our Team at Work</span>
                <h2 style="font-size:clamp(28px,4vw,44px);color:var(--secondary);font-weight:900;margin-top:8px;">People Behind SGM Construction</h2>
                <p style="font-size:16px;color:var(--text-light);margin-top:10px;max-width:580px;margin-left:auto;margin-right:auto;">We invest in continuous learning and professional growth — building not just structures, but a stronger team.</p>
            </div>

            <!-- 3-Column Photo Grid -->
            <div class="about-photos-grid">

                <div class="about-photo-card">
                    <div class="about-photo-img-wrap">
                        <img src="assets/images/about1.jpg" alt="Team Meeting & Presentation">
                        <div class="about-photo-overlay">
                            <span class="about-photo-tag">📋 Team Meeting</span>
                        </div>
                    </div>
                    <div class="about-photo-body">
                        <h4>Team Meetings & Briefings</h4>
                        <p>Our team holds regular meetings to align on project goals, review progress, and ensure every member is equipped with the latest information and updates.</p>
                    </div>
                </div>

                <div class="about-photo-card about-photo-card--featured">
                    <div class="about-photo-img-wrap">
                        <img src="assets/images/about2.jpg" alt="5S Lean Training">
                        <div class="about-photo-overlay">
                            <span class="about-photo-tag">🎓 Training Program</span>
                        </div>
                    </div>
                    <div class="about-photo-body">
                        <h4>5S Lean Construction Training</h4>
                        <p>SGM Construction conducts 5S Lean methodology training — Sort, Straighten, Shine, Standardize, Sustain — to improve workplace efficiency, safety, and quality on every project site.</p>
                    </div>
                </div>

                <div class="about-photo-card">
                    <div class="about-photo-img-wrap">
                        <img src="assets/images/about3.jpg" alt="Team Learning Session">
                        <div class="about-photo-overlay">
                            <span class="about-photo-tag">💡 Learning Session</span>
                        </div>
                    </div>
                    <div class="about-photo-body">
                        <h4>Continuous Learning Culture</h4>
                        <p>We foster a culture of continuous improvement. Our team actively participates in knowledge-sharing sessions to stay up to date with construction best practices and industry standards.</p>
                    </div>
                </div>

            </div><!-- end about-photos-grid -->
        </div>
    </div>
</section>

<!-- FEATURED ANNOUNCEMENTS -->
<div class="services-bg">
    <div class="section">
        <span class="section-tag">Latest News</span>
        <h2 class="section-title">Featured Announcements</h2>
        <p class="section-subtitle">Stay updated with the latest news and updates from SGM Construction.</p>

        <?php if (mysqli_num_rows($announcements) > 0): ?>
        <div class="cards-grid">
            <?php while ($ann = mysqli_fetch_assoc($announcements)):
                $isHiringCard = stripos($ann['title'], 'hiring') !== false || stripos($ann['title'], 'vacancy') !== false;
                $annImg = !empty($ann['image']) ? $ann['image'] : null;
                $annHasImg = $annImg && file_exists($annImg);
            ?>
            <div class="card">
                <?php if ($annHasImg && $isHiringCard): ?>
                <div style="width:100%;background:#f0faf3;border-bottom:3px solid var(--primary);overflow:hidden;">
                    <img src="<?php echo htmlspecialchars($annImg); ?>"
                         alt="<?php echo htmlspecialchars($ann['title']); ?>"
                         style="width:100%;max-height:320px;object-fit:contain;object-position:center;display:block;transition:transform 0.4s;">
                </div>
                <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 20px 0;flex-wrap:wrap;gap:6px;">
                    <span style="display:inline-flex;align-items:center;gap:5px;background:var(--primary);color:var(--dark);font-family:'Barlow Condensed',sans-serif;font-weight:800;font-size:11px;letter-spacing:1.5px;text-transform:uppercase;padding:4px 12px;border-radius:20px;">💼 Now Hiring</span>
                    <span style="font-size:12px;color:var(--text-light);"><?php echo date('M d, Y', strtotime($ann['date_posted'])); ?></span>
                </div>
                <?php elseif ($annHasImg && !$isHiringCard): ?>
                <div style="width:100%;overflow:hidden;">
                    <img src="<?php echo htmlspecialchars($annImg); ?>"
                         alt="<?php echo htmlspecialchars($ann['title']); ?>"
                         style="width:100%;height:220px;object-fit:cover;object-position:center 25%;display:block;transition:transform 0.4s;">
                </div>
                <div class="card-header">
                    <div class="card-header-icon">📢</div>
                    <span class="card-date"><?php echo date('M d, Y', strtotime($ann['date_posted'])); ?></span>
                </div>
                <?php else: ?>
                <div class="card-header">
                    <div class="card-header-icon"><?php echo $isHiringCard ? '💼' : '📢'; ?></div>
                    <span class="card-date"><?php echo date('M d, Y', strtotime($ann['date_posted'])); ?></span>
                </div>
                <?php endif; ?>
                <div class="card-body">
                    <h3><?php echo htmlspecialchars($ann['title']); ?></h3>
                    <p><?php echo nl2br(htmlspecialchars(substr($ann['description'], 0, 160))); ?>...</p>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <div style="margin-top:32px;text-align:center;">
            <a href="announcements.php" class="btn btn-secondary">View All Announcements →</a>
        </div>
        <?php else: ?>
        <div class="empty-state"><div class="icon">📢</div><h3>No announcements yet.</h3></div>
        <?php endif; ?>
    </div>
</div>

<!-- FEATURED PROMOTIONS -->
<div class="section">
    <span class="section-tag">Special Offers</span>
    <h2 class="section-title">Featured Promotions</h2>
    <p class="section-subtitle">Take advantage of our ongoing promotions and special service packages.</p>

    <?php if (mysqli_num_rows($promotions) > 0): ?>
    <div class="cards-grid">
        <?php while ($promo = mysqli_fetch_assoc($promotions)): ?>
        <div class="card">
            <?php if (!empty($promo['image']) && file_exists($promo['image'])): ?>
            <div class="card-img-wrap">
                <img src="<?php echo htmlspecialchars($promo['image']); ?>"
                     alt="<?php echo htmlspecialchars($promo['promo_title']); ?>"
                     style="width:100%;height:220px;object-fit:cover;object-position:center 25%;display:block;transition:transform 0.4s;">
            </div>
            <?php endif; ?>
            <div class="card-header">
                <div class="card-header-icon">🏷️</div>
                <span class="card-badge">PROMO</span>
            </div>
            <div class="card-body">
                <h3><?php echo htmlspecialchars($promo['promo_title']); ?></h3>
                <p><?php echo nl2br(htmlspecialchars(substr($promo['description'], 0, 150))); ?>...</p>
                <div class="promo-price">
                    <div class="price-tag <?php echo ($promo['price'] == 0) ? 'price-free' : ''; ?>">
                        <?php echo ($promo['price'] == 0) ? 'FREE' : '₱' . number_format($promo['price'], 2); ?>
                    </div>
                    <div class="valid-until">Valid until: <strong><?php echo date('M d, Y', strtotime($promo['valid_until'])); ?></strong></div>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    <div style="margin-top:32px;text-align:center;">
        <a href="promotions.php" class="btn btn-primary">View All Promotions →</a>
    </div>
    <?php else: ?>
    <div class="empty-state"><div class="icon">🏷️</div><h3>No promotions available.</h3></div>
    <?php endif; ?>
</div>

<!-- CONTACT SECTION -->
<section id="contact" class="contact-bg">
    <div class="contact-inner">
        <span class="section-tag" style="color:var(--primary)">Get In Touch</span>
        <h2 class="section-title">Contact Us</h2>
        <p style="color:rgba(255,255,255,0.55);font-size:17px;margin-top:8px;">Ready to start your project? Reach out to us for a FREE consultation and quotation.</p>
        <div class="contact-grid">
            <div>
                <div class="contact-item">
                    <div class="contact-icon">📞</div>
                    <div class="contact-item-text">
                        <div class="label">Phone</div>
                        <div class="value"><?php echo htmlspecialchars($home['phone'] ?? '+63 975 560 9446'); ?></div>
                    </div>
                </div>
                <div class="contact-item">
                    <div class="contact-icon">✉️</div>
                    <div class="contact-item-text">
                        <div class="label">Email</div>
                        <div class="value"><?php echo htmlspecialchars($home['email'] ?? 'info@sgmconstruction.ph'); ?></div>
                    </div>
                </div>
                <div class="contact-item">
                    <div class="contact-icon">📍</div>
                    <div class="contact-item-text">
                        <div class="label">Address</div>
                        <div class="value"><?php echo htmlspecialchars($home['address'] ?? 'Brgy III, Tangub City, Misamis Occidental, Philippines'); ?></div>
                    </div>
                </div>
            </div>
            <div class="hours-box">
                <h3 style="color:#fff;font-size:22px;font-family:'Barlow Condensed',sans-serif;font-weight:800;margin-bottom:6px;">🕐 Office Hours</h3>
                <p style="color:rgba(255,255,255,0.4);font-size:13px;margin-bottom:20px;">We are happy to assist you during these hours:</p>
                <div class="hours-row"><span class="hours-day">📅 Monday – Friday</span><span class="hours-time">8:00 AM – 5:00 PM</span></div>
                <div class="hours-row"><span class="hours-day">📅 Saturday</span><span class="hours-time">8:00 AM – 12:00 PM</span></div>
                <div class="hours-row"><span class="hours-day">📅 Sunday</span><span class="hours-closed">Closed</span></div>
            </div>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="footer">
    <div class="footer-brand"><img src="assets/images/sgm-logo.png" alt="SGM Logo" class="footer-logo-img"><span>SGM</span> Construction</div>
    <div class="footer-copy">© <?php echo date('Y'); ?> SGM Construction. All rights reserved. | Tangub City, Philippines</div>
    <a href="admin/login.php" style="font-size:13px;color:rgba(255,255,255,0.3);">Admin Login</a>
</footer>

<script src="assets/js/main.js"></script>
</body>
</html>
