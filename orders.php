<?php
session_start();
include("database/db.php");

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$query = "SELECT * FROM orders 
          WHERE user_id='$user_id'
          ORDER BY order_date DESC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
<title>My Orders</title>
</head>

<body>

<h2>My Order History</h2>

<?php

if(mysqli_num_rows($result) > 0) {

while($order = mysqli_fetch_assoc($result)) {

echo "<h3>Order ID: ".$order['id']."</h3>";
echo "<p>Total Amount: ₹".$order['total_price']."</p>";
echo "<p>Date: ".$order['order_date']."</p>";
echo "<hr>";

}

} else {

echo "No orders found.";

}

?>

</body>
</html>