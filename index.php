<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Second-Hand Marketplace</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<!-- ✅ NAVBAR (Lab 9 requirement) -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">Marketplace</a>

    <!-- Hamburger button -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Collapsible menu -->
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link" href="index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Lab Solutions</a>
        </li>
      </ul>

      <!-- Buttons -->
      <a href="register.php" class="btn btn-success me-2">Sign Up</a>
      <a href="login.php" class="btn btn-primary me-2">Login</a>
      <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>
  </div>
</nav>

<!-- ✅ MAIN CONTENT -->
<div class="container mt-5">

    <h1>Online Second-Hand Marketplace</h1>
    <p>Buy and sell quality used products at affordable prices.</p>

    <a href="#" class="btn btn-primary mb-4">Browse Products</a>

    <h2>Why Choose Our Marketplace?</h2>

    <h4>Affordable Prices</h4>
    <p>Find second-hand items at budget-friendly prices.</p>

    <h4>Easy Shopping</h4>
    <p>Browse products, add to cart, and place orders easily.</p>

    <h4>Trusted Platform</h4>
    <p>Secure login system and organized order management.</p>

    <h2>Popular Categories</h2>

    <h4>Electronics</h4>
    <p>Phones, laptops, gadgets and accessories.</p>

    <h4>Books</h4>
    <p>Affordable textbooks, novels and study material.</p>

    <h4>Furniture</h4>
    <p>Quality furniture at great prices.</p>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>