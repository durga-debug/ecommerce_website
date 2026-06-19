<?php
session_start();
include("database/db.php");

if(empty($_SESSION['cart'])) {
    die("Cart is empty!");
}

$total = 0;

foreach($_SESSION['cart'] as $id => $quantity) {

    $result = mysqli_query(
        $conn,
        "SELECT * FROM products WHERE id='$id'"
    );

    $product = mysqli_fetch_assoc($result);

    $total += $product['price'] * $quantity;
}


// For now we use a demo user ID
$user_id =  $_SESSION['user_id'];

$sql = "INSERT INTO orders(user_id, total_price)
        VALUES('$user_id','$total')";

if(mysqli_query($conn, $sql)) {

    unset($_SESSION['cart']);

    echo "<h1>
    Order Placed Successfully! 🎉
    </h1>";

} else {

    echo "Error: " . mysqli_error($conn);

}

?>