<?php
$pageTitle = "Build Your Meal | Flavor Town";
$activePage = "build";
include "includes/header.php";
?>

  <!-- =====================================================================
       SECTION 2: SUB-PAGE HEADER BANNER
       ===================================================================== -->
  <div class="page-header">
    <div class="container">
      <span class="badge">INTERACTIVE MEAL STUDIO</span>
      <h1>Build Your Custom Meal</h1>
      <p>Pick your base, protein, toppings, and sauce to see live price and calories, then order directly to our kitchen.</p>
    </div>
  </div>

  <!-- =====================================================================
       SECTION 3: CUSTOM MEAL BUILDER & LIVE ORDER SUMMARY + CHECKOUT
       ===================================================================== -->
  <div class="section-box">
    <div class="container">
      <!-- Left Card: Customization Options -->
      <div class="card card-two-thirds">
        <h3>1. Choose Your Base</h3>
        <div class="option-item">
          <input type="radio" id="base-rice" name="base" checked="checked" onchange="calculateMeal()" />
          <label for="base-rice">Seasoned Basmati Rice (+45 EGP | 240 kcal)</label>
        </div>
        <div class="option-item">
          <input type="radio" id="base-potato" name="base" onchange="calculateMeal()" />
          <label for="base-potato">Grilled Herb Potatoes (+50 EGP | 210 kcal)</label>
        </div>
        <div class="option-item">
          <input type="radio" id="base-quinoa" name="base" onchange="calculateMeal()" />
          <label for="base-quinoa">Mediterranean Quinoa Salad (+55 EGP | 170 kcal)</label>
        </div>

        <h3>2. Choose Your Grill Protein</h3>
        <div class="option-item">
          <input type="radio" id="prot-chicken" name="protein" checked="checked" onchange="calculateMeal()" />
          <label for="prot-chicken">Charcoal Herb Chicken (+95 EGP | 310 kcal)</label>
        </div>
        <div class="option-item">
          <input type="radio" id="prot-beef" name="protein" onchange="calculateMeal()" />
          <label for="prot-beef">Prime Beef Medallions (+145 EGP | 420 kcal)</label>
        </div>
        <div class="option-item">
          <input type="radio" id="prot-shrimp" name="protein" onchange="calculateMeal()" />
          <label for="prot-shrimp">Grilled Tiger Shrimp (+135 EGP | 260 kcal)</label>
        </div>

        <h3>3. Add Extra Toppings (Optional)</h3>
        <div class="option-item">
          <input type="checkbox" id="top-halloumi" onchange="calculateMeal()" />
          <label for="top-halloumi">Grilled Halloumi (+30 EGP | 140 kcal)</label>
        </div>
        <div class="option-item">
          <input type="checkbox" id="top-mushroom" onchange="calculateMeal()" />
          <label for="top-mushroom">Roasted Mushrooms (+20 EGP | 45 kcal)</label>
        </div>
        <div class="option-item">
          <input type="checkbox" id="top-avocado" onchange="calculateMeal()" />
          <label for="top-avocado">Fresh Avocado Slices (+35 EGP | 120 kcal)</label>
        </div>

        <h3>4. Select Signature Sauce</h3>
        <select id="sauce-select" class="input-box" onchange="calculateMeal()">
          <option value="aioli">Smoky House Aioli (+10 EGP | 80 kcal)</option>
          <option value="butter">Roasted Garlic Lemon Butter (+15 EGP | 95 kcal)</option>
          <option value="tahini">Herb Tahini Drizzle (+10 EGP | 70 kcal)</option>
        </select>
      </div>

      <!-- Right Card: Live Order Summary & Delivery Checkout -->
      <div id="meal-summary-card" class="card card-one-third highlight-border">
        <img src="images/custom_bowl.jpg" alt="Custom Grill Bowl" class="dish-img" />
        <span class="badge">LIVE ORDER SUMMARY</span>
        <h3>Your Custom Bowl</h3>
        <p><b>Base:</b> <span id="sum-base">Seasoned Basmati Rice</span></p>
        <p><b>Protein:</b> <span id="sum-protein">Charcoal Herb Chicken</span></p>
        <p><b>Toppings:</b> <span id="sum-toppings">None</span></p>
        <p><b>Sauce:</b> <span id="sum-sauce">Smoky House Aioli</span></p>
        <hr class="light-line" />
        <p><b>Estimated Calories:</b> <span id="meal-calories">630</span> kcal</p>
        <p class="basket-total-line"><b>Total Price:</b> <span id="meal-price">150</span> EGP</p>

        <button type="button" class="btn btn-primary full-btn" onclick="openCustomCheckout()">Proceed to Checkout</button>

        <!-- Delivery & Contact Details Panel -->
        <div id="custom-checkout-panel" class="hidden">
          <hr class="dashed-line" />
          <h3>Delivery &amp; Contact Details</h3>

          <div class="form-field">
            <label for="custom-order-method">Order Method *</label>
            <select id="custom-order-method" class="input-box" onchange="toggleCustomAddress()">
              <option value="Delivery">Home / Campus Delivery (+25 EGP fee)</option>
              <option value="Takeaway">Takeaway (Pickup from Gleem Bay - Free)</option>
            </select>
          </div>

          <div class="form-field">
            <label for="custom-name">Full Name *</label>
            <input type="text" id="custom-name" class="input-box" placeholder="e.g., Mohamed Elaraby" />
            <span id="err-custom-name" class="field-error"></span>
          </div>

          <div class="form-field">
            <label for="custom-phone">Mobile Phone *</label>
            <input type="text" id="custom-phone" class="input-box" placeholder="e.g., 01001234567" />
            <span id="err-custom-phone" class="field-error"></span>
          </div>

          <div class="form-field" id="custom-address-row">
            <label for="custom-address">Delivery Address *</label>
            <input type="text" id="custom-address" class="input-box" placeholder="Street, Building, Area (e.g., Sidi Bishr)" />
            <span id="err-custom-address" class="field-error"></span>
          </div>

          <div class="form-field">
            <label for="custom-promo-input">VIP Promo Code (Optional)</label>
            <input type="text" id="custom-promo-input" class="input-box" placeholder="e.g., FLAVOR-10" />
            <button type="button" class="btn btn-dark-outline btn-small" onclick="applyCustomPromo()">Apply Code</button>
            <p id="custom-promo-msg" class="info-note"></p>
          </div>

          <button type="button" class="btn btn-primary full-btn" onclick="confirmCustomMeal()">Confirm Custom Meal Order</button>
        </div>

        <div id="custom-meal-error" class="error-box hidden"></div>
        <div id="custom-meal-msg" class="success-box hidden"></div>
      </div>
    </div>
  </div>

<?php include "includes/footer.php"; ?>
