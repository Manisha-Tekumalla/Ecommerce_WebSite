<?php
session_start();
include('../includes/db.php');

// Initialize cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add product to cart
if (isset($_POST['add_to_cart'])) {

    $product_id = $_POST['product_id'];

    // Check if already in cart
    if (isset($_SESSION['cart'][$product_id])) {

        $_SESSION['cart'][$product_id]++;

    } else {

        $_SESSION['cart'][$product_id] = 1;
    }

    header("Location: cart.php");
    exit();
}

// Remove item
if (isset($_GET['remove'])) {

    $remove_id = $_GET['remove'];

    unset($_SESSION['cart'][$remove_id]);

    header("Location: cart.php");
    exit();
}

// Fetch cart products
$cart_products = [];
$total = 0;

if (!empty($_SESSION['cart'])) {

    $ids = implode(",", array_keys($_SESSION['cart']));

    $query = "SELECT * FROM products WHERE id IN ($ids)";

    $result = $conn->query($query);

    $cart_products = $result->fetch_all(MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart</title>

    <style>

        body{
            font-family: Arial;
            background:#f4f4f4;
            margin:0;
            padding:0;
        }

        .container{
            width:80%;
            margin:auto;
            padding:20px;
        }

        h1{
            text-align:center;
            margin-bottom:30px;
        }

        .cart-item{
            background:white;
            padding:20px;
            margin-bottom:15px;
            border-radius:8px;
            box-shadow:0 2px 5px rgba(0,0,0,0.1);
        }

        .cart-item h3{
            margin:0;
        }

        .price{
            color:green;
            font-weight:bold;
        }

        .remove-btn{
            display:inline-block;
            margin-top:10px;
            background:red;
            color:white;
            padding:8px 12px;
            text-decoration:none;
            border-radius:5px;
        }

        .total{
            background:white;
            padding:20px;
            border-radius:8px;
            font-size:20px;
            font-weight:bold;
            text-align:right;
        }

        .empty{
            text-align:center;
            font-size:20px;
            margin-top:50px;
        }

        .back{
            display:inline-block;
            margin-bottom:20px;
            text-decoration:none;
            color:white;
            background:#007bff;
            padding:10px 15px;
            border-radius:5px;
        }

    </style>

</head>
<body>

<div class="container">

    <a href="../index.php" class="back">← Continue Shopping</a>

    <h1>Your Cart</h1>

    <?php if(empty($cart_products)): ?>

        <p class="empty">Your cart is empty.</p>

    <?php else: ?>

        <?php foreach($cart_products as $product): ?>

            <?php

                $quantity = $_SESSION['cart'][$product['id']];

                $subtotal = $product['price'] * $quantity;

                $total += $subtotal;

            ?>

            <div class="cart-item">

                <h3><?php echo htmlspecialchars($product['name']); ?></h3>

                <p>
                    <?php echo htmlspecialchars($product['description']); ?>
                </p>

                <p class="price">
                    Price: ₹<?php echo number_format($product['price'], 2); ?>
                </p>

                <p>
                    Quantity: <?php echo $quantity; ?>
                </p>

                <p>
                    Subtotal: ₹<?php echo number_format($subtotal, 2); ?>
                </p>

                <a 
                    href="cart.php?remove=<?php echo $product['id']; ?>" 
                    class="remove-btn"
                >
                    Remove
                </a>

            </div>

        <?php endforeach; ?>

        <div class="total">

            Total: ₹<?php echo number_format($total, 2); ?>

        </div>

    <?php endif; ?>

</div>

</body>
</html>