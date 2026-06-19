<?php
session_start();// Remove item from cart
if(isset($_GET['remove'])) {
    $id = $_GET['remove'];
    unset($_SESSION['cart'][$id]);
}

// Increase quantity
if(isset($_GET['increase'])) {
    $id = $_GET['increase'];
    $_SESSION['cart'][$id]++;
}

// Decrease quantity
if(isset($_GET['decrease'])) {
    $id = $_GET['decrease'];

    if($_SESSION['cart'][$id] > 1) {
        $_SESSION['cart'][$id]--;
    } else {
        unset($_SESSION['cart'][$id]);
    }
}
include("database/db.php");

// Add product to cart
if(isset($_POST['add_to_cart'])) {

    $id = $_POST['product_id'];

    if(!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if(isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]++;
    } else {
        $_SESSION['cart'][$id] = 1;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Shopping Cart</title>
</head>

<body>

<h1>Your Cart</h1>

<?php

$total = 0;

if(!empty($_SESSION['cart'])) {

    foreach($_SESSION['cart'] as $id => $quantity) {

        $query = "SELECT * FROM products WHERE id='$id'";
        $result = mysqli_query($conn, $query);
        $product = mysqli_fetch_assoc($result);

        $price = $product['price'] * $quantity;
        $total += $price;

        echo "<h3>".$product['product_name']."</h3>";
       echo "<p>
Quantity:
<a href='cart.php?decrease=$id'>➖</a>
 $quantity
<a href='cart.php?increase=$id'>➕</a>
</p>";
        echo "<p>Price: ₹".$price."</p>";
echo "<a href='cart.php?remove=$id'>
❌ Remove Item
</a>";
        echo "<hr>";
    }

    echo "<h2>Total: ₹".$total."</h2>";
echo "<br><a href='checkout.php'>
<button>Proceed to Checkout</button>
</a>";

} else {

    echo "Your cart is empty.";

}

?>

</body>
</html>