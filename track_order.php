<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Track Order - TATA MOTORS OFFICIALS</title>
  <link href="styles/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>

<!-- Navbar -->
<?php include("navbar.php"); ?>

<div class="container mt-5">
  <h2 class="mb-4 text-center">Track Your Order</h2>

  <form action="track_order.php" method="POST" class="mx-auto" style="max-width: 500px;">
    <div class="mb-3">
      <label for="order_id" class="form-label">Enter Your Order ID</label>
      <input type="text" name="order_id" id="order_id" class="form-control" placeholder="e.g. ORD12345678" required>
    </div>
    <button type="submit" class="btn btn-primary w-100">Track Order</button>
  </form>

  <?php
  if ($_SERVER["REQUEST_METHOD"] === "POST" && !empty($_POST['order_id'])) {
      $order_id = htmlspecialchars($_POST['order_id']);

      // Dummy data - Replace with real database fetch
      $orders = [
          "1" => [
              "name" => "Mayank Mehta",
              "email" => "mayankakadhoom@gmail.com",
              "address" => "Jalandhar,Punjab",
              "product" => "Altroz Body Kit",
              "quantity" => 1,
              "price" => "₹2,00,000",
              "status" => "In Transit - Expected Delivery: 25th June 2025"
          ],
          "2" => [
              "name" => "Vanshika Mishra",
              "email" => "may20242003@gmail.com",
              "address" => "Jalandhar,Punjab",
              "product" => "Tata Harrier Body Kit",
              "quantity" => 1,
              "price" => "₹3,00,000",
              "status" => "Shipped - Tracking #: TATA123456789"
          ]
      ];

      echo '<div class="mt-5">';
      if (array_key_exists($order_id, $orders)) {
          $order = $orders[$order_id];
          echo '<div class="card">';
          echo '<div class="card-header bg-info text-white">Order Details for ID: ' . $order_id . '</div>';
          echo '<div class="card-body">';
          echo '<p><strong>Name:</strong> ' . $order['name'] . '</p>';
          echo '<p><strong>Email:</strong> ' . $order['email'] . '</p>';
          echo '<p><strong>Address:</strong> ' . $order['address'] . '</p>';
          echo '<hr>';
          echo '<p><strong>Product:</strong> ' . $order['product'] . '</p>';
          echo '<p><strong>Quantity:</strong> ' . $order['quantity'] . '</p>';
          echo '<p><strong>Total Price:</strong> ' . $order['price'] . '</p>';
          echo '<p class="mt-3"><strong>Status:</strong> ' . $order['status'] . '</p>';
          echo '</div></div>';
      } else {
          echo '<div class="alert alert-danger text-center mt-4">❌ No order found with ID <strong>' . $order_id . '</strong>.</div>';
      }
      echo '</div>';
  }
  ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
