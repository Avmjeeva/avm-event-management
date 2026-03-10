<?php
include '../config.php';

if(isset($_POST['login']))
{
$username=$_POST['username'];
$password=$_POST['password'];

$query="SELECT * FROM admin WHERE username='$username' AND password='$password'";
$result=mysqli_query($conn,$query);

if(mysqli_num_rows($result)>0)
{
header("location:view_booking.php");
}
else
{
echo "Invalid Login";
}
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
height:100vh;
background:linear-gradient(rgba(0,0,0,0.6),rgba(0,0,0,0.7)),
url("../images/admin-bg.jpg");
background-size:cover;
background-position:center;
display:flex;
justify-content:center;
align-items:center;
font-family:Arial;
}

.login-box{
width:380px;
background:rgba(255,255,255,0.1);
backdrop-filter:blur(15px);
padding:40px;
border-radius:12px;
box-shadow:0 0 20px rgba(0,0,0,0.6);
color:white;
text-align:center;
}

.login-box input{
margin-top:10px;
}

.login-box button{
margin-top:20px;
}

</style>

</head>

<body>

<div class="login-box">

<img src="../images/logo.jpeg" width="80">

<h2>Admin Login</h2>
<p>AVM Entertainment</p>

<form method="POST">

<div class="form-group">
<input type="text" name="username" class="form-control" placeholder="Username" required>
</div>

<div class="form-group">
<input type="password" name="password" class="form-control" placeholder="Password" required>
</div>

<button type="submit" name="login" class="btn btn-primary w-100">Login</button>

</form>

</div>

</body>
</html>