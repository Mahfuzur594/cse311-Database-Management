<?php
session_start();
require 'db.php';
require 'partials/header.php';
require 'partials/navbar.php';

if ($_SESSION['role'] !== 'student') {
    header("Location: index.php");
}
?>

<div class="container mt-5">
<h2>Welcome, <?= $_SESSION['name'] ?></h2>
<a href="student_appointments.php" class="btn btn-primary mt-3">Book Appointment</a>
</div>

<?php require 'partials/footer.php'; ?>
