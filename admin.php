<?php
session_start();
require_once "db_connect.php";

$loginError = "";
$adminNotice = "";
$adminError = "";

// Handle Logout
if (isset($_GET["logout"])) {
    session_unset();
    session_destroy();
    header("Location: admin.php");
    exit;
}

// Handle Admin Login
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action"]) && $_POST["action"] === "login") {
    $username = isset($_POST["username"]) ? trim($_POST["username"]) : "";
    $password = isset($_POST["password"]) ? $_POST["password"] : "";

    if (!preg_match("/^[A-Za-z0-9_]{3,30}$/", $username)) {
        $loginError = "Invalid username format.";
    } else {
        $stmt = $conn->prepare("SELECT id, username, password_hash FROM admin_users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($user = $res->fetch_assoc()) {
            if (password_verify($password, $user["password_hash"])) {
                $_SESSION["admin_logged_in"] = true;
                $_SESSION["admin_user"] = $user["username"];
                header("Location: admin.php");
                exit;
            }
        }
        $loginError = "Invalid username or password. Default credentials: admin / flavor2026";
        $stmt->close();
    }
}

$isLoggedIn = isset($_SESSION["admin_logged_in"]) && $_SESSION["admin_logged_in"] === true;

// Handle Authenticated Admin Actions (Add Dish, Delete Dish, Update Order, Update Reservation, Delete Review)
if ($isLoggedIn && $_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action"])) {
    $act = $_POST["action"];

    if ($act === "add_dish") {
        $dishName = isset($_POST["dish_name"]) ? trim($_POST["dish_name"]) : "";
        $dishCat  = isset($_POST["dish_category"]) ? trim($_POST["dish_category"]) : "";
        $dishPrice = isset($_POST["dish_price"]) ? (float)$_POST["dish_price"] : 0;
        $dishKcal  = isset($_POST["dish_calories"]) ? (int)$_POST["dish_calories"] : 0;
        $dishImg   = isset($_POST["dish_image"]) ? trim($_POST["dish_image"]) : "images/ribeye.jpg";
        $dishDesc  = isset($_POST["dish_description"]) ? trim($_POST["dish_description"]) : "";

        $allowedCats = array("starters", "mains", "desserts", "drinks");
        if (!preg_match("/^[A-Za-z0-9\s&'-]{3,80}$/", $dishName)) {
            $adminError = "Dish name must be 3-80 valid characters.";
        } elseif (!in_array($dishCat, $allowedCats, true)) {
            $adminError = "Invalid category selected.";
        } elseif ($dishPrice <= 0 || $dishKcal <= 0) {
            $adminError = "Price and calories must be positive numbers.";
        } elseif (strlen($dishDesc) < 5) {
            $adminError = "Please enter a valid dish description.";
        } else {
            $stmt = $conn->prepare("INSERT INTO menu_items (name, category, price, calories, description, image_path) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssdiss", $dishName, $dishCat, $dishPrice, $dishKcal, $dishDesc, $dishImg);
            if ($stmt->execute()) {
                $adminNotice = "New dish added to menu database!";
            }
            $stmt->close();
        }
    } elseif ($act === "delete_dish") {
        $dishId = isset($_POST["dish_id"]) ? (int)$_POST["dish_id"] : 0;
        if ($dishId > 0) {
            $stmt = $conn->prepare("DELETE FROM menu_items WHERE id = ?");
            $stmt->bind_param("i", $dishId);
            $stmt->execute();
            $stmt->close();
            $adminNotice = "Dish removed from menu.";
        }
    } elseif ($act === "update_order") {
        $orderId = isset($_POST["order_id"]) ? (int)$_POST["order_id"] : 0;
        $status  = isset($_POST["order_status"]) ? trim($_POST["order_status"]) : "";
        if ($orderId > 0 && in_array($status, array("Pending", "Preparing", "Delivered"), true)) {
            $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
            $stmt->bind_param("si", $status, $orderId);
            $stmt->execute();
            $stmt->close();
            $adminNotice = "Order status updated to " . $status . ".";
        }
    } elseif ($act === "update_reservation") {
        $resId  = isset($_POST["res_id"]) ? (int)$_POST["res_id"] : 0;
        $status = isset($_POST["res_status"]) ? trim($_POST["res_status"]) : "";
        if ($resId > 0 && in_array($status, array("Confirmed", "Completed", "Cancelled"), true)) {
            $stmt = $conn->prepare("UPDATE reservations SET status = ? WHERE id = ?");
            $stmt->bind_param("si", $status, $resId);
            $stmt->execute();
            $stmt->close();
            $adminNotice = "Reservation status updated to " . $status . ".";
        }
    } elseif ($act === "delete_review") {
        $revId = isset($_POST["rev_id"]) ? (int)$_POST["rev_id"] : 0;
        if ($revId > 0) {
            $stmt = $conn->prepare("DELETE FROM reviews WHERE id = ?");
            $stmt->bind_param("i", $revId);
            $stmt->execute();
            $stmt->close();
            $adminNotice = "Guest review deleted.";
        }
    }
}

