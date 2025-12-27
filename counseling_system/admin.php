<?php
session_start();
require 'db.php';
require 'partials/header.php';
require 'partials/navbar.php';

if ($_SESSION['role'] !== 'admin') {
    header("Location: index.php");
}
?>

<div class="container mt-5">
    <h2>Admin Dashboard</h2>
    <div class="row mt-4">
        <div class="col-md-4">
            <a href="admin_users.php" class="btn btn-primary w-100">Manage Users</a>
        </div>
        <div class="col-md-4">
            <a href="admin_counselors.php" class="btn btn-success w-100">View Counselors</a>
        </div>
    </div>
</div>

<?php require 'partials/footer.php'; ?>
