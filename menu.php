<?php
require_once "db_connect.php";
$pageTitle = "Menu & Online Order | Flavor Town";
$activePage = "menu";
include "includes/header.php";

$menuResult = $conn->query("SELECT id, name, category, price, calories, description, image_path FROM menu_items ORDER BY id ASC");

$catLabels = array(
    "starters" => "STARTERS",
    "mains"    => "MAIN COURSES",
    "desserts" => "DESSERTS",
    "drinks"   => "FRESH DRINKS"
);
?>

  <!-- =====================================================================
       SECTION 2: SUB-PAGE HEADER BANNER
       ===================================================================== -->
  <div class="page-header">
    <div class="container">
      <span class="badge">ONLINE DELIVERY &amp; TAKEAWAY</span>
      <h1>Our Menu &amp; Online Order</h1>
      <p>Explore our freshly grilled dishes, filter by category, and order straight to your door.</p>
    </div>
  </div>

  <!-- =====================================================================
       SECTION 3: FILTER BAR, ORDER BASKET & DYNAMIC MENU CARDS
       ===================================================================== -->
  <div class="section-box">
    <div class="container">

      <!-- Category Filter Buttons (Uses JSON AJAX api/get_menu.php) -->
      <div class="filter-bar">
        <button type="button" class="filter-btn active-filter" id="btn-all" onclick="filterMenuAjax('all')">All Dishes</button>
        <button type="button" class="filter-btn" id="btn-starters" onclick="filterMenuAjax('starters')">Starters</button>
        <button type="button" class="filter-btn" id="btn-mains" onclick="filterMenuAjax('mains')">Main Courses</button>
        <button type="button" class="filter-btn" id="btn-desserts" onclick="filterMenuAjax('desserts')">Desserts</button>
        <button type="button" class="filter-btn" id="btn-drinks" onclick="filterMenuAjax('drinks')">Fresh Drinks</button>
      </div>

      <!-- Online Order Basket Box -->
      <div id="basket-box" class="card">
        <h3>&#128722; Online Order Basket (<span id="basket-count">0</span> items)</h3>
        <p><b>Selected Dishes:</b> <span id="basket-list">None yet. Click "+ Add to Order" on any dish below.</span></p>
        <p class="basket-total-line"><b>Total Price:</b> <span id="basket-total">0</span> EGP</p>

        <button type="button" class="btn btn-primary" onclick="openCheckout()">Proceed to Checkout</button>
        <button type="button" class="btn btn-dark-outline" onclick="clearBasket()">Clear Basket</button>

        <!-- 2-Column Checkout Form Panel -->
        <div id="checkout-panel" class="hidden">
          <hr class="dashed-line" />
          <h3>Delivery &amp; Contact Details</h3>

          <form id="checkout-form" action="#" method="post" onsubmit="return false;">
            <div class="form-field form-half">
              <label for="order-method">Order Method *</label>
              <select id="order-method" class="input-box" onchange="toggleAddress()">
                <option value="Delivery">Home / Campus Delivery (+25 EGP fee)</option>
                <option value="Takeaway">Takeaway (Pickup from Gleem Bay - Free)</option>
              </select>
            </div>

            <div class="form-field form-half">
              <label for="cust-name">Full Name *</label>
              <input type="text" id="cust-name" class="input-box" placeholder="e.g., Mohamed Elaraby" />
              <span id="err-cust-name" class="field-error"></span>
            </div>

            <div class="form-field form-half">
              <label for="cust-phone">Mobile Phone *</label>
              <input type="text" id="cust-phone" class="input-box" placeholder="e.g., 01001234567" />
              <span id="err-cust-phone" class="field-error"></span>
            </div>

            <div class="form-field form-half" id="address-row">
              <label for="cust-address">Delivery Address *</label>
              <input type="text" id="cust-address" class="input-box" placeholder="Street, Building, Area (e.g., Sidi Bishr)" />
              <span id="err-cust-address" class="field-error"></span>
            </div>

            <div class="form-field">
              <label for="promo-input">VIP Promo Code (From Special Offers Page)</label>
              <input type="text" id="promo-input" class="input-box" placeholder="e.g., FLAVOR-10" />
              <button type="button" class="btn btn-dark-outline btn-small" onclick="applyPromoCode()">Apply Code</button>
              <p id="promo-msg" class="info-note"></p>
            </div>

            <button type="button" class="btn btn-primary full-btn" onclick="confirmOnlineOrder()">Confirm Online Order</button>
          </form>
        </div>

        <div id="order-error" class="error-box hidden"></div>
        <div id="order-receipt" class="success-box hidden"></div>
      </div>

      <!-- Menu Cards Grid (Rendered from MySQL & Updated via JSON AJAX) -->
      <div id="menu-cards-container" class="cards-row">
<?php while ($item = $menuResult->fetch_assoc()):
    $cat = $item["category"];
    $label = isset($catLabels[$cat]) ? $catLabels[$cat] : strtoupper($cat);
    $priceInt = (int)round((float)$item["price"]);
    $safeName = htmlspecialchars($item["name"], ENT_QUOTES, "UTF-8");
    $safeDesc = htmlspecialchars($item["description"], ENT_QUOTES, "UTF-8");
    $safeImg  = htmlspecialchars($item["image_path"], ENT_QUOTES, "UTF-8");
?>
        <div class="card card-third dish-card <?php echo htmlspecialchars($cat, ENT_QUOTES, 'UTF-8'); ?>">
          <img src="<?php echo $safeImg; ?>" alt="<?php echo $safeName; ?>" class="dish-img" />
          <span class="cat-label"><?php echo $label; ?></span>
          <span class="price-badge"><?php echo $priceInt; ?> EGP</span>
          <h3><?php echo $safeName; ?></h3>
          <p><?php echo $safeDesc; ?></p>
          <hr class="light-line" />
          <span class="kcal-text"><?php echo (int)$item["calories"]; ?> kcal</span>
          <button type="button" class="btn btn-primary btn-small" onclick="addToBasket('<?php echo addslashes($item["name"]); ?>', <?php echo $priceInt; ?>)">+ Add to Order</button>
        </div>
<?php endwhile; ?>
      </div>

    </div>
  </div>

<?php include "includes/footer.php"; ?>
