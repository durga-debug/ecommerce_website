Hu<?php
session_start();
include("database/db.php");

$message = "";

if(isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";

    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

        if(password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];

            header("Location: dashboard.php");
            exit();

        } else {
            $message = "Incorrect Password!";
        }

    } else {
        $message = "User not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>User Login</title>
</head>

<body>

<h2>Login</h2>

<p><?php echo $message; ?></p>

<form method="POST">

Email:<br>
<input type="email" name="email" required>

<br><br>

Password:<br>
<input type="password" name="password" required>

<br><br>

<button type="submit" name="login">
Login
</button>

</form>

</body>
</html>