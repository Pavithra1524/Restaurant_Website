<?php
session_start();
include("connect.php");

// Check if user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

// Get user details from database
$email = $_SESSION['email'];
$sql = "SELECT * FROM users WHERE email='$email'";
$result = $conn->query($sql);
$user = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Account</title>
  <link rel="stylesheet" href="assets/css/styles.css" />
</head>
<body>
  <main class="container market single">
    <aside class="sidebar">
      <div class="logo">
        <img class="logo-img" src="images/foodielogo.png" alt="Foodie Hunter logo" />
        <div class="logo-text">Harvest Soul</div>
      </div>
      <nav class="side-nav">
        <a href="indexx.php" class="side-link">Home</a>
        <a href="services.html" class="side-link">Services</a>
        <a href="cart.html" class="side-link">Cart</a>
        <a href="account.php" class="side-link active">Account</a>
        <a href="contact.html" class="side-link">Help</a>
      </nav>
    </aside>

    <section class="section">
      <div class="topbar">
        <button class="pill" id="pill-address">📍 <span id="address-text">Your Address</span></button>
        <div class="pill-row">
          <button class="pill" id="pill-search">🔎 Search</button>
          <a class="pill" href="cart.html" id="pill-cart">🛒 <span id="pill-cart-count">0 Items</span></a>
          <a class="pill" href="account.php" id="pill-account">👤 Account</a>
          <a class="btn primary" href="logout.php">Logout</a>
        </div>
      </div>
      <h1>Your Account</h1>
      <div class="card">
        <div class="card-body">
          <p><strong>Name:</strong> <?php echo $user['firstName'] . ' ' . $user['lastName']; ?></p>
          <p><strong>Email:</strong> <?php echo $user['email']; ?></p>
          <div class="mt-4">
            <a class="btn" href="indexx.php">Back to Home</a>
            <a class="btn primary" href="logout.php">Logout</a>
          </div>
        </div>
      </div>
    </section>
  </main>

  <script src="assets/js/app.js"></script>
</body>
</html>