<?php
include("database/db.php");

$sql = "SELECT * FROM products";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Our Products</title>

    <style>
        body {
            font-family: Arial;
            background: #f2f2f2;
        }

        h1 {
            text-align: center;
        }

        .container {
            width: 90%;
            margin: auto;
            display: flex;
            flex-wrap: wrap;
        }

        .card {
            width: 250px;
            background: white;
            margin: 15px;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 0 10px gray;
        }

        .price {
            color: green;
            font-size: 20px;
            font-weight: bold;
        }

        button {
            background: blue;
            color: white;
            border: none;
            padding: 10px;
            width: 100%;
            cursor: pointer;
        }
    </style>

</head>

<body>

<h1>Our Products</h1>

<div class="container">

<?php

while($row = mysqli_fetch_assoc($result))
{
?>

<div class="card">

    <h3>
        <?php echo $row['product_name']; ?>
    </h3>

    <p>
        <?php echo $row['description']; ?>
    </p>

    <p class="price">
        ₹<?php echo $row['price']; ?>
    </p>

    <form action="cart.php" method="POST">
    <input type="hidden" name="product_id" 
           value="<?php echo $row['id']; ?>">
    <button type="submit" name="add_to_cart">
        Add to Cart
    </button>
</form>
</div>

<?php
}
?>

</div>

</body>
</html>