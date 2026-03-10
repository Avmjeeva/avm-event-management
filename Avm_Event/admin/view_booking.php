<?php
include "../config.php";

$result = mysqli_query($conn,"SELECT * FROM bookings");
?>


<!DOCTYPE html>
<html>
<head>

<title>Event Bookings</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:linear-gradient(rgba(0,0,0,0.7),rgba(0,0,0,0.8)),
url("../images/admin-bg.jpg");
background-size:cover;
background-position:center;
font-family:Arial;
color:white;
}

.booking-box{
background:rgba(255,255,255,0.1);
backdrop-filter:blur(10px);
padding:30px;
border-radius:10px;
box-shadow:0 0 20px rgba(0,0,0,0.6);
}

table{
background:white;
color:black;
}

</style>

</head>

<body>

<div class="container mt-5">

<div class="booking-box">

<div class="d-flex justify-content-between mb-3">

<h2>Event Bookings</h2>

<a href="logout.php" class="btn btn-danger">Logout</a>

</div>

<table class="table table-bordered table-striped">

<tr>
<th>Name</th>
<th>Phone</th>
<th>Email</th>
<th>Date</th>
<th>Event</th>
<th>Address</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($result))
{
?>

<tr>

<td><?php echo $row['name']; ?></td>
<td><?php echo $row['phone']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['date']; ?></td>
<td><?php echo $row['event']; ?></td>
<td><?php echo $row['address']; ?></td>
<td>


</td>

<td>
<a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger">Delete</a>

</td>

</tr>

<?php
}
?>

</table>

</div>

</div>

</body>
</html>