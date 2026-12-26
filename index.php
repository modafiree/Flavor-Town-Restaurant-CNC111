<?php
require_once "db_connect.php";
$pageTitle = "Home | Flavor Town";
$activePage = "home";
include "includes/header.php";

$featuredRes = $conn->query("SELECT name, price, description, image_path, badge_tag FROM menu_items WHERE badge_tag IS NOT NULL AND badge_tag <> 'Chef Signature' ORDER BY id ASC LIMIT 3");
?>

  <!-- =====================================================================
       SECTION 2: TWO-COLUMN HERO BANNER
       ===================================================================== -->
  <div id="hero-section">
    <div class="container">
      <div class="hero-left">
        <span class="badge">WELCOME TO FLAVOR TOWN</span>
        <h1>Where Wood-Fired Craft Meets Bold Flavor</h1>
        <p class="hero-desc">Order online for fast delivery, build your own custom grill bowl, or reserve a sea-view table in Alexandria.</p>
        <p class="hero-quote"><q>Real oak charcoal, fresh daily ingredients, and unforgettable taste.</q></p>

        <div class="hero-buttons">
          <a href="menu.php" class="btn btn-primary">Order Online Now</a>
          <a href="reservation.php" class="btn btn-outline">Reserve a Table</a>
        </div>

        <div class="stats-bar">
          <div class="stat-box">
            <b>4.9 &#9733;</b><br />
            <span>Guest Rating</span>
          </div>
          <div class="stat-box">
            <b>30 Min</b><br />
            <span>Express Delivery</span>
          </div>
          <div class="stat-box">
            <b>100%</b><br />
            <span>Fresh Daily Prep</span>
          </div>
        </div>
      </div>

      <div class="hero-right">
        <div class="showcase-card">
          <img src="images/ribeye.jpg" alt="Flavor Town Ribeye Steak" class="hero-dish-img" />
          <span class="gold-badge">CHEF'S SIGNATURE</span>
          <h3>Flavor Town Ribeye Steak</h3>
          <p>Charcoal-seared prime cut with roasted garlic herb butter &mdash; <b>340 EGP</b></p>
        </div>
      </div>
    </div>
  </div>

  <!-- =====================================================================
       SECTION 3: PLATFORM EXPERIENCES HUB (6 Cards)
       ===================================================================== -->
  <div class="section-box">
    <div class="container">
      <div class="center-heading">
        <span class="badge">DISCOVER OUR PLATFORM</span>
        <h2>Explore All 6 Experiences</h2>
        <p>Whether you are ordering delivery at home or booking a table in person, everything is right here.</p>
      </div>

      <div class="cards-row">
        <div class="card card-third highlight-border">
          <div class="card-icon">&#128722;</div>
          <h3>1. Menu &amp; Online Order</h3>
          <p>Filter dishes by category, add items to your basket, apply promo codes, and order delivery or takeaway.</p>
          <a href="menu.php" class="text-link">Order Online &rarr;</a>
        </div>

        <div class="card card-third">
          <div class="card-icon">&#129367;</div>
          <h3>2. Build Your Meal</h3>
          <p>Customize your bowl or grill platter and calculate live price &amp; calories automatically.</p>
          <a href="build.php" class="text-link">Customize Now &rarr;</a>
        </div>

        <div class="card card-third">
          <div class="card-icon">&#127873;</div>
          <h3>3. Offers &amp; VIP Codes</h3>
          <p>Catch today's flash combo and generate a personal promo code for checkout.</p>
          <a href="offers.php" class="text-link">Claim Discount &rarr;</a>
        </div>

        <div class="card card-third">
          <div class="card-icon">&#128197;</div>
          <h3>4. Table Reservation</h3>
          <p>Planning to visit us? Book indoor lounge or sea-view terrace seating with instant confirmation.</p>
          <a href="reservation.php" class="text-link">Book Dine-In Table &rarr;</a>
        </div>

        <div class="card card-third">
          <div class="card-icon">&#128104;&#8205;&#127859;</div>
          <h3>5. About &amp; Chefs</h3>
          <p>Meet our culinary masters, discover our sourcing philosophy, and tour our kitchen story.</p>
          <a href="about.php" class="text-link">Our Story &rarr;</a>
        </div>

        <div class="card card-third">
          <div class="card-icon">&#128172;</div>
          <h3>6. Contact &amp; Reviews</h3>
          <p>Find our Gleem Bay branch, check opening hours, and post your own live guest review.</p>
          <a href="contact.php" class="text-link">Get in Touch &rarr;</a>
        </div>
      </div>
    </div>
  </div>

  <!-- =====================================================================
       SECTION 4: MOST ORDERED THIS WEEK (Loaded Dynamically from MySQL)
       ===================================================================== -->
  <div class="section-box warm-bg">
    <div class="container">
      <div class="center-heading">
        <span class="badge">CROWD FAVORITES</span>
        <h2>Most Ordered This Week</h2>
      </div>

      <div class="cards-row">
<?php while ($dish = $featuredRes->fetch_assoc()): ?>
        <div class="card card-third">
          <img src="<?php echo htmlspecialchars($dish['image_path'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($dish['name'], ENT_QUOTES, 'UTF-8'); ?>" class="dish-img" />
          <span class="price-badge"><?php echo number_format((float)$dish['price'], 0); ?> EGP</span>
          <h3><?php echo htmlspecialchars($dish['name'], ENT_QUOTES, 'UTF-8'); ?></h3>
          <p><?php echo htmlspecialchars($dish['description'], ENT_QUOTES, 'UTF-8'); ?></p>
          <span class="highlight"><?php echo htmlspecialchars($dish['badge_tag'], ENT_QUOTES, 'UTF-8'); ?></span>
        </div>
<?php endwhile; ?>
      </div>
    </div>
  </div>

<?php include "includes/footer.php"; ?>
