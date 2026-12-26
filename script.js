/* ==========================================================================
   FLAVOR TOWN RESTAURANT - EXTERNAL JAVASCRIPT (script.js)
   Modular Functions, Client-Side RegExp Validation & JSON-Based AJAX:
   - Part 1: Shared RegExp Validation & JSON AJAX Helpers
   - Part 2: Menu Filtering (JSON AJAX) & Online Order Basket (menu.php)
   - Part 3: Live Build Your Meal Calculator & Order Submission (build.php)
   - Part 4: VIP Promo Code Verification via JSON AJAX (offers.php)
   - Part 5: Table Reservation Form with RegExp & JSON AJAX (reservation.php)
   - Part 6: Live Guest Review Poster with RegExp & JSON AJAX (contact.php)
   ========================================================================== */

/* ==========================================================================
   PART 1: REUSABLE REGEXP VALIDATION & JSON AJAX HELPERS
   ========================================================================== */
var REGEX_NAME    = /^[A-Za-z\s'-]{3,50}$/;
var REGEX_PHONE   = /^01[0125][0-9]{8}$/;
var REGEX_ADDRESS = /^[A-Za-z0-9\s,.-]{5,120}$/;
var REGEX_PROMO   = /^FLAVOR-(10|15|20)$/;
var REGEX_DATE    = /^\d{4}-\d{2}-\d{2}$/;
var REGEX_TIME    = /^([01]\d|2[0-3]):[0-5]\d$/;
var REGEX_GUESTS  = /^([1-9]|[1-4][0-9]|50)$/;

function validateField(inputId, errorId, pattern, errorMsg) {
  var inputEl = document.getElementById(inputId);
  var errorEl = document.getElementById(errorId);
  if (!inputEl || !errorEl) {
    return true;
  }
  var value = inputEl.value.trim();
  if (!pattern.test(value)) {
    errorEl.innerHTML = errorMsg;
    inputEl.classList.add("input-invalid");
    return false;
  }
  errorEl.innerHTML = "";
  inputEl.classList.remove("input-invalid");
  return true;
}

function showElement(id) {
  var el = document.getElementById(id);
  if (el) {
    el.classList.remove("hidden");
  }
}

function hideElement(id) {
  var el = document.getElementById(id);
  if (el) {
    el.classList.add("hidden");
  }
}

function escapeHtml(text) {
  var div = document.createElement("div");
  div.appendChild(document.createTextNode(text));
  return div.innerHTML;
}

// Reusable JSON-based AJAX POST helper using XMLHttpRequest
function postJsonAjax(url, payload, onSuccess, onError) {
  var xhr = new XMLHttpRequest();
  xhr.open("POST", url, true);
  xhr.setRequestHeader("Content-Type", "application/json; charset=UTF-8");

  xhr.onreadystatechange = function () {
    if (xhr.readyState === 4) {
      var responseData = null;
      try {
        responseData = JSON.parse(xhr.responseText);
      } catch (e) {
        onError("Server returned an invalid JSON response.");
        return;
      }

      if (xhr.status >= 200 && xhr.status < 300 && responseData && responseData.success) {
        onSuccess(responseData);
      } else {
        var msg = (responseData && responseData.message) ? responseData.message : "Request failed.";
        onError(msg);
      }
    }
  };

  xhr.send(JSON.stringify(payload));
}

// Reusable JSON-based AJAX GET helper using XMLHttpRequest
function getJsonAjax(url, onSuccess, onError) {
  var xhr = new XMLHttpRequest();
  xhr.open("GET", url, true);
  xhr.setRequestHeader("Accept", "application/json");

  xhr.onreadystatechange = function () {
    if (xhr.readyState === 4) {
      var responseData = null;
      try {
        responseData = JSON.parse(xhr.responseText);
      } catch (e) {
        onError("Invalid JSON data received.");
        return;
      }

      if (xhr.status >= 200 && xhr.status < 300 && responseData && responseData.success) {
        onSuccess(responseData);
      } else {
        var msg = (responseData && responseData.message) ? responseData.message : "Could not load data.";
        onError(msg);
      }
    }
  };

  xhr.send();
}


/* ==========================================================================
   PART 2: MENU FILTERING (JSON AJAX) & ONLINE ORDER BASKET (menu.php)
   ========================================================================== */
var basketItems = [];
var subtotalPrice = 0;
var discountRate = 0;
var promoMinimum = 0;
var promoApplied = "";

function formatCategoryBadge(category) {
  var labels = {
    starters: "STARTERS",
    mains: "MAIN COURSES",
    desserts: "DESSERTS",
    drinks: "FRESH DRINKS"
  };
  return labels[category] || category.toUpperCase();
}

// Fetch filtered menu items from api/get_menu.php in JSON format
function filterMenuAjax(category) {
  var buttons = ["all", "starters", "mains", "desserts", "drinks"];
  for (var i = 0; i < buttons.length; i++) {
    var btn = document.getElementById("btn-" + buttons[i]);
    if (btn) {
      btn.className = (buttons[i] === category) ? "filter-btn active-filter" : "filter-btn";
    }
  }

  getJsonAjax(
    "api/get_menu.php?category=" + encodeURIComponent(category),
    function (data) {
      var container = document.getElementById("menu-cards-container");
      if (!container) {
        return;
      }
      var html = "";
      for (var i = 0; i < data.items.length; i++) {
        var item = data.items[i];
        var priceInt = Math.round(item.price);
        var safeName = escapeHtml(item.name);
        var safeDesc = escapeHtml(item.description);
        var safeImg  = escapeHtml(item.image_path);
        var jsName   = item.name.replace(/'/g, "\\'");

        html +=
          '<div class="card card-third dish-card ' + escapeHtml(item.category) + '">' +
            '<img src="' + safeImg + '" alt="' + safeName + '" class="dish-img" />' +
            '<span class="cat-label">' + formatCategoryBadge(item.category) + '</span>' +
            '<span class="price-badge">' + priceInt + ' EGP</span>' +
            '<h3>' + safeName + '</h3>' +
            '<p>' + safeDesc + '</p>' +
            '<hr class="light-line" />' +
            '<span class="kcal-text">' + item.calories + ' kcal</span>' +
            '<button type="button" class="btn btn-primary btn-small" onclick="addToBasket(\'' + jsName + '\', ' + priceInt + ')">+ Add to Order</button>' +
          '</div>';
      }
      container.innerHTML = html;
    },
    function (errMsg) {
      window.alert(errMsg);
    }
  );
}

function addToBasket(dishName, dishPrice) {
  basketItems.push(dishName + " (" + dishPrice + " EGP)");
  subtotalPrice = subtotalPrice + dishPrice;

  hideElement("order-receipt");
  hideElement("order-error");
  updateBasketDisplay();
}

function updateBasketDisplay() {
  var discountAmount = 0;

  if (discountRate > 0) {
    if (subtotalPrice >= promoMinimum) {
      discountAmount = Math.round(subtotalPrice * (discountRate / 100));
      document.getElementById("promo-msg").innerHTML = "Code " + promoApplied + " applied! You saved " + discountAmount + " EGP.";
    } else {
      var missing = promoMinimum - subtotalPrice;
      document.getElementById("promo-msg").innerHTML = "Code " + promoApplied + " needs a " + promoMinimum + " EGP basket. Add " + missing + " EGP more to unlock it.";
    }
  }

  var methodEl = document.getElementById("order-method");
  var method = methodEl ? methodEl.value : "Delivery";
  var deliveryFee = (subtotalPrice > 0 && method === "Delivery") ? 25 : 0;
  var finalTotal = subtotalPrice - discountAmount + deliveryFee;

  document.getElementById("basket-count").innerHTML = basketItems.length;
  document.getElementById("basket-total").innerHTML = finalTotal;

  if (basketItems.length === 0) {
    document.getElementById("basket-list").innerHTML = "None yet. Click '+ Add to Order' on any dish below.";
  } else {
    document.getElementById("basket-list").innerHTML = escapeHtml(basketItems.join(" , "));
  }
}

function openCheckout() {
  if (basketItems.length === 0) {
    window.alert("Your basket is empty! Please add at least one dish first.");
    return;
  }
  showElement("checkout-panel");
  hideElement("order-error");
  updateBasketDisplay();
}

function toggleAddress() {
  var method = document.getElementById("order-method").value;
  if (method === "Takeaway") {
    hideElement("address-row");
  } else {
    showElement("address-row");
  }
  updateBasketDisplay();
}

// Validate promo code against MySQL via JSON AJAX
function applyPromoCode() {
  var code = document.getElementById("promo-input").value.trim().toUpperCase();
  if (!REGEX_PROMO.test(code)) {
    discountRate = 0;
    promoMinimum = 0;
    promoApplied = "";
    document.getElementById("promo-msg").innerHTML = "Invalid format. Enter FLAVOR-10, FLAVOR-15, or FLAVOR-20.";
    updateBasketDisplay();
    return;
  }

  postJsonAjax(
    "api/check_promo.php",
    { code: code, subtotal: subtotalPrice },
    function (data) {
      discountRate = data.discount_percent;
      promoMinimum = data.min_order;
      promoApplied = data.code;
      document.getElementById("promo-msg").innerHTML = escapeHtml(data.message);
      updateBasketDisplay();
    },
    function (errMsg) {
      discountRate = 0;
      promoMinimum = 0;
      promoApplied = "";
      document.getElementById("promo-msg").innerHTML = escapeHtml(errMsg);
      updateBasketDisplay();
    }
  );
}

// Validate customer details with RegExp & submit online order via JSON AJAX
function confirmOnlineOrder() {
  hideElement("order-error");

  var method = document.getElementById("order-method").value;
  var nameOk = validateField("cust-name", "err-cust-name", REGEX_NAME, "Enter a valid name (3-50 English letters).");
  var phoneOk = validateField("cust-phone", "err-cust-phone", REGEX_PHONE, "Enter a valid 11-digit Egyptian mobile (e.g., 01001234567).");
  var addrOk = true;

  if (method === "Delivery") {
    addrOk = validateField("cust-address", "err-cust-address", REGEX_ADDRESS, "Enter a valid delivery address (at least 5 characters).");
  }

  if (!nameOk || !phoneOk || !addrOk) {
    return;
  }

  var payload = {
    order_type: "Online Menu",
    order_method: method,
    customer_name: document.getElementById("cust-name").value.trim(),
    customer_phone: document.getElementById("cust-phone").value.trim(),
    delivery_address: document.getElementById("cust-address").value.trim(),
    items_summary: basketItems.join(", "),
    promo_code: (promoApplied !== "" && subtotalPrice >= promoMinimum) ? promoApplied : "",
    total_price: parseFloat(document.getElementById("basket-total").innerHTML)
  };

  postJsonAjax(
    "api/place_order.php",
    payload,
    function (data) {
      var receiptBox = document.getElementById("order-receipt");
      receiptBox.innerHTML =
"Order Confirmed! Reference: <b>" + escapeHtml(data.order_ref) + "</b><br />" +
        "Customer: " + data.customer_name + " (" + data.customer_phone + ") | " + data.order_method + ": " + data.delivery_address + "<br />" +
        "Items: " + data.items_summary + "<br />" +
        "Total Paid: <b>" + data.total_price + " EGP</b>";

      showElement("order-receipt");
      hideElement("checkout-panel");
    },
    function (errMsg) {
      var errBox = document.getElementById("order-error");
      errBox.innerHTML = escapeHtml(errMsg);
      showElement("order-error");
    }
  );
}

function clearBasket() {
  basketItems = [];
  subtotalPrice = 0;
  discountRate = 0;
  promoMinimum = 0;
  promoApplied = "";
  document.getElementById("promo-input").value = "";
  document.getElementById("promo-msg").innerHTML = "";
  hideElement("checkout-panel");
  hideElement("order-receipt");
  hideElement("order-error");
  updateBasketDisplay();
}


/* ==========================================================================
   PART 3: LIVE BUILD YOUR MEAL CALCULATOR & ORDER SUBMISSION (build.php)
   ========================================================================== */
var customDiscountRate = 0;
var customPromoMinimum = 0;
var customPromoApplied = "";
var customSubtotal = 0;

function calculateMeal() {
  var price = 0;
  var calories = 0;

  if (document.getElementById("base-rice").checked) {
    document.getElementById("sum-base").innerHTML = "Seasoned Basmati Rice";
    price += 45;
    calories += 240;
  } else if (document.getElementById("base-potato").checked) {
    document.getElementById("sum-base").innerHTML = "Grilled Herb Potatoes";
    price += 50;
    calories += 210;
  } else {
    document.getElementById("sum-base").innerHTML = "Mediterranean Quinoa Salad";
    price += 55;
    calories += 170;
  }

  if (document.getElementById("prot-chicken").checked) {
    document.getElementById("sum-protein").innerHTML = "Charcoal Herb Chicken";
    price += 95;
    calories += 310;
  } else if (document.getElementById("prot-beef").checked) {
    document.getElementById("sum-protein").innerHTML = "Prime Beef Medallions";
    price += 145;
    calories += 420;
  } else {
    document.getElementById("sum-protein").innerHTML = "Grilled Tiger Shrimp";
    price += 135;
    calories += 260;
  }

  var toppingsList = [];
  if (document.getElementById("top-halloumi").checked) {
    toppingsList.push("Grilled Halloumi");
    price += 30;
    calories += 140;
  }
  if (document.getElementById("top-mushroom").checked) {
    toppingsList.push("Roasted Mushrooms");
    price += 20;
    calories += 45;
  }
  if (document.getElementById("top-avocado").checked) {
    toppingsList.push("Fresh Avocado");
    price += 35;
    calories += 120;
  }

  document.getElementById("sum-toppings").innerHTML = (toppingsList.length === 0) ? "None" : toppingsList.join(", ");

  var sauce = document.getElementById("sauce-select").value;
  if (sauce === "aioli") {
    document.getElementById("sum-sauce").innerHTML = "Smoky House Aioli";
    price += 10;
    calories += 80;
  } else if (sauce === "butter") {
    document.getElementById("sum-sauce").innerHTML = "Roasted Garlic Lemon Butter";
    price += 15;
    calories += 95;
  } else {
    document.getElementById("sum-sauce").innerHTML = "Herb Tahini Drizzle";
    price += 10;
    calories += 70;
  }

  customSubtotal = price;

  var discountAmount = 0;
  if (customDiscountRate > 0) {
    if (price >= customPromoMinimum) {
      discountAmount = Math.round(price * (customDiscountRate / 100));
      document.getElementById("custom-promo-msg").innerHTML = "Code " + customPromoApplied + " applied! You saved " + discountAmount + " EGP.";
    } else {
      var missing = customPromoMinimum - price;
      document.getElementById("custom-promo-msg").innerHTML = "Code " + customPromoApplied + " needs a " + customPromoMinimum + " EGP meal. Add " + missing + " EGP more.";
    }
  }

  var deliveryFee = 0;
  var checkoutPanel = document.getElementById("custom-checkout-panel");
  if (checkoutPanel && !checkoutPanel.classList.contains("hidden")) {
    if (document.getElementById("custom-order-method").value === "Delivery") {
      deliveryFee = 25;
    }
  }

  document.getElementById("meal-price").innerHTML = price - discountAmount + deliveryFee;
  document.getElementById("meal-calories").innerHTML = calories;
}

function openCustomCheckout() {
  showElement("custom-checkout-panel");
  hideElement("custom-meal-msg");
  hideElement("custom-meal-error");
  calculateMeal();
}

function toggleCustomAddress() {
  var method = document.getElementById("custom-order-method").value;
  if (method === "Takeaway") {
    hideElement("custom-address-row");
  } else {
    showElement("custom-address-row");
  }
  calculateMeal();
}

function applyCustomPromo() {
  var code = document.getElementById("custom-promo-input").value.trim().toUpperCase();
  calculateMeal();
  var baseSubtotal = customSubtotal;

  if (!REGEX_PROMO.test(code)) {
    customDiscountRate = 0;
    customPromoMinimum = 0;
    customPromoApplied = "";
    document.getElementById("custom-promo-msg").innerHTML = "Invalid format. Enter FLAVOR-10, FLAVOR-15, or FLAVOR-20.";
    calculateMeal();
    return;
  }

  postJsonAjax(
    "api/check_promo.php",
    { code: code, subtotal: baseSubtotal },
    function (data) {
      customDiscountRate = data.discount_percent;
      customPromoMinimum = data.min_order;
      customPromoApplied = data.code;
      document.getElementById("custom-promo-msg").innerHTML = escapeHtml(data.message);
      calculateMeal();
    },
    function (errMsg) {
      customDiscountRate = 0;
      customPromoMinimum = 0;
      customPromoApplied = "";
      document.getElementById("custom-promo-msg").innerHTML = escapeHtml(errMsg);
      calculateMeal();
    }
  );
}

function confirmCustomMeal() {
  hideElement("custom-meal-error");

  var method = document.getElementById("custom-order-method").value;
  var nameOk = validateField("custom-name", "err-custom-name", REGEX_NAME, "Enter a valid name (3-50 English letters).");
  var phoneOk = validateField("custom-phone", "err-custom-phone", REGEX_PHONE, "Enter a valid 11-digit Egyptian mobile (e.g., 01001234567).");
  var addrOk = true;

  if (method === "Delivery") {
    addrOk = validateField("custom-address", "err-custom-address", REGEX_ADDRESS, "Enter a valid delivery address (at least 5 characters).");
  }

  if (!nameOk || !phoneOk || !addrOk) {
    return;
  }

  var base = document.getElementById("sum-base").innerHTML;
  var protein = document.getElementById("sum-protein").innerHTML;
  var toppings = document.getElementById("sum-toppings").innerHTML;
  var sauce = document.getElementById("sum-sauce").innerHTML;
  var bowlSummary = "Custom Bowl: " + base + " + " + protein + " (" + toppings + ", " + sauce + ")";

  var payload = {
    order_type: "Custom Bowl",
    order_method: method,
    customer_name: document.getElementById("custom-name").value.trim(),
    customer_phone: document.getElementById("custom-phone").value.trim(),
    delivery_address: document.getElementById("custom-address").value.trim(),
    items_summary: bowlSummary,
    promo_code: customPromoApplied,
    total_price: parseFloat(document.getElementById("meal-price").innerHTML)
  };

  postJsonAjax(
    "api/place_order.php",
    payload,
    function (data) {
      var msgBox = document.getElementById("custom-meal-msg");
      msgBox.innerHTML =
"Custom Meal Order Confirmed! Reference: <b>" + escapeHtml(data.order_ref) + "</b><br />" +     
   "Customer: " + data.customer_name + " (" + data.customer_phone + ") | " + data.delivery_address + "<br />" +
        "Bowl: " + data.items_summary + "<br />" +
        "Total Paid: <b>" + data.total_price + " EGP</b>";

      showElement("custom-meal-msg");
      hideElement("custom-checkout-panel");
    },
    function (errMsg) {
      var errBox = document.getElementById("custom-meal-error");
      errBox.innerHTML = escapeHtml(errMsg);
      showElement("custom-meal-error");
    }
  );
}


/* ==========================================================================
   PART 4: VIP PROMO CODE VERIFICATION VIA JSON AJAX (offers.php)
   ========================================================================== */
function generatePromo() {
  var tier = document.getElementById("order-size").value;
  var selectedCode = "FLAVOR-10";
  if (tier === "700") {
    selectedCode = "FLAVOR-20";
  } else if (tier === "400") {
    selectedCode = "FLAVOR-15";
  }

  postJsonAjax(
    "api/check_promo.php",
    { code: selectedCode, subtotal: parseFloat(tier) },
    function (data) {
      document.getElementById("vip-code").innerHTML = escapeHtml(data.code);
      document.getElementById("vip-desc").innerHTML = "<b>" + data.discount_percent + "% OFF ORDERS OF " + Math.round(data.min_order) + " EGP OR MORE</b>";
    },
    function (errMsg) {
      document.getElementById("vip-desc").innerHTML = escapeHtml(errMsg);
    }
  );
}


/* ==========================================================================
   PART 5: TABLE RESERVATION FORM WITH REGEXP & JSON AJAX (reservation.php)
   ========================================================================== */
function bookTable() {
  hideElement("res-error");
  hideElement("res-ticket");

  var nameOk   = validateField("res-name", "err-res-name", REGEX_NAME, "Enter a valid full name (3-50 English letters).");
  var phoneOk  = validateField("res-phone", "err-res-phone", REGEX_PHONE, "Enter a valid 11-digit Egyptian mobile (e.g., 01001234567).");
  var dateOk   = validateField("res-date", "err-res-date", REGEX_DATE, "Please select a valid reservation date.");
  if (dateOk) {
    var dateInputEl = document.getElementById("res-date");
    var dateErrorEl = document.getElementById("err-res-date");
    var now = new Date();
    var todayStr = now.getFullYear() + "-" +
      ("0" + (now.getMonth() + 1)).slice(-2) + "-" +
      ("0" + now.getDate()).slice(-2);
    if (dateInputEl.value < todayStr) {
      dateErrorEl.innerHTML = "Visit date cannot be in the past.";
      dateInputEl.classList.add("input-invalid");
      dateOk = false;
    }
  }
  var timeOk   = validateField("res-time", "err-res-time", REGEX_TIME, "Please select a valid arrival time.");
  var guestsOk = validateField("res-guests", "err-res-guests", REGEX_GUESTS, "Guests count must be between 1 and 50.");

  if (!nameOk || !phoneOk || !dateOk || !timeOk || !guestsOk) {
    return;
  }

  var payload = {
    guest_name: document.getElementById("res-name").value.trim(),
    guest_phone: document.getElementById("res-phone").value.trim(),
    visit_date: document.getElementById("res-date").value,
    visit_time: document.getElementById("res-time").value,
    guests_count: parseInt(document.getElementById("res-guests").value, 10),
    seating_area: document.getElementById("res-area").value,
    special_notes: document.getElementById("res-notes").value.trim()
  };

  postJsonAjax(
    "api/book_table.php",
    payload,
    function (data) {
      var ticket = document.getElementById("res-ticket");
      ticket.innerHTML =
"Table Reserved! Booking Ref: <b>" + escapeHtml(data.booking_ref) + "</b><br />" +
        "Guest: " + data.guest_name + " (" + data.guests_count + " Guests) in " + data.seating_area +
        " on " + escapeHtml(data.visit_date) + " at " + escapeHtml(data.visit_time) + ".";
      showElement("res-ticket");
    },
    function (errMsg) {
      var errBox = document.getElementById("res-error");
      errBox.innerHTML = escapeHtml(errMsg);
      showElement("res-error");
    }
  );
}


/* ==========================================================================
   PART 6: LIVE GUEST REVIEW POSTER WITH REGEXP & JSON AJAX (contact.php)
   ========================================================================== */
function postReview() {
  hideElement("rev-error");
  hideElement("rev-success");

  var nameOk = validateField("rev-name", "err-rev-name", REGEX_NAME, "Enter a valid name (3-50 English letters).");
  var reviewText = document.getElementById("rev-text").value.trim();
  var textErrorEl = document.getElementById("err-rev-text");
  var textInputEl = document.getElementById("rev-text");
  var textOk = (reviewText.length >= 5 && reviewText.length <= 500);

  if (!textOk) {
    textErrorEl.innerHTML = "Review must be between 5 and 500 characters.";
    textInputEl.classList.add("input-invalid");
  } else {
    textErrorEl.innerHTML = "";
    textInputEl.classList.remove("input-invalid");
  }

  if (!nameOk || !textOk) {
    return;
  }

  var payload = {
    reviewer_name: document.getElementById("rev-name").value.trim(),
    rating: parseInt(document.getElementById("rev-rating").value, 10),
    review_text: reviewText
  };

  postJsonAjax(
    "api/add_review.php",
    payload,
    function (data) {
      var stars = "";
      for (var i = 0; i < data.review.rating; i++) {
        stars += "&#9733;";
      }

      var newCard =
        '<div class="card card-third">' +
          '<div class="stars-text">' + stars + '</div>' +
          '<p>"' + data.review.review_text + '"</p>' +
          '<b>&mdash; ' + data.review.reviewer_name + '</b>' +
        '</div>';

      var container = document.getElementById("reviews-container");
      container.innerHTML = newCard + container.innerHTML;

      document.getElementById("rev-name").value = "";
      document.getElementById("rev-text").value = "";

      var successBox = document.getElementById("rev-success");
successBox.innerHTML = "Thank you! Your review has been posted to our guest wall.";      showElement("rev-success");
    },
    function (errMsg) {
      var errBox = document.getElementById("rev-error");
      errBox.innerHTML = escapeHtml(errMsg);
      showElement("rev-error");
    }
  );
}