$pageTitle = "Admin Dashboard | Flavor Town";
$activePage = "admin";
include "includes/header.php";
?>

  <!-- =====================================================================
       SUB-PAGE HEADER BANNER
       ===================================================================== -->
  <div class="page-header">
    <div class="container">
      <span class="badge">RESTAURANT MANAGEMENT</span>
      <h1>Flavor Town Admin Portal</h1>
      <p>Manage live menu dishes, customer orders, table reservations, and guest reviews in MySQL.</p>
    </div>
  </div>

  <div class="section-box">
    <div class="container">

<?php if (!$isLoggedIn): ?>
      <!-- Admin Login Form -->
      <div class="card card-half highlight-border">
        <h2>&#128274; Staff Login</h2>
        <p>Sign in to manage restaurant operations (Demo Login: <b>admin</b> / <b>flavor2026</b>).</p>
        <hr class="light-line" />

        <form action="admin.php" method="post">
          <input type="hidden" name="action" value="login" />
          <div class="form-field">
            <label for="admin-user">Username *</label>
            <input type="text" id="admin-user" name="username" class="input-box" value="admin" />
          </div>

          <div class="form-field">
            <label for="admin-pass">Password *</label>
            <input type="password" id="admin-pass" name="password" class="input-box" value="flavor2026" />
          </div>

          <button type="submit" class="btn btn-primary full-btn">Sign In to Dashboard</button>
        </form>

<?php if ($loginError !== ""): ?>
        <div class="error-box"><?php echo htmlspecialchars($loginError, ENT_QUOTES, "UTF-8"); ?></div>
<?php endif; ?>
      </div>

<?php else:
    // Fetch Dashboard KPI Statistics
    $ordersCount = (int)$conn->query("SELECT COUNT(*) AS c FROM orders")->fetch_assoc()["c"];
    $revenueSum  = (float)$conn->query("SELECT COALESCE(SUM(total_price), 0) AS s FROM orders")->fetch_assoc()["s"];
    $resCount    = (int)$conn->query("SELECT COUNT(*) AS c FROM reservations")->fetch_assoc()["c"];
    $revCount    = (int)$conn->query("SELECT COUNT(*) AS c FROM reviews")->fetch_assoc()["c"];

    $ordersList = $conn->query("SELECT * FROM orders ORDER BY id DESC");
    $resList    = $conn->query("SELECT * FROM reservations ORDER BY id DESC");
    $menuList   = $conn->query("SELECT * FROM menu_items ORDER BY id ASC");
    $revList    = $conn->query("SELECT * FROM reviews ORDER BY id DESC");
?>

      <div class="card">
        <h3>Welcome, <?php echo htmlspecialchars($_SESSION["admin_user"], ENT_QUOTES, "UTF-8"); ?>!</h3>
        <p>Live MySQL Database Overview &mdash; <a href="admin.php?logout=1" class="text-link">Logout &rarr;</a></p>

        <div class="kpi-card">
          <h2><?php echo $ordersCount; ?></h2>
          <span>Total Orders</span>
        </div>
        <div class="kpi-card">
          <h2><?php echo number_format($revenueSum, 0); ?> EGP</h2>
          <span>Total Revenue</span>
        </div>
        <div class="kpi-card">
          <h2><?php echo $resCount; ?></h2>
          <span>Table Reservations</span>
        </div>
        <div class="kpi-card">
          <h2><?php echo $revCount; ?></h2>
          <span>Guest Reviews</span>
        </div>

<?php if ($adminNotice !== ""): ?>
        <div class="success-box"><?php echo htmlspecialchars($adminNotice, ENT_QUOTES, "UTF-8"); ?></div>
<?php endif; ?>
<?php if ($adminError !== ""): ?>
        <div class="error-box"><?php echo htmlspecialchars($adminError, ENT_QUOTES, "UTF-8"); ?></div>
<?php endif; ?>
      </div>

      <!-- 1. Customer Orders Table -->
      <div class="card">
        <h2>&#128722; Online &amp; Custom Orders</h2>
        <table class="admin-table">
          <tr>
            <th>Ref</th>
            <th>Customer</th>
            <th>Method &amp; Address</th>
            <th>Items</th>
            <th>Total</th>
            <th>Status</th>
            <th>Update</th>
          </tr>
