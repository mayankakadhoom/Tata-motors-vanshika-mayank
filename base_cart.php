<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Summary & Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">Order Summary</h2>
    <div class="card mb-4">
        <div class="card-body">
            <h5>Product: FABTEC 12 Inch High Power Active Super Car Bass Tube Subwoofer</h5>
            <p>Quantity: 1</p>
            <p>Price: Rs.9,999</p>
            <hr>
            <h5>Total: <strong>Rs.9,999</strong></h5>
        </div>
    </div>

    <h2 class="mb-4">Customer Details</h2>
    <form action="process_payment.php" method="POST">
        <div class="row mb-3">
            <div class="col">
                <input type="text" name="first_name" class="form-control" placeholder="First Name" required>
            </div>
            <div class="col">
                <input type="text" name="last_name" class="form-control" placeholder="Last Name" required>
            </div>
        </div>
        <div class="mb-3">
            <input type="email" name="email" class="form-control" placeholder="Email Address" required>
        </div>
        <div class="mb-3">
            <input type="text" name="address" class="form-control" placeholder="Shipping Address" required>
        </div>

        <h2 class="mb-4">Payment</h2>
        <!-- Mock Payment Fields (replace with real gateway SDK or form) -->
        <div class="mb-3">
            <input type="text" name="card_number" class="form-control" placeholder="Card Number" required>
        </div>
        <div class="row mb-3">
            <div class="col">
                <input type="text" name="expiry" class="form-control" placeholder="MM/YY" required>
            </div>
            <div class="col">
                <input type="text" name="cvv" class="form-control" placeholder="CVV" required>
            </div>
        </div>
        <button type="submit" class="btn btn-success btn-lg w-100">Pay 9,999</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
