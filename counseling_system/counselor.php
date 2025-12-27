<?php
session_start();
require 'partials/header.php';
require 'partials/navbar.php';

if ($_SESSION['role'] !== 'counselor') {
    header("Location: index.php");
}
?>

<div class="container mt-5">
<h2>Counselor Dashboard</h2>
<a href="counselor_availability.php" class="btn btn-primary">Availability</a>
<a href="counselor_appointments.php" class="btn btn-success">Appointments</a>
</div>

<?php require 'partials/footer.php'; ?>
