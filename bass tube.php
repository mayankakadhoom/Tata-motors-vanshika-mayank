<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tata Motors - Cart</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
        }
        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .cart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #ddd;
            padding-bottom: 10px;
        }
        .cart-header h1 {
            margin: 0;
            color: #333;
        }
        .cart-items {
            margin-top: 20px;
        }
        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #ddd;
        }
        .cart-item:last-child {
            border-bottom: none;
        }
        .cart-item img {
            width: 250px;
            height: 200px;
            border-radius: 4px;
        }
        .item-details {
            flex: 2;
            padding-left: 20px;
        }
        .item-details h3 {
            margin: 0 0 10px;
            color: #444;
        }
        .item-details p {
            margin: 0;
            color: #777;
        }
        .item-quantity input {
            width: 50px;
            padding: 5px;
            text-align: center;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .item-price, .item-quantity, .item-total {
            flex: 1;
            text-align: center;
        }
        .total {
            text-align: right;
            margin-top: 20px;
            font-size: 1.5em;
            color: #333;
        }
        .checkout {
            display: flex;
            justify-content: flex-end;
            margin-top: 20px;
        }
        .checkout button {
            background-color: #004aad;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1em;
        }
        .checkout button:hover {
            background-color: #003680;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="cart-header">
            <h1>Shopping Cart</h1>
        </div>
        <div class="cart-items">
            <div class="cart-item">
                <img src="./Bass tube.jpg "  alt="Car Image">
                <div class="item-details">
                    <h3>FABTEC 12 Inch High Power Active Super Car Bass Tube Subwoofer</h3>
                    <p>Enjoy deep bass and clear sound with these powerful speakers.</p>
                </div>
                <div class="item-quantity">
                    <input type="number" value="1" min="1" onchange="updateCart(this)">
                </div>
                <div class="item-price">
                    &#8377;9,999
                </div>
                <div class="item-total">
                    &#8377;9,999
                </div>
            </div>
            <!-- Add more cart items here -->
        </div>
        <div class="total">Total: &#8377;9,999</div>
        <div class="checkout">
<a href="./base_cart.php">Proceed to cart </a>        </div>
    </div>

    <script>
        function updateCart(input) {
            const quantity = input.value;
            const priceElement = input.parentElement.nextElementSibling;
            const totalElement = input.parentElement.nextElementSibling.nextElementSibling;
            const price = parseInt(priceElement.textContent.replace(/[^0-9]/g, ''));
            totalElement.textContent = `₹${price * quantity}`;

            updateTotal();
        }

        function updateTotal() {
            const totals = document.querySelectorAll('.item-total');
            let total = 0;
            totals.forEach(item => {
                total += parseInt(item.textContent.replace(/[^0-9]/g, ''));
            });
            document.querySelector('.total').textContent = `Total: ₹${total}`;
        }

        function checkout() {
            alert('Proceeding to checkout!');
        }
    </script>
</body>
</html>
