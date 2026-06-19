<?php
include("database/db.php");

$message = "";

if(isset($_POST['register'])) {

    $name = $_POST['fullname'];
    $email = $_POST['email'];

    $password = password_hash(
        $_POST['password'],
        PASSWORD_DEFAULT
    );

    $sql = "INSERT INTO users(fullname, email, password)
            VALUES('$name', '$email', '$password')";

    if(mysqli_query($conn, $sql)) {
        $message = "Registration Successful!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>User Registration</title>
</head>

<body>

<h2>Create Account</h2>

<p><?php echo $message; ?></p>

<form method="POST">

    <label>Full Name</label><br>
    <input type="text" 
           name="fullname" 
           required>
    <br><br>

    <label>Email</label><br>
    <input type="email" 
           name="email" 
           required>
    <br><br>

    <label>Password</label><br>
    <input type="password" 
           name="password" 
           required>
    <br><br>

    <button type="submit" 
            name="register">
        Register
    </button>

</form>

</body>
</html>