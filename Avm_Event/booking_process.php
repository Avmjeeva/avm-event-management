<?php
include "config.php";

$name = $_POST['name'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$date = $_POST['date'];
$event = $_POST['event'];
$address = $_POST['address'];

$sql = "INSERT INTO bookings(name,phone,email,date,event,address)
VALUES('$name','$phone','$email','$date','$event','$address')";

$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Booking Status</title>
<style>


body{
font-family: Arial;
background: url('images/booking_process.jpg') no-repeat center center/cover;
height:100vh;
display:flex;
justify-content:center;
align-items:center;
color:white;
margin:0;
}

.box{
background:rgba(0,0,0,0.6);
padding:40px;
border-radius:10px;
text-align:center;
box-shadow:0 0 20px red;
}

h1{
color:#00ff9d;
}

a{
display:inline-block;
margin-top:20px;
padding:10px 20px;
background:red;
color:white;
text-decoration:none;
border-radius:5px;
}

a:hover{
background:#ff3333;
}

</style>
</head>

<body>

<div class="box">

<?php
if($result){
echo "<h1>Booking Successful 🎉</h1>";
echo "<p>Thank you <b>$name</b>. Your event booking has been received.</p>";
}else{
echo "<h1>Booking Failed ❌</h1>";
echo "<p>Please try again.</p>";
}
?>


<a href="index.php">Go Home</a>

</div>

</body>
</html>