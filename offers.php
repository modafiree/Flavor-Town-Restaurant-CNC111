<?php
require_once "db_connect.php";
$pageTitle = "Special Offers | Flavor Town";
$activePage = "offers";
include "includes/header.php";

$promosRes = $conn->query("SELECT code, discount_percent, min_order, description FROM promo_codes ORDER BY min_order ASC");
?>

  <!-- =====================================================================
       SECTION 2: SUB-PAGE HEADER BANNER
       ===================================================================== -->
  <div class="page-header">
    <div class="container">
      <span class="badge">EXCLUSIVE DEALS &amp; REWARDS</span>
      <h1>Special Offers &amp; VIP Codes</h1>
<p>Grab limited-time combos or generate your instant personal promo code for extra savings.</p>    </div>
  </div>

  <!-- =====================================================================
       SECTION 3: FLASH DEAL & VIP PROMO GENERATOR
       ===================================================================== -->
  <div class="section-box">
    <div class="container">
      <!-- Left Card: Flash Deal -->
      <div class="card card-half">
        <img src="images/combo_feast.jpg" alt="Weekend Grill Feast for Two" class="dish-img" />
        <span class="badge">LIMITED FLASH COMBO</span>
        <h2>Weekend Grill Feast for Two</h2>
        <p>2 Flavor Town Ribeye Steaks + Truffle Halloumi Starter + 2 Fresh Mango Mint Coolers.</p>
        <p class="combo-prices">
          Old Price: <del>875 EGP</del> &nbsp;&nbsp;
          Now Only: <span class="highlight"><b>649 EGP</b></span>
        </p>
        <a href="reservation.php" class="btn btn-primary">Book Table for This Deal</a>
      </div>

      <!-- Right Card: VIP Promo Generator -->
      <div class="card card-half highlight-border">
        <div class="card-icon">&#127873;</div>
        <span class="badge">SMART LOYALTY REWARD</span>
        <h2>Get Your VIP Promo Code</h2>
        <p>The bigger your order, the bigger your discount. Pick your planned order size to verify your code live.</p>

        <label for="order-size">My planned order is:</label>
        <select id="order-size" class="input-box">
<?php while ($p = $promosRes->fetch_assoc()): ?>
          <option value="<?php echo (int)$p['min_order']; ?>">
            Orders from <?php echo (int)$p['min_order']; ?> EGP (<?php echo (int)$p['discount_percent']; ?>% Discount)
          </option>
<?php endwhile; ?>
        </select>

        <div class="promo-box-display">
          <h2 id="vip-code">FLAVOR-10</h2>
          <p id="vip-desc"><b>10% OFF ORDERS OF 200 EGP OR MORE</b></p>
        </div>

        <button type="button" class="btn btn-primary" onclick="generatePromo()">Verify &amp; Show My Code</button>
        <a href="menu.php" class="btn btn-dark-outline">Go to Menu Checkout &rarr;</a>
      </div>
    </div>
  </div>

<?php include "includes/footer.php"; ?>
