<?php
require_once "db_connect.php";
$pageTitle = "Contact & Reviews | Flavor Town";
$activePage = "contact";
include "includes/header.php";

$reviewsResult = $conn->query("SELECT id, reviewer_name, rating, review_text FROM reviews ORDER BY id DESC");
?>

  <!-- =====================================================================
       SECTION 2: SUB-PAGE HEADER BANNER
       ===================================================================== -->
  <div class="page-header">
    <div class="container">
      <span class="badge">WE'D LOVE TO HEAR FROM YOU</span>
      <h1>Contact &amp; Guest Reviews</h1>
<p>Visit us on the Alexandria Corniche or share your dining feedback with our team and guests.</p>    </div>
  </div>

  <!-- =====================================================================
       SECTION 3: BRANCH INFO, OPENING HOURS & LIVE REVIEW FORM
       ===================================================================== -->
  <div class="section-box">
    <div class="container">
      <!-- Left Card: Branch Info & Opening Hours Table -->
      <div class="card card-half">
        <h2>&#128205; Branch Information</h2>
        <p><b>Address:</b> Gleem Bay Promenade, Corniche Road, Alexandria, Egypt</p>
        <p><b>Phone:</b> +20 100 555 0199</p>
        <p><b>Email:</b> hello@flavortown.eg</p>

        <h3>Weekly Schedule</h3>
        <table class="hours-table">
          <tr>
            <th>Days</th>
            <th>Opening Hours</th>
            <th>Service</th>
          </tr>
          <tr>
            <td>Saturday &ndash; Wednesday</td>
            <td>12:00 PM &ndash; 12:30 AM</td>
            <td>Dine-In, Delivery &amp; Takeaway</td>
          </tr>
          <tr>
            <td>Thursday &amp; Friday</td>
            <td>12:00 PM &ndash; 2:00 AM</td>
            <td>Dine-In, Live Grill &amp; Delivery</td>
          </tr>
        </table>
      </div>

      <!-- Right Card: Live Guest Review Form -->
      <div class="card card-half highlight-border">
        <h2>&#128172; Leave a Live Guest Review</h2>
        <form id="review-form" action="#" method="post" onsubmit="return false;">
          <div class="form-field">
            <label for="rev-name">Your Name *</label>
            <input type="text" id="rev-name" class="input-box" placeholder="Enter your full name" />
            <span id="err-rev-name" class="field-error"></span>
          </div>

          <div class="form-field">
            <label for="rev-rating">Rating</label>
            <select id="rev-rating" class="input-box">
              <option value="5">&#9733;&#9733;&#9733;&#9733;&#9733; (5/5 - Amazing)</option>
              <option value="4">&#9733;&#9733;&#9733;&#9733; (4/5 - Great)</option>
              <option value="3">&#9733;&#9733;&#9733; (3/5 - Good)</option>
              <option value="2">&#9733;&#9733; (2/5 - Fair)</option>
              <option value="1">&#9733; (1/5 - Poor)</option>
            </select>
          </div>

          <div class="form-field">
            <label for="rev-text">Your Review *</label>
            <textarea id="rev-text" class="input-box" rows="3" cols="40" placeholder="Tell us about your favorite dish (5-500 characters)..."></textarea>
            <span id="err-rev-text" class="field-error"></span>
          </div>

          <button type="button" class="btn btn-primary full-btn" onclick="postReview()">Post Review Now</button>
        </form>

        <div id="rev-error" class="error-box hidden"></div>
        <div id="rev-success" class="success-box hidden"></div>
      </div>
    </div>
  </div>

  <!-- =====================================================================
       SECTION 4: RECENT GUEST REVIEWS WALL (Loaded from MySQL)
       ===================================================================== -->
  <div class="section-box warm-bg">
    <div class="container">
      <h2>Recent Guest Reviews</h2>
      <div id="reviews-container" class="cards-row">
<?php while ($rev = $reviewsResult->fetch_assoc()):
    $stars = str_repeat("&#9733;", max(1, min(5, (int)$rev["rating"])));
    $safeReviewer = htmlspecialchars($rev["reviewer_name"], ENT_QUOTES, "UTF-8");
    $safeText     = htmlspecialchars($rev["review_text"], ENT_QUOTES, "UTF-8");
?>
        <div class="card card-third">
          <div class="stars-text"><?php echo $stars; ?></div>
          <p>"<?php echo $safeText; ?>"</p>
          <b>&mdash; <?php echo $safeReviewer; ?></b>
        </div>
<?php endwhile; ?>
      </div>
    </div>
  </div>

<?php include "includes/footer.php"; ?>
