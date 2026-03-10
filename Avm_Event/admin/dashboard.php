<!DOCTYPE html>
<html>
<head>

<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
height:100vh;
background:linear-gradient(rgba(0,0,0,0.7),rgba(0,0,0,0.8)),
url("../images/admin-bg.jpg");
background-size:cover;
background-position:center;
font-family:Arial;
}

.dashboard-box{
width:420px;
margin:auto;
margin-top:120px;
background:rgba(255,255,255,0.1);
backdrop-filter:blur(10px);
padding:40px;
border-radius:12px;
text-align:center;
color:white;
box-shadow:0 0 20px rgba(0,0,0,0.6);
}

.dashboard-box h1{
margin-bottom:30px;
}

.dashboard-box a{
margin:10px;
}

</style>

</head>

<body>

<div class="dashboard-box">

<h1>Admin Dashboard</h1>

<a href="view_booking.php" class="btn btn-success w-100">View Bookings</a>

<a href="logout.php" class="btn btn-danger w-100">Logout</a>

</div>

</body>
</html>