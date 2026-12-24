<?php
$pageTitle = "Table Reservation | Flavor Town";
$activePage = "reservation";
include "includes/header.php";
?>

  <!-- =====================================================================
       SECTION 2: SUB-PAGE HEADER BANNER
       ===================================================================== -->
  <div class="page-header">
    <div class="container">
      <span class="badge">DINE-IN EXPERIENCE</span>
      <h1>Reserve a Table</h1>
      <p>Planning to visit us in person? Book your preferred date, time, and seating zone at Gleem Bay.</p>
    </div>
  </div>

  <!-- =====================================================================
       SECTION 3: DINE-IN TABLE BOOKING FORM
       ===================================================================== -->
  <div class="section-box">
    <div class="container">
      <div class="card highlight-border">
        <h2>&#128197; Dine-In Table Booking Details</h2>
<p>Fill out the details below and receive an instant confirmation for your table.</p>        <hr class="light-line" />

        <form id="reservation-form" action="#" method="post" onsubmit="return false;">
          <div class="form-field form-half">
            <label for="res-name">Full Name *</label>
            <input type="text" id="res-name" class="input-box" placeholder="e.g., Mohamed Elaraby" />
            <span id="err-res-name" class="field-error"></span>
          </div>

          <div class="form-field form-half">
            <label for="res-phone">Phone Number *</label>
            <input type="text" id="res-phone" class="input-box" placeholder="e.g., 01001234567" />
            <span id="err-res-phone" class="field-error"></span>
          </div>

          <div class="form-field form-half">
            <label for="res-date">Visit Date *</label>
            <input type="date" id="res-date" class="input-box" />
            <span id="err-res-date" class="field-error"></span>
          </div>

          <div class="form-field form-half">
            <label for="res-time">Preferred Time *</label>
            <input type="time" id="res-time" class="input-box" value="20:00" />
            <span id="err-res-time" class="field-error"></span>
          </div>

          <div class="form-field form-half">
            <label for="res-guests">Number of Guests *</label>
            <input type="number" id="res-guests" class="input-box" min="1" max="50" value="2" />
            <span id="err-res-guests" class="field-error"></span>
          </div>

          <div class="form-field form-half">
            <label for="res-area">Seating Preference</label>
            <select id="res-area" class="input-box">
              <option value="Sea-View Terrace">Sea-View Terrace</option>
              <option value="Main Grill Lounge">Main Grill Lounge</option>
              <option value="Quiet Family Corner">Quiet Family Corner</option>
            </select>
          </div>

          <div class="form-field">
            <label for="res-notes">Special Requests (Optional)</label>
            <textarea id="res-notes" class="input-box" rows="2" cols="40" placeholder="Birthday setup, allergies, high chair..."></textarea>
          </div>

          <button type="button" class="btn btn-primary full-btn" onclick="bookTable()">Confirm Table Reservation</button>
        </form>

        <div id="res-error" class="error-box hidden"></div>
        <div id="res-ticket" class="success-box hidden"></div>
      </div>
    </div>
  </div>

<?php include "includes/footer.php"; ?>
