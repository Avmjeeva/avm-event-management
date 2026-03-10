<?php
session_start();
?>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

<div class="container">

<a class="navbar-brand" href="index.php">AVM ENTERTAINMENT</a>

<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="menu">

<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link" href="index.php">Home</a>
</li>

<li class="nav-item">
<a class="nav-link" href="booking.php">Booking</a>
</li>

<li class="nav-item">
<a class="nav-link" href="gallery.php">Gallery</a>
</li>

<li class="nav-item">
<a class="nav-link" href="contact.php">Contact</a>
</li>

<li class="nav-item">
<a class="nav-link" href="about.php">About</a>
</li>

<?php
if(isset($_SESSION['username']))
{
$firstLetter = strtoupper(substr($_SESSION['username'],0,1));
?>

<li class="nav-item">
<div class="user-icon"><?php echo $firstLetter; ?></div>
</li>

<li class="nav-item">
<a class="nav-link" href="user_logout.php">Logout</a>
</li>

<?php
}
else
{
?>

<li class="nav-item">
<a class="nav-link" href="user_login.php">Login</a>
</li>

<?php
}
?>


</ul>

</div>

</div>

</nav>