-- SGM Construction Database Setup
-- Run this SQL file in phpMyAdmin or MySQL CLI

CREATE DATABASE IF NOT EXISTS sgm_construction;
CREATE DATABASE IF NOT EXISTS sgm_construction;
USE DATABASE sgm_construction;
;

-- Drop tables if they exist (safe re-import)
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS home_content;
DROP TABLE IF EXISTS promotions;
DROP TABLE IF EXISTS announcements;
DROP TABLE IF EXISTS admins;
SET FOREIGN_KEY_CHECKS = 1;

-- Admins Table
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Announcements Table
CREATE TABLE IF NOT EXISTS announcements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    date_posted DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Promotions Table
CREATE TABLE IF NOT EXISTS promotions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    promo_title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(12, 2) NOT NULL,
    valid_until DATE NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Home Page Content Table
CREATE TABLE IF NOT EXISTS home_content (
    id INT AUTO_INCREMENT PRIMARY KEY,
    hero_title VARCHAR(255) NOT NULL,
    hero_subtitle TEXT NOT NULL,
    about_text TEXT NOT NULL,
    phone VARCHAR(50),
    email VARCHAR(100),
    address TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- --------------------------------------------------------
-- Sample Data
-- --------------------------------------------------------

-- Default Admin (username: admin, password: admin123)
INSERT IGNORE INTO admins (username, password) VALUES
('admin', '$2y$12$aLpoNmYQI2CNiv6TxozxCuSshBBlzLo/kRC/A2yCzBDcg3zQJdQ26');

-- Sample Announcements
INSERT IGNORE INTO announcements (title, description, image, date_posted) VALUES
('Grand Opening of New Office', 'We are thrilled to announce the grand opening of our new SGM Construction main office located in Tangub City, Misamis Occidental. Visit us and see our portfolio of completed projects. Our team is ready to assist you with your dream home or commercial building.', NULL, '2025-03-01'),
('New Equipment Arrival', 'SGM Construction has recently acquired state-of-the-art construction equipment to improve our project delivery speed and quality. This includes new excavators, concrete mixers, and scaffolding systems that meet international safety standards.', NULL, '2025-02-15'),
('Project Completion: Barangay Hall, Misamis Occidental', 'We are proud to announce the successful completion of the Barangay Hall construction project in Misamis Occidental. The project was delivered on time and within budget. Thank you to our dedicated team and the local government unit for their cooperation.', NULL, '2025-01-20'),
('WE ARE HIRING: Senior Mechanic', 'SGM Construction is now hiring a Senior Mechanic! QUALIFICATIONS: Minimum of 3-5 years in heavy equipment, hydraulic mechanisms, or automotive repair. TESDA National Competency Certification (NC II or NC III). A vocational diploma or degree in Automotive Technology, Diesel Technology, or Mechanical Engineering is highly preferred. Proficiency in troubleshooting, using diagnostic scanners, reading wiring diagrams, and performing engine/under-chassis repairs. Submit Your CV: SGM Office, Brgy III, Tangub City, Misamis Occidental. Tel: +63 975 560 9446', 'assets/images/hiring-announcement.jpg', '2025-03-10'),
('WE ARE HIRING: Two (2) Heavy Truck Driver', 'SGM Construction is looking for Two (2) Heavy Truck Drivers to join our growing team! QUALIFICATIONS: 1-2 years work experience in the same field. TESDA NCII (National Certificate Level). Valid Professional Driver License for heavy vehicles. Physically fit and with good driving record. Submit Your CV: SGM Office, Brgy III, Tangub City, Misamis Occidental. Tel: +63 975 560 9446 | Facebook: SGM Construction', 'assets/images/hiring-truck-driver.jpg', '2025-03-12'),
('WE ARE HIRING: Three (3) Light Vehicle Driver', 'SGM Construction is looking for Three (3) Light Vehicle Drivers! QUALIFICATIONS: Professional Driver License (PDL). Punctuality and ability to work flexible hours. Knowledge of vehicle cleanliness, fuel, and basic upkeep. Clean driving history, no major violations. Submit Your CV: SGM Office, Brgy III, Tangub City, Misamis Occidental. Tel: +63 975 560 9446 | Facebook: SGM Construction', 'assets/images/hiring-light-vehicle.jpg', '2025-03-14');

-- Sample Promotions
INSERT IGNORE INTO promotions (promo_title, description, price, valid_until, image) VALUES
('House Design Package', 'Complete architectural and structural house design including floor plan, elevation, and perspective rendering. Perfect for residential clients planning to build their dream home. Includes 2 free revisions.', 5000.00, '2025-06-30', NULL),
('Small Commercial Building Blueprint', 'Full engineering and architectural plans for small commercial structures up to 3 floors. Includes electrical, plumbing, and structural drawings compliant with local building codes.', 12000.00, '2025-05-31', NULL),
('Free Site Inspection & Quotation', 'Avail our FREE site inspection and project cost estimate. Our licensed engineers will visit your lot, assess the terrain, and provide a detailed construction quotation at no charge.', 0.00, '2025-04-30', NULL),
('Residential Construction Package – 40sqm', 'All-in construction package for a 40 square meter residential home. Includes labor, standard materials, roofing, tiling, painting, and basic electrical and plumbing. Price starts at ₱850,000 — ask for details.', 850000.00, '2025-07-31', NULL),
('Renovation Promo – 10% Discount', 'Get 10% off on all home renovation services including kitchen remodeling, bathroom renovation, room extension, and repainting. Limited slots available this quarter.', 0.00, '2025-05-15', NULL);

-- Default Home Content
INSERT IGNORE INTO home_content (hero_title, hero_subtitle, about_text, phone, email, address) VALUES
('Building Your Dreams Into Reality', 'SGM Construction delivers quality residential and commercial construction services across Northern Mindanao with excellence, integrity, and craftsmanship.', 'SGM Construction is a trusted construction company based in Tangub City, Misamis Occidental. With years of experience in the industry, we specialize in residential homes, commercial buildings, renovations, and structural engineering. Our team of licensed engineers, architects, and skilled workers are committed to delivering projects on time, within budget, and to the highest quality standards. We take pride in building lasting structures and lasting relationships with our clients.', '+63 975 560 9446', 'info@sgmconstruction.ph', 'Brgy III, Tangub City, Misamis Occidental, Philippines');
