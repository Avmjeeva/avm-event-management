
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="style.css">

<body>

<?php include 'navbar.php'; ?>

<div class="container mt-5">

<h2 class="text-center text-white mb-4">Event Booking</h2>

<form action="booking_process.php" method="POST">

<div class="row">

<div class="col-md-6 mb-3">
<label class="form-label text-white">Full Name</label>
<input type="text" name="name" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label class="form-label text-white">Phone Number</label>
<input type="text" name="phone" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label class="form-label text-white">EMAIL</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label class="form-label text-white">Event Date</label>
<input type="date" name="date" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label class="form-label text-white">Event Type</label>
<select name="event" class="form-control">
<option>Wedding</option>
<option>Birthday</option>
<option>College Fest</option>
<option>Corporate Event</option>
<option>DJ Party</option>
</select>
</div>

<div class="col-md-12 mb-3">
<label class="form-label text-white">Address</label>
<textarea name="address" class="form-control"></textarea>
</div>

</div>

<div class="text-center">
<button type="submit" class="btn btn-danger">Book Now</button>
</div>

</form>

</div>

<?php include 'footer.php'; ?>



</body>