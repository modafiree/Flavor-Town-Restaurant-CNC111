<?php
if (!isset($pageTitle)) {
    $pageTitle = "Flavor Town";
}
if (!isset($activePage)) {
    $activePage = "";
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
  "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, "UTF-8"); ?></title>
  <link rel="icon" type="image/png" href="images/favicon.png" />
  <link rel="stylesheet" type="text/css" href="style.css" />
</head>
<body>

  <!-- =====================================================================
       SHARED STICKY TOP NAVIGATION BAR
       ===================================================================== -->
  <div id="top-navbar">
    <div class="container">
      <div class="brand-box">
        <a href="index.php" class="brand-title">&#127860; Flavor Town</a>
        <span class="brand-sub">MODERN GRILL &amp; KITCHEN</span>
      </div>
      <div class="nav-links-box">
        <a href="index.php" class="nav-link<?php echo ($activePage === 'home') ? ' active-link' : ''; ?>">Home</a>
        <a href="menu.php" class="nav-link<?php echo ($activePage === 'menu') ? ' active-link' : ''; ?>">Menu &amp; Order</a>
        <a href="build.php" class="nav-link<?php echo ($activePage === 'build') ? ' active-link' : ''; ?>">Build Your Meal</a>
        <a href="offers.php" class="nav-link<?php echo ($activePage === 'offers') ? ' active-link' : ''; ?>">Special Offers</a>
        <a href="reservation.php" class="nav-link<?php echo ($activePage === 'reservation') ? ' active-link' : ''; ?>">Reservations</a>
        <a href="about.php" class="nav-link<?php echo ($activePage === 'about') ? ' active-link' : ''; ?>">About &amp; Chefs</a>
        <a href="contact.php" class="nav-link<?php echo ($activePage === 'contact') ? ' active-link' : ''; ?>">Contact &amp; Reviews</a>
        <a href="admin.php" class="nav-link<?php echo ($activePage === 'admin') ? ' active-link' : ''; ?>">Admin</a>
      </div>
    </div>
  </div>
