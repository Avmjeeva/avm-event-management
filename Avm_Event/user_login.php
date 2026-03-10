<?php
session_start();
include 'config.php';

if(isset($_POST['login']))
{
$email=$_POST['email'];
$password=$_POST['password'];

$query="SELECT * FROM users WHERE email='$email' AND password='$password'";
$result=mysqli_query($conn,$query);

if(mysqli_num_rows($result)>0)
{
$row = mysqli_fetch_assoc($result);
$_SESSION['username'] = $row['name'];

header("Location: booking.php");
}
else
{
echo "<script>alert('Invalid Login');</script>";
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>User Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="style.css">

</head>

<body class="login-bg">

<div class="login-box">

<h1 class="login-title">Welcome Back</h1>
<p class="login-sub">Login to continue booking your events</p>

<form method="POST">

<div class="input-group">
<input type="email" name="email" placeholder="Enter Email" required>
</div>

<div class="input-group">
<input type="password" name="password" placeholder="Enter Password" required>
</div>

<button class="login-btn" name="login">Login</button>

<p class="register-text">
New user? <a href="register.php">Create Account</a>
</p>


</form>

</div>

</body>
</html>