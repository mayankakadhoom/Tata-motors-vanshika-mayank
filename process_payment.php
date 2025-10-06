<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Confirmation</title>
    <link href="styles/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>

<!-- Navbar -->
<?php include("navbar.php"); ?>

<div class="container mt-5">
<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = htmlspecialchars($_POST['first_name'] . ' ' . $_POST['last_name']);
    $email = htmlspecialchars($_POST['email']);
    $address = htmlspecialchars($_POST['address']);
    ?>

    <div class="alert alert-success text-center">
        <h2 class="mb-3">✅ Payment Successful</h2>
        <p>Thank you, <strong><?php echo $name; ?></strong>!</p>
        <p>We have sent a confirmation email to: <strong><?php echo $email; ?></strong></p>
        <p>Your order will be shipped to: <strong><?php echo $address; ?></strong></p>
        <a href="./index.php" class="btn btn-primary mt-3">Back to Home</a>
    </div>

    <?php
} else {
    header("Location: order_checkout.php");
    exit();
}
?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

