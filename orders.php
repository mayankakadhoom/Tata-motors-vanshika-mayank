<?php
session_start();
require 'db1.php'; // Database connection

// Fetch orders from the database
try {
    $query = "SELECT * FROM orders ORDER BY order_date DESC"; // Fetch all orders
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "<div class='alert alert-danger'>Error fetching orders: " . htmlspecialchars($e->getMessage()) . "</div>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <title>Orders</title>
</head>
<body>
<?php include "./navdash.php" ?>

<div class="container mt-5">
        <h1 class="text-center">Order History</h1>
        <table class="table table-striped mt-4">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Products</th>
                    <th>Order Date</th>
                    <th>Total Amount (Rs.)</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($orders)) {
                    foreach ($orders as $order) {
                        // Decode JSON product data
                        $products = json_decode($order['product'], true);
                ?>
                    <tr>
                        <td><?php echo htmlspecialchars($order['order_id']); ?></td>
                        <td>
                            <ul>
                                <?php foreach ($products as $product) { ?>
                                    <li><?php echo htmlspecialchars($product['name']) . " (Qty: " . $product['quantity'] . ")"; ?></li>
                                <?php } ?>
                            </ul>
                        </td>
                        <td><?php echo htmlspecialchars($order['order_date']); ?></td>
                        <td><?php echo number_format($order['total_amount'], 2); ?></td>
                    </tr>
                <?php 
                    }
                } else { ?>
                    <tr><td colspan="4" class="text-center">No orders found.</td></tr>
                <?php } ?>
            </tbody>
        </table>

        <a href="dashboard.php" class="btn btn-primary">Back to Home</a>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <?php include 'footer.php'; ?>
</body>
</html>