<?php if ($ordersList->num_rows === 0): ?>
          <tr>
            <td colspan="7">No orders placed yet. Place an order on the Menu or Build Your Meal page!</td>
          </tr>
<?php else: while ($o = $ordersList->fetch_assoc()):
    $stClass = "status-" . strtolower($o["status"]);
?>
          <tr>
            <td><b><?php echo htmlspecialchars($o["order_ref"], ENT_QUOTES, "UTF-8"); ?></b></td>
            <td><?php echo htmlspecialchars($o["customer_name"], ENT_QUOTES, "UTF-8"); ?><br /><small><?php echo htmlspecialchars($o["customer_phone"], ENT_QUOTES, "UTF-8"); ?></small></td>
            <td><?php echo htmlspecialchars($o["order_method"], ENT_QUOTES, "UTF-8"); ?>: <?php echo htmlspecialchars($o["delivery_address"], ENT_QUOTES, "UTF-8"); ?></td>
            <td><?php echo htmlspecialchars($o["items_summary"], ENT_QUOTES, "UTF-8"); ?></td>
            <td><b><?php echo number_format((float)$o["total_price"], 0); ?> EGP</b></td>
            <td><span class="status-pill <?php echo htmlspecialchars($stClass, ENT_QUOTES, "UTF-8"); ?>"><?php echo htmlspecialchars($o["status"], ENT_QUOTES, "UTF-8"); ?></span></td>
            <td>
              <form action="admin.php" method="post" class="inline-form">
                <input type="hidden" name="action" value="update_order" />
                <input type="hidden" name="order_id" value="<?php echo (int)$o["id"]; ?>" />
                <select name="order_status" class="select-mini">
                  <option value="Pending"<?php echo ($o["status"] === "Pending") ? ' selected="selected"' : ''; ?>>Pending</option>
                  <option value="Preparing"<?php echo ($o["status"] === "Preparing") ? ' selected="selected"' : ''; ?>>Preparing</option>
                  <option value="Delivered"<?php echo ($o["status"] === "Delivered") ? ' selected="selected"' : ''; ?>>Delivered</option>
                </select>
                <button type="submit" class="btn btn-primary btn-small">Save</button>
              </form>
            </td>
          </tr>
<?php endwhile; endif; ?>
        </table>
      </div>

      <!-- 2. Table Reservations Table -->
      <div class="card">
        <h2>&#128197; Dine-In Table Reservations</h2>
        <table class="admin-table">
          <tr>
            <th>Booking Ref</th>
            <th>Guest</th>
            <th>Date &amp; Time</th>
            <th>Guests</th>
            <th>Seating Area</th>
            <th>Status</th>
            <th>Update</th>
          </tr>
<?php if ($resList->num_rows === 0): ?>
          <tr>
            <td colspan="7">No table reservations yet.</td>
          </tr>
<?php else: while ($r = $resList->fetch_assoc()):
    $rClass = "status-" . strtolower($r["status"]);
?>
          <tr>
            <td><b><?php echo htmlspecialchars($r["booking_ref"], ENT_QUOTES, "UTF-8"); ?></b></td>
            <td><?php echo htmlspecialchars($r["guest_name"], ENT_QUOTES, "UTF-8"); ?><br /><small><?php echo htmlspecialchars($r["guest_phone"], ENT_QUOTES, "UTF-8"); ?></small></td>
            <td><?php echo htmlspecialchars($r["visit_date"], ENT_QUOTES, "UTF-8"); ?> at <?php echo htmlspecialchars($r["visit_time"], ENT_QUOTES, "UTF-8"); ?></td>
            <td><?php echo (int)$r["guests_count"]; ?></td>
            <td><?php echo htmlspecialchars($r["seating_area"], ENT_QUOTES, "UTF-8"); ?></td>
            <td><span class="status-pill <?php echo htmlspecialchars($rClass, ENT_QUOTES, "UTF-8"); ?>"><?php echo htmlspecialchars($r["status"], ENT_QUOTES, "UTF-8"); ?></span></td>
            <td>
              <form action="admin.php" method="post" class="inline-form">
                <input type="hidden" name="action" value="update_reservation" />
                <input type="hidden" name="res_id" value="<?php echo (int)$r["id"]; ?>" />
                <select name="res_status" class="select-mini">
                  <option value="Confirmed"<?php echo ($r["status"] === "Confirmed") ? ' selected="selected"' : ''; ?>>Confirmed</option>
                  <option value="Completed"<?php echo ($r["status"] === "Completed") ? ' selected="selected"' : ''; ?>>Completed</option>
                  <option value="Cancelled"<?php echo ($r["status"] === "Cancelled") ? ' selected="selected"' : ''; ?>>Cancelled</option>
                </select>
                <button type="submit" class="btn btn-primary btn-small">Save</button>
              </form>
            </td>
          </tr>
