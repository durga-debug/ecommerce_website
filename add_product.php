<?php
include("database/db.php");

$message = "";

if(isset($_POST['add'])) {

    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
$image_name = $_FILES['image']['name'];
$temp_name = $_FILES['image']['tmp_name'];

move_uploaded_file(
    $temp_name,
    "images/".$image_name
);

    $sql = "INSERT INTO products(product_name, description, price,image)
            VALUES('$name', '$description', '$price' ,'$image_name')";

    if(mysqli_query($conn, $sql)) {
        $message = "Product Added Successfully!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
</head>

<body>

<h2>Add New Product</h2>

<p><?php echo $message; ?></p>

<form method="POST" enctype="multipart/form-data">

Product Name:<br>
<input type="text" name="name" required>

<br><br>

Description:<br>
<textarea name="description" required></textarea>

<br><br>

Price:<br>
<input type="number" step="0.01" name="price" required>
Product Image:<br>
<input type="file" name="image" required>

<br><br>

<br><br>

<button type="submit" name="add">
Add Product
</button>

</form>

</body>
</html>