<?php
include 'config.php';

if(isset($_POST['register']))
{
$name=$_POST['name'];
$email=$_POST['email'];
$password=$_POST['password'];

$query="INSERT INTO users(name,email,password)
VALUES('$name','$email','$password')";

mysqli_query($conn,$query);

echo "<script>alert('Registration Successful');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>

<title>User Register</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="style.css">

</head>

<body class="login-bg">

<?php include "navbar.php"; ?>

<div class="register-box">

<h1>Create Account</h1>
<p>Join AVM Entertainment</p>

<form method="POST">

<input type="text" name="name" placeholder="Full Name" required>

<input type="email" name="email" placeholder="Email Address" required>

<input type="password" name="password" placeholder="Password" required>

<button name="register">Register</button>

<p class="mt-3">
Already have account? <a href="user_login.php">Login</a>
</p>

</form>

</div>

</body>
</html>