<?php endwhile; endif; ?>
        </table>
      </div>

      <!-- 3. Menu Management (Add & Delete Dishes) -->
      <div class="card highlight-border">
        <h2>&#127860; Manage Menu Items</h2>
        <form action="admin.php" method="post">
          <input type="hidden" name="action" value="add_dish" />
          <div class="form-field form-half">
            <label for="dish-name">Dish Name *</label>
            <input type="text" id="dish-name" name="dish_name" class="input-box" placeholder="e.g., Charcoal Lamb Chops" />
          </div>
          <div class="form-field form-half">
            <label for="dish-cat">Category *</label>
            <select id="dish-cat" name="dish_category" class="input-box">
              <option value="starters">Starters</option>
              <option value="mains">Main Courses</option>
              <option value="desserts">Desserts</option>
              <option value="drinks">Fresh Drinks</option>
            </select>
          </div>
          <div class="form-field form-half">
            <label for="dish-price">Price (EGP) *</label>
            <input type="number" id="dish-price" name="dish_price" class="input-box" min="1" placeholder="e.g., 280" />
          </div>
          <div class="form-field form-half">
            <label for="dish-kcal">Calories (kcal) *</label>
            <input type="number" id="dish-kcal" name="dish_calories" class="input-box" min="1" placeholder="e.g., 620" />
          </div>
          <div class="form-field form-half">
            <label for="dish-img">Dish Image</label>
            <select id="dish-img" name="dish_image" class="input-box">
              <option value="images/ribeye.jpg">Ribeye Steak Photo</option>
              <option value="images/burger.jpg">Smash Burger Photo</option>
              <option value="images/chicken.jpg">Herb Chicken Photo</option>
              <option value="images/pasta.jpg">Shrimp Pasta Photo</option>
              <option value="images/halloumi.jpg">Halloumi Bites Photo</option>
              <option value="images/cheesecake.jpg">Cheesecake Photo</option>
              <option value="images/mango_cooler.jpg">Mango Cooler Photo</option>
            </select>
          </div>
          <div class="form-field form-half">
            <label for="dish-desc">Description *</label>
            <input type="text" id="dish-desc" name="dish_description" class="input-box" placeholder="Short appetizing description..." />
          </div>
          <button type="submit" class="btn btn-primary">+ Add Dish to Menu</button>
        </form>

        <table class="admin-table">
          <tr>
            <th>ID</th>
            <th>Dish Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Calories</th>
            <th>Action</th>
          </tr>
<?php while ($m = $menuList->fetch_assoc()): ?>
          <tr>
            <td><?php echo (int)$m["id"]; ?></td>
            <td><b><?php echo htmlspecialchars($m["name"], ENT_QUOTES, "UTF-8"); ?></b></td>
            <td><?php echo htmlspecialchars(strtoupper($m["category"]), ENT_QUOTES, "UTF-8"); ?></td>
            <td><?php echo number_format((float)$m["price"], 0); ?> EGP</td>
            <td><?php echo (int)$m["calories"]; ?> kcal</td>
            <td>
              <form action="admin.php" method="post" class="inline-form">
                <input type="hidden" name="action" value="delete_dish" />
                <input type="hidden" name="dish_id" value="<?php echo (int)$m["id"]; ?>" />
                <button type="submit" class="btn btn-dark-outline btn-small">Delete</button>
              </form>
            </td>
          </tr>
<?php endwhile; ?>
        </table>
      </div>

      <!-- 4. Guest Reviews Moderation -->
      <div class="card">
        <h2>&#128172; Moderate Guest Reviews</h2>
        <table class="admin-table">
          <tr>
            <th>Guest</th>
            <th>Rating</th>
            <th>Review</th>
            <th>Action</th>
          </tr>
<?php while ($rv = $revList->fetch_assoc()): ?>
          <tr>
            <td><b><?php echo htmlspecialchars($rv["reviewer_name"], ENT_QUOTES, "UTF-8"); ?></b></td>
            <td><?php echo (int)$rv["rating"]; ?> / 5</td>
            <td><?php echo htmlspecialchars($rv["review_text"], ENT_QUOTES, "UTF-8"); ?></td>
            <td>
              <form action="admin.php" method="post" class="inline-form">
                <input type="hidden" name="action" value="delete_review" />
                <input type="hidden" name="rev_id" value="<?php echo (int)$rv["id"]; ?>" />
                <button type="submit" class="btn btn-dark-outline btn-small">Delete</button>
              </form>
            </td>
          </tr>
<?php endwhile; ?>
        </table>
      </div>

<?php endif; ?>

    </div>
  </div>

<?php include "includes/footer.php"; ?>
