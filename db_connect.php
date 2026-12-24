<?php
/* ==========================================================================
   FLAVOR TOWN RESTAURANT - DATABASE CONNECTION & AUTO-SETUP (db_connect.php)
   Connects to XAMPP MySQL and initializes flavor_town_db automatically.
   ========================================================================== */

$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "flavor_town_db";

$conn = new mysqli($db_host, $db_user, $db_pass);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// Create database automatically if it does not exist yet
$conn->query("CREATE DATABASE IF NOT EXISTS `$db_name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$conn->select_db($db_name);

// Create tables automatically if they do not exist yet
$conn->query("CREATE TABLE IF NOT EXISTS menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category ENUM('starters', 'mains', 'desserts', 'drinks') NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    calories INT NOT NULL,
    description TEXT NOT NULL,
    image_path VARCHAR(150) NOT NULL,
    badge_tag VARCHAR(50) DEFAULT NULL
) ENGINE=InnoDB");

$conn->query("CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_ref VARCHAR(25) NOT NULL UNIQUE,
    order_type VARCHAR(30) NOT NULL,
    order_method VARCHAR(30) NOT NULL,
    customer_name VARCHAR(100) NOT NULL,
    customer_phone VARCHAR(20) NOT NULL,
    delivery_address VARCHAR(255) DEFAULT NULL,
    items_summary TEXT NOT NULL,
    promo_code VARCHAR(30) DEFAULT NULL,
    total_price DECIMAL(10, 2) NOT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB");

$conn->query("CREATE TABLE IF NOT EXISTS reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_ref VARCHAR(25) NOT NULL UNIQUE,
    guest_name VARCHAR(100) NOT NULL,
    guest_phone VARCHAR(20) NOT NULL,
    visit_date DATE NOT NULL,
    visit_time VARCHAR(20) NOT NULL,
    guests_count INT NOT NULL,
    seating_area VARCHAR(80) NOT NULL,
    special_notes TEXT DEFAULT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'Confirmed',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB");

$conn->query("CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reviewer_name VARCHAR(100) NOT NULL,
    rating INT NOT NULL,
    review_text TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB");

$conn->query("CREATE TABLE IF NOT EXISTS promo_codes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(30) NOT NULL UNIQUE,
    discount_percent INT NOT NULL,
    min_order DECIMAL(10, 2) NOT NULL,
    description VARCHAR(150) NOT NULL
) ENGINE=InnoDB");

$conn->query("CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
) ENGINE=InnoDB");

// Seed menu_items if empty
$checkMenu = $conn->query("SELECT COUNT(*) AS cnt FROM menu_items");
if ($checkMenu && (int)$checkMenu->fetch_assoc()['cnt'] === 0) {
    $conn->query("INSERT INTO menu_items (name, category, price, calories, description, image_path, badge_tag) VALUES
        ('Truffle Halloumi Bites', 'starters', 85.00, 380, 'Char-grilled Cypriot halloumi cubes glazed with wildflower honey and black sesame.', 'images/halloumi.jpg', NULL),
        ('Roasted Pepper & Walnut Dip', 'starters', 75.00, 310, 'Fire-roasted red bell peppers blended with toasted walnuts, pomegranate molasses, and pita.', 'images/pepper_dip.jpg', NULL),
        ('Flavor Town Ribeye Steak', 'mains', 340.00, 760, '300g prime charcoal-grilled ribeye served with rosemary baby potatoes and herb butter.', 'images/ribeye.jpg', 'Chef Signature'),
        ('Flavor Town Smash Burger', 'mains', 185.00, 690, 'Double beef smash patties, aged cheddar, crispy shallots, and smoky house sauce on brioche.', 'images/burger.jpg', 'Best Seller'),
        ('Wood-Fired Herb Chicken', 'mains', 225.00, 580, 'Half boneless chicken marinated 24 hours in lemon, garlic, and thyme with grilled vegetables.', 'images/chicken.jpg', NULL),
        ('Creamy Garlic Shrimp Pasta', 'mains', 210.00, 640, 'Fresh tagliatelle pasta with sautéed tiger shrimp, parmesan, and aromatic herb cream.', 'images/pasta.jpg', 'Chef Pick'),
        ('Pistachio Kunafa Cheesecake', 'desserts', 95.00, 490, 'Velvety baked cheesecake topped with crunchy roasted kunafa threads and pistachio paste.', 'images/cheesecake.jpg', 'Sweet Hit'),
        ('Molten Dark Chocolate Fondant', 'desserts', 85.00, 520, 'Warm 70% dark chocolate cake with a gooey center and vanilla bean ice cream scoop.', 'images/fondant.jpg', NULL),
        ('Fresh Mango Mint Cooler', 'drinks', 55.00, 180, 'Fresh mango nectar blended with garden mint leaves, lime juice, and crushed ice.', 'images/mango_cooler.jpg', NULL),
        ('Hibiscus & Pomegranate Fizz', 'drinks', 50.00, 110, 'Chilled Egyptian hibiscus infusion topped with sparkling water and fresh lime.', 'images/hibiscus.jpg', NULL)
    ");
}

// Seed promo_codes if empty
$checkPromo = $conn->query("SELECT COUNT(*) AS cnt FROM promo_codes");
if ($checkPromo && (int)$checkPromo->fetch_assoc()['cnt'] === 0) {
    $conn->query("INSERT INTO promo_codes (code, discount_percent, min_order, description) VALUES
        ('FLAVOR-10', 10, 200.00, '10% OFF ORDERS OF 200 EGP OR MORE'),
        ('FLAVOR-15', 15, 400.00, '15% OFF ORDERS OF 400 EGP OR MORE'),
        ('FLAVOR-20', 20, 700.00, '20% OFF ORDERS OF 700 EGP OR MORE')
    ");
}

// Seed reviews if empty
$checkRev = $conn->query("SELECT COUNT(*) AS cnt FROM reviews");
if ($checkRev && (int)$checkRev->fetch_assoc()['cnt'] === 0) {
    $conn->query("INSERT INTO reviews (reviewer_name, rating, review_text) VALUES
        ('Sara Mahmoud', 5, 'The Flavor Town Ribeye and sea view at Gleem Bay are unmatched. Best dinner spot in Alex!'),
        ('Omar Abdelrahman', 5, 'Ordered delivery right from the menu using promo code FLAVOR-20! Arrived hot in 25 minutes.'),
        ('Youssef Adel', 5, 'Fast table booking, warm lighting, and friendly staff. Definitely coming back with friends.')
    ");
}

// Seed default admin user (admin / flavor2026) if empty
$checkAdmin = $conn->query("SELECT COUNT(*) AS cnt FROM admin_users");
if ($checkAdmin && (int)$checkAdmin->fetch_assoc()['cnt'] === 0) {
    $hash = password_hash('flavor2026', PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO admin_users (username, password_hash) VALUES (?, ?)");
    $adminUser = 'admin';
    $stmt->bind_param("ss", $adminUser, $hash);
    $stmt->execute();
    $stmt->close();
}
?>
